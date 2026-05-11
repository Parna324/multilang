<h2>Thanks for your order!</h2>
<p>Your order #{{ $order->id }} has been placed successfully.</p>

<p><strong>Total:</strong> ${{ number_format($order->total_amount, 2) }}</p>

<table width="100%" cellpadding="6" cellspacing="0" border="1" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th align="left">Product</th>
            <th align="left">Qty</th>
            <th align="left">Price</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product?->name ?? 'Product' }}</td>
                <td>{{ $item->quantity }}</td>
                <td>${{ number_format($item->price, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<p>We will notify you when your order ships.</p>
