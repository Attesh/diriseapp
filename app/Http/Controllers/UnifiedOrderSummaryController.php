<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\Models\Order;
use App\Models\ShopifyOrder;
use App\Models\WoocommerceOrder;

class UnifiedOrderSummaryController extends Controller
{
    public function summary(Request $request, string $source, int $orderId)
    {
        $sourceKey = Str::lower($source);

        $record = match ($sourceKey) {
            'shopify'     => ShopifyOrder::findOrFail($orderId),
            'woocommerce' => WoocommerceOrder::findOrFail($orderId),
            default       => Order::with(['seller','user','driver'])->findOrFail($orderId),
        };

        $payload = match ($sourceKey) {
            'shopify'     => $this->mapShopify($record),
            'woocommerce' => $this->mapWoo($record),
            default       => $this->mapDirise($record),
        };

        if ($request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($payload);
        }

        // Your partial path per your error log
        return view('backend.sales.order-summary', ['o' => $payload]);
    }

    /* ===================== DIRISE ===================== */

    protected function mapDirise(Order $o): array
    {
        $user   = $o->getRelation('user');
        $seller = $o->getRelation('seller');
        $driver = $o->getRelation('driver');

        $customerName  = $this->s($user?->name  ?? $o->customer_name ?? null);
        $customerEmail = $this->s($user?->email ?? $o->customer_email ?? null);
        $customerPhone = $this->s($user?->phone ?? $o->customer_phone ?? null);

        $billingLine1 = $o->customer_address ?? $user?->address ?? null;
        $billingCity  = $o->customer_city    ?? $user?->city    ?? null;
        $billingZip   = $o->customer_zip     ?? $user?->zip     ?? null;
        $billingCountry = $o->customer_country ?? $user?->country ?? null;

        $shippingLine1 = $o->shipping_address ?? $o->customer_address ?? $user?->address ?? null;
        $shippingCity  = $o->shipping_city    ?? $o->customer_city    ?? $user?->city    ?? null;
        $shippingZip   = $o->shipping_zip     ?? $user?->zip          ?? null;
        $shippingCountry = $o->shipping_country ?? $o->customer_country ?? $user?->country ?? null;

        return [
            'meta' => [
                'source'             => 'Dirise',
                'id'                 => $o->id,
                'date'               => $this->dt($o->created_at),
                'updated'            => $this->dt($o->updated_at),
                'financial_status'   => $this->s($o->payment_status ?? null),
                'fulfillment_status' => $this->s($o->status ?? null),
                'platform_status'    => $this->s($o->status ?? null),
            ],

            'identifiers' => [
                'code'          => $this->s($o->code ?? null),   // not shown in view
                'tracking_code' => $this->s($o->tracking_code ?? null),
            ],

            'customer' => [
                'name'  => $customerName,
                'email' => $customerEmail,
                'phone' => $customerPhone,
            ],

            'billing' => [
                'name'    => $customerName,
                'email'   => $customerEmail,
                'phone'   => $customerPhone,
                'line1'   => $this->s($billingLine1),
                'line2'   => null,
                'city'    => $this->s($billingCity),
                'zip'     => $this->s($billingZip),
                'country' => $this->s($billingCountry),
                'full'    => $this->joinAddress([$billingLine1, $billingCity, $billingZip, $billingCountry]),
            ],

            'shipping' => [
                'name'    => $customerName,
                'email'   => $customerEmail,
                'phone'   => $customerPhone,
                'line1'   => $this->s($shippingLine1),
                'line2'   => null,
                'city'    => $this->s($shippingCity),
                'zip'     => $this->s($shippingZip),
                'country' => $this->s($shippingCountry),
                'full'    => $this->joinAddress([$shippingLine1, $shippingCity, $shippingZip, $shippingCountry]),
            ],

            'payment' => [
                'status'  => $this->s($o->payment_status ?? null),
                'method'  => $this->s($o->payment_method ?? null),
                'paid_at' => $this->dt($o->paid_at ?? null),
            ],

            'totals' => [
                'subtotal' => $this->f($o->subtotal ?? null),
                'shipping' => $this->f($o->shipping_total ?? null),
                'tax'      => $this->f($o->total_tax ?? null),
                'discount' => $this->f($o->discount_total ?? null),
                'total'    => $this->f($o->amount ?? $o->total ?? null),
                'currency' => $this->s($o->currency ?? null),
            ],

            'shipping_meta' => [
                'method'          => $this->s($o->shipping_method ?? null),
                'price'           => $this->f($o->shipping_total ?? null),
                'tracking'        => [
                    'code'     => $this->s($o->tracking_code ?? null),
                    'provider' => $this->s($o->tracking_provider ?? null),
                    'url'      => $this->s($o->tracking_url ?? null),
                ],
                'delivery_status' => $this->s($o->delivery_status ?? null),
            ],

            'location' => [
                'last_lat'         => $this->s($o->last_lat ?? null),
                'last_lng'         => $this->s($o->last_lng ?? null),
                'last_location_at' => $this->s($o->last_location_at ?? null),
                'dest_lat'         => $this->s($o->dest_lat ?? null),
                'dest_lng'         => $this->s($o->dest_lng ?? null),
            ],

            'seller' => [
                'id'    => $seller->id ?? null,
                'name'  => $seller->name ?? null,
                'email' => $seller->email ?? null,
            ],

            'driver' => [
                'id'   => $driver->id ?? $o->driver_id ?? null,
                'name' => $driver->name ?? null,
            ],

            'items'   => $this->itemsFromDirise($o),
            'notes'   => null,
            'timeline'=> null,
        ];
    }

