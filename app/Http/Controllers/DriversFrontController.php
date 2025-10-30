<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ShopifyOrder;
use Illuminate\Http\Request;
use App\Models\WoocommerceOrder;
use App\Models\OrderLocationPoint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;

class DriversFrontController extends Controller
{
    public function dashboard()
    {
        return view('frontend.drivers.dashboard');
    }

    public function pendingOrders(Request $req)
    {
        $driverId = Auth::id();

        $rows = collect()
            ->merge($this->qDirise($driverId))
            ->merge($this->qShopify($driverId))
            ->merge($this->qWoo($driverId))
            ->sortByDesc('created_at')
            ->values();

        // Simple manual paginate to keep your template unchanged ($orders)
        $perPage = 20;
        $page    = LengthAwarePaginator::resolveCurrentPage();
        $paged   = new LengthAwarePaginator(
            $rows->forPage($page, $perPage),
            $rows->count(),
            $perPage,
            $page,
            ['path' => $req->url(), 'query' => $req->query()]
        );

        return view('frontend.drivers.pending-orders', [
            'orders' => $paged, // NOTE: now contains unified rows (see ->map outputs)
        ]);
    }

    // Receive current location for many selected orders (from multiple sources)
    public function pingBulk(Request $request)
    {
        $data = $request->validate([
            // array of packed refs like "dirise:7", "shopify:123", "woocommerce:55"
            'order_refs' => 'required|array|min:1',
            'order_refs.*' => 'required|string',
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'accuracy' => 'nullable|numeric|min:0',
            'speed' => 'nullable|numeric|min:0',
            'heading' => 'nullable|integer|min:0|max:359',
        ]);

        $user = $request->user();
        $updated = 0;
        $skipped = [];

        foreach ($data['order_refs'] as $ref) {
            [$src, $id] = $this->splitRef($ref);

            $model = $this->findModel($src, $id);
            if (!$model) { $skipped[] = $ref; continue; }

            // must be assigned to this driver (or adopt your own policy)
            if ($model->driver_id && (int) $model->driver_id !== (int) $user->id) {
                $skipped[] = $ref;
                continue;
            }

            $model->last_lat = $data['lat'];
            $model->last_lng = $data['lng'];
            $model->last_location_at = now();
            $model->save();
            $updated++;

            // Optional breadcrumb insert (wrap to avoid schema coupling)
            try {
                if (class_exists(OrderLocationPoint::class)) {
                    OrderLocationPoint::create([
                        'order_id'  => $id,
                        'driver_id' => $user->id,
                        'lat'       => $data['lat'],
                        'lng'       => $data['lng'],
                        'accuracy'  => $data['accuracy'] ?? null,
                        'speed'     => $data['speed'] ?? null,
                        'heading'   => $data['heading'] ?? null,
                        'source'    => $src,
                    ]);
                }
            } catch (\Throwable $e) {
                // silently ignore if table/columns not present
            }
        }

        return response()->json([
            'ok'      => true,
            'updated' => $updated,
            'skipped' => $skipped,
            'at'      => now()->toIso8601String(),
        ]);
    }

    // Mark as delivered (JSON: { order_ref: "source:id" })
    public function deliver(Request $request)
    {
        $data = $request->validate([
            'order_ref' => 'required|string',
        ]);

        [$src, $id] = $this->splitRef($data['order_ref']);
        $model = $this->findModel($src, $id);
        if (!$model) abort(404);

        // Gate to driver
        if ($model->driver_id && (int) $model->driver_id !== (int) $request->user()->id) {
            abort(403, 'Not your order');
        }

        // Update per-source status
        if ($src === 'dirise') {
            $model->delivery_status = 'delivered';
            $model->save();
        } elseif ($src === 'shopify') {
            $model->delivery_status = 'delivered';
            //$model->fulfillment_status = 'FULFILLED';
            $model->save();
        } elseif ($src === 'woocommerce') {
            $model->delivery_status = 'delivered';
            //$model->status = 'completed';
            $model->save();
        }

        return response()->json(['ok' => true]);
    }

