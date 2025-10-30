<?php

namespace App\Http\Controllers\Seller;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\{ShopifyStore, ShopifyOrder, ShopifyProduct};
use App\Utility\ShopifyUtility;

class ShopifyController extends Controller
{

    // Page: stores list + connect form
    public function connectIndex()
    {
        $stores = ShopifyStore::where('user_id', auth()->id())->latest()->get();
        return view('seller.shopify.index', compact('stores'));
    }

    // Toggle enabled flag
    public function toggle(int $storeId)
    {
        $store = ShopifyStore::where('user_id', auth()->id())->findOrFail($storeId);
        $store->enabled = !$store->enabled;
        $store->save();

        return response()->json(['status'=>'ok','enabled'=>$store->enabled]);
    }

    // Save per-user store credentials (each user uses their own custom app)
    public function saveAccessToken(Request $request)
    {
        $attrs = $request->validate([
            'shop'          => 'required|string',
            'access_token'  => 'required|string',
            'api_version'   => 'nullable|string',
        ]);

        $store = ShopifyStore::updateOrCreate(
            ['shop' => $attrs['shop']],
            [
                'user_id'     => $request->user()->id ?? null,
                'access_token' => $attrs['access_token'],
                'api_version' => '2024-10',
                'enabled'     => true,
            ]
        );

        return response()->json(['status' => 'ok', 'store_id' => $store->id]);
    }

    // One-click full sync (bulk) for a store
    public function fullSync(Request $request, int $storeId)
    {
        $store = ShopifyStore::findOrFail($storeId);
        $p = ShopifyUtility::getProducts($store);
        $o = ShopifyUtility::getOrders($store);
        return response()->json(['products' => $p, 'orders' => $o]);
    }

    // Orders table view
    public function ordersIndex()
    {
        $orders = ShopifyOrder::where('userid', auth()->id())->latest('shopify_created_at')->paginate(20);
        return view('seller.shopify.orders', compact('orders'));
    }

    // List products with simple search
    public function productsIndex(\Illuminate\Http\Request $request)
    {
        $q = $request->string('q')->toString();
        $products = ShopifyProduct::where('userid', auth()->id())->with('store')
            ->when($q, function ($qb) use ($q) {
                $qb->where(function ($w) use ($q) {
                    $w->where('title', 'like', "%{$q}%")
                        ->orWhere('handle', 'like', "%{$q}%")
                        ->orWhere('vendor', 'like', "%{$q}%");
                });
            })
            ->latest('shopify_updated_at')
            ->paginate(25);

        return view('seller.shopify.products', compact('products', 'q'));
    }
}
