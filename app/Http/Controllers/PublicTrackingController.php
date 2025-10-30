<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ShopifyOrder;
use App\Models\ShopifyStore;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\WoocommerceOrder;
use App\Models\WoocommerceStore;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class PublicTrackingController extends Controller
{
    private function routePrefix(): string
    {
        // If the current route name starts with seller., use seller. else admin.
        $current = optional(request()->route())->getName() ?? '';
        return str_starts_with($current, 'seller.') ? 'seller.' : 'admin.';
    }

    public function adminLivePage()
    {
        $orders = collect()
            ->merge($this->diriseList())
            ->merge($this->shopifyList())
            ->merge($this->wooList())
            ->sortByDesc('date')
            ->values();

        return view('backend.sales.live-tracking', compact('orders'));
    }

    public function sellerLivePage()
    {
        $sellerId = auth()->id();

        $orders = collect()
            ->merge($this->diriseList($sellerId))   // only his Dirise
            ->merge($this->shopifyList($sellerId))  // only his Shopify
            ->merge($this->wooList($sellerId))      // only his Woo
            ->sortByDesc('date')
            ->values();

        return view('seller.orders.live-tracking', compact('orders'));
    }

    private function diriseList(?int $sellerId = null)
    {
        $q = Order::query()
            ->where('payment_status', 'paid')
            ->select('id', 'code', 'tracking_code', 'delivery_status', 'date');

        if ($sellerId) $q->where('seller_id', $sellerId);

        return $q->orderByDesc('id')->get()->map(function ($o) {
            return (object) [
                'id'              => $o->id,
                'code'            => $o->code ?? ('DR-' . $o->id),
                'tracking_code'   => $o->tracking_code,
                'delivery_status' => $o->delivery_status,
                'date'            => $o->date ?: now()->timestamp, // integer like Dirise uses
                'source'          => 'dirise',
            ];
        });
    }

    private function shopifyList(?int $sellerId = null)
    {
        $q = ShopifyOrder::query()
            // treat these as "paid-ish"
            ->whereIn(\DB::raw('LOWER(financial_status)'), ['paid', 'partially_paid', 'authorized', 'processing', 'completed'])
            ->select('id', 'name', 'tracking_code', 'delivery_status', 'fulfillment_status', 'created_at');

        if ($sellerId) $q->where('userid', $sellerId);

        return $q->orderByDesc('id')->get()->map(function ($o) {
            $status = $o->delivery_status ?: $o->fulfillment_status;
            return (object) [
                'id'              => $o->id,
                'code'            => $o->name ?? ('SH-' . $o->id),
                // fallback to order name if you don’t always store a tracking_code in Shopify
                'tracking_code'   => $o->tracking_code ?: ($o->name ?? null),
                'delivery_status' => $status,
                'date'            => optional($o->created_at)->timestamp ?? now()->timestamp,
                'source'          => 'shopify',
            ];
        });
    }

    private function wooList(?int $sellerId = null)
    {
        $q = WoocommerceOrder::query()
            ->whereNotNull('date_paid')
            ->select('id', 'order_number', 'woocommerce_id', 'tracking_code', 'status', 'created_at');

        if ($sellerId) $q->where('userid', $sellerId);

        return $q->orderByDesc('id')->get()->map(function ($o) {
            $code = $o->order_number ? (string) $o->order_number : ('WC-' . $o->id);
            return (object) [
                'id'              => $o->id,
                'code'            => $code,
                // fallback to woocommerce_id if you don’t always store tracking_code
                'tracking_code'   => $o->tracking_code ?: $o->woocommerce_id,
                'delivery_status' => $o->status,
                'date'            => optional($o->created_at)->timestamp ?? now()->timestamp,
                'source'          => 'woocommerce',
            ];
        });
    }

    /**
     * Your existing Track Order page:
     * - accepts Order Code / Tracking Code / (anything in shipping_address)
     * - renders view with $order if found
     */
    public function trackOrder(Request $request)
    {
        $order = null;

        if ($request->filled('order_track')) {
            $q = trim((string) $request->input('order_track'));

            // Search by code, tracking_code, or shipping_address text
            $order = Order::query()
                ->where('code', $q)
                ->orWhere('tracking_code', $q)
                ->orWhere('shipping_address', 'like', '%' . addcslashes($q, "%_\\") . '%')
                ->with(['user', 'orderDetails.product.user'])
                ->first();
        }

        return view('frontend.track_order', compact('order'));
    }

    /**
     * JSON: latest driver location for a tracking_code.
     * For all woocommerce, dirise and shopify orders.
     * Only returns data when the order is actively moving.
     */
    public function last(string $tracking_code, Request $request)
    {
        $src = 'dirise';
        $m   = Order::where('tracking_code', $tracking_code)->first();

        if (!$m) {
            $src = 'shopify';
            $m   = ShopifyOrder::where('tracking_code', $tracking_code)
                ->orWhere('name', $tracking_code)
                ->first();
        }
        if (!$m) {
            $src = 'woocommerce';
            $m   = WoocommerceOrder::where('tracking_code', $tracking_code)
                ->orWhere('order_number', $tracking_code)
                ->orWhere('woocommerce_id', $tracking_code)
                ->first();
        }
        if (!$m) {
            return response()->json(['error' => 'Order not found'], Response::HTTP_NOT_FOUND);
        }

        // Determine if live-tracking is allowed for this order now
        $statusDisplay = null;
        $allowed = false;

        if ($src === 'dirise') {
            $statusDisplay = $m->delivery_status;
            $allowed = !in_array($m->delivery_status, ['delivered', 'cancelled', 'completed'], true);
        } elseif ($src === 'shopify') {
            // Prefer native delivery_status if you set it; else use fulfillment_status
            $statusDisplay = $m->delivery_status ?: $m->fulfillment_status;
            $allowed = !in_array($m->fulfillment_status, ['FULFILLED', 'CANCELLED'], true)
                && !in_array((string)$m->delivery_status, ['delivered', 'cancelled', 'completed'], true);
        } else { // woocommerce
            $statusDisplay = $m->status;
            $allowed = !in_array($m->status, ['completed', 'cancelled', 'refunded', 'failed'], true);
        }

        if (!$allowed) {
            return response()->json([
                'error'           => 'Live tracking not available for this status',
                'source'          => $src,
                'delivery_status' => $statusDisplay,
            ], Response::HTTP_FORBIDDEN);
        }

        return response()->json([
            'source'          => $src,
            'tracking_code'   => $tracking_code,
            'lat'             => $m->last_lat,
            'lng'             => $m->last_lng,
            'updated_at'      => optional($m->last_location_at)?->toIso8601String(),
            'dest'            => ['lat' => $m->dest_lat, 'lng' => $m->dest_lng],
            'delivery_status' => $statusDisplay,
        ]);
    }


    public function searchOrders(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $isSeller = Auth::check() && Auth::user()->user_type === 'seller';
        $sellerId = $isSeller ? Auth::id() : null;

        $items = collect();

        // --- Dirise (Order) ---
        $dirise = Order::query()
            ->where('payment_status', 'paid')
            ->when($isSeller, fn($qq) => $qq->where('seller_id', $sellerId))
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($x) use ($q) {
                    $x->where('code', 'like', "%{$q}%")
                        ->orWhere('tracking_code', 'like', "%{$q}%")
                        ->orWhere('shipping_address', 'like', "%{$q}%");
                });
            })
            ->select('id', 'code', 'tracking_code', 'delivery_status', 'date', 'shipping_address')
            ->orderByDesc('id')
            ->limit(20)
            ->get()
            ->map(function ($o) {
                $addr = '';
                if ($o->shipping_address) {
                    $s = @json_decode($o->shipping_address, true);
                    $addr = is_array($s) ? ($s['address'] ?? '') : '';
                }
                return [
                    'source'        => 'dirise',
                    'id'            => $o->id,
                    'text'          => "{$o->code} / {$o->tracking_code}",
                    'code'          => $o->code,
                    'tracking_code' => $o->tracking_code,
                    'status'        => $o->delivery_status,
                    'date'          => $o->date ? date('d-m-Y H:i', $o->date) : null,
                    'address'       => $addr,
                    'summary_url' => route($this->routePrefix() . 'orders.summary', $o->id),
                    'last_url'    => route($this->routePrefix() . 'track.last', $o->tracking_code),
                ];
            });

        // --- Shopify ---
        $shopify = ShopifyOrder::query()
            ->when($isSeller, fn($qq) => $qq->where('userid', $sellerId))
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($x) use ($q) {
                    $x->where('name', 'like', "%{$q}%")
                        ->orWhere('tracking_code', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('customer', 'like', "%{$q}%")
                        ->orWhere('shipping_address', 'like', "%{$q}%");
                });
            })
            ->select('id', 'name', 'tracking_code', 'delivery_status', 'fulfillment_status', 'created_at', 'shipping_address')
            ->orderByDesc('id')
            ->limit(20)
            ->get()
            ->map(function ($o) {
                $addr = '';
                if ($o->shipping_address) {
                    $s = @json_decode($o->shipping_address, true);

                    $s = [];
                    if ($o->billing) {
                        if (is_array($o->billing)) {
                            $s = $o->billing;
                        } else {
                            $s = @json_decode($o->billing, true) ?: [];
                        }
                    }

                    $addr = is_array($s) ? ($s['address'] ?? '') : '';
                }
                return [
                    'source'        => 'shopify',
                    'id'            => $o->id,
                    'text'          => ($o->name ?? 'SH-' . $o->id) . ' / ' . ($o->tracking_code ?? ''),
                    'code'          => $o->name ?? ('SH-' . $o->id),
                    'tracking_code' => $o->tracking_code,
                    'status'        => $o->delivery_status ?: $o->fulfillment_status,
                    'date'          => optional($o->created_at)->format('d-m-Y H:i'),
                    'address'       => $addr,
                    'summary_url' => route($this->routePrefix() . 'orders.summary.shopify', $o->id),
                    'last_url'    => route($this->routePrefix() . 'track.last', $o->tracking_code ?: ($o->name ?? '')),
                ];
            });

        // --- WooCommerce ---
        $woo = WoocommerceOrder::query()
            ->when($isSeller, fn($qq) => $qq->where('userid', $sellerId))
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($x) use ($q) {
                    $x->where('order_number', 'like', "%{$q}%")
                        ->orWhere('woocommerce_id', 'like', "%{$q}%")
                        ->orWhere('tracking_code', 'like', "%{$q}%")
                        ->orWhere('billing', 'like', "%{$q}%");
                });
            })
            ->select('id', 'order_number', 'woocommerce_id', 'tracking_code', 'status', 'created_at', 'billing')
            ->orderByDesc('id')
            ->limit(20)
            ->get()
            ->map(function ($o) {
                $addr = '';
                if ($o->billing) {

                    $s = [];
                    if ($o->billing) {
                        if (is_array($o->billing)) {
                            $s = $o->billing;
                        } else {
                            $s = @json_decode($o->billing, true) ?: [];
                        }
                    }

                    $addr = is_array($s) ? ($s['address'] ?? '') : '';
                }
                $code = $o->order_number ? (string)$o->order_number : ('WC-' . $o->id);
                return [
                    'source'        => 'woocommerce',
                    'id'            => $o->id,
                    'text'          => $code . ' / ' . ($o->tracking_code ?? $o->woocommerce_id),
                    'code'          => $code,
                    'tracking_code' => $o->tracking_code ?? $o->woocommerce_id,
                    'status'        => $o->status,
                    'date'          => optional($o->created_at)->format('d-m-Y H:i'),
                    'address'       => $addr,
                    'summary_url' => route($this->routePrefix() . 'orders.summary.woo', $o->id),
                    'last_url'    => route($this->routePrefix() . 'track.last', $o->tracking_code ?? ($o->order_number ?: $o->woocommerce_id)),
                ];
            });

        $items = $items->merge($dirise)->merge($shopify)->merge($woo)->values()->take(20);

        return response()->json(['items' => $items]);
    }

    // -------------- AJAX: ORDER SUMMARY + LAST LOCATION --------------
    public function orderSummary(Order $order)
    {
        if (Auth::check() && Auth::user()->user_type === 'seller') {
            if ((int)$order->seller_id !== (int)Auth::id() || $order->payment_status !== 'paid') {
                return response()->json(['error' => 'Forbidden'], 403);
            }
        }

        $order->loadMissing(['user', 'orderDetails.product.user']);

        $ship = [];
        if ($order->shipping_address) {
            if (is_array($order->shipping_address)) {
                $ship = $order->shipping_address;
            } else {
                $ship = @json_decode($order->shipping_address, true) ?: [];
            }
        }

        return response()->json([
            'source'          => 'Dirise',
            'id'              => $order->id,
            'code'            => $order->code,
            'tracking_code'   => $order->tracking_code,
            'delivery_status' => $order->delivery_status,
            'date'            => $order->date ? date('d-m-Y H:i', $order->date) : null,
            'customer'        => [
                'name'    => $ship['name']   ?? ($order->user->name  ?? null),
                'email'   => $ship['email']  ?? ($order->user->email ?? null),
                'phone'   => $ship['phone']  ?? ($order->user->phone ?? null),
                'address' => $ship['address'] ?? null,
                'city'    => $ship['city']    ?? null,
                'country' => $ship['country'] ?? null,
            ],
            'amount'           => (float)($order->orderDetails->sum('price') + $order->orderDetails->sum('tax')),
            'last_lat'         => $order->last_lat,
            'last_lng'         => $order->last_lng,
            'last_location_at' => optional($order->last_location_at)?->toIso8601String(),
            'dest_lat'         => $order->dest_lat,
            'dest_lng'         => $order->dest_lng,
        ]);
    }

    public function orderSummaryShopify(ShopifyOrder $order)
    {
        if (Auth::check() && Auth::user()->user_type === 'seller') {
            if ((int)($order->userid ?? 0) !== (int)Auth::id()) {
                return response()->json(['error' => 'Forbidden'], 403);
            }
        }

        $ship = [];
        if ($order->shipping_address) {
            if (is_array($order->shipping_address)) {
                $ship = $order->shipping_address;
            } else {
                $ship = @json_decode($order->shipping_address, true) ?: [];
            }
        }

        $cust = [];
        if ($order->customer) {
            if (is_array($order->customer)) {
                $cust = $order->customer;
            } else {
                $cust = @json_decode($order->customer, true) ?: [];
            }
        }

        return response()->json([
            'source'          => 'Shopify',
            'id'              => $order->id,
            'code'            => $order->name ?? ('SH-' . $order->id),
            'tracking_code'   => $order->tracking_code,
            'delivery_status' => $order->delivery_status ?: $order->fulfillment_status,
            'date'            => optional($order->created_at)->format('d-m-Y H:i'),
            'customer'        => [
                'name'    => $cust['name']      ?? null,
                'email'   => $ship['email']     ?? null,
                'phone'   => $ship['phone']     ?? null,
                'address' => $ship['address']   ?? null,
                'city'    => $ship['city']      ?? null,
                'country' => $ship['country']   ?? null,
            ],
            'amount'           => (float)($order->total_price ?? 0),
            'last_lat'         => $order->last_lat,
            'last_lng'         => $order->last_lng,
            'last_location_at' => optional($order->last_location_at)?->toIso8601String(),
            'dest_lat'         => $order->dest_lat,
            'dest_lng'         => $order->dest_lng,
        ]);
    }

    public function orderSummaryWoo(WoocommerceOrder $order)
    {
        if (Auth::check() && Auth::user()->user_type === 'seller') {
            if ((int)($order->userid ?? 0) !== (int)Auth::id()) {
                return response()->json(['error' => 'Forbidden'], 403);
            }
        }

        $bill = [];
        if ($order->billing) {
            if (is_array($order->billing)) {
                $bill = $order->billing;
            } else {
                $bill = @json_decode($order->billing, true) ?: [];
            }
        }

        return response()->json([
            'source'          => 'WooCommerce',
            'id'              => $order->id,
            'code'            => $order->order_number ? (string)$order->order_number : ('WC-' . $order->id),
            'tracking_code'   => $order->tracking_code ?? $order->woocommerce_id,
            'delivery_status' => $order->status,
            'date'            => optional($order->created_at)->format('d-m-Y H:i'),
            'customer'        => [
                'name'    => $bill['name']      ?? null,
                'email'   => $bill['email']     ?? null,
                'phone'   => $bill['phone']     ?? null,
                'address' => $bill['address']   ?? null,
                'city'    => $bill['city']      ?? null,
                'country' => $bill['country']   ?? null,
            ],
            'amount'           => (float)($order->total ?? 0),
            'last_lat'         => $order->last_lat,
            'last_lng'         => $order->last_lng,
            'last_location_at' => optional($order->last_location_at)?->toIso8601String(),
            'dest_lat'         => $order->dest_lat,
            'dest_lng'         => $order->dest_lng,
        ]);
    }

    public function pushPlatformFulfillment(Request $request)
    {
        $data = $request->validate([
            'source' => 'required|in:shopify,woocommerce',
            'id'     => 'required|integer',
        ]);

        try {
            if ($data['source'] === 'shopify') {
                $order = ShopifyOrder::findOrFail($data['id']);

                // Optional seller gate in seller context:
                if (auth()->user()->user_type === 'seller') {
                    abort_unless((int)($order->seller_id ?? 0) === (int)auth()->id(), 403);
                }

                // Only allow after driver-delivered & not already fulfilled/cancelled
                $status = strtolower($order->delivery_status ?: $order->fulfillment_status);
                if ($status === 'cancelled' || $status === 'fulfilled') {
                    return response()->json(['ok' => false, 'message' => 'Already fulfilled/cancelled.'], 422);
                }

                $res = $this->shopifyFulfillAll($order);
                if (!$res['ok']) return response()->json($res, 422);
                return response()->json(['ok' => true, 'message' => 'Shopify: fulfillment pushed.']);
            }

            // WooCommerce
            $order = WoocommerceOrder::findOrFail($data['id']);
            if (auth()->user()->user_type === 'seller') {
                abort_unless((int)($order->seller_id ?? 0) === (int)auth()->id(), 403);
            }

            $status = strtolower($order->status ?? '');
            if (in_array($status, ['completed', 'cancelled', 'refunded', 'failed'], true)) {
                return response()->json(['ok' => false, 'message' => 'Order already completed/cancelled.'], 422);
            }

            $res = $this->wooMarkCompleted($order);
            if (!$res['ok']) return response()->json($res, 422);
            return response()->json(['ok' => true, 'message' => 'WooCommerce: order marked completed.']);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['ok' => false, 'message' => 'Unexpected error.'], 500);
        }
    }

    private function shopDomainAndToken(ShopifyOrder $order): array
    {
        $store = ShopifyStore::where('user_id', $order->userid)->first();

        $domain   = $store->shop ?? '';
        $token     = $store->access_token   ?? '';
        if (!$domain || !$token) throw new \RuntimeException('Shopify credentials missing.');
        return [$domain, $token];
    }

    private function shopifyFulfillAll(ShopifyOrder $order): array
    {
        [$domain, $token] = $this->shopDomainAndToken($order);

        // inline GraphQL caller
        $call = function (string $query, array $variables = []) use ($domain, $token) {
            $resp = Http::withHeaders([
                'X-Shopify-Access-Token' => $token,
                'Content-Type'           => 'application/json',
            ])->post("https://{$domain}/admin/api/2025-01/graphql.json", [
                'query'     => $query,
                'variables' => $variables,
            ]);
            if (!$resp->ok()) return ['ok' => false, 'message' => 'HTTP ' . $resp->status(), 'body' => $resp->json()];
            $body = $resp->json();
            if (!empty($body['errors'])) {
                $msgs = collect($body['errors'])->pluck('message')->join('; ');
                return ['ok' => false, 'message' => $msgs ?: 'GraphQL error', 'body' => $body];
            }
            return ['ok' => true, 'body' => $body];
        };

        // 1) Resolve a real Order GID (don’t trust $order->id)
        $orderGid = null;
        if (!empty($order->admin_graphql_api_id) && str_starts_with($order->admin_graphql_api_id, 'gid://')) {
            $orderGid = $order->admin_graphql_api_id;
        }
        if (!$orderGid) {
            $queries = [];
            if (!empty($order->name)) $queries[] = 'name:"' . addslashes((string)$order->name) . '"';
            if (!empty($order->order_number)) {
                $queries[] = 'name:"' . addslashes('#' . (string)$order->order_number) . '"';
                $queries[] = 'name:"' . addslashes((string)$order->order_number) . '"';
            }
            if (!empty($order->shopify_rest_id) && is_numeric($order->shopify_rest_id)) $queries[] = 'id:' . $order->shopify_rest_id;
            if (!empty($order->id) && is_numeric($order->id)) $queries[] = 'id:' . $order->id;

            $lookup = <<<'GQL'
        query($q: String!) { orders(first: 1, query: $q) { nodes { id name legacyResourceId } } }
        GQL;
            foreach (array_unique($queries) as $q) {
                $res = $call($lookup, ['q' => $q]);
                if (!$res['ok']) return ['ok' => false, 'message' => 'Order lookup failed: ' . $res['message']];
                $gid = data_get($res['body'], 'data.orders.nodes.0.id');
                if ($gid) {
                    $orderGid = $gid;
                    break;
                }
            }
            if (!$orderGid) return ['ok' => false, 'message' => 'Order not found using provided identifiers.'];
        }

        // 2) Fetch fulfillment orders (with assigned location)
        $foQuery = <<<'GQL'
        query($id: ID!, $after: String) {
            order(id: $id) {
                id
                fulfillmentOrders(first: 50, after: $after) {
                pageInfo { hasNextPage endCursor }
                nodes {
                    id
                    status
                    assignedLocation { location { id name } }
                    lineItems(first: 100) { edges { node { id remainingQuantity } } }
                }
                }
            }
        }
        GQL;

        $foNodes = [];
        $after = null;
        do {
            $res = $call($foQuery, ['id' => $orderGid, 'after' => $after]);
            if (!$res['ok']) return ['ok' => false, 'message' => 'Fulfillment orders query failed: ' . $res['message']];
            $body = $res['body'];
            if (!data_get($body, 'data.order.id')) return ['ok' => false, 'message' => 'Order not found for resolved ID.'];
            $foNodes = array_merge($foNodes, data_get($body, 'data.order.fulfillmentOrders.nodes', []));
            $after   = data_get($body, 'data.order.fulfillmentOrders.pageInfo.hasNextPage') ? data_get($body, 'data.order.fulfillmentOrders.pageInfo.endCursor') : null;
        } while ($after);

        if (!$foNodes) return ['ok' => false, 'message' => 'No fulfillment orders to fulfill.'];

        // 3) Group line items by assigned location
        $groups = [];
        foreach ($foNodes as $fo) {
            $foId  = data_get($fo, 'id');
            $locId = data_get($fo, 'assignedLocation.location.id');
            $locNm = data_get($fo, 'assignedLocation.location.name');
            if (!$foId || !$locId) continue;

            $items = [];
            foreach (data_get($fo, 'lineItems.edges', []) as $edge) {
                $n = $edge['node'] ?? [];
                $rem = (int)($n['remainingQuantity'] ?? 0);
                if ($rem > 0) $items[] = ['id' => $n['id'], 'quantity' => $rem];
            }
            if ($items) {
                if (!isset($groups[$locId])) $groups[$locId] = ['name' => $locNm, 'itemsByFO' => []];
                $groups[$locId]['itemsByFO'][] = [
                    'fulfillmentOrderId'        => $foId,
                    'fulfillmentOrderLineItems' => $items,
                ];
            }
        }
        if (!$groups) return ['ok' => false, 'message' => 'Nothing remaining to fulfill.'];

        // 4) CREATE FULFILLMENT — correct signature (2025-01)
        $mutation = <<<'GQL'
        mutation fulfillmentCreate($fulfillment: FulfillmentInput!, $message: String) {
            fulfillmentCreate(fulfillment: $fulfillment, message: $message) {
                fulfillment { id status }
                userErrors { field message }
            }
        }
        GQL;
        $created = [];
        foreach ($groups as $locId => $g) {
            $vars = [
                'fulfillment' => [
                    'lineItemsByFulfillmentOrder' => $g['itemsByFO'],
                    'notifyCustomer'              => false,
                    // optional:
                    // 'trackingInfo' => ['company' => 'Custom', 'number' => $order->tracking_code ?? null],
                ],
                // 'message' => 'Optional note to customer/merchant',
            ];

            $res = $call($mutation, $vars);
            if (!$res['ok']) return ['ok' => false, 'message' => "Fulfillment failed for {$g['name']}: " . $res['message']];

            $userErrors = data_get($res['body'], 'data.fulfillmentCreate.userErrors', []);
            if ($userErrors) {
                $msg = collect($userErrors)->pluck('message')->join('; ');
                return ['ok' => false, 'message' => "Shopify user error ({$g['name']}): " . ($msg ?: 'Unknown error')];
            }

            $fid   = data_get($res['body'], 'data.fulfillmentCreate.fulfillment.id');
            $fstat = data_get($res['body'], 'data.fulfillmentCreate.fulfillment.status');
            if (!$fid) return ['ok' => false, 'message' => "No fulfillment object returned for {$g['name']}."];
            $created[] = ['id' => $fid, 'status' => $fstat, 'location' => $g['name']];
        }

        return ['ok' => true, 'created' => $created];
    }

    private function wooMarkCompleted(WoocommerceOrder $order): array
    {
        $store = WoocommerceStore::where('userid', $order->userid)->first();
        if (!$store || !$store->store_url || !$store->consumer_key || !$store->consumer_secret) {
            return ['ok' => false, 'message' => 'Woo store creds missing'];
        }

        // Normalize store URL
        $base = rtrim($store->store_url, '/');
        if (!preg_match('#^https?://#i', $base)) {
            $base = 'https://' . $base;
        }

        $wooId = (int) ($order->woocommerce_id ?: $order->id);
        $endpoint = "{$base}/wp-json/wc/v3/orders/{$wooId}";
        $payload = ['status' => 'completed'];

        // First attempt: Basic Auth
        $response = Http::withOptions(['timeout' => 25])
            ->withBasicAuth($store->consumer_key, $store->consumer_secret)
            ->acceptJson()
            ->asJson()
            ->put($endpoint, $payload);

        if ($response->successful()) {
            return ['ok' => true, 'data' => $response->json()];
        }

        // Second attempt: Query parameters (for legacy authentication)
        if ($response->status() === 401 || $response->status() === 403) {
            $endpointWithAuth = $endpoint . '?' . http_build_query([
                'consumer_key' => $store->consumer_key,
                'consumer_secret' => $store->consumer_secret
            ]);

            $response = Http::withOptions(['timeout' => 25])
                ->acceptJson()
                ->asJson()
                ->put($endpointWithAuth, $payload);

            if ($response->successful()) {
                return ['ok' => true, 'data' => $response->json()];
            }
        }

        // Error handling
        $body = $response->json();
        $errorMessage = is_array($body)
            ? ($body['message'] ?? $body['code'] ?? json_encode($body))
            : $response->body();

        return [
            'ok' => false,
            'message' => "WooCommerce API Error ({$response->status()}): {$errorMessage}"
        ];
    }
}
