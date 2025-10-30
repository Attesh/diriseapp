<div style="padding:0 1.5rem;">
    <table style="width: 40%;margin-left:auto;" class="text-right sm-padding small strong">
        <tbody>
            <tr>
                <th class="gry-color text-left">{{ translate('Sub Total') }}</th>
                <td class="currency">{{ single_price($order->orderDetails->sum('price')) }}</td>
            </tr>
            <tr>
                <th class="gry-color text-left">{{ translate('Shipping Cost') }}</th>
                <td class="currency">{{ single_price($order->orderDetails->sum('shipping_cost')) }}</td>
            </tr>
            <tr class="border-bottom">
                <th class="gry-color text-left">{{ translate('Total Tax') }}</th>
                <td class="currency">{{ single_price($order->orderDetails->sum('tax')) }}</td>
            </tr>
            <tr class="border-bottom">
                <th class="gry-color text-left">{{ translate('Coupon') }}</th>
                <td class="currency">{{ single_price($order->coupon_discount) }}</td>
            </tr>
            <tr>
                <th class="text-left strong">{{ translate('Grand Total') }}</th>
                <td class="currency">{{ single_price($order->grand_total) }}</td>
            </tr>
        </tbody>
    </table>
</div>
