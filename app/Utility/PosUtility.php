<?php

namespace App\Utility;

use Mail;
use Session;
use App\Models\Cart;
use App\Models\City;
use App\Models\User;
use App\Models\Order;
use App\Models\State;
use App\Models\Address;
use App\Models\Country;
use App\Models\Product;
use App\Models\OrderDetail;
use Illuminate\Support\Str;
use App\Models\ProductStock;
use App\Models\ShopifyOrder;
use App\Models\WoocommerceOrder;
use App\Mail\InvoiceEmailManager;
use Illuminate\Support\Facades\Log;

class PosUtility
{
    public static function product_search($request_data)
    {
        // Initial product query with joins
        $product_query = ProductStock::query()
            ->join('products', 'product_stocks.product_id', '=', 'products.id');

        // Filter for seller-specific products if user is a seller
        if (auth()->user()->user_type == 'seller') {
            $product_query->where('products.user_id', auth()->user()->id);
        }

        // Base conditions
        $products = $product_query
            ->where('products.auction_product', 0)
            ->where('products.wholesale_product', 0)
            //->where('products.published', 1)
            //->where('products.approved', 1)
            ->select(
                'products.*',
                'product_stocks.id as stock_id',
                'product_stocks.variant',
                'product_stocks.price as stock_price',
                'product_stocks.qty as stock_qty',
                'product_stocks.image as stock_image',
            )
            ->groupBy('product_stocks.id') // Group by stock ID for aggregation
            ->orderBy('products.created_at', 'desc');

        // Filter by category if provided
        if ($request_data['category'] != null) {
            $arr = explode('-', $request_data['category']);
            if ($arr[0] == 'category') {
                $category_ids = CategoryUtility::children_ids($arr[1]);
                $category_ids[] = $arr[1];
                $products = $products->whereIn('products.category_id', $category_ids);
            }
        }

        // Filter by brand if provided
        if ($request_data['brand'] != null) {
            $products = $products->where('products.brand_id', $request_data['brand']);
        }

        // Filter by keyword in name if provided
        if ($request_data['keyword'] != null) {
            $products = $products->where(function ($query) use ($request_data) {
                $query->where('products.name', 'like', '%' . $request_data['keyword'] . '%');
                $query->orWhere('products.sku', 'like', '%' . $request_data['keyword'] . '%');
            });
        }

        // Filter by barcode if provided
        if ($request_data['barcode'] != null) {
            $products = $products->where(function ($query) use ($request_data) {
                $query->where('products.barcode', $request_data['barcode']);
            });
        }

        // Filter by seller ID if provided
        if ($request_data['seller_id'] != null) {
            $products = $products->where('products.user_id', $request_data['seller_id']);
        }

        // Paginate and return results
        return $products->paginate(200);
    }


    public static function get_shipping_address($request): array
    {
        if ($request->address_id != null) {
            $address = Address::findOrFail($request->address_id);
            $data['name'] = $address->user->name;
            $data['email'] = $address->user->email_walk_in_customer;
            $data['address'] = $address->address;
            $data['country'] = $address->country->name;
            $data['state'] = $address->state->name;
            $data['city'] = $address->city->name;
            $data['postal_code'] = $address->postal_code;
            $data['phone'] = $address->phone;
        } else {
            $data['name'] = $request->name;
            $data['email'] = $request->email;
            $data['address'] = $request->address;
            $data['country'] = Country::find($request->country_id)->name;
            $data['state'] = State::find($request->state_id)->name;
            $data['city'] = City::find($request->city_id)->name;
            $data['postal_code'] = $request->postal_code;
            $data['phone'] = $request->phone;
        }
// dd($data);
        return $data;
    }

    public static function addToCart($stockId, $userID, $temUserId)
    {
        $productStock = ProductStock::find($stockId);
        $product = $productStock->product;
        $quantity = $product->min_qty;

        if ($productStock->qty < $product->min_qty && $product->digital == 0) {
            return array(
                'success' => 0,
                'message' => translate("This product doesn't have enough stock for minimum purchase quantity ") . $product->min_qty
            );
        }

        $cart = Cart::firstOrNew([
            'variation' => $productStock->variant,
            'user_id' => $userID,
            'temp_user_id' => $temUserId,
            'product_id' => $product->id
        ]);

        if ($cart->exists) {
            if ($product->digital == 1) {
                return array(
                    'success' => 0,
                    'message' => translate("This product is alreday in the cart")
                );
            } else {
                $quantity = $cart->quantity + 1;
                if ($productStock->qty < $quantity) {
                    return array(
                        'success' => 0,
                        'message' => translate("This product doesn't have more stock.")
                    );
                }
            }
        }

        $price = CartUtility::get_price($product, $productStock, $quantity);
        $tax = CartUtility::tax_calculation($product, $price);
        CartUtility::save_cart_data($cart, $product, $price, $tax, $quantity);
        return array('success' => 1, 'message' => 'Added to cart successfully');
    }

