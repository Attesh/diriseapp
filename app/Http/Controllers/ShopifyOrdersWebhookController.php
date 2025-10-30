<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Models\ShopifyStore;
use App\Models\ShopifyOrder;

class ShopifyOrdersWebhookController extends Controller
{
    public function handle(Request $request, ?string $storeKey = null, ?string $action = null)
    {
        [$store, $reason] = $this->resolveShopifyStore($request, $storeKey);
        if (!$store) {
            Log::warning('Shopify webhook: store not resolved', ['reason' => $reason, 'storeKey' => $storeKey]);
            return response()->noContent(401);
        }

        $rawPayload = $request->getContent();
        $hmacHeader = $request->header('X-Shopify-Hmac-Sha256');

        if (!$this->validateShopifyHmac($rawPayload, $hmacHeader, (string) $store->webhook_secret)) {
            Log::warning('Shopify webhook: invalid HMAC', ['shop' => $store->shop_domain]);
            return response()->noContent(401);
        }

        $topic  = Str::lower((string) $request->header('X-Shopify-Topic')); // e.g. orders/create
        $data   = json_decode($rawPayload, true) ?: [];
        $sellerId = (int) ($store->seller_id ?? 0);

        // Allow explicit {action} in URL, otherwise map from X-Shopify-Topic
        $event = $action ?: $this->mapTopicToAction($topic);

        try {
            match ($event) {
                'created', 'updated' => $this->upsertOrder($store, $sellerId, $data),
                'deleted'            => $this->markDeleted($store, $data),   // orders/delete sends only id + admin_graphql_api_id
                'cancelled'          => $this->markCancelled($store, $data), // orders/cancelled
                default              => null,
            };
        } catch (\Throwable $e) {
            Log::error('Shopify webhook: processing failed', [
                'shop'  => $store->shop_domain,
                'topic' => $topic,
                'event' => $event,
                'error' => $e->getMessage(),
            ]);
            // Return 204 so Shopify doesn’t retry storm; logs have details
        }

        return response()->noContent();
    }

    protected function resolveShopifyStore(Request $request, ?string $storeKey): array
    {
        // Prefer an explicit key in the path: id / uuid / domain fragment
        if ($storeKey) {
            $store = ShopifyStore::query()
                ->where('id', $storeKey)
                ->orWhere('uuid', $storeKey)
                ->orWhere('shop_domain', Str::lower($storeKey))
                ->first();
            if ($store) return [$store, null];
        }

        // Fallback: X-Shopify-Shop-Domain (canonical)
        $domain = $request->header('X-Shopify-Shop-Domain');
        if ($domain) {
            $store = ShopifyStore::where('shop_domain', Str::lower($domain))->first();
            if ($store) return [$store, null];
            return [null, "shop not found: $domain"];
        }

        return [null, 'no storeKey or X-Shopify-Shop-Domain'];
    }

    protected function validateShopifyHmac(string $raw, ?string $hmacHeader, string $secret): bool
    {
        if (!$hmacHeader || !$secret) return false;
        $calc = base64_encode(hash_hmac('sha256', $raw, $secret, true));
        return hash_equals($hmacHeader, $calc);
    }

    protected function mapTopicToAction(string $topic): ?string
    {
        return match (true) {
            str_contains($topic, 'orders/create')    => 'created',
            str_contains($topic, 'orders/updated')   => 'updated',
            str_contains($topic, 'orders/delete')    => 'deleted',
            str_contains($topic, 'orders/cancelled') => 'cancelled',
            default                                   => null,
        };
    }

