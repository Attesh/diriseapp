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
        {{-- Admin Invoice --}}
        <div style="background: #eceff4; padding: 1.5rem;">
            @include('emails.partials.invoice-logo')
            <table>
                <tr>
                    <td style="font-size: 1.2rem;" class="strong">{{ get_setting('site_name') }}</td>
                    <td class="text-right"></td>
                </tr>
                {{-- ...same as above --}}
            </table>
        </div>
        <div style="padding: 1.5rem;">
            <h2 style="color: #0090e7;">{{ translate('New Order Placed') }}</h2>
            <p style="margin: 8px 0 24px 0;">
                {{ translate('A new order has been placed on your store. Review the details below.') }}
            </p>
            @include('emails.partials.invoice-customer-details')
            <p class="small gry-color">
                <b>{{ translate('Payment Status:') }}</b> {{ ucfirst($order->payment_status) }} <br>
                <b>{{ translate('Shipping Method:') }}</b> {{ $order->shipping_type == 'home_delivery' ? translate('Home
                Delivery') : translate('Pickup Point') }}
            </p>
        </div>
        @include('emails.partials.invoice-items-table')
        @include('emails.partials.invoice-totals')
        <div style="padding: 1.5rem 1.5rem 0 1.5rem;">
            <p class="gry-color small">{{ translate('Please process the order promptly in your admin panel.') }}</p>
        </div>
    </div>
</body>

</html>
