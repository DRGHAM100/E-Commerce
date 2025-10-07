@extends('client.layout.app')

@section('content')
        <main class="main">
        	<div class="page-header text-center" style="background-image: url('{{ url("/public/front/assets/images/page-header-bg.jpg") }}')">
        		<div class="container">
        			<h1 class="page-title">Shopping Cart<span>Shop</span></h1>
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Shop</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Shopping Cart</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content">
            	<div class="cart">
	                <div class="container">
	                	<div class="row">
                            @if(!count($content))
                            <div class="col-md-12 text-center">
                                <h4>Cart is empty!</h4>
                            </div>
                            @else
                                <div class="col-lg-9">
                                    <table class="table table-cart table-mobile">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Price</th>
                                                <th>Quantity</th>
                                                <th>Total</th>
                                                <th></th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach($content as $record)
                                            <tr>
                                                <td class="product-col">
                                                    <div class="product">
                                                        <figure class="product-media">
                                                            <a href="javascript:;">
                                                                <img src="{{ route('client.product.image', $record->attributes->image) }}" alt="Product image">
                                                            </a>
                                                        </figure>

                                                        <h3 class="product-title">
                                                            <a href="{{ route('client.products.show',$record->id) }}">{{ $record->name }}</a>
                                                        </h3><!-- End .product-title -->
                                                    </div><!-- End .product -->
                                                </td>
                                                <td class="price-col">${{ $record->price }}</td>
                                                <td class="quantity-col">
                                                    <div class="cart-product-quantity">
                                                        <input type="number" class="form-control cart-qty" value="{{ $record->quantity }}" min="1" max="10" step="1" data-decimals="0" data-id="{{ $record->id }}" required>
                                                    </div><!-- End .cart-product-quantity -->
                                                </td>
                                                <td class="total-col item-total">${{ number_format($record->price*$record->quantity,2,'.',',') }}</td>
                                                <td class="remove-col">
                                                    <button class="btn-remove" data-id="{{ $record->id }}">
                                                        <i class="icon-close"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table><!-- End .table table-wishlist -->
                                </div><!-- End .col-lg-9 -->
                                <aside class="col-lg-3">
                                    <div class="summary summary-cart">
                                        <h3 class="summary-title">Cart Total</h3><!-- End .summary-title -->

                                        <table class="table table-summary">
                                            <tbody>
                                                <tr class="summary-subtotal">
                                                    <td>Subtotal:</td>
                                                    <td id="sub-total">${{ $total }}</td>
                                                </tr><!-- End .summary-subtotal -->

                                                <tr class="summary-total">
                                                    <td>Total:</td>
                                                    <td id="grand-total">${{ $total }}</td>
                                                </tr><!-- End .summary-total -->
                                            </tbody>
                                        </table><!-- End .table table-summary -->

                                        <a href="{{ route('checkout') }}" class="btn btn-outline-primary-2 btn-order btn-block">PROCEED TO CHECKOUT</a>
                                    </div><!-- End .summary -->

                                    <a href="{{ route('client') }}" class="btn btn-outline-dark-2 btn-block mb-3"><span>CONTINUE SHOPPING</span><i class="icon-refresh"></i></a>
                                </aside><!-- End .col-lg-3 -->
                            @endif

	                	</div><!-- End .row -->
	                </div><!-- End .container -->
                </div><!-- End .cart -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->
@endsection
@push('script')
<script>
// Update QTY
$(document).on('change', '.cart-qty', function () {
    let qty = $(this).val();
    let id  = $(this).data('id');
    let row = $(this).closest('tr');

    $.ajax({
        url: "{{ route('cart.update') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            id: id,
            qty: qty
        },
        success: function (res) {
            if (res.status) {

                row.find('.item-total').text(`$${res.item_total}`);

                $('#sub-total').text("$"+res.grand_total);

                $('#grand-total').text("$"+res.grand_total);

                updateCartDropdown(res.cart, res.grand_total);

                row.find('.cart-qty').val(res.cart[id].quantity);
            }
        }
    });
});

</script>
@endpush
