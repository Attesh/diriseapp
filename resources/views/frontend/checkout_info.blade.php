@extends('frontend.layouts.app')

@section('content')

    <!-- Steps -->
    <section class="pt-5 mb-4">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 mx-auto">
                    <div class="row gutters-5 sm-gutters-10">
                        <div class="col done">
                            <a href="{{ route('cart') }}">
                                <div class="text-center border border-bottom-6px p-2 text-success">
                                    <i class="la-3x mb-2 las la-shopping-cart"></i>
                                    <h3 class="fs-14 fw-600 d-none d-lg-block">{{ translate('1. My Cart') }}</h3>
                                </div>
                            </a>
                        </div>
                        <div class="col active">
                            <div class="text-center border border-bottom-6px p-2 text-primary">
                                <i class="la-3x mb-2 las la-credit-card cart-animate" style="margin-right: -100px; transition: 2s;"></i>
                                <h3 class="fs-14 fw-600 d-none d-lg-block">{{ translate('2. Checkout') }}
                                </h3>
                            </div>
                        </div>
                        <div class="col">
                            <div class="text-center border border-bottom-6px p-2">
                                <i class="la-3x mb-2 opacity-50 las la-check-circle"></i>
                                <h3 class="fs-14 fw-600 d-none d-lg-block opacity-50">{{ translate('3. Confirmation') }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Shipping Info -->
    <section class="mb-4 gry-bg">
        <div class="container text-left">

            <form class="form-default" id="checkout_form" data-toggle="validator" action="{{ route('checkout.payment') }}" role="form" method="POST">

                @csrf

                <div class="row">

                    <!-- Cart Summary -->
                    <div class="col-md-5 col-xl-4" id="cart_summary">
                        @include('frontend.' . get_setting('homepage_select') . '.partials.cart_summary')
                    </div>

                    <div class="col-md-7 col-xl-8">

                        <div class="border bg-white p-4 mb-4">

                            {{-- ========================================= --}}
                            {{-- ========= START ADDRESS INFO ============ --}}
                            {{-- ========================================= --}}

                            <!-- Additional Info -->
                            <div class="py-3 border-bottom-0">
                                <h3 class="fs-16 fw-700 text-dark mb-0">
                                    {{ translate('Enter Address') }}
                                </h3>
                            </div>

                            @if (Auth::check())
                                @foreach (Auth::user()->addresses as $key => $address)
                                    <div class="border mb-4">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <label class="aiz-megabox d-block bg-white mb-0">
                                                    <input type="radio" name="address_id" value="{{ $address->id }}"
                                                        @if ($address->set_default) checked @endif required>
                                                    <span class="d-flex p-3 aiz-megabox-elem border-0">
                                                        <!-- Checkbox -->
                                                        <span class="aiz-rounded-check flex-shrink-0 mt-1"></span>
                                                        <!-- Address -->
                                                        <span class="flex-grow-1 pl-3 text-left">
                                                            <div class="row">
                                                                <span
                                                                    class="fs-14 text-secondary col-3">{{ translate('Address') }}</span>
                                                                <span
                                                                    class="fs-14 text-dark fw-500 ml-2 col">{{ $address->address }}</span>
                                                            </div>
                                                            <div class="row">
                                                                <span
                                                                    class="fs-14 text-secondary col-3">{{ translate('Phone') }}</span>
                                                                <span
                                                                    class="fs-14 text-dark fw-500 ml-2 col">{{ $address->phone }}</span>
                                                            </div>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                            <!-- Edit Address Button -->
                                            <div class="col-md-4 p-3 text-right">
                                                <a class="btn btn-sm btn-secondary-base text-white mr-4 rounded-0 px-4"
                                                    onclick="edit_address('{{ $address->id }}')">{{ translate('Change') }}</a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                <input type="hidden" name="checkout_type" value="logged">
                                <!-- Add New Address -->
                                <div class="mb-5">
                                    <div class="border p-3 c-pointer text-center bg-light has-transition hov-bg-soft-light h-100 d-flex flex-column justify-content-center"
                                        onclick="add_new_address()">
                                        <i class="las la-plus la-2x mb-3"></i>
                                        <div class="alpha-7 fw-700">{{ translate('Add New Address') }}</div>
                                    </div>
                                </div>
                            @else
                                {{-- Guest Shipping a address --}}
                                @include('frontend.guest_shipping_info')
                            @endif

                            {{-- ========================================= --}}
                            {{-- =========== END ADDRESS INFO ============ --}}
                            {{-- ========================================= --}}

                            <hr>

                            {{-- ========================================= --}}
                            {{-- ========= START DELIVERY INFO =========== --}}
                            {{-- ========================================= --}}

                            @php
                                $admin_products = [];
                                $seller_products = [];
                                $admin_product_variation = [];
                                $seller_product_variation = [];
                                foreach ($carts as $key => $cartItem) {
                                    $product = get_single_product($cartItem['product_id']);

                                    if ($product->added_by == 'admin') {
                                        array_push($admin_products, $cartItem['product_id']);
                                        $admin_product_variation[] = $cartItem['variation'];
                                    } else {
                                        $product_ids = [];
                                        if (isset($seller_products[$product->user_id])) {
                                            $product_ids = $seller_products[$product->user_id];
                                        }
                                        array_push($product_ids, $cartItem['product_id']);
                                        $seller_products[$product->user_id] = $product_ids;
                                        $seller_product_variation[] = $cartItem['variation'];
                                    }
                                }

                                $pickup_point_list = [];
                                if (get_setting('pickup_point') == 1) {
                                    $pickup_point_list = get_all_pickup_points();
                                }
                            @endphp

                            <!-- Inhouse Products -->
                            @if (!empty($admin_products))
                                <div class="card mb-5 border-0 rounded-0 shadow-none">
                                    <div class="card-body p-0">
                                        <!-- Product List -->
                                        @php
                                            $physical = false;
                                        @endphp
                                        @foreach ($admin_products as $key => $cartItem)
                                            @php
                                                $product = get_single_product($cartItem);
                                                if ($product->digital == 0) {
                                                    $physical = true;
                                                }
                                            @endphp
                                        @endforeach
                                        <!-- Choose Delivery Type -->
                                        @if ($physical)
                                            <div class="row pt-3">
                                                <div class="col-md-6">
                                                    <h6 class="fs-14 fw-700 mt-3">{{ translate('Choose Delivery Type') }} <span class="text-danger">*</span></h6>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="row gutters-5">
                                                        <!-- Home Delivery -->
                                                        @if (get_setting('shipping_type') != 'carrier_wise_shipping')
                                                            <div class="py-2 py-lg-0 col-12 col-lg-6">
                                                                <label class="aiz-megabox d-block bg-white mb-0">
                                                                    <input type="radio"
                                                                        name="shipping_type_{{ get_admin()->id }}"
                                                                        value="home_delivery"
                                                                        onchange="show_pickup_point(this, 'admin');updateShippingPrice()"
                                                                        data-target=".pickup_point_id_admin" checked>
                                                                    <span class="d-flex aiz-megabox-elem rounded-0"
                                                                        style="padding: 0.75rem 1.2rem;">
                                                                        <span
                                                                            class="aiz-rounded-check flex-shrink-0 mt-1"></span>
                                                                        <span
                                                                            class="flex-grow-1 pl-3 fw-600">{{ translate('Home Delivery') }}</span>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                            <!-- Carrier -->
                                                        @else
                                                            <div class="py-2 py-lg-0 col-12 col-lg-6">
                                                                <label class="aiz-megabox d-block bg-white mb-0">
                                                                    <input type="radio"
                                                                        name="shipping_type_{{ get_admin()->id }}"
                                                                        value="carrier"
                                                                        onchange="show_pickup_point(this, 'admin');updateShippingPrice()"
                                                                        data-target=".pickup_point_id_admin" checked>
                                                                    <span class="d-flex aiz-megabox-elem rounded-0"
                                                                        style="padding: 0.75rem 1.2rem;">
                                                                        <span
                                                                            class="aiz-rounded-check flex-shrink-0 mt-1"></span>
                                                                        <span
                                                                            class="flex-grow-1 pl-3 fw-600">{{ translate('Carrier') }}</span>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        @endif
                                                        <!-- Local Pickup -->
                                                        @if ($pickup_point_list)
                                                            <div class="py-2 py-lg-0 col-12 col-lg-6">
                                                                <label class="aiz-megabox d-block bg-white mb-0">
                                                                    <input type="radio"
                                                                        name="shipping_type_{{ get_admin()->id }}"
                                                                        value="pickup_point"
                                                                        onchange="show_pickup_point(this, 'admin');updateShippingPrice()"
                                                                        data-target=".pickup_point_id_admin">
                                                                    <span class="d-flex aiz-megabox-elem rounded-0"
                                                                        style="padding: 0.75rem 1.2rem;">
                                                                        <span
                                                                            class="aiz-rounded-check flex-shrink-0 mt-1"></span>
                                                                        <span
                                                                            class="flex-grow-1 pl-3 fw-600">{{ translate('Local Pickup') }}</span>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <!-- Pickup Point List -->
                                                    @if ($pickup_point_list)
                                                        <div class="mt-3 pickup_point_id_admin d-none">
                                                            <select class="form-control aiz-selectpicker rounded-0"
                                                                name="pickup_point_id_{{ get_admin()->id }}"
                                                                data-live-search="true" onchange="updateShippingPrice()">
                                                                <option>{{ translate('Select your nearest pickup point') }}
                                                                </option>
                                                                @foreach ($pickup_point_list as $pick_up_point)
                                                                    <option value="{{ $pick_up_point->id }}"
                                                                        data-content="<span class='d-block'>
                                                                                    <span class='d-block fs-16 fw-600 mb-2'>{{ $pick_up_point->getTranslation('name') }}</span>
                                                                                    <span class='d-block opacity-50 fs-12'><i class='las la-map-marker'></i> {{ $pick_up_point->getTranslation('address') }}</span>
                                                                                    <span class='d-block opacity-50 fs-12'><i class='las la-phone'></i>{{ $pick_up_point->phone }}</span>
                                                                                </span>">
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Carrier Wise Shipping -->
                                            @if (get_setting('shipping_type') == 'carrier_wise_shipping')
                                                <div class="row pt-3 carrier_id_admin">
                                                    @foreach ($carrier_list as $carrier_key => $carrier)
                                                        <div class="col-md-12 mb-2">
                                                            <label class="aiz-megabox d-block bg-white mb-0">
                                                                <input type="radio" name="carrier_id_{{ get_admin()->id }}"
                                                                    value="{{ $carrier->id }}"
                                                                    @if ($carrier_key == 0) checked @endif onchange="updateShippingPrice()">
                                                                <span class="d-flex p-3 aiz-megabox-elem rounded-0">
                                                                    <span class="aiz-rounded-check flex-shrink-0 mt-1"></span>
                                                                    <span class="flex-grow-1 pl-3 fw-600">
                                                                        <img src="{{ uploaded_asset($carrier->logo) }}"
                                                                            alt="Image" class="w-50px img-fit">
                                                                    </span>
                                                                    <span
                                                                        class="flex-grow-1 pl-3 fw-700">{{ $carrier->name }}</span>
                                                                    <span
                                                                        class="flex-grow-1 pl-3 fw-600">{{ translate('Transit in') .
                                                                            '
                                                                                                                        ' .
                                                                            $carrier->transit_time }}</span>
                                                                    <span
                                                                        class="flex-grow-1 pl-3 fw-600">{{ single_price(carrier_base_price($carts, $carrier->id, get_admin()->id)) }}</span>
                                                                </span>
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Seller Products -->
                            @if (!empty($seller_products))
                                @foreach ($seller_products as $key => $seller_product)
                                    <div class="card mb-5 border-0 rounded-0 shadow-none">
                                        <div class="card-body p-0">
                                            <!-- Product List -->
                                            @php
                                                $physical = false;
                                            @endphp
                                            @foreach ($seller_product as $key2 => $cartItem)
                                                @php
                                                    $product = get_single_product($cartItem);
                                                    if ($product->digital == 0) {
                                                        $physical = true;
                                                    }
                                                @endphp
                                            @endforeach
                                            <!-- Choose Delivery Type -->
                                            @if ($physical)
                                                <div class="row pt-3">
                                                    <div class="col-md-6">
                                                        <h6 class="fs-14 fw-700 mt-3">{{ translate('Choose Delivery Type') }} <span class="text-danger">*</span>
                                                        </h6>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="row gutters-5">
                                                            <!-- Home Delivery -->
                                                            @if (get_setting('shipping_type') != 'carrier_wise_shipping')
                                                                <div class="col-6">
                                                                    <label class="aiz-megabox d-block bg-white mb-0">
                                                                        <input type="radio"
                                                                            name="shipping_type_{{ $key }}"
                                                                            value="home_delivery"
                                                                            onchange="show_pickup_point(this, {{ $key }});updateShippingPrice()"
                                                                            data-target=".pickup_point_id_{{ $key }}"
                                                                            checked>
                                                                        <span class="d-flex p-3 aiz-megabox-elem rounded-0"
                                                                            style="padding: 0.75rem 1.2rem;">
                                                                            <span
                                                                                class="aiz-rounded-check flex-shrink-0 mt-1"></span>
                                                                            <span
                                                                                class="flex-grow-1 pl-3 fw-600">{{ translate('Home Delivery') }}</span>
                                                                        </span>
                                                                    </label>
                                                                </div>
                                                                <!-- Carrier -->
                                                            @else
                                                                <div class="col-6">
                                                                    <label class="aiz-megabox d-block bg-white mb-0">
                                                                        <input type="radio"
                                                                            name="shipping_type_{{ $key }}"
                                                                            value="carrier"
                                                                            onchange="show_pickup_point(this, {{ $key }});updateShippingPrice()"
                                                                            data-target=".pickup_point_id_{{ $key }}"
                                                                            checked>
                                                                        <span class="d-flex p-3 aiz-megabox-elem rounded-0"
                                                                            style="padding: 0.75rem 1.2rem;">
                                                                            <span
                                                                                class="aiz-rounded-check flex-shrink-0 mt-1"></span>
                                                                            <span
                                                                                class="flex-grow-1 pl-3 fw-600">{{ translate('Carrier') }}</span>
                                                                        </span>
                                                                    </label>
                                                                </div>
                                                            @endif
                                                            <!-- Local Pickup -->
                                                            @if ($pickup_point_list)
                                                                <div class="col-6">
                                                                    <label class="aiz-megabox d-block bg-white mb-0">
                                                                        <input type="radio"
                                                                            name="shipping_type_{{ $key }}"
                                                                            value="pickup_point"
                                                                            onchange="show_pickup_point(this, {{ $key }});updateShippingPrice()"
                                                                            data-target=".pickup_point_id_{{ $key }}">
                                                                        <span class="d-flex p-3 aiz-megabox-elem rounded-0"
                                                                            style="padding: 0.75rem 1.2rem;">
                                                                            <span
                                                                                class="aiz-rounded-check flex-shrink-0 mt-1"></span>
                                                                            <span
                                                                                class="flex-grow-1 pl-3 fw-600">{{ translate('Local Pickup') }}</span>
                                                                        </span>
                                                                    </label>
                                                                </div>
                                                            @endif
                                                        </div>

                                                        <!-- Pickup Point List -->
                                                        @if ($pickup_point_list)
                                                            <div class="mt-4 pickup_point_id_{{ $key }} d-none">
                                                                <select class="form-control aiz-selectpicker rounded-0"
                                                                    name="pickup_point_id_{{ $key }}"
                                                                    data-live-search="true" onchange="updateShippingPrice()">
                                                                    <option>{{ translate('Select your nearest pickup point') }}
                                                                    </option>
                                                                    @foreach ($pickup_point_list as $pick_up_point)
                                                                        <option value="{{ $pick_up_point->id }}"
                                                                            data-content="<span class='d-block'>
                                                                                <span class='d-block fs-16 fw-600 mb-2'>{{ $pick_up_point->getTranslation('name') }}</span>
                                                                                <span class='d-block opacity-50 fs-12'><i class='las la-map-marker'></i> {{ $pick_up_point->getTranslation('address') }}</span>
                                                                                <span class='d-block opacity-50 fs-12'><i class='las la-phone'></i>{{ $pick_up_point->phone }}</span>
                                                                            </span>">
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>

                                                <!-- Carrier Wise Shipping -->
                                                @if (get_setting('shipping_type') == 'carrier_wise_shipping')
                                                    <div class="row pt-3 carrier_id_{{ $key }}">
                                                        @foreach ($carrier_list as $carrier_key => $carrier)
                                                            <div class="col-md-12 mb-2">
                                                                <label class="aiz-megabox d-block bg-white mb-0">
                                                                    <input type="radio"
                                                                        name="carrier_id_{{ $key }}"
                                                                        value="{{ $carrier->id }}"
                                                                        @if ($carrier_key == 0) checked @endif onchange="updateShippingPrice()">
                                                                    <span class="d-flex p-3 aiz-megabox-elem rounded-0">
                                                                        <span
                                                                            class="aiz-rounded-check flex-shrink-0 mt-1"></span>
                                                                        <span class="flex-grow-1 pl-3 fw-600">
                                                                            <img src="{{ uploaded_asset($carrier->logo) }}"
                                                                                alt="Image" class="w-50px img-fit">
                                                                        </span>
                                                                        <span
                                                                            class="flex-grow-1 pl-3 fw-600">{{ $carrier->name }}</span>
                                                                        <span
                                                                            class="flex-grow-1 pl-3 fw-600">{{ translate('Transit in') .
                                                                                '
                                                                                                                            ' .
                                                                                $carrier->transit_time }}</span>
                                                                        <span
                                                                            class="flex-grow-1 pl-3 fw-600">{{ single_price(carrier_base_price($carts, $carrier->id, $key)) }}</span>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            @endif

                            {{-- ========================================= --}}
                            {{-- =========== END DELIVERY INFO =========== --}}
                            {{-- ========================================= --}}

                            <hr>

                            {{-- ========================================= --}}
                            {{-- ========= START PAYMENT SELECT ========== --}}
                            {{-- ========================================= --}}

                            <input type="hidden" name="owner_id" value="{{ $carts[0]['owner_id'] }}">

                            <div class="py-3">

                                <!-- Additional Info -->
                                <div class="py-3 border-bottom-0">
                                    <h3 class="fs-16 fw-700 text-dark mb-0">
                                        {{ translate('Any additional info?') }}
                                    </h3>
                                </div>
                                <div class="form-group py-3">
                                    <textarea name="additional_info" rows="5" class="form-control rounded-0"
                                        placeholder="{{ translate('Type your text...') }}"></textarea>
                                </div>

                                <div class="py-3 border-bottom-0">
                                    <h3 class="fs-16 fw-700 text-dark mb-0">
                                        {{ translate('Select a payment option') }} <span class="text-danger">*</span>
                                    </h3>
                                </div>

                                <!-- Payment Options -->
                                <div class="py-3 text-center">
                                    <div class="row gutters-10">
                                        <!-- Paypal -->
                                        @if (get_setting('paypal_payment') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="paypal" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/paypal.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span class="d-block fw-600 fs-15">{{ translate('Paypal') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!--Stripe -->
                                        @if (get_setting('stripe_payment') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="stripe" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/stripe.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span class="d-block fw-600 fs-15">{{ translate('Stripe') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!--Stripe -->
                                        @if (get_setting('myfatoorah_payment') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="myfatoorah" class="online_payment" type="radio"
                                                        name="payment_option" checked required>
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/myfatoorah.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span class="d-block fw-600 fs-15">{{ translate('MyFatoorah') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!-- Mercadopago -->
                                        @if (get_setting('mercadopago_payment') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="mercadopago" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/mercadopago.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span
                                                                class="d-block fw-600 fs-15">{{ translate('Mercadopago') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!-- sslcommerz -->
                                        @if (get_setting('sslcommerz_payment') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="sslcommerz" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/sslcommerz.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span
                                                                class="d-block fw-600 fs-15">{{ translate('sslcommerz') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!-- instamojo -->
                                        @if (get_setting('instamojo_payment') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="instamojo" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/instamojo.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span
                                                                class="d-block fw-600 fs-15">{{ translate('Instamojo') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!-- razorpay -->
                                        @if (get_setting('razorpay') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="razorpay" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/rozarpay.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span
                                                                class="d-block fw-600 fs-15">{{ translate('Razorpay') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!-- paystack -->
                                        @if (get_setting('paystack') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="paystack" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/paystack.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span
                                                                class="d-block fw-600 fs-15">{{ translate('Paystack') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!-- voguepay -->
                                        @if (get_setting('voguepay') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="voguepay" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/vogue.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span
                                                                class="d-block fw-600 fs-15">{{ translate('VoguePay') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!-- payhere -->
                                        @if (get_setting('payhere') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="payhere" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/payhere.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span
                                                                class="d-block fw-600 fs-15">{{ translate('payhere') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!-- ngenius -->
                                        @if (get_setting('ngenius') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="ngenius" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/ngenius.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span
                                                                class="d-block fw-600 fs-15">{{ translate('ngenius') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!-- iyzico -->
                                        @if (get_setting('iyzico') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="iyzico" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/iyzico.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span
                                                                class="d-block fw-600 fs-15">{{ translate('Iyzico') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!-- nagad -->
                                        @if (get_setting('nagad') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="nagad" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/nagad.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span class="d-block fw-600 fs-15">{{ translate('Nagad') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!-- bkash -->
                                        @if (get_setting('bkash') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="bkash" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/bkash.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span class="d-block fw-600 fs-15">{{ translate('Bkash') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!-- aamarpay -->
                                        @if (get_setting('aamarpay') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="aamarpay" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/aamarpay.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span
                                                                class="d-block fw-600 fs-15">{{ translate('Aamarpay') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!-- authorizenet -->
                                        @if (get_setting('authorizenet') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="authorizenet" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/authorizenet.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span
                                                                class="d-block fw-600 fs-15">{{ translate('Authorize Net') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!-- payku -->
                                        @if (get_setting('payku') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="payku" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                        <img src="{{ static_asset('assets/img/cards/payku.png') }}"
                                                            class="img-fit mb-2">
                                                        <span class="d-block text-center">
                                                            <span class="d-block fw-600 fs-15">{{ translate('Payku') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!-- African Payment Getaway -->
                                        @if (addon_is_activated('african_pg'))
                                            <!-- flutterwave -->
                                            @if (get_setting('flutterwave') == 1)
                                                <div class="col-6 col-lg-4 col-xl-3">
                                                    <label class="aiz-megabox d-block mb-3">
                                                        <input value="flutterwave" class="online_payment" type="radio"
                                                            name="payment_option">
                                                        <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                            <img src="{{ static_asset('assets/img/cards/flutterwave.png') }}"
                                                                class="img-fit mb-2">
                                                            <span class="d-block text-center">
                                                                <span
                                                                    class="d-block fw-600 fs-15">{{ translate('flutterwave') }}</span>
                                                            </span>
                                                        </span>
                                                    </label>
                                                </div>
                                            @endif
                                            <!-- payfast -->
                                            @if (get_setting('payfast') == 1)
                                                <div class="col-6 col-lg-4 col-xl-3">
                                                    <label class="aiz-megabox d-block mb-3">
                                                        <input value="payfast" class="online_payment" type="radio"
                                                            name="payment_option">
                                                        <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                            <img src="{{ static_asset('assets/img/cards/payfast.png') }}"
                                                                class="img-fit mb-2">
                                                            <span class="d-block text-center">
                                                                <span
                                                                    class="d-block fw-600 fs-15">{{ translate('payfast') }}</span>
                                                            </span>
                                                        </span>
                                                    </label>
                                                </div>
                                            @endif
                                        @endif
                                        {{-- Asian Payment gateways --}}
                                        <!--paytm -->
                                        @if (addon_is_activated('paytm'))
                                            @if (get_setting('paytm_payment') == 1)
                                                <div class="col-6 col-lg-4 col-xl-3">
                                                    <label class="aiz-megabox d-block mb-3">
                                                        <input value="paytm" class="online_payment" type="radio"
                                                            name="payment_option">
                                                        <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                            <img src="{{ static_asset('assets/img/cards/paytm.jpg') }}"
                                                                class="img-fit mb-2">
                                                            <span class="d-block text-center">
                                                                <span
                                                                    class="d-block fw-600 fs-15">{{ translate('Paytm') }}</span>
                                                            </span>
                                                        </span>
                                                    </label>
                                                </div>
                                            @endif
                                            <!-- toyyibpay -->
                                            @if (get_setting('toyyibpay_payment') == 1)
                                                <div class="col-6 col-lg-4 col-xl-3">
                                                    <label class="aiz-megabox d-block mb-3">
                                                        <input value="toyyibpay" class="online_payment" type="radio"
                                                            name="payment_option">
                                                        <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                            <img src="{{ static_asset('assets/img/cards/toyyibpay.png') }}"
                                                                class="img-fit mb-2">
                                                            <span class="d-block text-center">
                                                                <span
                                                                    class="d-block fw-600 fs-15">{{ translate('ToyyibPay') }}</span>
                                                            </span>
                                                        </span>
                                                    </label>
                                                </div>
                                            @endif
                                            <!-- myfatoorah -->
                                            @if (get_setting('myfatoorah') == 1)
                                                <div class="col-6 col-lg-4 col-xl-3">
                                                    <label class="aiz-megabox d-block mb-3">
                                                        <input value="myfatoorah" class="online_payment" type="radio"
                                                            name="payment_option">
                                                        <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                            <img src="{{ static_asset('assets/img/cards/myfatoorah.png') }}"
                                                                class="img-fit mb-2">
                                                            <span class="d-block text-center">
                                                                <span
                                                                    class="d-block fw-600 fs-15">{{ translate('MyFatoorah') }}</span>
                                                            </span>
                                                        </span>
                                                    </label>
                                                </div>
                                            @endif
                                            <!-- khalti -->
                                            @if (get_setting('khalti_payment') == 1)
                                                <div class="col-6 col-lg-4 col-xl-3">
                                                    <label class="aiz-megabox d-block mb-3">
                                                        <input value="Khalti" class="online_payment" type="radio"
                                                            name="payment_option">
                                                        <span class="d-block aiz-megabox-elem p-3">
                                                            <img src="{{ static_asset('assets/img/cards/khalti.png') }}"
                                                                class="img-fluid mb-2">
                                                            <span class="d-block text-center">
                                                                <span
                                                                    class="d-block fw-600 fs-15">{{ translate('Khalti') }}</span>
                                                            </span>
                                                        </span>
                                                    </label>
                                                </div>
                                            @endif
                                            <!-- phonepe -->
                                            @if (get_setting('phonepe_payment') == 1)
                                                <div class="col-6 col-lg-4 col-xl-3">
                                                    <label class="aiz-megabox d-block mb-3">
                                                        <input value="phonepe" class="online_payment" type="radio"
                                                            name="payment_option">
                                                        <span class="d-block aiz-megabox-elem p-3">
                                                            <img src="{{ static_asset('assets/img/cards/phonepe.png') }}"
                                                                class="img-fluid mb-2">
                                                            <span class="d-block text-center">
                                                                <span
                                                                    class="d-block fw-600 fs-15">{{ translate('Phonepe') }}</span>
                                                            </span>
                                                        </span>
                                                    </label>
                                                </div>
                                            @endif
                                        @endif

                                        <!-- Paymob -->
                                        @if (get_setting('paymob_payment') == 1)
                                            <div class="col-6 col-lg-4 col-xl-3">
                                                <label class="aiz-megabox d-block mb-3">
                                                    <input value="paymob" class="online_payment" type="radio"
                                                        name="payment_option">
                                                    <span class="d-block aiz-megabox-elem p-3">
                                                        <img src="{{ static_asset('assets/img/cards/paymob.png') }}"
                                                            class="img-fluid mb-2">
                                                        <span class="d-block text-center">
                                                            <span
                                                                class="d-block fw-600 fs-15">{{ translate('Paymob') }}</span>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                        <!-- Cash Payment -->
                                        @if (get_setting('cash_payment') == 1)
                                            @php
                                                $digital = 0;
                                                $cod_on = 1;
                                                foreach ($carts as $cartItem) {
                                                    $product = get_single_product($cartItem['product_id']);
                                                    if ($product['digital'] == 1) {
                                                        $digital = 1;
                                                    }
                                                    if ($product['cash_on_delivery'] == 0) {
                                                        $cod_on = 0;
                                                    }
                                                }
                                            @endphp
                                            @if ($digital != 1 && $cod_on == 1)
                                                <div class="col-6 col-lg-4 col-xl-3">
                                                    <label class="aiz-megabox d-block mb-3">
                                                        <input value="cash_on_delivery" class="online_payment" type="radio"
                                                            name="payment_option">
                                                        <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                            <img src="{{ static_asset('assets/img/cards/cod.png') }}"
                                                                class="img-fit mb-2">
                                                            <span class="d-block text-center">
                                                                <span
                                                                    class="d-block fw-600 fs-15">{{ translate('Cash on Delivery') }}</span>
                                                            </span>
                                                        </span>
                                                    </label>
                                                </div>
                                            @endif
                                        @endif
                                        @if (Auth::check())
                                            <!-- Offline Payment -->
                                            @if (addon_is_activated('offline_payment'))
                                                @foreach (get_all_manual_payment_methods() as $method)
                                                    <div class="col-6 col-lg-4 col-xl-3">
                                                        <label class="aiz-megabox d-block mb-3">
                                                            <input value="{{ $method->heading }}" type="radio"
                                                                name="payment_option" class="offline_payment_option"
                                                                onchange="toggleManualPaymentData({{ $method->id }})"
                                                                data-id="{{ $method->id }}">
                                                            <span class="d-block aiz-megabox-elem rounded-0 p-3">
                                                                <img src="{{ uploaded_asset($method->photo) }}"
                                                                    class="img-fit mb-2">
                                                                <span class="d-block text-center">
                                                                    <span
                                                                        class="d-block fw-600 fs-15">{{ $method->heading }}</span>
                                                                </span>
                                                            </span>
                                                        </label>
                                                    </div>
                                                @endforeach

                                                @foreach (get_all_manual_payment_methods() as $method)
                                                    <div id="manual_payment_info_{{ $method->id }}" class="d-none">
                                                        @php echo $method->description @endphp
                                                        @if ($method->bank_info != null)
                                                            <ul>
                                                                @foreach (json_decode($method->bank_info) as $key => $info)
                                                                    <li>{{ translate('Bank Name') }} -
                                                                        {{ $info->bank_name }},
                                                                        {{ translate('Account Name') }} -
                                                                        {{ $info->account_name }},
                                                                        {{ translate('Account Number') }} -
                                                                        {{ $info->account_number }},
                                                                        {{ translate('Routing Number') }} -
                                                                        {{ $info->routing_number }}</li>
                                                                @endforeach
                                                            </ul>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            @endif
                                        @endif
                                    </div>

                                    <!-- Offline Payment Fields -->
                                    @if (addon_is_activated('offline_payment'))
                                        <div class="d-none mb-3 rounded border bg-white p-3 text-left">
                                            <div id="manual_payment_description">

                                            </div>
                                            <br>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label>{{ translate('Transaction ID') }} <span
                                                            class="text-danger">*</span></label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="text" class="form-control mb-3" name="trx_id"
                                                        id="trx_id" placeholder="{{ translate('Transaction ID') }}"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">{{ translate('Photo') }}</label>
                                                <div class="col-md-9">
                                                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text bg-soft-secondary font-weight-medium">
                                                                {{ translate('Browse') }}</div>
                                                        </div>
                                                        <div class="form-control file-amount">{{ translate('Choose image') }}
                                                        </div>
                                                        <input type="hidden" name="photo" class="selected-files">
                                                    </div>
                                                    <div class="file-preview box sm">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Wallet Payment -->
                                    @if (Auth::check() && get_setting('wallet_system') == 1)
                                        <div class="py-4 px-4 text-center bg-soft-secondary-base mt-4">
                                            <div class="fs-14 mb-3">
                                                <span class="opacity-80">{{ translate('Or, Your wallet balance :') }}</span>
                                                <span class="fw-700">{{ single_price(Auth::user()->balance) }}</span>
                                            </div>
                                            @if (Auth::user()->balance < $total)
                                                <button type="button" class="btn btn-secondary" disabled>
                                                    {{ translate('Insufficient balance') }}
                                                </button>
                                            @else
                                                <button type="button" onclick="use_wallet()"
                                                    class="btn btn-primary fs-14 fw-700 px-5 rounded-0">
                                                    {{ translate('Pay with wallet') }}
                                                </button>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <!-- Agree Box -->
                                <div class="pt-3 px-4 fs-14">
                                    <label class="aiz-checkbox">
                                        <input type="checkbox" required id="agree_checkbox" required>
                                        <span class="aiz-square-check"></span>
                                        <span>{{ translate('I agree to the') }}</span>
                                    </label>
                                    <a href="{{ route('terms') }}"
                                        class="fw-700">{{ translate('terms and conditions') }}</a>,
                                    <a href="{{ route('returnpolicy') }}"
                                        class="fw-700">{{ translate('return policy') }}</a> &
                                    <a href="{{ route('privacypolicy') }}"
                                        class="fw-700">{{ translate('privacy policy') }}</a>
                                </div>

                                <div class="row align-items-center pt-3 px-4 mb-4">

                                    <!-- Return to shop -->
                                    <div class="col-6">
                                        <a href="{{ route('home') }}" class="btn btn-link fs-14 fw-700 px-0">
                                            <i class="las la-arrow-left fs-16"></i>
                                            {{ translate('Return to shop') }}
                                        </a>
                                    </div>

                                    <!-- Complete Ordert -->
                                    <div class="col-6 text-right">
                                        <button type="submit" class="btn btn-primary fs-14 fw-700 rounded-0 px-4" id="completeOrder">{{ translate('Complete Order') }}</button>
                                    </div>
                                </div>
                            </div>

                            {{-- ========================================= --}}
                            {{-- =========== END PAYMENT SELECT ========== --}}
                            {{-- ========================================= --}}

                        </div>
                    </div>

                </div>
            </form>
        </div>
    </section>

@endsection

@section("childscript")
    <script type="text/javascript">

        function updateShippingPrice(){

            let formData = $('#checkout_form').serialize();

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                method: "POST",
                url: "{{ route('checkout.update-cart-summary') }}",
                data: formData,
                success: function(data) {
                    $("#cart_summary").html(data.html);
                }
            });
        }

        function show_pickup_point(el, type) {
            var value = $(el).val();
            var target = $(el).data('target');

            if (value == 'home_delivery' || value == 'carrier') {
                if (!$(target).hasClass('d-none')) {
                    $(target).addClass('d-none');
                }
                $('.carrier_id_' + type).removeClass('d-none');
            } else {
                $(target).removeClass('d-none');
                $('.carrier_id_' + type).addClass('d-none');
            }
        }
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $(".online_payment").click(function() {
                $('#manual_payment_description').parent().addClass('d-none');
            });
            toggleManualPaymentData($('input[name=payment_option]:checked').data('id'));
        });

        var minimum_order_amount_check = {{ get_setting('minimum_order_amount_check') == 1 ? 1 : 0 }};
        var minimum_order_amount =
            {{ get_setting('minimum_order_amount_check') == 1 ? get_setting('minimum_order_amount') : 0 }};

        function use_wallet() {
            $('input[name=payment_option]').val('wallet');
            if ($('#agree_checkbox').is(":checked")) {
                ;
                if (minimum_order_amount_check && $('#sub_total').val() < minimum_order_amount) {
                    AIZ.plugins.notify('danger',
                        '{{ translate('You order amount is less then the minimum order amount') }}');
                } else {
                    $('#checkout-form').submit();
                }
            } else {
                AIZ.plugins.notify('danger', '{{ translate('You need to agree with our policies') }}');
            }
        }

        function toggleManualPaymentData(id) {
            if (typeof id != 'undefined') {
                $('#manual_payment_description').parent().removeClass('d-none');
                $('#manual_payment_description').html($('#manual_payment_info_' + id).html());
            }
        }

        $(document).on("click", "#coupon-apply", function() {
            var data = new FormData($('#apply-coupon-form')[0]);

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                method: "POST",
                url: "{{ route('checkout.apply_coupon_code') }}",
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data, textStatus, jqXHR) {
                    AIZ.plugins.notify(data.response_message.response, data.response_message.message);
                    $("#cart_summary").html(data.html);
                }
            })
        });

        $(document).on("click", "#coupon-remove", function() {
            var data = new FormData($('#remove-coupon-form')[0]);

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                method: "POST",
                url: "{{ route('checkout.remove_coupon_code') }}",
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data, textStatus, jqXHR) {
                    $("#cart_summary").html(data);
                }
            })
        })
    </script>

@endsection

@section('modal')
    <!-- Address Modal -->
    @if (Auth::check())
        @include('frontend.' . get_setting('homepage_select') . '.partials.address_modal')
    @endif
@endsection
