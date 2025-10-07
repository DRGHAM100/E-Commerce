<br>
<h6>Order #{{ $order->id }}</h6>
<p>Status: <strong>{{ ucfirst($order->status) }}</strong></p>
<p>Order Date: {{ $order->created_at->format('M d, Y H:i') }}</p>
<p>Payment Method: {{ $order->payment_method ?? 'N/A' }}</p>
<p>Shipping Address:</p>
<address>
    {{ $order->first_name }} {{ $order->last_name }}<br>
    {{ $order->company_name }}<br>
    {{ $order->street_address }}, {{ $order->city }}<br>
    {{ $order->state }}, {{ $order->country }} - {{ $order->postcode }}<br>
    Phone: {{ $order->phone }}<br>
    Email: {{ $order->email }}
</address>

<hr>
<h6>Items</h6>
<table class="table table-sm table-hover">
    <thead>
        <tr>
            <th>Product</th>
            <th>Color</th>
            <th>Size</th>
            <th>Qty</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->items as $item)
        <tr>
            <td>
                <img width="70" id="product-zoom" src="{{ route('client.product.image', $item->product->images()->where('is_primary', true)->first()->filename) }}" data-zoom-image="{{ route('client.product.image', $item->product->images()->where('is_primary', true)->first()->filename) }}" alt="product image" style="margin:auto" />
                {{ $item->product->title }}
            </td>
            <td>{{ $item->color_name ?? '-' }}</td>
            <td>{{ $item->size_name ?? '-' }}</td>
            <td>{{ $item->quantity }}</td>
            <td>${{ number_format($item->total_price, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<hr>
<h6>Summary</h6>
<p>Subtotal: ${{ number_format($order->subtotal,2) }}</p>
<p>Shipping: ${{ number_format($order->shipping_amount,2) }}</p>
<p>Discount: ${{ number_format($order->discount,2) }}</p>
<p><strong>Total: ${{ number_format($order->total,2) }}</strong></p>
<p>Paid: {{ $order->is_paid ? 'Yes' : 'No' }}</p>
