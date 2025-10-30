<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ translate('INVOICE') }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta charset="UTF-8">
    <style media="all">
        @page {
            margin: 0;
            padding: 0;
        }

        body {
            font-size: 0.875rem;
            font-family: '{{ $font_family }}';
            font-weight: normal;
            direction: {{ $direction }};
            text-align: {{ $text_align }};
            padding: 0;
            margin: 0;
        }

        .gry-color *,
        .gry-color {
            color: #000;
        }

        table {
            width: 100%;
        }

        table th {
            font-weight: normal;
        }

        table.padding th {
            padding: .25rem .7rem;
        }

        table.padding td {
            padding: .25rem .7rem;
        }

        table.sm-padding td {
            padding: .1rem .7rem;
        }

        .border-bottom td,
        .border-bottom th {
            border-bottom: 1px solid #eceff4;
        }

        .text-left {
            text-align: {{ $text_align }};
        }

        .text-right {
            text-align: {{ $not_text_align }};
        }
    </style>
</head>

<body>

    @foreach ($orders as $order)
        @php
        $removedXML = '<?xml version="1.0" encoding="UTF-8"@endphp';
$logo = get_setting('header_logo');
// shipping address should be a JSON string in AIZ format
$shipping_address = is_string($order->shipping_address)
    ? json_decode($order->shipping_address)
    : (object) ($order->shipping_address ?? []);
// AIZ often keeps UNIX seconds in $order->date
$_date = is_numeric($order->date ?? null)
    ? (int) $order->date
    : strtotime((string) ($order->created_at ?? 'now'));
