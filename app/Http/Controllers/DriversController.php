<?php

namespace App\Http\Controllers;

use Hash;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Order;
use App\Models\ShopifyOrder;
use Illuminate\Http\Request;
use App\Models\WoocommerceOrder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class DriversController extends Controller
{
    public function index()
    {
        $drivers = User::where('user_type', 'driver')->paginate(100);
        return view('backend.drivers.index', compact('drivers'));
    }

    public function create()
    {
        return view('backend.drivers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'phone'    => 'required|string|max:15',
            'password'  => 'required|string|min:8|confirmed',
        ]);

        if (User::where('email', $request->email)->first() == null) {
            $user = new User;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->user_type = "driver";
            $user->password = Hash::make($request->password);
            $user->email_verified_at = now();
            $user->save();

            flash(translate('Driver has been added successfully'))->success();
            return back();
        } else {
            flash(translate('Email already used'))->error();
            return back();
        }
    }

    public function edit($id)
    {
        $driver = User::findOrFail($id);
        return view('backend.drivers.edit', compact('driver'));
    }

    public function update(Request $request, $id)
    {
        $driver = User::findOrFail($id);

        // ✅ Validation
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $driver->id,
            'phone'    => 'required|string|max:15',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // ✅ Update fields
        $driver->name  = $request->name;
        $driver->email = $request->email;
        $driver->phone = $request->phone;

        // Only update password if filled
        if ($request->filled('password')) {
            $driver->password = Hash::make($request->password);
        }

        $driver->save();

        flash(translate('Driver has been updated successfully'))->success();
        return redirect()->route('drivers.index');
    }

    public function destroy($id)
    {
        $driver = User::findOrFail($id);
        $driver->delete();

        flash(translate('Driver has been deleted successfully!'))->success();
        return redirect()->route('drivers.index');
    }

    /** ============================= **/
    // ASSIGN DRIVERS MANAGEMENT
    /** ============================= **/

    public function showOrders(Request $req)
    {
        $dateRange       = (string) $req->get('date', '');
        $search          = trim((string) $req->get('search', ''));
        $deliveryStatus  = $req->get('delivery_status');         // unified: pending|confirmed|picked_up|on_the_way|delivered|cancelled|completed
        $paymentStatus   = $req->get('payment_status');          // paid|unpaid
        $source          = $req->get('source');                  // dirise|shopify|woocommerce|null
        $perPage         = 50;

        [$from, $to] = $this->parseDateRange($dateRange);

        $rows = collect();
        if (!$source || $source === 'dirise')      $rows = $rows->merge($this->qDirise($search, $deliveryStatus, $paymentStatus, $from, $to));
        if (!$source || $source === 'shopify')     $rows = $rows->merge($this->qShopify($search, $deliveryStatus, $paymentStatus, $from, $to));
        if (!$source || $source === 'woocommerce') $rows = $rows->merge($this->qWoo($search, $deliveryStatus, $paymentStatus, $from, $to));

        $rows = $rows->sortByDesc('created_at')->values();
        $page = LengthAwarePaginator::resolveCurrentPage();
        $paged = new LengthAwarePaginator(
            $rows->forPage($page, $perPage),
            $rows->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        $drivers = User::where('user_type', 'driver')->orderBy('name')->get();

        return view('backend.sales.manage-orders', [
            'orders'          => $paged,
            'drivers'         => $drivers,
            'sort_search'     => $search,
            'payment_status'  => $paymentStatus,
            'delivery_status' => $deliveryStatus,
            'source'          => $source,
            'date'            => $dateRange,
        ]);
    }

    public function assign(Request $req)
    {
        $data = $req->validate([
            'id'        => 'required|array',        // values like "shopify:123" / "woocommerce:55" / "dirise:7"
            'driver_id' => 'required|integer|exists:users,id'
        ]);

        $driverId = (int) $data['driver_id'];

        DB::transaction(function () use ($data, $driverId) {
            foreach ($data['id'] as $packed) {
                [$src, $oid] = $this->splitPackedId($packed);

                if ($src === 'dirise') {
                    Order::where('id', $oid)->update(['driver_id' => $driverId]);
                } elseif ($src === 'shopify') {
                    ShopifyOrder::where('id', $oid)->update(['driver_id' => $driverId]);
                } elseif ($src === 'woocommerce') {
                    WoocommerceOrder::where('id', $oid)->update(['driver_id' => $driverId]);
                }
            }
        });

        return response()->json(1);
    }

    private function parseDateRange(?string $raw): array
    {
        if (!$raw || !str_contains($raw, ' to ')) return [null, null];
        [$a, $b] = explode(' to ', $raw, 2);
        try {
            $from = Carbon::createFromFormat('d-m-Y', trim($a))->startOfDay();
            $to   = Carbon::createFromFormat('d-m-Y', trim($b))->endOfDay();
            return [$from, $to];
        } catch (\Throwable) {
            return [null, null];
        }
    }

    private function emailFromJson($json): ?string
    {
        if (!$json) return null;
        $a = is_array($json) ? $json : json_decode($json, true);
        if (!is_array($a)) return null;
        return $a['email'] ?? $a['Email'] ?? null;
    }

    private function nameFromJson($json): ?string
    {
        if (!$json) return null;
        $a = is_array($json) ? $json : json_decode($json, true);
        if (!is_array($a)) return null;

        // Accept both snake_case and camelCase
        $fullSnake = trim(($a['first_name'] ?? '') . ' ' . ($a['last_name'] ?? ''));
        $fullCamel = trim(($a['firstName'] ?? '') . ' ' . ($a['lastName'] ?? ''));

        return $a['name'] ?? ($fullSnake ?: ($fullCamel ?: null));
    }

    private function addressFromJson($json): ?string
    {
        if (!$json) return null;
        $a = is_array($json) ? $json : json_decode($json, true);
        if (!is_array($a)) return null;

        // Common keys across Shopify (camelCase), Woo/Dirise (snake_case)
        $parts = array_filter([
            $a['address1'] ?? $a['address_1'] ?? $a['line1'] ?? $a['line_1'] ?? $a['street'] ?? null,
            $a['address2'] ?? $a['address_2'] ?? $a['line2'] ?? $a['line_2'] ?? null,
            $a['city'] ?? null,
            $a['province'] ?? $a['state'] ?? null,
            $a['zip'] ?? $a['postcode'] ?? $a['postal_code'] ?? $a['postalCode'] ?? null,
            $a['country'] ?? null,
        ], static fn($v) => !is_null($v) && trim((string)$v) !== '');

        if (empty($parts)) {
            $single = $a['address'] ?? $a['full_address'] ?? null;
            return $single ? trim($single) : null;
        }

        return implode(', ', array_map(static fn($x) => trim((string)$x), $parts));
    }

    private function phoneFromJson($json): ?string
    {
        if (!$json) return null;
        $a = is_array($json) ? $json : json_decode($json, true);
        if (!is_array($a)) return null;

        // Common keys across platforms
        return $a['phone'] ?? $a['mobile'] ?? $a['phone_number'] ?? $a['phoneNumber'] ?? null;
    }

    private function gmap(?string $oLat, ?string $oLng, ?string $dLat, ?string $dLng): ?string
    {
        if ($oLat !== null && $oLng !== null && $dLat !== null && $dLng !== null) {
            return "https://www.google.com/maps/dir/?api=1&origin={$oLat},{$oLng}&destination={$dLat},{$dLng}";
        }
        return null;
    }

    private function financialToUnified(?string $status): string
    {
        return in_array(strtolower((string)$status), ['paid', 'partially_paid', 'authorized', 'processing', 'completed'], true) ? 'paid' : 'unpaid';
    }

    private function shopifyFulfillmentToUnified(?string $ff): string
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

    private function wooToUnified(?string $woo): string
    {
        return match ($woo) {
            'pending'    => 'pending',
            'processing', 'on-hold' => 'confirmed',
            'completed'  => 'delivered',
            'cancelled', 'refunded', 'failed' => 'cancelled',
            default      => 'pending',
        };
    }

    private function unifiedToWoo(string $status): string
    {
        return match ($status) {
            'pending'     => 'pending',
            'confirmed'   => 'processing',
            'picked_up'   => 'processing',
            'on_the_way'  => 'processing',
            'delivered'   => 'completed',
            'cancelled'   => 'cancelled',
            'completed'   => 'completed',
            default       => 'processing',
        };
    }

    private function qDirise(?string $search, ?string $dStatus, ?string $pStatus, ?Carbon $from, ?Carbon $to): Collection
    {
        $q = Order::query()
            ->select(['id', 'seller_id', 'code', 'tracking_code', 'user_id', 'shipping_address', 'grand_total', 'payment_status', 'delivery_status', 'driver_id', 'created_at'])
            ->latest('id');

        if ($search) {
            $q->where(function ($x) use ($search) {
                $x->where('code', 'like', "%{$search}%")
                    ->orWhere('tracking_code', 'like', "%{$search}%")
                    ->orWhere('shipping_address', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        if ($dStatus)     $q->where('delivery_status', $dStatus);
        if ($pStatus)     $q->where('payment_status', $pStatus);
        if ($from && $to) $q->whereBetween('created_at', [$from, $to]);

        return $q->get()->map(function (Order $o) {
            $name  = optional($o->user)->name ?: $this->nameFromJson($o->shipping_address) ?: 'Guest';
            $email = $this->emailFromJson($o->shipping_address) ?: optional($o->user)->email;
            $phone = $this->phoneFromJson($o->shipping_address) ?: optional($o->user)->phone;
            $addr   = $this->addressFromJson($o->shipping_address);

            return (object) [
                'id'              => $o->id,
                'source'          => 'dirise',
                'seller'          => $o->seller,
                'code'            => $o->code ?? ('DR-' . $o->id),
                'tracking_code'   => $o->tracking_code ?? "-",
                'customer_name'     => $name,
                'customer_email'    => $email,
                'customer_phone'    => $phone,
                'customer_address'  => $addr,
                'amount'          => (float) $o->grand_total,
                'payment_status'  => $o->payment_status ?? 'unpaid',
                'status'          => $o->delivery_status ?? '-',
                'delivery_status' => $o->delivery_status ?? '-',
                'driver_id'       => $o->driver_id,
                'created_at'      => $o->created_at,
                'map_url'         => null,
                'order_date' => $o->created_at,
            ];
        });
    }

    private function qShopify(?string $search, ?string $dStatus, ?string $pStatus, ?Carbon $from, ?Carbon $to): Collection
    {
        $q = ShopifyOrder::query()
            ->select([
                'id',
                'userid',
                'name',
                'financial_status',
                'fulfillment_status',
                'delivery_status',
                'total_price',
                'customer',
                'shipping_address',
                'email',
                'driver_id',
                'created_at',
                'updated_at',
                'delivery_status',
                'last_lat',
                'last_lng',
                'dest_lat',
                'dest_lng',
                'tracking_code'
            ])->latest('id');

        if ($search) {
            $q->where(function ($x) use ($search) {
                $x->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('customer', 'like', "%{$search}%")
                    ->orWhere('shipping_address', 'like', "%{$search}%")
                    ->orWhere('tracking_code', 'like', "%{$search}%");
            });
        }

        if ($from && $to) $q->whereBetween('created_at', [$from, $to]);

        if ($dStatus) {
            $q->where(function ($x) use ($dStatus) {
                $x->where('delivery_status', $dStatus)
                    ->orWhere('fulfillment_status', $this->unifiedToShopifyFulfillmentValue($dStatus));
            });
        }

        if ($pStatus) {
            if ($pStatus === 'paid')  $q->whereIn('financial_status', ['paid', 'partially_paid', 'authorized', 'processing', 'completed']);
            else                      $q->whereNotIn('financial_status', ['paid', 'partially_paid', 'authorized', 'processing', 'completed']);
        }

        return $q->get()->map(function (ShopifyOrder $o) {

            $custName  = $this->nameFromJson($o->customer);
            $custEmail = $this->emailFromJson($o->customer) ?: ($o->email ?? null);
            $custPhone = $this->phoneFromJson($o->customer);
            $shipPhone = $this->phoneFromJson($o->shipping_address);
            $addr       = $this->addressFromJson($o->shipping_address);

            $oLat = $o->last_lat;
            $oLng = $o->last_lng;
            $dLat = $o->dest_lat;
            $dLng = $o->dest_lng;

            $name  = $custName ?: 'Customer';
            $email = $custEmail;
            $phone = $shipPhone ?: $custPhone;

            return (object) [
                'id'              => $o->id,
                'source'          => 'shopify',
                'seller'          => $o->user,
                'code'            => $o->name ?? ('SH-' . $o->id),
                'tracking_code'   => $o->tracking_code ?? "-",
                'customer_name'     => $name,
                'customer_email'    => $email,
                'customer_phone'    => $phone,
                'customer_address'  => $addr,
                'amount'          => (float) ($o->total_price ?? 0),
                'payment_status'  => $this->financialToUnified($o->financial_status),
                'status'          => $this->shopifyFulfillmentToUnified($o->fulfillment_status) ?? '-',
                'delivery_status' => $o->delivery_status ?? '-',
                'driver_id'       => $o->driver_id,
                'created_at'      => $o->created_at ?? $o->updated_at,
                'map_url'         => $this->gmap($oLat, $oLng, $dLat, $dLng),
                'order_date' => $o->shopify_created_at,
            ];
        });
    }

    private function unifiedToShopifyFulfillmentValue(string $status): string
    {
        return match ($status) {
            'pending'     => 'UNFULFILLED',
            'confirmed'   => 'OPEN',
            'picked_up'   => 'IN_PROGRESS',
            'on_the_way'  => 'IN_PROGRESS',
            'delivered'   => 'FULFILLED',
            'cancelled'   => 'CANCELLED',
            'completed'   => 'FULFILLED',
            default       => 'UNFULFILLED',
        };
    }

    private function qWoo(?string $search, ?string $dStatus, ?string $pStatus, ?Carbon $from, ?Carbon $to): Collection
    {
        $q = WoocommerceOrder::query()
            ->select([
                'id',
                'userid',
                'order_number',
                'woocommerce_id',
                'status',
                'total',
                'billing',
                'driver_id',
                'date_paid',
                'created_at',
                'updated_at',
                'delivery_status',
                'last_lat',
                'last_lng',
                'dest_lat',
                'dest_lng',
                'tracking_code'
            ])->latest('id');

        if ($search) {
            $q->where(function ($x) use ($search) {
                $x->where('order_number', 'like', "%{$search}%")
                    ->orWhere('woocommerce_id', 'like', "%{$search}%")
                    ->orWhere('billing', 'like', "%{$search}%")
                    ->orWhere('tracking_code', 'like', "%{$search}%");
            });
        }

        if ($from && $to) $q->whereBetween('created_at', [$from, $to]);
        if ($dStatus)     $q->where('status', $this->unifiedToWoo($dStatus));
        if ($pStatus)     $pStatus === 'paid' ? $q->whereNotNull('date_paid') : $q->whereNull('date_paid');

        return $q->get()->map(function (WoocommerceOrder $o) {

            $oLat = $o->last_lat;
            $oLng = $o->last_lng;
            $dLat = $o->dest_lat;
            $dLng = $o->dest_lng;

            $name  = $this->nameFromJson($o->billing) ?: 'Customer';
            $email = $this->emailFromJson($o->billing);
            $phone = $this->phoneFromJson($o->billing);
            $addr  = $this->addressFromJson($o->billing);

            return (object) [
                'id'              => $o->id,
                'source'          => 'woocommerce',
                'seller'          => $o->user,
                'code'            => $o->order_number ? (string) $o->order_number : ('WC-' . $o->id),
                'tracking_code'   => $o->tracking_code ?? "-",
                'customer_name'     => $name,
                'customer_email'    => $email,
                'customer_phone'    => $phone,
                'customer_address'  => $addr,
                'amount'          => (float) ($o->total ?? 0),
                'payment_status'  => $o->date_paid ? 'paid' : 'unpaid',
                'status'          => $this->wooToUnified($o->status) ?? '-',
                'delivery_status' => $o->delivery_status ?? '-',
                'driver_id'       => $o->driver_id,
                'created_at'      => $o->created_at ?? $o->updated_at,
                'map_url'         => $this->gmap($oLat, $oLng, $dLat, $dLng),
                'order_date' => $o->date_created,
            ];
        });
    }

    private function splitPackedId(string $packed): array
    {
        [$s, $id] = str_contains($packed, ':') ? explode(':', $packed, 2) : ['dirise', $packed];
        return [strtolower($s), (int) $id];
    }
}
