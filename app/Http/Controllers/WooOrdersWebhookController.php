<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Models\WoocommerceStore;
use App\Models\WoocommerceOrder;

class WooOrdersWebhookController extends Controller
{
    public function handle(Request $request, ?string $storeKey = null, ?string $action = null)
    {
        [$store, $reason] = $this->resolveWooStore($request, $storeKey);
        if (!$store) {
            Log::warning('Woo webhook: store not resolved', ['reason' => $reason, 'storeKey' => $storeKey]);
            return response()->noContent(401);
        }

        $rawPayload     = $request->getContent();
        $signature      = $request->header('X-WC-Webhook-Signature');
        $signatureValid = $this->validateWooSignature($rawPayload, $signature, (string)$store->webhook_secret);

        if (!$signatureValid) {
            Log::warning('Woo webhook: invalid signature', ['store_id' => $store->id, 'site' => $store->site_url]);
            return response()->noContent(401);
        }

        $event  = $action ?: Str::lower((string)$request->header('X-WC-Webhook-Event')); // created|updated|deleted|restored
        $data   = json_decode($rawPayload, true) ?: [];
        $sellerId = (int)($store->seller_id ?? 0);

        try {
            match ($event) {
                'created', 'updated' => $this->upsertOrder($store, $sellerId, $data),
                'deleted'            => $this->markDeleted($store, $data),
                'restored'           => $this->markRestored($store, $data),
                default              => null,
            };
        } catch (\Throwable $e) {
            Log::error('Woo webhook: processing failed', [
                'store_id' => $store->id,
                'event'    => $event,
                'error'    => $e->getMessage(),
            ]);
            // still 204 so Woo doesn't spam retries; you have logs to inspect
        }

        return response()->noContent();
    }

    protected function resolveWooStore(Request $request, ?string $storeKey): array
    {
        if ($storeKey) {
            $store = WoocommerceStore::query()
                ->where('id', $storeKey)
                ->orWhere('uuid', $storeKey)
                ->orWhereRaw('LOWER(site_url) LIKE ?', ['%'.Str::lower($storeKey).'%'])
                ->first();
            if ($store) return [$store, null];
        }

        $webhookId = $request->header('X-WC-Webhook-ID');
        if ($webhookId) {
            $store = WoocommerceStore::query()
                ->where('webhook_id_orders', $webhookId)
                ->orWhere('webhook_id_products', $webhookId)
                ->first();
            if ($store) return [$store, null];
        }

        $source = $request->header('X-WC-Webhook-Source'); // e.g. https://shop.example.com
        $host   = $source ? Str::lower((string)parse_url($source, PHP_URL_HOST)) : null;
        if ($host) {
            $store = WoocommerceStore::query()
                ->whereRaw('LOWER(site_url) LIKE ?', ['%'.$host.'%'])
                ->first();
            if ($store) return [$store, null];
        }

        return [null, 'no match by key | webhook id | source host'];
    }

    protected function validateWooSignature(string $raw, ?string $sigHeader, string $secret): bool
    {
        if (!$sigHeader || !$secret) return false;
        $calc = base64_encode(hash_hmac('sha256', $raw, $secret, true));
        return hash_equals($sigHeader, $calc);
    }

    protected function upsertOrder(WoocommerceStore $store, int $sellerId, array $p): void
    {
        $externalId     = $p['id'] ?? null;
        $orderNumber    = (string)($p['number'] ?? $p['id'] ?? '');
        $status         = $p['status'] ?? null;
        $currency       = $p['currency'] ?? null;

        $total          = $this->toFloat($p['total'] ?? $p['total_price'] ?? null);
        $shippingTotal  = $this->toFloat($p['shipping_total'] ?? ($p['shipping_lines'][0]['total'] ?? null));
        $totalTax       = $this->toFloat($p['total_tax'] ?? null);
        $discountTotal  = $this->toFloat($p['discount_total'] ?? null);

        $dateCreated    = $p['date_created'] ?? $p['date_created_gmt'] ?? null;
        $dateModified   = $p['date_modified'] ?? $p['date_modified_gmt'] ?? null;
        $datePaid       = $p['date_paid'] ?? null;
        $dateCompleted  = $p['date_completed'] ?? null;

        $billing        = $p['billing'] ?? [];
        $shipping       = $p['shipping'] ?? [];
        $lineItems      = $p['line_items'] ?? [];
        $taxLines       = $p['tax_lines'] ?? [];
        $shippingLines  = $p['shipping_lines'] ?? [];
        $metaData       = $p['meta_data'] ?? [];

        $order = WoocommerceOrder::query()
            ->where('store_id', $store->id)
            ->where(function ($q) use ($externalId, $orderNumber) {
                if ($externalId)     $q->orWhere('external_id', $externalId);
                if ($orderNumber)    $q->orWhere('order_number', $orderNumber);
            })
            ->first();

        if (!$order) {
            $order = new WoocommerceOrder();
            $order->store_id     = $store->id;
            $order->seller_id    = $sellerId;       // link to seller for permissions/filters
            $order->external_id  = $externalId;     // add this column if missing (unique with store_id)
            $order->order_number = $orderNumber;
        }

        $order->status         = $status;
        $order->currency       = $currency;
        $order->date_created   = $this->dt($dateCreated);
        $order->date_modified  = $this->dt($dateModified);
        $order->date_paid      = $this->dt($datePaid);
        $order->date_completed = $this->dt($dateCompleted);

        $order->discount_total = $discountTotal;
        $order->shipping_total = $shippingTotal;
        $order->total_tax      = $totalTax;
        $order->total          = $total;

        // your model casts these arrays, so assign raw arrays
        $order->billing        = $billing;
        $order->shipping       = $shipping;
        $order->line_items     = $lineItems;
        $order->tax_lines      = $taxLines;
        $order->shipping_lines = $shippingLines;
        $order->meta_data      = $metaData;

        $order->save();
    }

    protected function markDeleted(WoocommerceStore $store, array $p): void
    {
        $order = $this->findByExternal($store->id, $p);
        if (!$order) return;

        $order->status = 'cancelled';
        $order->save();
    }

    protected function markRestored(WoocommerceStore $store, array $p): void
    {
        $order = $this->findByExternal($store->id, $p);
        if (!$order) return;

        $order->status = $p['status'] ?? 'processing';
        // if soft deleted:
        // $order->deleted_at = null;
        $order->save();
    }

    protected function findByExternal(int $storeId, array $p): ?WoocommerceOrder
    {
        $externalId  = $p['id'] ?? null;
        $orderNumber = (string)($p['number'] ?? $p['id'] ?? '');

        return WoocommerceOrder::query()
            ->where('store_id', $storeId)
            ->where(function ($q) use ($externalId, $orderNumber) {
                if ($externalId)     $q->orWhere('external_id', $externalId);
                if ($orderNumber)    $q->orWhere('order_number', $orderNumber);
            })
            ->first();
    }

    protected function toFloat($value): ?float
    {
        if ($value === null || $value === '') return null;
        return (float)str_replace(',', '', (string)$value);
    }

    protected function dt(?string $value): ?string
    {
        if (!$value) return null;
        try { return now()->parse($value)->toDateTimeString(); } catch (\Throwable) { return null; }
    }
}