    public static function updateCartItemQuantity($cart, $data)
    {
        $product = Product::find($cart->product_id);
        $product_stock = $product->stocks->where('variant', $cart->variation)->first();

        if ($product_stock->qty < $data['quantity']) {
            $response['success'] = 0;
            $response['message'] = translate("This product doesn't have more stock.");
        } else {
            $cart->quantity = $data['quantity'];
            $cart->save();
            $response['success'] = 1;
            $response['message'] = translate("Updated the item successfully.");
        }

        return $response;
    }

    public static function updateCartOnUserChange($data)
    {
        $userID = $data['userId'];
        $sessionUserId = Session::has('pos.user_id') ? Session::get('pos.user_id') : null;
        $sessionTemUserId = Session::has('pos.temp_user_id') ? Session::get('pos.temp_user_id') : null;
        $carts = get_pos_user_cart();

        // If user is selected but user not in session or Session user is not this user, set it to session
        if ($userID) {
            if ($carts) {
                self::updatePosUserCartData($carts, $userID, null);
            }

            if (!$sessionUserId || ($sessionUserId != $userID)) {
                Session::put('pos.user_id', $userID);
            }
            Session::forget('pos.temp_user_id');
        }

        // If user is not selected, and if session has not Temp user ID, get it or set it
        if (!$userID) {
            if (!$sessionTemUserId) {
                $sessionTemUserId = bin2hex(random_bytes(10));
                Session::put('pos.temp_user_id', $sessionTemUserId);
            }
            if ($carts) {
                self::updatePosUserCartData($carts, null, $sessionTemUserId);
            }
            Session::forget('pos.user_id');
        }
    }

    public static function updatePosUserCartData($carts, $userID, $tempUsderID)
    {
        foreach ($carts as $cartItem) {
            $userCartItem = Cart::where('user_id', $userID)->where('temp_user_id', $tempUsderID)->where('product_id', $cartItem->product_id)->where('variation', $cartItem->variation)->first();
            if ($userCartItem) {
                $quantity = $userCartItem->quantity + $cartItem->quantity;
                $product_qty = $cartItem->product->stocks()->where('variant', $cartItem->$cartItem)->first();
                $quantity = $product_qty > $quantity ? $product_qty : $quantity;

                $userCartItem->update(['quantity' => $quantity]);
                $cartItem->delete();
            } else {
                $cartItem->update(['user_id' => $userID, 'temp_user_id' => $tempUsderID]);
            }
        }
    }