    protected function itemsFromDirise(Order $o): ?array
    {
        $raw = $o->items ?? null;
        if (!$raw) return null;
        $list = $this->toArray($raw);

        return collect($list)->map(function ($it) {
            $qty   = (int)($it['qty'] ?? $it['quantity'] ?? 1);
            $price = isset($it['price']) ? (float)$it['price'] : null;
            $total = isset($it['total']) ? (float)$it['total'] : ($price !== null ? $price * $qty : null);

            $img = $it['image'] ?? $it['image_url'] ?? null;
            if (is_array($img)) $img = $img['src'] ?? $img['url'] ?? (is_string(reset($img)) ? reset($img) : null);

            return [
                'title'   => $it['title'] ?? $it['name'] ?? null,
                'sku'     => $it['sku'] ?? null,
                'variant' => $it['variant'] ?? null,
                'qty'     => $qty,
                'price'   => $price,
                'total'   => $total,
                'image'   => $img,
            ];
        })->all();
    }

    /* ===================== SHOPIFY ===================== */

    protected function mapShopify(ShopifyOrder $o): array
    {
        $billing  = $this->toArray($o->billing_address);
        $shipping = $this->toArray($o->shipping_address);
        $customer = $this->toArray($o->customer);

        $customerName  = $customer['displayName'] ?? $customer['name'] ?? $billing['name'] ?? $shipping['name'] ?? null;
        $customerEmail = $customer['email'] ?? $o->email ?? $billing['email'] ?? $shipping['email'] ?? null;
        $customerPhone = $customer['phone'] ?? $o->phone ?? $billing['phone'] ?? $shipping['phone'] ?? null;

        $items = collect($this->toArray($o->line_items))->map(function ($it) {
            $qty   = (int)($it['quantity'] ?? 1);
            $price = isset($it['price']) ? (float)$it['price'] : null;
            $total = $price !== null ? $price * $qty : (isset($it['total']) ? (float)$it['total'] : null);

            $img = $it['image'] ?? $it['image_url'] ?? null;
            if (is_array($img)) $img = $img['src'] ?? $img['url'] ?? (is_string(reset($img)) ? reset($img) : null);

            return [
                'title'   => $it['title'] ?? $it['name'] ?? null,
                'sku'     => $it['sku'] ?? null,
                'variant' => $it['variant_title'] ?? null,
                'qty'     => $qty,
                'price'   => $price,
                'total'   => $total,
                'image'   => $img,
            ];
        })->all();

        $trackingNumbers = $this->toArray($o->tracking_numbers);
        $trackingUrls    = $this->toArray($o->tracking_urls);
        $trackingCode    = $o->tracking_code ?: ($trackingNumbers[0] ?? null);
        $trackingUrl     = $trackingUrls[0] ?? null;
        $trackingCompany = $this->shopifyCarrier($this->toArray($o->fulfillments));

        return [
            'meta' => [
                'source'             => 'Shopify',
                'id'                 => $o->id,
                'date'               => $this->dt($o->shopify_created_at ?? $o->created_at),
                'updated'            => $this->dt($o->shopify_updated_at ?? $o->updated_at),
                'financial_status'   => $this->s($o->payment_status),
                'fulfillment_status' => $o->fulfillment_status ? Str::lower($o->fulfillment_status) : null,
                'platform_status'    => $o->fulfillment_status ? Str::lower($o->fulfillment_status) : null,
            ],

            'identifiers' => [
                'code'          => $this->s($o->name),
                'tracking_code' => $this->s($trackingCode),
            ],

            'customer' => [
                'name'  => $this->s($customerName),
                'email' => $this->s($customerEmail),
                'phone' => $this->s($customerPhone),
            ],

            'billing'  => $this->addrShopify($billing),
            'shipping' => $this->addrShopify($shipping),

            'payment' => [
                'status'  => $this->s($o->payment_status),
                'method'  => $this->s($o->transactions[0]['gateway'] ?? $o->transactions[0]['paymentGatewayName'] ?? null),
                'paid_at' => $this->dt($o->transactions[0]['processedAt'] ?? null),
            ],

            'totals' => [
                'subtotal' => $this->f($o->subtotal_price),
                'shipping' => null,
                'tax'      => $this->f($o->total_tax),
                'discount' => $this->f($o->total_discounts),
                'total'    => $this->f($o->total_price),
                'currency' => $this->s($o->currency_code),
            ],

            'shipping_meta' => [
                'method'          => $this->s($trackingCompany),
                'price'           => null,
                'tracking'        => ['code' => $this->s($trackingCode), 'provider' => $this->s($trackingCompany), 'url' => $this->s($trackingUrl)],
                'delivery_status' => $this->s($o->delivery_status),
            ],

            'location' => [
                'last_lat'         => $this->s($o->last_lat ?? null),
                'last_lng'         => $this->s($o->last_lng ?? null),
                'last_location_at' => $this->s($o->last_location_at ?? null),
                'dest_lat'         => $this->s($o->dest_lat ?? null),
                'dest_lng'         => $this->s($o->dest_lng ?? null),
            ],

            'seller' => null,
            'driver' => ['id' => $o->driver_id, 'name' => null],
            'items'  => $items,
            'notes'  => $o->note ? [['type' => 'customer', 'text' => $this->s($o->note)]] : null,
            'timeline' => null,
        ];
    }

