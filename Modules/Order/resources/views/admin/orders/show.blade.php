@extends('admin.layout.app')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Order #{{ $order->id }} Details</h3>
            </div>
            <div class="col-sm-6 text-end">
                <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">Back to Orders</a>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        @include('admin.layout._messages')

        <!-- Customer & Order Info -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title">Customer & Order Information</h5>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-6"><strong>Name:</strong> {{ $order->first_name }} {{ $order->last_name }}</div>
                    <div class="col-md-6"><strong>Company:</strong> {{ $order->company_name ?? '-' }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6"><strong>Phone:</strong> {{ $order->phone }}</div>
                    <div class="col-md-6"><strong>Email:</strong> {{ $order->email }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6"><strong>Address:</strong> {{ $order->street_address }}, {{ $order->apartment }}, {{ $order->city }}, {{ $order->state }}, {{ $order->country }}, {{ $order->postcode }}</div>
                    <div class="col-md-6"><strong>Order Date:</strong> {{ $order->created_at->format('d M Y H:i') }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6"><strong>Status:</strong> {{ ucfirst($order->status) }}</div>
                    <div class="col-md-6">
                        <strong>Payment:</strong>
                        @if($order->is_paid)
                            <span class="badge bg-success">Paid</span>
                        @else
                            <span class="badge bg-danger">Not Paid</span>
                        @endif
                    </div>
                </div>
                @if($order->order_notes)
                <div class="row mb-2">
                    <div class="col-md-12"><strong>Notes:</strong> {{ $order->order_notes }}</div>
                </div>
                @endif
            </div>
        </div>

        <!-- Payment & Shipping Info -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title">Payment & Shipping</h5>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-4"><strong>Shipping Method:</strong> {{ $order->shipping?->name ?? '-' }}</div>
                    <div class="col-md-4"><strong>Shipping Amount:</strong> ${{ number_format($order->shipping_amount, 2) }}</div>
                    <div class="col-md-4"><strong>Discount:</strong> ${{ number_format($order->discount, 2) }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4"><strong>Subtotal:</strong> ${{ number_format($order->subtotal, 2) }}</div>
                    <div class="col-md-4"><strong>Total:</strong> ${{ number_format($order->total, 2) }}</div>
                    <div class="col-md-4"><strong>Coupon Code:</strong> {{ $order->coupon_code ?? '-' }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-12"><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) ?? '-' }}</div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title">Order Items</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Image</th>
                            <th>Color</th>
                            <th>Size</th>
                            <th>Size Amount</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->product->title ?? '-' }}</td>
                            <td>
                                @if($item->product->images->count() > 0)
                                    <img src="{{ route('client.product.image', $item->product->images()->where('is_primary', true)->first()->filename) }}" alt="Product Image" width="50">
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $item->color_name ?? '-' }}</td>
                            <td>{{ $item->size_name ?? '-' }}</td>
                            <td>{{ $item->size_name ? '$'.number_format($item->size_price, 2) : "-" }}</td>
                            <td>${{ number_format($item->product_price + ($item->size_price ?? 0), 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ number_format($item->total_price, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