    // ---- Query helpers (produce unified row DTOs) --------------------------
    private function qDirise(int $driverId): Collection
    {
        $q = Order::query()
            ->select(['id','code','tracking_code','user_id','shipping_address','grand_total','payment_status','delivery_status','delivery_viewed','payment_status_viewed','date','driver_id','created_at'])
            ->where('driver_id', $driverId)
            ->where('payment_status', 'paid')
            ->whereNotIn('delivery_status', ['delivered','cancelled','completed'])
            ->latest('id');

        return $q->get()->map(function (Order $o) {
            return (object) [
                'ref'             => "dirise:{$o->id}",
                'id'              => $o->id,
                'source'          => 'dirise',
                'code'            => $o->tracking_code ?: ($o->code ?? '—'),
                'customer_name'   => optional($o->user)->name ?: $this->nameFromJson($o->shipping_address) ?: 'Guest',
                'customer_phone'  => $this->phoneFromJson($o->shipping_address),
                'customer_email'  => $this->emailFromJson($o->shipping_address),
                'address_line'    => $this->addrFromJson($o->shipping_address),
                'date_display'    => $o->date ? date('d-m-Y', $o->date) : optional($o->created_at)->format('d-m-Y'),
                'amount'          => (float) $o->grand_total,
                'delivery_status' => $o->delivery_status ?? '-',
                'payment_status'  => $o->payment_status ?? 'unpaid',
                'delivery_flag'   => (int) $o->delivery_viewed === 0,
                'payment_flag'    => (int) $o->payment_status_viewed === 0,
                'created_at'      => $o->created_at,
            ];
        });
    }

    private function qShopify(int $driverId): Collection
    {
        $q = ShopifyOrder::query()
            ->select(['id','name','financial_status','fulfillment_status','delivery_status','total_price','customer','shipping_address','email','driver_id','created_at','updated_at'])
            ->where('driver_id', $driverId)
            ->whereIn(DB::raw('LOWER(financial_status)'), ['paid','partially_paid','authorized','processing','completed'])
            ->where(function ($x) {
                $x->whereNull('delivery_status')
                  ->orWhereNotIn('delivery_status', ['delivered','cancelled','completed']);
            })
            ->whereNotIn('fulfillment_status', ['FULFILLED','CANCELLED'])
            ->latest('id');

        return $q->get()->map(function ($o) {
            $delivery = $o->delivery_status ?: $this->shopifyFulfillmentToUnified($o->fulfillment_status);
            return (object) [
                'ref'             => "shopify:{$o->id}",
                'id'              => $o->id,
                'source'          => 'shopify',
                'code'            => $o->name ?? ('SH-'.$o->id),
                'customer_name'   => $this->nameFromJson($o->customer) ?: ($o->email ?? 'Customer'),
                'customer_phone'  => $this->phoneFromJson($o->shipping_address),
                'customer_email'  => $this->emailFromJson($o->shipping_address) ?: $o->email,
                'address_line'    => $this->addrFromJson($o->shipping_address),
                'date_display'    => optional($o->created_at ?? $o->updated_at)->format('d-m-Y'),
                'amount'          => (float) ($o->total_price ?? 0),
                'delivery_status' => $delivery,
                'payment_status'  => $this->financialToUnified($o->financial_status),
                'delivery_flag'   => false,
                'payment_flag'    => false,
                'created_at'      => $o->created_at ?? $o->updated_at,
            ];
        });
    }