    public static function orderStore($data)
    {
        $shippingInfo = $data['shippingInfo'];
        if ($shippingInfo == null || $shippingInfo['name'] == null || $shippingInfo['phone'] == null || $shippingInfo['address'] == null) {
            return array('success' => 0, 'message' => translate("Please Add Shipping Information."));
        } else {
            $carts = get_pos_user_cart($data['user_id'], $data['temp_usder_id']);
            if (count($carts) > 0) {
                $order = new Order();
                $userId = $data['user_id'];
                if ($userId == null) {
                    $order->guest_id = $carts[0]->temp_user_id;
                } else {
                    $order->user_id = $userId;
                }
                $order->shipping_address = json_encode($shippingInfo);

                $order->payment_type = $data['payment_type'];
                $order->delivery_viewed = '0';
                $order->payment_status_viewed = '0';
                $order->code = date('Ymd-His') . rand(10, 99);
                $order->date = strtotime('now');
                $order->payment_status = $data['payment_type'] != 'cash_on_delivery' ? 'paid' : 'unpaid';
                $order->payment_details = $data['payment_type'];
                $order->order_from = 'pos';

                if ($data['payment_type'] == 'offline_payment') {
                    if ($data['offline_trx_id'] == null) {
                        return array('success' => 0, 'message' => translate("Transaction ID cannot be null."));
                    }
                    $data['name'] = $data['offline_payment_method'];
                    $data['amount'] = $data['offline_payment_amount'];
                    $data['trx_id'] = $data['offline_trx_id'];
                    $data['photo'] = $data['offline_payment_proof'];
                    $order->manual_payment_data = json_encode($data);
                    $order->manual_payment = 1;
                }

                if ($order->save()) {
                    $subtotal = 0;
                    $tax = 0;
                    foreach ($carts as $key => $cartItem) {
                        $product_stock = $cartItem->product->stocks->where('variant', $cartItem['variation'])->first();
                        $product = $product_stock->product;
                        $product_variation = $product_stock->variant;

                        $subtotal += $cartItem['price'] * $cartItem['quantity'];
                        $tax += $cartItem['tax'] * $cartItem['quantity'];

                        if ($product->digital == 0) {
                            if ($cartItem['quantity'] > $product_stock->qty) {
                                $order->delete();
                                return array('success' => 0, 'message' => $product->name . ' (' . $product_variation . ') ' . translate(" just stock outs."));
                            } else {
                                $product_stock->qty -= $cartItem['quantity'];
                                $product_stock->save();
                            }
                        }

                        $order_detail = new OrderDetail;
                        $order_detail->order_id = $order->id;
                        $order_detail->seller_id = $product->user_id;
                        $order_detail->product_id = $product->id;
                        $order_detail->payment_status = $data['payment_type'] != 'cash_on_delivery' ? 'paid' : 'unpaid';
                        $order_detail->variation = $product_variation;
                        $order_detail->price = $cartItem['price'] * $cartItem['quantity'];
                        $order_detail->tax = $cartItem['tax'] * $cartItem['quantity'];
                        $order_detail->quantity = $cartItem['quantity'];
                        $order_detail->shipping_type = null;

                        if ($data['shippingCost'] >= 0) {
                            $order_detail->shipping_cost = $data['shippingCost'] / count($carts);
                        } else {
                            $order_detail->shipping_cost = 0;
                        }

                        $order_detail->save();

                        $product->num_of_sale++;
                        $product->save();
                    }

                    $order->grand_total = $subtotal + $tax + $data['shippingCost'];

                    if ($data['discount']) {
                        $order->grand_total -= $data['discount'];
                        $order->coupon_discount = $data['discount'];
                    }

                    $order->seller_id = $product->user_id;

                    do {
                        $code = 'TRK' . now()->format('ymd') . strtoupper(Str::random(6));
                        $taken = Order::where('tracking_code', $code)->exists()
                            || ShopifyOrder::where('tracking_code', $code)->exists()
                            || WoocommerceOrder::where('tracking_code', $code)->exists();
                    } while ($taken);

                    $order->tracking_code = $code;
                    $order->save();

                    $admin_products = array();
                    $seller_products = array();

                    foreach ($order->orderDetails as $key => $orderDetail) {
                        if ($orderDetail->product->added_by == 'admin') {
                            array_push($admin_products, $orderDetail->product->id);
                        } else {
                            $product_ids = array();
                            if (array_key_exists($orderDetail->product->user_id, $seller_products)) {
                                $product_ids = $seller_products[$orderDetail->product->user_id];
                            }
                            array_push($product_ids, $orderDetail->product->id);
                            $seller_products[$orderDetail->product->user_id] = $product_ids;
                        }
                    }

                    $emailView = 'emails.invoice-';

                    foreach ($seller_products as $key => $seller_product) {
                        // --- Seller(s) Email ---
                        try {
                            $sellers = $order->orderDetails->pluck('seller')->unique()->filter();
                            foreach ($sellers as $seller) {
                                if ($seller && $seller->email) {
                                    $sellerArray = [
                                        'view' => $emailView . 'seller',
                                        'subject' => translate('A new order has been placed for your product') . ' - ' . $order->code,
                                        'order' => $order,
                                        'seller' => $seller
                                    ];
                                    Mail::to($seller->email)->queue(new InvoiceEmailManager($sellerArray, $seller));
                                }
                            }
                        } catch (\Exception $e) {
                            Log::error('Failed to send seller order email', ['order_id' => $order->id, 'error' => $e->getMessage()]);
                        }
                    }

                    // --- Customer Email ---
                    try {
                        if (!empty($order->shipping_address)) {
                            $customerArray = [
                                'view' => $emailView . 'customer',
                                'subject' => translate('Your Order Confirmation') . ' - ' . $order->code,
                                'order' => $order,
                            ];
                            Mail::to(json_decode($order->shipping_address, true)['email'])->queue(new InvoiceEmailManager($customerArray));
                        }
                    } catch (\Exception $e) {
                        Log::error('Failed to send customer order email', ['email' => json_decode($order->shipping_address, true)['email'] ?? null, 'order_id' => $order->id, 'error' => $e->getMessage()]);
                    }

                    // --- Admin Email ---
                    try {
                        $adminEmail = get_setting('contact_email') ?? 'admin@example.com';
                        if (!empty($adminEmail)) {
                            $adminArray = [
                                'view' => $emailView . 'admin',
                                'subject' => translate('New Order Placed') . ' - ' . $order->code,
                                'order' => $order,
                            ];
                            Mail::to($adminEmail)->queue(new InvoiceEmailManager($adminArray));
                            Log::info('Order email sent to admin', ['email' => $adminEmail, 'order_id' => $order->id]);
                        }
                    } catch (\Exception $e) {
                        Log::error('Failed to send admin order email', ['order_id' => $order->id, 'error' => $e->getMessage()]);
                    }

                    Cart::where('user_id', $order->user_id)->orWhere('temp_user_id', $order->guest_id)->delete();

                    return array('success' => 1, 'message' => translate('Order Completed Successfully.'));
                } else {
                    return array('success' => 0, 'message' => translate('Please input customer information.'));
                }
            }
            return array('success' => 0, 'message' => translate("Please select a product."));
        }
    }
}
