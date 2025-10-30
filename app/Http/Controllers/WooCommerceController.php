<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Str;
use App\Models\ShopifyOrder;
use Illuminate\Http\Request;
use App\Models\WoocommerceOrder;
use App\Models\WoocommerceStore;
use App\Models\WoocommerceProduct;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class WooCommerceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /* ===================== Hub (connect + list) ===================== */
    public function index()
    {
        $stores = WoocommerceStore::where('userid', auth()->id())->latest()->get();
        return view('seller.woocommerce.index', compact('stores'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'store_url'       => ['required', 'string', 'max:255'],
            'consumer_key'    => ['required', 'string', 'max:191'],
            'consumer_secret' => ['required', 'string', 'max:191'],
            'enabled'         => ['nullable', 'boolean'],
        ]);

        $url = trim($data['store_url']);
        if (!preg_match('~^https?://~i', $url)) {
            $url = 'https://' . $url;
        }
        $url = rtrim($url, '/');

        // Optional sanity probe (small + fast)
        $probe = $this->clientBase($url, $data['consumer_key'], $data['consumer_secret'])
            ->get('products', ['per_page' => 1, 'page' => 1]);

        if ($probe->failed()) {
            return back()->withErrors(['store_url' => 'Connection failed. Check URL/keys and WooCommerce REST.'])
                ->withInput();
        }

        WoocommerceStore::updateOrCreate(
            ['userid' => auth()->id(), 'store_url' => $url],
            [
                'consumer_key'    => $data['consumer_key'],
                'consumer_secret' => $data['consumer_secret'],
                'enabled'         => (bool)($data['enabled'] ?? true),
            ]
        );

        return back()->with('success', 'Store saved.');
    }

    /* ===================== Products list ===================== */

    public function products(Request $request)
    {
        $stores = WoocommerceStore::where('userid', auth()->id())->get();

        $q       = trim((string)$request->get('q', ''));
        $storeId = $request->integer('store_id');

        $query = WoocommerceProduct::with('store')->where('userid', auth()->id());

        if ($storeId) {
            $query->where('store_id', $storeId);
        }

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%");
            });
        }

        $products = $query->orderByDesc('date_modified')->orderByDesc('id')->paginate(15);

        return view('seller.woocommerce.products', compact('products', 'stores'));
    }

    /* ===================== Orders list ===================== */

    public function orders(Request $request)
    {
        $stores = WoocommerceStore::where('userid', auth()->id())->get();

        $q       = trim((string)$request->get('q', ''));
        $storeId = $request->integer('store_id');

        $query = WoocommerceOrder::with('store')->where('userid', auth()->id());

        if ($storeId) {
            $query->where('store_id', $storeId);
        }

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('order_number', 'like', "%{$q}%")
                    ->orWhere('status', 'like', "%{$q}%")
                    // JSON email search (MySQL 5.7+/MariaDB 10.2+)
                    ->orWhereRaw("JSON_EXTRACT(billing, '$.email') LIKE ?", ["%{$q}%"]);
            });
        }

        $orders = $query->orderByDesc('date_created')->orderByDesc('id')->paginate(15);

        return view('seller.woocommerce.orders', compact('orders', 'stores'));
    }

    /* ===================== Imports ===================== */

    public function fetchProducts(Request $request)
    {
        [$stores, $forAll] = $this->targetStores($request);
        if ($stores->isEmpty()) {
            return back()->withErrors(['woocommerce' => 'No enabled stores found.']);
        }

        $totalImported = 0;

        foreach ($stores as $store) {
            DB::beginTransaction();
            try {
                $client = $this->client($store);
                $page   = 1;
                $imported = 0;

                while (true) {
                    $resp = $client->get('products', [
                        'per_page' => 100,
                        'page'     => $page,
                        // 'status' => 'publish', // optional filter
                        // 'orderby' => 'id', 'order' => 'asc',
                    ]);

                    if ($resp->failed()) {
                        throw new \RuntimeException('Products fetch failed (page ' . $page . '): ' . $resp->body());
                    }

                    $items = $resp->json();
                    if (empty($items)) break;

                    foreach ($items as $p) {
                        WoocommerceProduct::updateOrCreate(
                            [
                                'userid'         => $store->userid,
                                'store_id'       => $store->id,
                                'woocommerce_id' => $p['id'],
                            ],
                            [
                                'name'               => $p['name'] ?? null,
                                'slug'               => $p['slug'] ?? null,
                                'permalink'          => $p['permalink'] ?? null,
                                'date_created'       => $p['date_created'] ?? null,
                                'date_modified'      => $p['date_modified'] ?? null,
                                'type'               => $p['type'] ?? null,
                                'status'             => $p['status'] ?? null,
                                'currency'           => $p['currency'] ?? null,
                                'featured'           => (bool)($p['featured'] ?? false),
                                'catalog_visibility' => $p['catalog_visibility'] ?? null,
                                'description'        => $p['description'] ?? null,
                                'short_description'  => $p['short_description'] ?? null,
                                'sku'                => $p['sku'] ?? null,
                                'price'              => $this->toMoney($p['price'] ?? null),
                                'regular_price'      => $this->toMoney($p['regular_price'] ?? null),
                                'sale_price'         => $this->toMoney($p['sale_price'] ?? null),
                                'on_sale'            => (bool)($p['on_sale'] ?? false),
                                'purchasable'        => $this->toBoolOrNull($p['purchasable'] ?? null),
                                'total_sales'        => (int)($p['total_sales'] ?? 0),
                                'virtual'            => (bool)($p['virtual'] ?? false),
                                'downloadable'       => (bool)($p['downloadable'] ?? false),
                                'stock_quantity'     => $p['stock_quantity'] ?? null,
                                'stock_status'       => $p['stock_status'] ?? null,
                                'weight'             => $p['weight'] ?? null,
                                'shipping_required'  => $this->toBoolOrNull($p['shipping_required'] ?? null),
                                'menu_order'         => (int)($p['menu_order'] ?? 0),
                                'categories'         => $p['categories'] ?? [],
                                'tags'               => $p['tags'] ?? [],
                                'images'             => $p['images'] ?? [],
                                'attributes'         => $p['attributes'] ?? [],
                                'meta_data'          => $p['meta_data'] ?? [],
                            ]
                        );
                        $imported++;
                    }

                    $page++;
                }

                $store->update(['last_products_sync_at' => now()]);
                DB::commit();
                $totalImported += $imported;
            } catch (\Throwable $e) {
                DB::rollBack();
                return back()->withErrors(['woocommerce' => "Product sync error for {$store->store_url}: " . $e->getMessage()]);
            }
        }

        $scope = $forAll ? 'all stores' : 'selected store';
        return back()->with('success', "Imported/updated {$totalImported} products from {$scope}.");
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

    public function fetchOrders(Request $request)
    {
        [$stores, $forAll] = $this->targetStores($request);
        if ($stores->isEmpty()) {
            return back()->withErrors(['woocommerce' => 'No enabled stores found.']);
        }

        $totalImported = 0;

        foreach ($stores as $store) {
            DB::beginTransaction();
            try {
                $client = $this->client($store);
                $page   = 1;
                $imported = 0;

                while (true) {
                    $resp = $client->get('orders', [
                        'per_page' => 100,
                        'page'     => $page,
                        // 'status' => 'completed', // optional filter
                    ]);

                    if ($resp->failed()) {
                        throw new \RuntimeException('Orders fetch failed (page ' . $page . '): ' . $resp->body());
                    }

                    $items = $resp->json();
                    if (empty($items)) break;

                    foreach ($items as $o) {

                        do {
                            $code = 'TRK' . now()->format('ymd') . strtoupper(Str::random(6));
                            $taken = Order::where('tracking_code', $code)->exists()
                                || ShopifyOrder::where('tracking_code', $code)->exists()
                                || WoocommerceOrder::where('tracking_code', $code)->exists();
                        } while ($taken);

                        $attrs = [
                            'userid'         => $store->userid,
                            'store_id'       => $store->id,
                            'woocommerce_id' => $o['id'],
                        ];

                        $values =
                            [
                                'order_number'        => $o['number'] ?? null,
                                'order_key'           => $o['order_key'] ?? null,
                                'status'              => $o['status'] ?? 'pending',
                                'currency'            => $o['currency'] ?? null,
                                'date_created'        => $o['date_created'] ?? null,
                                'date_modified'       => $o['date_modified'] ?? null,
                                'discount_total'      => $this->toMoney($o['discount_total'] ?? null),
                                'shipping_total'      => $this->toMoney($o['shipping_total'] ?? null),
                                'cart_tax'            => $this->toMoney($o['cart_tax'] ?? null),
                                'total'               => $this->toMoney($o['total'] ?? null),
                                'total_tax'           => $this->toMoney($o['total_tax'] ?? null),
                                'prices_include_tax'  => $this->toBoolOrNull($o['prices_include_tax'] ?? null),
                                'payment_method'      => $o['payment_method'] ?? null,
                                'payment_method_title' => $o['payment_method_title'] ?? null,
                                'date_paid'           => $o['date_paid'] ?? null,
                                'date_completed'      => $o['date_completed'] ?? null,
                                'delivery_status'     => $this->wooToUnified($o['status']) ?? '-',
                                'billing'             => $o['billing'] ?? [],
                                'shipping'            => $o['shipping'] ?? [],
                                'line_items'          => $o['line_items'] ?? [],
                                'tax_lines'           => $o['tax_lines'] ?? [],
                                'shipping_lines'      => $o['shipping_lines'] ?? [],
                                'meta_data'           => $o['meta_data'] ?? [],
                            ];

                        $order = WoocommerceOrder::updateOrCreate($attrs, $values);

                        if ($order->wasRecentlyCreated || empty($order->tracking_code)) {
                            $order->tracking_code = $code;
                            $order->save();
                        }
                        $imported++;
                    }

                    $page++;
                }

                $store->update(['last_orders_sync_at' => now()]);
                DB::commit();
                $totalImported += $imported;
            } catch (\Throwable $e) {
                DB::rollBack();
                return back()->withErrors(['woocommerce' => "Order sync error for {$store->store_url}: " . $e->getMessage()]);
            }
        }

        $scope = $forAll ? 'all stores' : 'selected store';
        return back()->with('success', "Imported/updated {$totalImported} orders from {$scope}.");
    }

    /* ===================== Helpers ===================== */

    private function targetStores(Request $request): array
    {
        $storeId = $request->integer('store_id');
        if ($storeId) {
            $store = WoocommerceStore::where('userid', auth()->id())->where('id', $storeId)->firstOrFail();
            abort_unless($store->enabled, 422, 'Selected store is disabled.');
            return [collect([$store]), false];
        }

        $stores = WoocommerceStore::where('userid', auth()->id())->where('enabled', true)->get();
        return [$stores, true];
    }

    private function client(WoocommerceStore $store)
    {
        return $this->clientBase($store->store_url, $store->consumer_key, $store->consumer_secret);
    }

    private function clientBase(string $storeUrl, string $ck, string $cs)
    {
        $base = rtrim($storeUrl, '/') . '/wp-json/wc/v3/';

        return Http::baseUrl($base)
            ->withBasicAuth($ck, $cs)
            ->acceptJson()
            ->timeout(30)
            ->retry(2, 250);
    }

    private function toMoney($val): ?string
    {
        if ($val === '' || $val === null) return null;
        // Normalize strings like "12.34" or "12" to decimal(15,2)
        return number_format((float)$val, 2, '.', '');
    }

    private function toBoolOrNull($val): ?bool
    {
        if (is_null($val)) return null;
        return filter_var($val, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? (bool)$val;
    }
}