?>

        <div>
            <div style="background: #eceff4;padding: 1rem;">
                <table>
                    <tr>
                        <td>
                            @if ($logo != null)
                                <img src="{{ uploaded_asset($logo) }}" height="30" style="display:inline-block;">
                            @else
                                <img src="{{ static_asset('assets/img/logo.png') }}" height="30"
                                    style="display:inline-block;">
                            @endif
                        </td>
                        <td style="font-size: 1.5rem;" class="text-right strong">{{ translate('INVOICE') }}</td>
                    </tr>
                </table>
                <table>
                    <tr>
                        <td style="font-size: 1rem;" class="strong">{{ get_setting('site_name') }}</td>
                        <td class="text-right"></td>
                    </tr>
                    <tr>
                        <td class="gry-color small">{{ get_setting('contact_address') }}</td>
                        <td class="text-right"></td>
                    </tr>
                    <tr>
                        <td class="gry-color small">{{ translate('Email') }}: {{ get_setting('contact_email') }}</td>
                        <td class="text-right small">
                            <span class="gry-color small">{{ translate('Order ID') }}:</span>
                            <span class="strong">{{ $order->code }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="gry-color small">{{ translate('Phone') }}: {{ get_setting('contact_phone') }}</td>
                        <td class="text-right small">
                            <span class="gry-color small">{{ translate('Order Date') }}:</span>
                            <span class="strong">{{ date('d-m-Y', $_date) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="gry-color small"></td>
                        <td class="text-right small">
                            <span class="gry-color small">{{ translate('Payment method') }}:</span>
                            <span
                                class="strong">{{ translate(ucfirst(str_replace('_', ' ', $order->payment_type ?? ''))) }}</span>
                        </td>
                    </tr>
                </table>
            </div>

            <div style="padding: 1rem;padding-bottom: 0">
                <table>
                    <tr>
                        <td class="strong small gry-color">{{ translate('Bill to') }}:</td>
                    </tr>
                    <tr>
                        <td class="strong">{{ $shipping_address->name ?? '' }}</td>
                    </tr>
                    <tr>
                        <td class="gry-color small">
                            {{ $shipping_address->address ?? '' }},
                            {{ $shipping_address->city ?? '' }},
                            @if (isset($shipping_address->state) && $shipping_address->state)
                                {{ $shipping_address->state }} -
                            @endif
                            {{ $shipping_address->postal_code ?? '' }},
                            {{ $shipping_address->country ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="gry-color small">{{ translate('Email') }}: {{ $shipping_address->email ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="gry-color small">{{ translate('Phone') }}: {{ $shipping_address->phone ?? '' }}
                        </td>
                    </tr>
                </table>
            </div>

            <div style="padding: 1rem;">
                <table class="padding text-left small border-bottom">
                    <thead>
                        <tr class="gry-color" style="background: #eceff4;">
                            <th width="35%" class="text-left">{{ translate('Product Name') }}</th>
                            <th width="15%" class="text-left">{{ translate('Delivery Type') }}</th>
                            <th width="10%" class="text-left">{{ translate('Qty') }}</th>
                            <th width="15%" class="text-left">{{ translate('Unit Price') }}</th>
                            <th width="10%" class="text-left">{{ translate('Tax') }}</th>
                            <th width="15%" class="text-right">{{ translate('Total') }}</th>
                        </tr>
                    </thead>
                    <tbody class="strong">
                        @foreach ($order->orderDetails as $orderDetail)
                            @php
                                // derive name, sku, variation, qty, unit, tax, line total
                                $pname = $orderDetail->product->name ?? ($orderDetail->name ?? 'Item');
                                $variation = $orderDetail->variation ?? null;
                                $qty = (int) ($orderDetail->quantity ?? ($orderDetail->qty ?? 1));

                                // sku (your original code expects json on stocks->first())
                                $sku = null;
                                try {
                                    if (isset($orderDetail->product->stocks)) {
                                        $first = $orderDetail->product->stocks->first();
                                        if (is_string($first)) {
                                            $decoded = @json_decode($first, true);
                                        } else {
                                            $decoded = is_array($first)
                                                ? $first
                                                : @json_decode(json_encode($first), true);
                                        }
                                        $sku = $decoded['sku'] ?? null;
                                    }
                                } catch (\Throwable $e) {
                                    $sku = null;
                                }

                                $line_price = (float) ($orderDetail->price ?? 0); // ex-tax
                                $line_tax = (float) ($orderDetail->tax ?? 0);
                                $unit = $qty > 0 ? $line_price / $qty : 0;
                            @endphp

                            <tr>
                                <td>
                                    {{ $pname }} @if ($variation)
                                        ({{ $variation }})
                                    @endif
                                    @if ($sku)
                                        <br><small>{{ translate('SKU') }}: {{ $sku }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if (($order->shipping_type ?? null) === 'home_delivery')
                                        {{ translate('Home Delivery') }}
                                    @elseif(($order->shipping_type ?? null) === 'pickup_point')
                                        @if (!empty($order->pickup_point))
                                            {{ $order->pickup_point->getTranslation('name') ?? ($order->pickup_point->name ?? '') }}
                                            ({{ translate('Pickup Point') }})
                                        @else
                                            {{ translate('Pickup Point') }}
                                        @endif
                                    @elseif(($order->shipping_type ?? null) === 'carrier')
                                        @if (!empty($order->carrier))
                                            {{ $order->carrier->name ?? translate('Carrier') }}
                                            @if (!empty($order->carrier->transit_time))
                                                <br>{{ translate('Transit Time') . ' - ' . $order->carrier->transit_time }}
                                            @endif
                                        @else
                                            {{ translate('Carrier') }}
                                        @endif
                                    @else
                                        {{ translate('Home Delivery') }}
                                    @endif
                                </td>
                                <td class="">{{ $qty }}</td>
                                <td class="currency">{{ single_price($unit) }}</td>
                                <td class="currency">{{ single_price($qty ? $line_tax / $qty : 0) }}</td>
                                <td class="text-right currency">{{ single_price($line_price + $line_tax) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @php
                $sub = (float) $order->orderDetails->sum('price');
                $shipC = (float) $order->orderDetails->sum('shipping_cost');
                $taxT = (float) $order->orderDetails->sum('tax');
                $disc = (float) ($order->coupon_discount ?? 0);
                $grand = (float) ($order->grand_total ?? $sub - $disc + $taxT + $shipC);
            @endphp

            <div style="padding:0 1.5rem;">
                <table class="text-right sm-padding small strong">
                    <thead>
                        <tr>
                            <th width="60%"></th>
                            <th width="40%"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-left">
                                {!! str_replace($removedXML, '', QrCode::size(100)->generate($order->code)) !!}
                            </td>
                            <td>
                                <table class="text-right sm-padding small strong">
                                    <tbody>
                                        <tr>
                                            <th class="gry-color text-left">{{ translate('Sub Total') }}</th>
                                            <td class="currency">{{ single_price($sub) }}</td>
                                        </tr>
                                        <tr>
                                            <th class="gry-color text-left">{{ translate('Shipping Cost') }}</th>
                                            <td class="currency">{{ single_price($shipC) }}</td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th class="gry-color text-left">{{ translate('Total Tax') }}</th>
                                            <td class="currency">{{ single_price($taxT) }}</td>
                                        </tr>
                                        <tr class="border-bottom">
                                            <th class="gry-color text-left">{{ translate('Coupon Discount') }}</th>
                                            <td class="currency">{{ single_price($disc) }}</td>
                                        </tr>
                                        <tr>
                                            <th class="text-left strong">{{ translate('Grand Total') }}</th>
                                            <td class="currency">{{ single_price($grand) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>

        @if (!$loop->last)
            <pagebreak />
        @endif
    @endforeach

</body>

</html>
