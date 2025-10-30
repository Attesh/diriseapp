<!DOCTYPE html>
<html>
@php $logo = get_setting('header_logo'); @endphp

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Stock Alert Notification - Dirise Live Better</title>
</head>

<body style="
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    ">
    <br /><br />
    <div style="
        width: 80%;
        max-width: 600px;
        margin: 20px auto;
        background: #ffffff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
      ">
        <div style="
          text-align: center;
          padding-bottom: 20px;
          border-bottom: 2px solid #eee;
        ">
            <img src="{{ uploaded_asset($logo) }}" style="max-width: 150px" alt="Dirise Live Better" />
            <h2>Stock Alert Notification - Dirise Live Better</h2>
        </div>
        <div style="padding: 20px; font-size: 16px; color: #333">
            <p style="margin: 10px 0">Dear <strong>{{ $user_name }}</strong>,</p>
            <p style="margin: 10px 0">
                We wanted to inform you that the stock for
                <strong>{{ $product_name }}</strong> has reached the threshold level.
            </p>

            <div>
                <table role="presentation" cellpadding="0" cellspacing="0" width="100%"
                    style="border-collapse: collapse; border: 1px solid #eee">
                    <tr style="background: #fafafa">
                        <th align="left" style="
                  padding: 12px;
                  font-size: 14px;
                  color: #555;
                  border-bottom: 1px solid #eee;
                  width: 38%;
                ">
                            Field
                        </th>
                        <th align="left" style="
                  padding: 12px;
                  font-size: 14px;
                  color: #555;
                  border-bottom: 1px solid #eee;
                ">
                            Details
                        </th>
                    </tr>

                    <!-- Shop -->
                    <tr>
                        <td style="padding: 12px; border-bottom: 1px solid #eee">Store</td>
                        <td style="padding: 12px; border-bottom: 1px solid #eee">
                            <strong>{{ $product->shop->name }}</strong>
                        </td>
                    </tr>

                    <!-- Name -->
                    <tr>
                        <td style="padding: 12px; border-bottom: 1px solid #eee">Name</td>
                        <td style="padding: 12px; border-bottom: 1px solid #eee">
                            <strong>{{ $product_name }}</strong>
                        </td>
                    </tr>

                    <!-- Photo -->
                    <tr>
                        <td style="padding: 12px; border-bottom: 1px solid #eee">
                            Photo
                        </td>
                        <td style="padding: 12px; border-bottom: 1px solid #eee">
                            @if (isset($product->thumbnail_img))
                            <img src="{{ uploaded_asset($product->thumbnail_img) }}" alt="{{ $product_name }}" style="
                    max-width: 120px;
                    height: auto;
                    border: 1px solid #eee;
                    border-radius: 4px;
                  " />
                            @else
                            <img src="{{ static_asset('assets/img/placeholder.jpg') }}" alt="{{ $product_name }}" style="
                    max-width: 120px;
                    height: auto;
                    border: 1px solid #eee;
                    border-radius: 4px;
                  " />
                            @endif
                        </td>
                    </tr>

                    <!-- SKU + Barcode -->
                    <tr>
                        <td style="padding: 12px; border-bottom: 1px solid #eee">SKU</td>
                        <td style="padding: 12px; border-bottom: 1px solid #eee">
                            {{ $product->sku ?? '—' }}
                        </td>
                    </tr>

                    <!-- Current vs Low Stock (in table, as requested) -->
                    <tr>
                        <td style="padding: 12px; border-bottom: 1px solid #eee">
                            Current Stock
                        </td>
                        <td style="padding: 12px; border-bottom: 1px solid #eee">
                            <strong style="color: #d9534f">{{ $newStock }}</strong>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 12px; border-bottom: 1px solid #eee">
                            Low Stock Threshold
                        </td>
                        <td style="padding: 12px; border-bottom: 1px solid #eee">
                            <strong>{{ $product_low_stock_quantity }}</strong>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 12px">Product URL</td>
                        <td style="padding: 12px">
                            @if (isset($product->slug))
                            <a href="{{ url('product/' . $product->slug) }}" target="_blank"
                                style="color: #0b5ed7; text-decoration: none">View on Storefront</a>
                            @else
                            <span style="color: #999">—</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>

            <p style="margin: 10px 0">
                Please take immediate action to replenish the stock.
            </p>
            <p style="margin: 10px 0">Thank you,<br />Dirise Live Better</p>
        </div>
        <div style="
          margin-top: 20px;
          padding-top: 20px;
          text-align: center;
          border-top: 2px solid #eee;
          font-size: 14px;
          color: #777;
        ">
            <p>
                &copy; {{ date('Y') }}
                <a target="_blank" href="https://diriseapp.com">Dirise Live Better</a>. All rights reserved.
            </p>
        </div>
    </div>
    <br /><br />
</body>

</html>