    private function qWoo(int $driverId): Collection
    {
        $q = WoocommerceOrder::query()
            ->select(['id','order_number','woocommerce_id','status','total','billing','driver_id','date_paid','created_at','updated_at'])
            ->where('driver_id', $driverId)
            ->whereNotNull('date_paid')  // paid
            ->whereNotIn('status', ['completed','cancelled','refunded','failed'])
            ->latest('id');

        return $q->get()->map(function ($o) {
            return (object) [
                'ref'             => "woocommerce:{$o->id}",
                'id'              => $o->id,
                'source'          => 'woocommerce',
                'code'            => $o->order_number ? (string) $o->order_number : ('WC-'.$o->id),
                'customer_name'   => $this->nameFromJson($o->billing) ?: 'Customer',
                'customer_phone'  => $this->phoneFromJson($o->billing),
                'customer_email'  => $this->emailFromJson($o->billing),
                'address_line'    => $this->addrFromJson($o->billing),
                'date_display'    => optional($o->created_at ?? $o->updated_at)->format('d-m-Y'),
                'amount'          => (float) ($o->total ?? 0),
                'delivery_status' => $this->wooToUnified($o->status),
                'payment_status'  => $o->date_paid ? 'paid' : 'unpaid',
                'delivery_flag'   => false,
                'payment_flag'    => false,
                'created_at'      => $o->created_at ?? $o->updated_at,
            ];
        });
    }

    // ---- JSON helpers -------------------------------------------------------
    private function nameFromJson($json): ?string
    {
        if (!$json) return null;
        $a = is_array($json) ? $json : json_decode($json, true);
        if (!is_array($a)) return null;
        $full = trim(($a['first_name'] ?? '').' '.($a['last_name'] ?? ''));
        return $a['name'] ?? ($full ?: null);
    }

    private function phoneFromJson($json): ?string
    {
        if (!$json) return null;
        $a = is_array($json) ? $json : json_decode($json, true);
        if (!is_array($a)) return null;
        return $a['phone'] ?? $a['mobile'] ?? $a['phone_number'] ?? null;
    }

    private function emailFromJson($json): ?string
    {
        if (!$json) return null;
        $a = is_array($json) ? $json : json_decode($json, true);
        if (!is_array($a)) return null;
        return $a['email'] ?? null;
    }

    private function addrFromJson($json): ?string
    {
        if (!$json) return null;
        $a = is_array($json) ? $json : json_decode($json, true);
        if (!is_array($a)) return null;
        $parts = [
            $a['address'] ?? null,
            $a['city'] ?? null,
            $a['state'] ?? null,
            $a['country'] ?? null,
            $a['postal_code'] ?? null,
        ];
        return trim(collect($parts)->filter()->implode(', ')) ?: null;
    }

    private function shopifyFulfillmentToUnified(?string $ff): string
    {
        return match ($ff) {
            'UNFULFILLED' => 'pending',
            'IN_PROGRESS' => 'on_the_way',
            'FULFILLED'   => 'delivered',
            'CANCELLED'   => 'cancelled',
            'SCHEDULED','ON_HOLD','OPEN' => 'confirmed',
            default       => 'pending',
        };
    }

    private function wooToUnified(?string $woo): string
    {
        return match ($woo) {
            'pending'    => 'pending',
            'processing','on-hold' => 'confirmed',
            'completed'  => 'delivered',
            'cancelled','refunded','failed' => 'cancelled',
            default      => 'pending',
        };
    }

    private function financialToUnified(?string $status): string
    {
        return in_array(strtolower((string)$status), ['paid','partially_paid','authorized','processing','completed'], true) ? 'paid' : 'unpaid';
    }

    private function splitRef(string $packed): array
    {
        if (str_contains($packed, ':')) {
            [$s, $id] = explode(':', $packed, 2);
            return [strtolower($s), (int) $id];
        }
        // fallback: assume dirise
        return ['dirise', (int) $packed];
    }

    private function findModel(string $src, int $id)
    {
        if ($src === 'dirise')      return Order::find($id);
        if ($src === 'shopify')     return ShopifyOrder::find($id);
        if ($src === 'woocommerce') return WoocommerceOrder::find($id);
        return null;
    }

}
