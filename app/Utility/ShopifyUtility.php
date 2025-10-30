<?php

namespace App\Utility;

use Exception;
use App\Models\Order;
use Illuminate\Support\Str;
use App\Models\ShopifyOrder;
use Shopify\Clients\Graphql;
use App\Models\WoocommerceOrder;
use App\Models\{ShopifyStore, ShopifyOrder as ShopifyOrders, ShopifyProduct as ShopifyProducts, ShopifyRequestsLogs};
use Illuminate\Support\Facades\Auth;

@ini_set('max_execution_time', '0');
@ini_set('memory_limit', '1024M');

class ShopifyUtility
{
    private static function gid(?string $gid): ?string
    {
        if (!$gid) return null;
        $pos = strrpos($gid, '/');
        return $pos !== false ? substr($gid, $pos + 1) : $gid;
    }

    private static function gidType(?string $gid): ?string
    {
        if (!$gid) return null;
        // e.g. gid://shopify/Product/123 -> "Product"
        return preg_match('#^gid://shopify/([^/]+)/#', $gid, $m) ? $m[1] : null;
    }

    private static function shopifyFulfillmentToUnified(?string $ff): string
    {
        return match ($ff) {
            'UNFULFILLED' => 'pending',
            'IN_PROGRESS' => 'on_the_way',
            'FULFILLED'   => 'delivered',
            'CANCELLED'   => 'cancelled',
            'SCHEDULED', 'ON_HOLD', 'OPEN' => 'confirmed',
            default       => 'pending',
        };
    }