    protected function upsertOrder(ShopifyStore $store, int $sellerId, array $p): void
    {
        // External identifiers
        $externalId   = $p['id'] ?? null;
        $orderName    = (string)($p['name'] ?? ''); // e.g. #1001
        $currency     = $p['currency'] ?? $p['presentment_currency'] ?? null;

        // Status fields
        $financial    = $p['financial_status'] ?? null;
        $fulfillment  = $p['fulfillment_status'] ?? null;

        // Monetary
        $subtotal     = $this->toFloat($p['subtotal_price'] ?? null);
        $totalTax     = $this->toFloat($p['total_tax'] ?? null);
        $totalDisc    = $this->toFloat($p['total_discounts'] ?? null);
        $totalPrice   = $this->toFloat($p['total_price'] ?? null);

        // Dates
        $createdAt    = $p['created_at']  ?? null;
        $updatedAt    = $p['updated_at']  ?? null;
        $closedAt     = $p['closed_at']   ?? null;
        $cancelledAt  = $p['cancelled_at'] ?? null;

        // Raw nested payload (arrays)
        $billing      = $p['billing_address']  ?? [];
        $shipping     = $p['shipping_address'] ?? [];
        $customer     = $p['customer'] ?? [];
        $lineItems    = $p['line_items'] ?? [];
        $fulfillments = $p['fulfillments'] ?? [];
        $shippingLines= $p['shipping_lines'] ?? [];
        $discountCodes= $p['discount_codes'] ?? [];
        $refunds      = $p['refunds'] ?? [];
        $transactions = $p['transactions'] ?? []; // only present if sent with some topics
        $note         = $p['note'] ?? null;

        // Find by (store_id, external_id) or by order name as a fallback
        $order = ShopifyOrder::query()
            ->where('store_id', $store->id)
            ->where(function ($q) use ($externalId, $orderName) {
                if ($externalId) $q->orWhere('external_id', $externalId);
                if ($orderName)  $q->orWhere('name', $orderName);
            })
            ->first();

        if (!$order) {
            $order = new ShopifyOrder();
            $order->store_id    = $store->id;
            $order->seller_id   = $sellerId;
            $order->external_id = $externalId;
            $order->name        = $orderName;
        }

        $order->currency            = $currency;
        $order->financial_status    = $financial;
        $order->fulfillment_status  = $fulfillment;

        $order->subtotal_price      = $subtotal;
        $order->total_tax           = $totalTax;
        $order->total_discounts     = $totalDisc;
        $order->total_price         = $totalPrice;

        $order->shopify_created_at  = $this->dt($createdAt);
        $order->shopify_updated_at  = $this->dt($updatedAt);
        $order->closed_at           = $this->dt($closedAt);
        $order->cancelled_at        = $this->dt($cancelledAt);

        // assign arrays directly; your model likely casts to array/json
        $order->billing_address     = $billing;
        $order->shipping_address    = $shipping;
        $order->customer            = $customer;
        $order->line_items          = $lineItems;
        $order->fulfillments        = $fulfillments;
        $order->shipping_lines      = $shippingLines;
        $order->discount_codes      = $discountCodes;
        $order->refunds             = $refunds;
        $order->transactions        = $transactions;
        $order->note                = $note;

        // Optional: keep a lightweight mirror used in your “Manage Orders” list
        // $order->delivery_status  = $this->guessDelivery($fulfillment, $p);

        $order->save();
    }

    protected function markDeleted(ShopifyStore $store, array $p): void
    {
        // orders/delete payload contains only minimal identifiers
        $externalId = $p['id'] ?? null;
        if (!$externalId) return;

        $order = ShopifyOrder::where('store_id', $store->id)
            ->where('external_id', $externalId)
            ->first();

        if (!$order) return;

        // Your convention: mark a flag or soft delete
        // $order->deleted_at = now();
        $order->status = 'deleted';
        $order->save();
    }

    protected function markCancelled(ShopifyStore $store, array $p): void
    {
        $externalId = $p['id'] ?? null;
        $orderName  = (string)($p['name'] ?? '');
        $order = ShopifyOrder::query()
            ->where('store_id', $store->id)
            ->where(function ($q) use ($externalId, $orderName) {
                if ($externalId) $q->orWhere('external_id', $externalId);
                if ($orderName)  $q->orWhere('name', $orderName);
            })
            ->first();

        if (!$order) return;

        $order->cancelled_at       = $this->dt($p['cancelled_at'] ?? null);
        $order->financial_status   = $p['financial_status'] ?? $order->financial_status;
        $order->fulfillment_status = $p['fulfillment_status'] ?? $order->fulfillment_status;
        $order->status             = 'cancelled';
        $order->save();
    }

    protected function toFloat($value): ?float
    {
        if ($value === null || $value === '') return null;
        return (float) str_replace(',', '', (string) $value);
    }

    protected function dt(?string $value): ?string
    {
        if (!$value) return null;
        try { return now()->parse($value)->toDateTimeString(); } catch (\Throwable) { return null; }
    }
}
