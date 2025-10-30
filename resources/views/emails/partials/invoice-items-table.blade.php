<table class="padding text-left small border-bottom">
    <thead>
        <tr class="gry-color" style="background: #eceff4;">
            <th width="35%">{{ translate('Product Name') }}</th>
            <th width="15%">{{ translate('Delivery Type') }}</th>
            <th width="10%">{{ translate('Qty') }}</th>
            <th width="15%">{{ translate('Unit Price') }}</th>
            <th width="10%">{{ translate('Tax') }}</th>
            <th width="15%" class="text-right">{{ translate('Total') }}</th>
        </tr>
    </thead>
    <tbody class="strong">
        @foreach ($order->orderDetails as $orderDetail)
            @if ($orderDetail->product != null)
                <tr>
                    <td>{{ $orderDetail->product->getTranslation('name') }} @if($orderDetail->variation) ({{ $orderDetail->variation }}) @endif</td>
                    <td>
                        @if ($order->shipping_type == 'home_delivery')
                            {{ translate('Home Delivery') }}
                        @elseif ($order->shipping_type == 'pickup_point' && $order->pickup_point)
                            {{ $order->pickup_point->getTranslation('name') }} ({{ translate('Pickup Point') }})
                        @endif
                    </td>
                    <td class="gry-color">{{ $orderDetail->quantity }}</td>
                    <td class="gry-color currency">{{ single_price($orderDetail->price/$orderDetail->quantity) }}</td>
                    <td class="gry-color currency">{{ single_price($orderDetail->tax/$orderDetail->quantity) }}</td>
                    <td class="text-right currency">{{ single_price($orderDetail->price + $orderDetail->tax) }}</td>
                </tr>
            @endif
        @endforeach
    </tbody>
</table>