    public static function getProducts(ShopifyStore $store): array
    {
        try {
            $client = new Graphql($store->shop, $store->access_token);

            // Optional: filter to active + published products at the source
            $query = <<<'GRAPHQL'
            mutation {
            bulkOperationRunQuery(query: """
                {
                products(query: "status:active published_status:published") {
                    edges {
                    node {
                        id title descriptionHtml vendor productType createdAt updatedAt handle tags totalInventory publishedAt isGiftCard
                        seo { title description }
                        images(first: 50) { edges { node { id src altText } } }
                        variants(first: 100) { edges { node { id title price compareAtPrice sku barcode inventoryQuantity inventoryPolicy availableForSale image { id src altText } } } }
                    }
                    }
                }
                }
            """) {
            bulkOperation { id status url createdAt }
            userErrors { field message }
          }
        }
        GRAPHQL;

            $start = $client->query($query)->getDecodedBody();
            if (empty($start['data']['bulkOperationRunQuery']['bulkOperation']['id'])) {
                return ['status' => 'error', 'message' => 'Bulk start failed'];
            }

            $max = 20;
            $i = 0;
            $downloadUrl = null;
            while ($i++ < $max) {
                sleep(10);
                $st = $client->query('query { currentBulkOperation { id status url errorCode } }')->getDecodedBody();
                $op = $st['data']['currentBulkOperation'] ?? null;
                if (($op['status'] ?? '') === 'COMPLETED') {
                    $downloadUrl = $op['url'];
                    break;
                }
                if (($op['status'] ?? '') === 'FAILED') {
                    return ['status' => 'error', 'message' => 'Bulk failed: ' . $op['errorCode']];
                }
            }
            if (!$downloadUrl) return ['status' => 'error', 'message' => 'Bulk timed out'];

            $jsonl = file_get_contents($downloadUrl);
            ShopifyRequestsLogs::create(['user' => $store->user_id, 'request_type' => 'products', 'response' => $jsonl]);

            // Re-assemble by parent
            $bucket = []; // [productId => ['base'=>..., 'variants'=>[], 'images'=>[]]]
            foreach (explode("\n", $jsonl) as $line) {
                if (!$line) continue;
                $row = json_decode($line, true);
                if (!is_array($row)) continue;

                $id      = $row['id'] ?? null;
                $parent  = $row['__parentId'] ?? null;
                $idType  = self::gidType($id);
                $parType = self::gidType($parent);

                // Root product rows
                if ($id && $idType === 'Product') {
                    $pid = (string) self::gid($id);
                    $bucket[$pid]['base'] = [
                        'title'              => $row['title'] ?? '',
                        'handle'             => $row['handle'] ?? '',
                        'vendor'             => $row['vendor'] ?? '',
                        'product_type'       => $row['productType'] ?? '',
                        'publishedAt'        => $row['publishedAt'] ?? null,
                        'tags'               => $row['tags'] ?? [],
                        'seo'                => $row['seo'] ?? null,
                        'totalInventory'     => (int)($row['totalInventory'] ?? 0),
                        'createdAt'          => $row['createdAt'] ?? null,
                        'updatedAt'          => $row['updatedAt'] ?? null,
                        'raw'                => $row,
                    ];
                    $bucket[$pid]['variants'] = $bucket[$pid]['variants'] ?? [];
                    $bucket[$pid]['images']   = $bucket[$pid]['images']   ?? [];
                    continue;
                }

                // Children of a product
                if ($parent && $parType === 'Product') {
                    $pid = (string) self::gid($parent);

                    // Variants
                    if ($id && $idType === 'ProductVariant') {
                        $bucket[$pid]['variants'][] = [
                            'id'               => (string) self::gid($id),
                            'title'            => $row['title'] ?? '',
                            'price'            => $row['price'] ?? null,
                            'compareAtPrice'   => $row['compareAtPrice'] ?? null,
                            'sku'              => $row['sku'] ?? null,
                            'barcode'          => $row['barcode'] ?? null,
                            'inventoryQuantity' => $row['inventoryQuantity'] ?? null,
                            'inventoryPolicy'  => $row['inventoryPolicy'] ?? null,
                            'availableForSale' => $row['availableForSale'] ?? null,
                            'image'            => $row['image'] ?? null,
                        ];
                    }

                    // Images (ProductImage or MediaImage)
                    if ($id && in_array($idType, ['ProductImage', 'MediaImage'], true)) {
                        $bucket[$pid]['images'][] = [
                            'id'      => (string) self::gid($id),
                            'src'     => $row['src'] ?? ($row['image']['src'] ?? null),
                            'altText' => $row['altText'] ?? ($row['image']['altText'] ?? null),
                        ];
                    }
                }
            }

            // Persist only assembled products (no variants/images alone)
            foreach ($bucket as $pid => $data) {
                if (empty($data['base'])) continue; // skip orphaned children
                $b = $data['base'];

                ShopifyProducts::updateOrCreate(
                    ['shopify_product_id' => $pid], // store as string
                    [
                        'userid'             => Auth::id(),
                        'store_id'           => $store->id,
                        'title'              => $b['title'],
                        'handle'             => $b['handle'],
                        'vendor'             => $b['vendor'],
                        'product_type'       => $b['product_type'],
                        'published'          => !empty($b['publishedAt']),
                        'tags'               => implode(',', $b['tags']),
                        'images'             => array_values($data['images']),
                        'variants'           => array_values($data['variants']),
                        'seo'                => $b['seo'],
                        'total_inventory'    => $b['totalInventory'],
                        'raw'                => $b['raw'],
                        'shopify_created_at' => $b['createdAt'],
                        'shopify_updated_at' => $b['updatedAt'],
                    ]
                );
            }

            return ['status' => 'success', 'message' => 'Products synced.'];
        } catch (\Throwable $e) {
            \Log::error("Products bulk error: " . $e->getMessage());
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    // ORDERS bulk (initial)
    public static function getOrders(ShopifyStore $store): array
    {
        try {
            $client = new Graphql($store->shop, $store->access_token);

            $query = <<<'GRAPHQL'
                mutation {
                    bulkOperationRunQuery(query: """
                        {
                            orders {
                                edges {
                                    node {
                                        id name email phone createdAt processedAt updatedAt cancelReason tags note
                                        currencyCode

                                        displayFinancialStatus
                                        displayFulfillmentStatus
                                        fullyPaid
                                        fulfillable

                                        currentTotalPriceSet { shopMoney { amount } }
                                        totalRefundedSet     { shopMoney { amount } }

                                        customer { id firstName lastName email phone }
                                        billingAddress  { firstName lastName address1 address2 city province country zip phone }
                                        shippingAddress { firstName lastName address1 address2 city province country zip phone }

                                        lineItems(first: 250) { edges { node {
                                        id title quantity sku totalDiscount
                                        product { id title handle }
                                        variant { id title price compareAtPrice }
                                        }}}

                                        fulfillments {
                                        id status createdAt updatedAt
                                        trackingInfo { number url company }
                                        }

                                        transactions {
                                        id status amount kind gateway processedAt
                                        }
                                    }
                                }
                            }
                        }
                    """) {
                        bulkOperation { id status url createdAt }
                        userErrors { field message }
                    }
                }
        GRAPHQL;

            $start = $client->query($query)->getDecodedBody();
            if (empty($start['data']['bulkOperationRunQuery']['bulkOperation']['id'])) {
                return ['status' => 'error', 'message' => 'Bulk start failed'];
            }

            $max = 20;
            $i = 0;
            $downloadUrl = null;
            while ($i++ < $max) {
                sleep(10);
                $st = $client->query('query { currentBulkOperation { id status url errorCode } }')->getDecodedBody();
                $op = $st['data']['currentBulkOperation'] ?? null;
                if (($op['status'] ?? '') === 'COMPLETED') {
                    $downloadUrl = $op['url'];
                    break;
                }
                if (($op['status'] ?? '') === 'FAILED') {
                    return ['status' => 'error', 'message' => 'Bulk failed: ' . $op['errorCode']];
                }
            }
            if (!$downloadUrl) return ['status' => 'error', 'message' => 'Bulk timed out'];

            $jsonl = file_get_contents($downloadUrl);
            ShopifyRequestsLogs::create(['user' => $store->user_id, 'request_type' => 'orders', 'response' => $jsonl]);

            $bucket = []; // [orderId => ['base'=>..., 'line_items'=>[], 'transactions'=>[], 'fulfillments'=>[]]]
            foreach (explode("\n", $jsonl) as $line) {
                if (!$line) continue;
                $row = json_decode($line, true);
                if (!is_array($row)) continue;

                $id      = $row['id'] ?? null;
                $parent  = $row['__parentId'] ?? null;
                $idType  = self::gidType($id);
                $parType = self::gidType($parent);

                // Root order rows
                if ($id && $idType === 'Order') {
                    $oid = (string) self::gid($id);
                    $bucket[$oid]['base'] = [
                        'name' => $row['name'] ?? '',
                        'email' => $row['email'] ?? '',
                        'phone' => $row['phone'] ?? '',
                        'cancelReason' => $row['cancelReason'] ?? null,
                        'currencyCode' => $row['currencyCode'] ?? '',
                        'totalPrice' => (float)($row['currentTotalPriceSet']['shopMoney']['amount'] ?? $row['totalPrice'] ?? 0),
                        'subtotalPrice' => (float)($row['subtotalPrice'] ?? 0),
                        'totalTax' => (float)($row['totalTax'] ?? 0),
                        'totalDiscounts' => (float)($row['totalDiscounts'] ?? 0),
                        'totalRefunded' => (float)($row['totalRefundedSet']['shopMoney']['amount'] ?? 0),

                        // NEW:
                        'financialStatus'   => $row['displayFinancialStatus'] ?? null,
                        'fulfillmentStatus' => $row['displayFulfillmentStatus'] ?? null,
                        'fullyPaid'                => (bool)($row['fullyPaid'] ?? false),
                        'fulfillable'              => (bool)($row['fulfillable'] ?? false),
                        'totalReceived'            => (float)($row['totalReceivedSet']['shopMoney']['amount'] ?? 0),
                        'totalRefunded'            => (float)($row['totalRefundedSet']['shopMoney']['amount'] ?? 0),

                        'tags' => $row['tags'] ?? [],
                        'note' => $row['note'] ?? null,
                        'customer' => $row['customer'] ?? null,
                        'billingAddress' => $row['billingAddress'] ?? null,
                        'shippingAddress' => $row['shippingAddress'] ?? null,
                        'createdAt' => $row['createdAt'] ?? null,
                        'processedAt' => $row['processedAt'] ?? null,
                        'updatedAt' => $row['updatedAt'] ?? null,
                        'raw' => $row,
                    ];
                    $bucket[$oid]['line_items']  = $bucket[$oid]['line_items']  ?? [];
                    $bucket[$oid]['transactions'] = $bucket[$oid]['transactions'] ?? [];
                    $bucket[$oid]['fulfillments'] = $bucket[$oid]['fulfillments'] ?? [];
                    continue;
                }

                // Children of an order
                if ($parent && $parType === 'Order') {
                    $oid = (string) self::gid($parent);

                    if ($id && in_array($idType, ['LineItem', 'OrderLineItem'], true)) {
                        $bucket[$oid]['line_items'][] = [
                            'id'            => (string) self::gid($id),
                            'title'         => $row['title'] ?? '',
                            'quantity'      => $row['quantity'] ?? 0,
                            'sku'           => $row['sku'] ?? null,
                            'totalDiscount' => $row['totalDiscount'] ?? null,
                            'product'       => $row['product'] ?? null,
                            'variant'       => $row['variant'] ?? null,
                        ];
                    } elseif ($id && in_array($idType, ['OrderTransaction', 'Transaction'], true)) {
                        $bucket[$oid]['transactions'][] = [
                            'id'     => (string) self::gid($id),
                            'status' => $row['status'] ?? null,
                            'amount' => $row['amount'] ?? null,
                            'kind'   => $row['kind'] ?? null,          // <— NEW
                            'gateway' => $row['gateway'] ?? null,
                            'processedAt' => $row['processedAt'] ?? null,
                        ];
                    } elseif ($id && $idType === 'Fulfillment') {
                        $bucket[$oid]['fulfillments'][] = [
                            'id'          => (string) self::gid($id),
                            'status'      => $row['status'] ?? null,
                            'createdAt'   => $row['createdAt'] ?? null,
                            'updatedAt'   => $row['updatedAt'] ?? null,
                            'trackingInfo' => $row['trackingInfo'] ?? [], // numbers/urls/company
                        ];
                    }
                }
            }

            foreach ($bucket as $oid => $data) {
                if (empty($data['base'])) continue;
                $b = $data['base'];

                do {
                    $code = 'TRK' . now()->format('ymd') . strtoupper(Str::random(6));
                    $taken = Order::where('tracking_code', $code)->exists()
                        || ShopifyOrder::where('tracking_code', $code)->exists()
                        || WoocommerceOrder::where('tracking_code', $code)->exists();
                } while ($taken);

                ShopifyOrders::updateOrCreate(
                    ['shopify_order_id' => $oid],
                    [
                        'userid'              => Auth::id(),
                        'store_id'            => $store->id,
                        'name'                => $b['name'],
                        'email'               => $b['email'],
                        'phone'               => $b['phone'],

                        // NEW: keep Shopify’s enums
                        'financial_status'    => $b['financialStatus'] ?? null,
                        'fulfillment_status'  => $b['fulfillmentStatus'] ?? null,
                        'fully_paid'          => (bool)($b['fullyPaid'] ?? false),
                        'fulfillable'         => (bool)($b['fulfillable'] ?? false),
                        'total_received'      => (float)($b['totalReceived'] ?? 0),
                        'total_refunded'      => (float)($b['totalRefunded'] ?? 0),

                        'delivery_status'     => self::shopifyFulfillmentToUnified($b['fulfillmentStatus']) ?? '-',
                        'tracking_code'       => $code,

                        'cancelled'           => !empty($b['cancelReason']),
                        'cancel_reason'       => $b['cancelReason'] ?? null,
                        'currency_code'       => $b['currencyCode'],
                        'total_price'         => $b['totalPrice'],
                        'subtotal_price'      => $b['subtotalPrice'],
                        'total_tax'           => $b['totalTax'],
                        'total_discounts'     => $b['totalDiscounts'],
                        'tags'                => implode(',', $b['tags']),
                        'note'                => $b['note'],
                        'customer'            => $b['customer'],
                        'billing_address'     => $b['billingAddress'],
                        'shipping_address'    => $b['shippingAddress'],
                        'line_items'          => array_values($data['line_items']),
                        'fulfillments'        => array_values($data['fulfillments']),
                        'transactions'        => array_values($data['transactions']),
                        'raw'                 => $b['raw'],
                        'shopify_created_at'  => $b['createdAt'],
                        'shopify_processed_at' => $b['processedAt'],
                        'shopify_updated_at'  => $b['updatedAt'],
                    ]
                );
            }

            return ['status' => 'success', 'message' => 'Orders synced'];

        } catch (\Throwable $e) {
            \Log::error("Orders bulk error: " . $e->getMessage());
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
}