    protected function addrShopify(array $a): array
    {
        $name = $a['name'] ?? trim(($a['first_name'] ?? '').' '.($a['last_name'] ?? '')) ?: null;
        $line1 = $a['address1'] ?? $a['address'] ?? null;
        $line2 = $a['address2'] ?? null;

        return [
            'name'    => $this->s($name),
            'email'   => $this->s($a['email'] ?? null),
            'phone'   => $this->s($a['phone'] ?? null),
            'line1'   => $this->s($line1),
            'line2'   => $this->s($a['address2'] ?? null),
            'city'    => $this->s($a['city'] ?? null),
            'zip'     => $this->s($a['zip'] ?? null),
            'country' => $this->s($a['country'] ?? null),
            'full'    => $this->joinAddress([$line1, $line2, $a['city'] ?? null, $a['zip'] ?? null, $a['country'] ?? null]),
        ];
    }

    protected function shopifyCarrier(array $fulfillments): ?string
    {
        foreach ($fulfillments as $f) {
            $ti = $f['trackingInfo'][0] ?? null;
            if (!empty($ti['company'])) return (string) $ti['company'];
        }
        return null;
    }

    /* ===================== WOOCOMMERCE ===================== */

    protected function mapWoo(WoocommerceOrder $o): array
    {
        $billing  = $this->toArray($o->billing);
        $shipping = $this->toArray($o->shipping);

        $customerName  = trim(($billing['first_name'] ?? '').' '.($billing['last_name'] ?? '')) ?: null;
        $customerEmail = $billing['email'] ?? null;
        $customerPhone = $billing['phone'] ?? null;

        $items = collect($this->toArray($o->line_items))->map(function ($it) {
            $qty   = (int)($it['quantity'] ?? 1);
            $total = isset($it['total']) ? (float)$it['total'] : null;
            $price = $total !== null && $qty > 0 ? $total / $qty : (isset($it['price']) ? (float)$it['price'] : null);

            $img = $it['image'] ?? $it['image_url'] ?? null;
            if (is_array($img)) $img = $img['src'] ?? $img['url'] ?? (is_string(reset($img)) ? reset($img) : null);

            return [
                'title'   => $it['name'] ?? null,
                'sku'     => $it['sku'] ?? null,
                'variant' => $it['variation'] ?? $it['variation_id'] ?? null,
                'qty'     => $qty,
                'price'   => $price,
                'total'   => $total,
                'image'   => $img,
            ];
        })->all();

        [$trkCode, $trkProvider, $trkUrl] = $this->wooTracking(
            $this->toArray($o->meta_data),
            $this->toArray($o->shipping_lines)
        );

        return [
            'meta' => [
                'source'             => 'WooCommerce',
                'id'                 => $o->id,
                'date'               => $this->dt($o->date_created),
                'updated'            => $this->dt($o->date_modified),
                'financial_status'   => $o->date_paid ? 'paid' : null,
                'fulfillment_status' => $o->status ? Str::lower($o->status) : null,
                'platform_status'    => $o->status ? Str::lower($o->status) : null,
            ],

            'identifiers' => [
                'code'          => $this->s($o->order_number),
                'tracking_code' => $this->s($trkCode),
            ],

            'customer' => [
                'name'  => $this->s($customerName),
                'email' => $this->s($customerEmail),
                'phone' => $this->s($customerPhone),
            ],

            'billing'  => $this->addrWoo($billing),
            'shipping' => $this->addrWoo($shipping),

            'payment' => [
                'status'  => $o->date_paid ? 'paid' : null,
                'method'  => $this->s($o->payment_method_title ?? $o->payment_method ?? null),
                'paid_at' => $this->dt($o->date_paid),
            ],

            'totals' => [
                'subtotal' => null,
                'shipping' => $this->f($o->shipping_total),
                'tax'      => $this->f($o->total_tax),
                'discount' => $this->f($o->discount_total),
                'total'    => $this->f($o->total),
                'currency' => $this->s($o->currency),
            ],

            'shipping_meta' => [
                'method'          => $this->s($o->shipping_lines[0]['method_title'] ?? null),
                'price'           => isset($o->shipping_lines[0]['total']) ? (float)$o->shipping_lines[0]['total'] : null,
                'tracking'        => ['code' => $this->s($trkCode), 'provider' => $this->s($trkProvider), 'url' => $this->s($trkUrl)],
                'delivery_status' => $o->status ? Str::lower($o->status) : null,
            ],

            'location' => [
                'last_lat'         => $this->s($o->last_lat ?? null),
                'last_lng'         => $this->s($o->last_lng ?? null),
                'last_location_at' => $this->s($o->last_location_at ?? null),
                'dest_lat'         => $this->s($o->dest_lat ?? null),
                'dest_lng'         => $this->s($o->dest_lng ?? null),
            ],

            'seller' => null,
            'driver' => ['id' => $o->driver_id ?? null, 'name' => null],
            'items'  => $items,
            'notes'  => null,
            'timeline' => $o->date_completed ? [['key' => 'completed_at', 'time' => $this->dt($o->date_completed)]] : null,
        ];
    }

