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
        {{-- Customer Invoice --}}
        <div style="background: #eceff4; padding: 1.5rem;">
            {{-- Logo & Branding --}}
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
        <p>
            You can track your order here:  
            <a href="{{ url('/track-your-order?order_track=' . urlencode($order->code)) }}" target="_blank" style="color: #1a73e8; text-decoration: underline;">
                Track Your Order
            </a>
        </p>
        <div style="padding: 1.5rem;">
            <h2 style="color: #02c775;">{{ translate('Thank you for your order!') }}</h2>
            <p style="margin: 8px 0 24px 0;">{{ translate('Your payment has been received. Here are your order
                details:') }}</p>
            @include('emails.partials.invoice-customer-details')
        </div>
        @include('emails.partials.invoice-items-table')
        @include('emails.partials.invoice-totals')
        <div style="padding: 1.5rem 1.5rem 0 1.5rem;">
            <p class="gry-color small">{{ translate('If you have any questions or need support, please contact us at')
                }} <strong>{{ get_setting('contact_email') }}</strong> or call <strong>{{ get_setting('contact_phone')
                    }}</strong>.</p>
        </div>
    </div>
</body>

</html>
