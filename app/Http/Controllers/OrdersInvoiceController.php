<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use niklasravnsborg\LaravelPdf\Facades\Pdf as PDF;
use App\Models\Order;
use App\Models\ShopifyOrder;
use App\Models\WoocommerceOrder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OrdersInvoiceController extends Controller
{
    public function bulk(Request $req)
    {
        $data = $req->validate([
            'id' => 'required|array', // values like "dirise:7", "shopify:123", "woocommerce:55"
        ]);

        $packed = (array) $data['id'];
        $bySrc = ['dirise' => [], 'shopify' => [], 'woocommerce' => []];
        foreach ($packed as $v) {
            [$src, $id] = $this->splitPacked($v);
            if (isset($bySrc[$src])) $bySrc[$src][] = $id;
        }

        $orders = collect();

        // 1) Dirise: pass through real model, but ensure required props exist
        if ($bySrc['dirise']) {
            $native = Order::with(['orderDetails.product.stocks', 'pickup_point', 'carrier'])
                ->whereIn('id', $bySrc['dirise'])
                ->orderByDesc('id')
                ->get();

            foreach ($native as $o) {
                // ensure UNIX date exists (your Blade uses $order->date)
                $this->ensureDiriseDate($o);
                // some themes store shipping json in shipping_address; ensure string JSON
                if (is_array($o->shipping_address)) $o->shipping_address = json_encode($o->shipping_address);
                $orders->push($o);
            }
        }

        // 2) Shopify → normalize into AIZ-like "Order"
        if ($bySrc['shopify']) {
            $rows = ShopifyOrder::whereIn('id', $bySrc['shopify'])->orderByDesc('id')->get();
            foreach ($rows as $o) {
                $orders->push($this->toAizOrderFromShopify($o));
            }
        }

        // 3) WooCommerce → normalize
        if ($bySrc['woocommerce']) {
            $rows = WoocommerceOrder::whereIn('id', $bySrc['woocommerce'])->orderByDesc('id')->get();
            foreach ($rows as $o) {
                $orders->push($this->toAizOrderFromWoo($o));
            }
        }

        // sort for stable output
        $orders = $orders->values();

        // PDF options to match your CSS (no outer margins; you already pad sections)
        $options = [
            'format'        => 'A4',
            'default_font'  => 'dejavusans',
            'margin_top'    => 0,
            'margin_right'  => 0,
            'margin_bottom' => 0,
            'margin_left'   => 0,
        ];

        // UI helpers used by your Blade
        $font_family    = 'freeserif';
        $direction      = 'ltr';
        $text_align     = 'left';
        $not_text_align = 'right';

        $pdf = PDF::loadView(
            'backend.invoices.bulk-invoices',  // see Blade below
            compact('orders', 'font_family', 'direction', 'text_align', 'not_text_align'),
            [],
            $options
        );

        return $pdf->download('invoices_' . now()->format('Ymd_His') . '.pdf');
    }

    /* ---------- Helpers ---------- */

    private function splitPacked(string $v): array
    {
        if (str_contains($v, ':')) {
            [$a, $b] = explode(':', $v, 2);
            return [strtolower(trim($a)), (int) $b];
        }
        return ['dirise', (int) $v];
    }

    private function ensureDiriseDate($order): void
    {
        // many AIZ builds have integer "date" or only created_at
        if (!isset($order->date) || empty($order->date)) {
            $ts = $order->created_at ? Carbon::parse($order->created_at)->timestamp : time();
            $order->setAttribute('date', $ts);
        }
    }

    private function jsonish($v): array
    {
        if (is_array($v)) return $v;
        if (is_string($v) && $v !== '') {
            try {
                $d = json_decode($v, true, 512, JSON_THROW_ON_ERROR);
                return is_array($d) ? $d : [];
            } catch (\Throwable $e) {
            }
        }
        return [];
    }

    private function firstNonEmpty(array $values, $default = null)
    {
        foreach ($values as $v) {
            if ($v === null) continue;
            if (is_string($v)) {
                $v = trim($v);
                if ($v !== '') return $v;
            } elseif ($v !== '' && $v !== [] && $v !== false) {
                return $v;
            }
        }
        return $default;
    }

    private function aizShippingJson(array $src): string
    {
        // AIZ format: name,address,city,state,postal_code,country,email,phone
        $name = trim(($src['name'] ?? $this->joinName($src) ?? ''));
        $addr1 = $src['address1'] ?? $src['address_1'] ?? $src['address'] ?? '';
        $addr2 = $src['address2'] ?? $src['address_2'] ?? '';
        $city  = $src['city'] ?? '';
        $state = $src['state'] ?? $src['province'] ?? '';
        $zip   = $src['zip'] ?? $src['postcode'] ?? $src['postal_code'] ?? '';
        $country = $src['country'] ?? $src['countryCode'] ?? '';
        $email = $src['email'] ?? '';
        $phone = $src['phone'] ?? '';

        $o = [
            'name'        => $name,
            'address'     => trim($addr1 . ($addr2 ? ', ' . $addr2 : '')),
            'city'        => $city,
            'state'       => $state,
            'postal_code' => $zip,
            'country'     => $country,
            'email'       => $email,
            'phone'       => $phone,
        ];
        return json_encode($o, JSON_UNESCAPED_UNICODE);
    }

    private function joinName(array $a): ?string
    {
        $fn = trim(($a['first_name'] ?? $a['firstName'] ?? ''));
        $ln = trim(($a['last_name']  ?? $a['lastName']  ?? ''));
        $nm = trim(($a['name'] ?? ''));
        return trim($fn . ' ' . $ln) ?: ($nm ?: null);
    }

    private function collect($arr): Collection
    {
        return $arr instanceof Collection ? $arr : collect($arr);
    }

    private function toAizOrderFromShopify(ShopifyOrder $o)
    {
        $customer = $this->jsonish($o->customer ?? []);
        $bill     = $this->jsonish($o->billing_address ?? []);
        $ship     = $this->jsonish($o->shipping_address ?? []);
        $addr     = $bill ?: $ship ?: $customer;

        // line items
        $rawItems = $o->line_items;
        if (!is_array($rawItems)) $rawItems = $this->jsonish($rawItems);
        $items = [];
        foreach ((array)$rawItems as $li) {
            $qty   = (int) ($li['quantity'] ?? $li['currentQuantity'] ?? 1);
            $unit  = (float) ($li['price']
                ?? ($li['originalUnitPriceSet']['shopMoney']['amount'] ?? null)
                ?? ($li['originalUnitPriceSet']['presentmentMoney']['amount'] ?? null)
                ?? ($li['variant']['price'] ?? 0)
            );
            $line  = (float) ($li['total'] ?? $li['subtotal'] ?? ($unit * $qty));
            // tax lines
            $taxLines = $li['tax_lines'] ?? $li['taxLines'] ?? [];
            if (!is_array($taxLines)) $taxLines = $this->jsonish($taxLines);
            $tax = 0.0;
            foreach ($taxLines as $t) {
                $tax += (float) ($t['price'] ?? $t['ratePercentage'] ?? $t['amount'] ?? 0);
            }
            $sku = $li['sku'] ?? ($li['variant']['sku'] ?? null);
            $variation = $this->firstNonEmpty([
                $li['variant_title'] ?? null,
                $li['variantTitle'] ?? null,
                $li['variant']['title'] ?? null
            ]);

            $items[] = (object) [
                'product'       => (object) [
                    'name'   => $li['title'] ?? $li['name'] ?? 'Item',
                    // emulate ->stocks->first() returning a JSON string with sku
                    'stocks' => $this->collect([json_encode(['sku' => $sku ?: ''])]),
                ],
                'variation'     => $variation,
                'quantity'      => $qty,
                'price'         => $line, // line total ex-tax
                'tax'           => $tax,  // tax for this line
                'shipping_cost' => 0,     // we'll spread below
            ];
        }

        // order-level monies
        $sub   = (float) ($o->subtotal_price ?? $this->collect($items)->sum('price'));
        $disc  = (float) ($o->total_discounts ?? 0);
        $tax   = (float) ($o->total_tax ?? $this->collect($items)->sum('tax'));
        // shipping lines
        $shipLines = $o->shipping_lines;
        if (!is_array($shipLines)) $shipLines = $this->jsonish($shipLines);
        $shipTotal = 0.0;
        foreach ((array)$shipLines as $sl) {
            $shipTotal += (float) ($sl['price'] ?? $sl['discountedPriceSet']['shopMoney']['amount'] ?? 0);
        }
        // spread shipping across items proportionally
        $totalPrice = max(1e-9, $this->collect($items)->sum('price'));
        foreach ($items as $it) {
            $ratio = $it->price / $totalPrice;
            $it->shipping_cost = round($shipTotal * $ratio, 2);
        }

        $grand = (float) ($o->total_price ?? ($sub - $disc + $tax + $shipTotal));

        // payment type
        $transactions = $o->transactions;
        if (!is_array($transactions)) $transactions = $this->jsonish($transactions);
        $payment_type = $this->firstNonEmpty([
            $transactions[0]['gateway'] ?? null,
            $transactions[0]['paymentMethod'] ?? null,
            $o->financial_status ?? null,
            'Shopify'
        ]);

        // shipping type/carrier
        $shipping_type = $shipLines ? 'carrier' : 'home_delivery';
        $carrier = null;
        if ($shipLines && isset($shipLines[0])) {
            $carrier = (object)[
                'name'         => $shipLines[0]['title'] ?? ($shipLines[0]['carrier'] ?? 'Carrier'),
                'transit_time' => $shipLines[0]['deliveryCategory'] ?? null,
            ];
        }

        // synthesize AIZ "Order" object interface
        return (object) [
            'code'             => (string) ($o->name ?? $o->shopify_order_id ?? $o->id),
            'date'             => Carbon::parse($o->shopify_created_at ?? $o->created_at ?? now())->timestamp,
            'payment_type'     => (string) $payment_type,
            'shipping_type'    => $shipping_type,
            'pickup_point'     => null,
            'carrier'          => $carrier,
            'shipping_address' => $this->aizShippingJson($addr),
            'orderDetails'     => $this->collect($items),
            'coupon_discount'  => $disc,
            'grand_total'      => $grand,
        ];
    }

    private function toAizOrderFromWoo(WoocommerceOrder $o)
    {
        $billing = is_array($o->billing) ? $o->billing : $this->jsonish($o->billing ?? []);
        $shipping = is_array($o->shipping) ? $o->shipping : $this->jsonish($o->shipping ?? []);
        $addr    = $billing ?: $shipping;

        $lis = is_array($o->line_items) ? $o->line_items : $this->jsonish($o->line_items ?? []);
        $items = [];
        $priceSum = 0.0;
        foreach ($lis as $li) {
            $qty   = (int) ($li['quantity'] ?? 1);
            // Woo "total" is line total (ex-tax)
            $line  = (float) ($li['total'] ?? (($li['price'] ?? 0) * $qty));
            $tax   = (float) ($li['total_tax'] ?? 0);
            $sku   = $li['sku'] ?? null;
            $variation = null;
            if (!empty($li['meta_data']) && is_array($li['meta_data'])) {
                $opts = [];
                foreach ($li['meta_data'] as $m) {
                    $k = $m['key'] ?? null;
                    $v = $m['value'] ?? null;
                    if ($k && $v && !is_array($v)) $opts[] = "{$k}: {$v}";
                }
                if ($opts) $variation = implode(', ', $opts);
            }

            $obj = (object)[
                'product'       => (object)[
                    'name'   => $li['name'] ?? 'Item',
                    'stocks' => $this->collect([json_encode(['sku' => $sku ?: ''])]),
                ],
                'variation'     => $variation,
                'quantity'      => $qty,
                'price'         => $line,
                'tax'           => $tax,
                'shipping_cost' => 0,
            ];
            $priceSum += $line;
            $items[] = $obj;
        }

        $disc  = (float) ($o->discount_total ?? 0);
        $tax   = (float) ($o->total_tax ?? $this->collect($items)->sum('tax'));
        $shipT = (float) ($o->shipping_total ?? 0);

        // spread shipping proportionally
        $totalPrice = max(1e-9, $priceSum);
        foreach ($items as $it) {
            $ratio = $it->price / $totalPrice;
            $it->shipping_cost = round($shipT * $ratio, 2);
        }

        $grand = (float) ($o->total ?? ($priceSum - $disc + $tax + $shipT));

        // payment type/title
        $payment_type = $this->firstNonEmpty([
            $o->payment_method_title ?? null,
            $o->payment_method ?? null,
            'WooCommerce'
        ]);

        // shipping type/carrier
        $shipping_type = !empty($o->shipping_lines) ? 'carrier' : 'home_delivery';
        $carrier = null;
        $sls = is_array($o->shipping_lines) ? $o->shipping_lines : $this->jsonish($o->shipping_lines ?? []);
        if ($sls && isset($sls[0])) {
            $carrier = (object)[
                'name'         => $sls[0]['method_title'] ?? $sls[0]['title'] ?? 'Carrier',
                'transit_time' => null,
            ];
        }

        return (object)[
            'code'             => (string) ($o->order_number ?? $o->woocommerce_id ?? $o->id),
            'date'             => Carbon::parse($o->date_created ?? $o->created_at ?? now())->timestamp,
            'payment_type'     => (string) $payment_type,
            'shipping_type'    => $shipping_type,
            'pickup_point'     => null,
            'carrier'          => $carrier,
            'shipping_address' => $this->aizShippingJson($addr),
            'orderDetails'     => $this->collect($items),
            'coupon_discount'  => $disc,
            'grand_total'      => $grand,
        ];
    }
}