    protected function addrWoo(array $a): array
    {
        $name = trim(($a['first_name'] ?? '').' '.($a['last_name'] ?? '')) ?: null;
        $line1 = $a['address_1'] ?? null;
        $line2 = $a['address_2'] ?? null;

        return [
            'name'    => $this->s($name),
            'email'   => $this->s($a['email'] ?? null),
            'phone'   => $this->s($a['phone'] ?? null),
            'line1'   => $this->s($line1),
            'line2'   => $this->s($line2),
            'city'    => $this->s($a['city'] ?? null),
            'zip'     => $this->s($a['postcode'] ?? null),
            'country' => $this->s($a['country'] ?? null),
            'full'    => $this->joinAddress([$line1, $line2, $a['city'] ?? null, $a['postcode'] ?? null, $a['country'] ?? null]),
        ];
    }

    protected function wooTracking(array $meta, array $shippingLines): array
    {
        $code = $provider = $url = null;

        foreach ($meta as $m) {
            $key = Str::lower((string)($m['key'] ?? ''));
            $val = $m['value'] ?? null;
            if (!$val) continue;

            if (!$code) {
                if (is_string($val) && preg_match('/[A-Z0-9]{6,}/i', $val)) $code = $val;
                if (is_array($val) && !empty($val['tracking_number'])) $code = $val['tracking_number'];
            }
            if (!$url && is_string($val) && Str::startsWith($val, ['http://','https://'])) $url = $val;
            if (!$provider && is_string($val) && (str_contains($key, 'provider') || str_contains($key, 'company'))) $provider = $val;
        }

        if (!$provider && isset($shippingLines[0]['method_title'])) {
            $provider = $shippingLines[0]['method_title'];
        }

        return [$code, $provider, $url];
    }

    /* ===================== helpers ===================== */

    protected function toArray($value): array
    {
        if (is_array($value)) return $value;
        if (is_string($value)) {
            $trim = trim($value);
            if ((Str::startsWith($trim, '{') && Str::endsWith($trim, '}')) ||
                (Str::startsWith($trim, '[') && Str::endsWith($trim, ']'))) {
                $decoded = json_decode($trim, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) return $decoded;
            }
        }
        return (array) $value;
    }

    protected function joinAddress(array $parts): string
    {
        return collect($parts)
            ->map(fn($x) => is_scalar($x) ? trim((string)$x) : null)
            ->filter()
            ->implode(', ');
    }

    protected function dt($v): ?string
    {
        if (!$v) return null;
        try { return Carbon::parse($v)->format('d-m-Y H:i'); } catch (\Throwable) { return null; }
    }

    protected function f($v): ?float
    {
        if ($v === null || $v === '') return null;
        return (float) str_replace(',', '', (string) $v);
    }

    protected function s($v): ?string
    {
        if ($v === null) return null;
        if (is_scalar($v)) return trim((string)$v) !== '' ? (string)$v : null;
        if (is_array($v))  return $this->joinAddress($v);
        if (is_object($v)) return json_encode($v, JSON_UNESCAPED_UNICODE);
        return (string) $v;
    }
}
