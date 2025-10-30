<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopifyOrder extends Model {
    protected $fillable = [
        'userid', 'store_id','shopify_order_id','name','email','phone','financial_status','fulfillment_status',
        'fully_paid','fulfillable','total_received','total_refunded',
        'cancelled','cancel_reason','currency_code',
        'total_price','subtotal_price','total_tax','total_discounts',
        'tags','note','customer','billing_address','shipping_address','line_items','fulfillments','transactions','raw',
        'shopify_created_at','shopify_processed_at','shopify_updated_at',
        'delivery_status', 'tracking_code', 'driver_id', 'last_lat', 'last_lng', 'last_location_at', 'dest_lat', 'dest_lng'
    ];
    protected $casts = [
        'customer'=>'array','billing_address'=>'array','shipping_address'=>'array',
        'line_items'=>'array','fulfillments'=>'array','transactions'=>'array','raw'=>'array',
        'cancelled'=>'boolean',
        'shopify_created_at'=>'datetime','shopify_processed_at'=>'datetime','shopify_updated_at'=>'datetime',
        'fully_paid' => 'boolean',
        'fulfillable' => 'boolean',
        'shipping_lines'   => 'array',
        'discount_codes'   => 'array',
        'refunds'          => 'array',
    ];
    public function store(){ return $this->belongsTo(ShopifyStore::class,'store_id'); }

    // Expose nice fields automatically when array/json casting
    protected $appends = [
        'payment_status',     // paid | partially_paid | unpaid | refunded | ...
        'delivery_status',    // shipped | partially_shipped | not_shipped | ...
        'is_paid',
        'is_shipped',
        'tracking_numbers',
        'tracking_urls',
    ];

    // --- Payment status (prefer Shopify enum; fallback to transactions) ---
    public function getPaymentStatusAttribute(): string
    {
        $fin = $this->financial_status;
        $map = [
            'PAID'               => 'paid',
            'PARTIALLY_PAID'     => 'partially_paid',
            'PARTIALLY_REFUNDED' => 'paid',
            'REFUNDED'           => 'refunded',
            'AUTHORIZED'         => 'authorized',
            'PENDING'            => 'pending',
            'VOIDED'             => 'voided',
            'EXPIRED'            => 'expired',
        ];
        if ($fin && isset($map[$fin])) return $map[$fin];

        // Fallback: compute from transactions
        $txns = $this->transactions ?? [];
        $credit = ['SALE', 'CAPTURE'];
        $debit  = ['REFUND', 'CHARGEBACK', 'REVERSAL'];
        $net = 0.0;
        foreach ($txns as $t) {
            if (($t['status'] ?? '') !== 'SUCCESS') continue;
            $amt  = (float) ($t['amount'] ?? 0);
            $kind = $t['kind'] ?? '';
            if (in_array($kind, $credit, true)) $net += $amt;
            if (in_array($kind, $debit,  true)) $net -= $amt;
        }
        if ($net >= ((float)$this->total_price - 0.01)) return 'paid';
        if ($net > 0) return 'partially_paid';
        if ($net < 0) return 'refunded';
        return 'unpaid';
    }

    public function getIsPaidAttribute(): bool
    {
        return in_array($this->payment_status, ['paid', 'partially_paid'], true);
    }

    // --- Delivery / fulfillment status ---
    public function getDeliveryStatusAttribute(): string
    {
        $map = [
            'FULFILLED'            => 'shipped',
            'PARTIALLY_FULFILLED'  => 'partially_shipped',
            'UNFULFILLED'          => 'not_shipped',
            'RESTOCKED'            => 'returned',
            'PARTIALLY_RESTOCKED'  => 'partially_returned',
        ];
        $status = $map[$this->fulfillment_status] ?? null;

        // If unknown, infer from fulfillment rows
        if (!$status) {
            foreach (($this->fulfillments ?? []) as $f) {
                if (($f['status'] ?? '') === 'SUCCESS') return 'shipped';
                if (($f['status'] ?? '') === 'OPEN')    $status = $status ?? 'not_shipped';
            }
        }
        return $status ?? 'unknown';
    }

    public function getIsShippedAttribute(): bool
    {
        return in_array($this->delivery_status, ['shipped', 'partially_shipped'], true);
    }

    // --- Tracking helpers (computed from fulfillments JSON) ---
    public function getTrackingNumbersAttribute(): array
    {
        $nums = [];
        foreach (($this->fulfillments ?? []) as $f) {
            foreach (($f['trackingInfo'] ?? []) as $ti) {
                if (!empty($ti['number'])) $nums[] = $ti['number'];
            }
        }
        return array_values(array_unique($nums));
    }

    public function getTrackingUrlsAttribute(): array
    {
        $urls = [];
        foreach (($this->fulfillments ?? []) as $f) {
            foreach (($f['trackingInfo'] ?? []) as $ti) {
                if (!empty($ti['url'])) $urls[] = $ti['url'];
            }
        }
        return array_values(array_unique($urls));
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userid');
    }
}
