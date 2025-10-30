<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subject }}</title>
    <meta http-equiv="Content-Type" content="text/html;" />
    <meta charset="UTF-8">
    <style media="all">
        @font-face {
            font-family: 'Roboto';
            src: url("{{ static_asset('fonts/Roboto-Regular.ttf') }}") format("truetype");
            font-weight: normal;
            font-style: normal;
        }

        * {
            margin: 0;
            padding: 0;
            line-height: 1.3;
            font-family: 'Roboto';
            color: #333542;
        }

        body {
            font-size: .875rem;
        }

        .gry-color *,
        .gry-color {
            color: #878f9c;
        }

        table {
            width: 100%;
        }

        table th {
            font-weight: normal;
        }

        table.padding th {
            padding: .5rem .7rem;
        }

        table.padding td {
            padding: .7rem;
        }

        table.sm-padding td {
            padding: .2rem .7rem;
        }

        .border-bottom td,
        .border-bottom th {
            border-bottom: 1px solid #eceff4;
        }

        .text-left {
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .small {
            font-size: .85rem;
        }

        .currency {}
    </style>
</head>

<body>
    <div>

        @php $shipping_address = json_decode($order->shipping_address); @endphp

        {{-- Seller Invoice --}}
        <div style="background: #eceff4; padding: 1.5rem;">
            @include('emails.partials.invoice-logo')
            <table>
                <tr>
                    <td style="font-size: 1.2rem;" class="strong">{{ get_setting('site_name') }}</td>
                    <td class="text-right"></td>
                </tr>
                <tr>
                    <td class="gry-color small">{{ get_setting('contact_address') }}</td>
                    <td class="text-right"></td>
                </tr>
                <tr>
                    <td class="gry-color small">{{ translate('Email') }}: {{ get_setting('contact_email') }}</td>
                    <td class="text-right small">
                        <span class="gry-color small">{{ translate('Order ID') }}:</span> <span class="strong">{{
                            $order->code }}</span>
                    </td>
                </tr>
                <tr>
                    <td class="gry-color small">{{ translate('Phone') }}: {{ get_setting('contact_phone') }}</td>
                    <td class="text-right small">
                        <span class="gry-color small">{{ translate('Order Date') }}:</span> <span class="strong">{{
                            date('d-m-Y', $order->date) }}</span>
                    </td>
                </tr>
            </table>
        </div>
        <div style="padding: 1.5rem;">
            <h2 style="color: #fc9400;">{{ translate('You Have a New Order!') }}</h2>
            <p style="margin: 8px 0 24px 0;">
                {{ translate('An order containing your product(s) has been placed. Please find the details below for
                fulfillment.') }}
            </p>
            @include('emails.partials.invoice-customer-details')
        </div>
        <table class="padding text-left small border-bottom">
            <thead>
                <tr class="gry-color" style="background: #eceff4;">
                    <th width="35%">{{ translate('Product Name') }}</th>
                    <th width="10%">{{ translate('Qty') }}</th>
                    <th width="15%">{{ translate('Unit Price') }}</th>
                    <th width="10%">{{ translate('Tax') }}</th>
                    <th width="15%" class="text-right">{{ translate('Total') }}</th>
                </tr>
            </thead>
            <tbody class="strong">
                @foreach ($order->orderDetails as $orderDetail)
                @if ($orderDetail->product != null && $orderDetail->seller_id == $seller->id)
                <tr>
                    <td>{{ $orderDetail->product->getTranslation('name') }} @if($orderDetail->variation) ({{
                        $orderDetail->variation }}) @endif</td>
                    <td class="gry-color">{{ $orderDetail->quantity }}</td>
                    <td class="gry-color currency">{{ single_price($orderDetail->price/$orderDetail->quantity) }}</td>
                    <td class="gry-color currency">{{ single_price($orderDetail->tax/$orderDetail->quantity) }}</td>
                    <td class="text-right currency">{{ single_price($orderDetail->price + $orderDetail->tax) }}</td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
        <div style="padding: 1.5rem 1.5rem 0 1.5rem;">
            <p class="gry-color small">
                {{ translate('Please ship the above items as soon as possible. For questions, contact the buyer at:') }}
                <br>
                <b>{{ $shipping_address->name }}</b>, {{ $shipping_address->phone }}, {{ $shipping_address->email }}
            </p>
        </div>
    </div>
</body>

</html>
