<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        @import url('https://cdn.jsdelivr.net/gh/rodfersou/googlefontdirectory/dejavu-sans/DejaVuSans.ttf');

        body {
            font-family: 'DejaVu Sans', sans-serif;
        }
        @page {
            margin: 0;
            padding: 0;
        }
        * {
            margin: 0;
            padding: 0;
            line-height: 1.5;
            font-family: 'DejaVuSans', sans-serif;
            color: #333542;
        }
        .gry-color * {
            color: #878f9c;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .padding th, .padding td {
            padding: 0.7rem;
        }
        .border-bottom {
            border-bottom: 1px solid #eceff4;
        }
        .text-right {
            text-align: right;
        }
        .strong {
            font-weight: bold;
        }
        .status-unpaid {
            color: red;
            font-weight: bold;
        }
        .status-paid {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <table>
        <!-- Logo Section -->
        <tr>
            <td style="background: #eceff4; padding: 1.5rem;">
                <table style="width: auto;">
                    <tr>
                        <td style="padding-right: 5px; vertical-align: middle;">
                            <img src="{{ url('/public/uploads/all/x9pTF8qG211ASAX6Ax3KjAE7EvoDgeM4bkZ7MBvV.png') }}" height="40">
                        </td>
                        <td align="left" style="padding-left: 5px; font-size: 14px; font-weight: bold;">
                            DIRISE LIVE BETTER
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Header Info -->
        <tr>
            <td style="padding: 1.5rem;">
                <table class="padding">
                    <tr>
                        <td width="50%">
                            <strong>Date:</strong> {{ $data['date'] ?? 'N/A' }}<br>
                            <strong>Time:</strong> {{ $data['time'] ?? 'N/A' }}
                        </td>
                        <td width="50%" class="text-right">
                            <strong>Contract:</strong> {{ $data['contract'] ?? 'N/A' }}<br>
                            <strong>Status:</strong>
                            <span class="{{ $data['status'] == 'Unpaid' ? 'status-unpaid' : 'status-paid' }}">
                                {{ $data['status'] ?? 'N/A' }}
                            </span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Company Info -->
        <tr>
            <td style="padding: 0 1.5rem;">
                <table class="padding border-bottom">
                    <tr><td><strong>Bill To:</strong> {{ $data['billto'] ?? 'N/A' }}</td></tr>
                    <tr><td><strong>Authorized Signatory:</strong> {{ $data['authSignatory'] ?? 'N/A' }}</td></tr>
                    <tr><td><strong>Authorized To Sign:</strong> {{ $data['authToSign'] ?? 'N/A' }}</td></tr>
                    <tr><td><strong>Authorized to Issue In/Out:</strong> {{ $data['authIssue'] ?? 'N/A' }}</td></tr>
                    <tr><td><strong>Address:</strong> {{ $data['address'] ?? 'N/A' }}</td></tr>
                    <tr><td><strong>Email:</strong> {{ $data['email'] ?? 'N/A' }}</td></tr>
                    <tr><td><strong>Cell Phone:</strong> {{ $data['cellPhone'] ?? 'N/A' }}</td></tr>
                </table>
            </td>
        </tr>

        <!-- Products Table -->
        <tr>
            <td style="padding: 1.5rem;">
                <table class="padding border-bottom">
                    <thead>
                        <tr style="background: #eceff4;">
                            <th>Product Name</th>
                            <th>Delivery</th>
                            <th>Old Q</th>
                            <th>New Q</th>
                            <th>Stock</th>
                            <th>Sold</th>
                            <th>Value</th>
                            <th>Unit</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($data['products']))
                            @foreach ($data['products'] as $product)
                                <tr>
                                    <td>{{ $product['name'] ?? 'N/A' }}</td>
                                    <td>{{ $product['delivery'] ?? 'N/A' }}</td>
                                    <td>{{ $product['oldQ'] ?? '0' }}</td>
                                    <td>{{ $product['newQ'] ?? '0' }}</td>
                                    <td>{{ $product['stock'] ?? '0' }}</td>
                                    <td>{{ $product['sold'] ?? '0' }}</td>
                                    <td>{{ $product['value'] ?? '0.00' }}</td>
                                    <td>{{ $product['unit'] ?? '0' }}</td>
                                    <td>{{ $product['total'] ?? '0.00' }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="9" class="text-center">No products added</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </td>
        </tr>

        <!-- Totals Section -->
        <tr>
            <td style="padding: 1.5rem;">
                <table class="padding">
                    <tr>
                        <td width="50%">Sub Total</td>
                        <td width="50%" class="text-right">{{ number_format($data['subTotal'] ?? 0, 3) }} KWD</td>
                    </tr>
                    <tr>
                        <td>Shipping Cost</td>
                        <td class="text-right">{{ number_format($data['shippingCost'] ?? 0, 3) }} KWD</td>
                    </tr>
                    <tr>
                        <td>Coupon</td>
                        <td class="text-right">{{ number_format($data['coupon'] ?? 0, 3) }} KWD</td>
                    </tr>
                    <tr>
                        <td>Discount</td>
                        <td class="text-right">{{ number_format($data['discountAmount'] ?? 0, 3) }} KWD</td>
                    </tr>
                    <tr class="strong">
                        <td>Grand Total</td>
                        <td class="text-right">{{ number_format($data['grandTotal'] ?? 0, 3) }} KWD</td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="padding: 1.5rem; text-align: center;">
                1561 Sharia, Block 16, Al-Rai, Dirise Company for Logistics Services Evaluation, Tani in Red
            </td>
        </tr>

    </table>

</body>
</html>
