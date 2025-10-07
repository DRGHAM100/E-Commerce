@extends('client.layout.app')

@section('content')
 <main class="main">
        	<div class="page-header text-center" style="background-image: url('{{ url("/public/front/assets/images/page-header-bg.jpg") }}')">
        		<div class="container">
        			<h1 class="page-title">Checkout<span>Shop</span></h1>
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Shop</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content">
            	<div class="checkout">
	                <div class="container">
            			<form id="placeOrderForm" action="{{ route('client.place-order') }}" method="POST">
                            @csrf
		                	<div class="row">
                                <div class="col-lg-9">
                                        <h2 class="checkout-title">Billing Details</h2>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <label>First Name *</label>
                                                <input type="text" class="form-control" name="first_name" required>
                                            </div>
                                            <div class="col-sm-6">
                                                <label>Last Name *</label>
                                                <input type="text" class="form-control" name="last_name" required>
                                            </div>
                                        </div>

                                        <label>Company Name (Optional)</label>
                                        <input type="text" class="form-control" name="company_name">

                                        <label>Country *</label>
                                        <input type="text" class="form-control" name="country" required>

                                        <label>Street address *</label>
                                        <input type="text" class="form-control" name="street_address" placeholder="House number and Street name" required>
                                        <input type="text" class="form-control" name="apartment" placeholder="Appartments, suite, unit etc ..." required>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <label>Town / City *</label>
                                                <input type="text" class="form-control" name="city" required>
                                            </div>
                                            <div class="col-sm-6">
                                                <label>State / County *</label>
                                                <input type="text" class="form-control" name="state" required>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <label>Postcode / ZIP *</label>
                                                <input type="text" class="form-control" name="postcode" required>
                                            </div>
                                            <div class="col-sm-6">
                                                <label>Phone *</label>
                                                <input type="tel" class="form-control" name="phone" required>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="account-email">Email*</label>
                                            <input type="email" class="form-control" name="account_email" id="account-email" required>
                                        </div>

                                        @guest
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="checkout-create-acc" name="create_account">
                                                <label class="custom-control-label" for="checkout-create-acc">Create an account?</label>
                                            </div>
                                        @endguest


                                        <div id="account-fields" style="display:none; margin-top:10px;">

                                            <div class="form-group">
                                                <label for="account-password">Password*</label>
                                                <input type="password" class="form-control" name="account_password" id="account-password">
                                            </div>
                                        </div>

                                        <label>Order notes (optional)</label>
                                        <textarea class="form-control" name="order_notes" cols="30" rows="4" placeholder="Notes about your order, e.g. special notes for delivery"></textarea>
                                        <input type="hidden" id="shipping_id" name="shipping_id">
                                        <input type="hidden" id="coupon_code" name="coupon_code">
                                        <input type="hidden" name="payment_method" id="payment_method" value="stripe">
                                    </div>
		                		<aside class="col-lg-3">
		                			<div class="summary">
		                				<h3 class="summary-title">Your Order</h3><!-- End .summary-title -->

		                				<table class="table table-summary">
		                					<thead>
		                						<tr>
		                							<th>Product</th>
		                							<th>Total</th>
		                						</tr>
		                					</thead>

		                					<tbody>
                                                @foreach ($content as $product)
                                                <tr>
		                							<td><a href="#">{{ $product->name }}</a></td>
		                							<td>${{ number_format($product->price*$product->quantity,2,'.',',') }}</td>
		                						</tr>
                                                @endforeach



		                						<tr class="summary-subtotal">
		                							<td>Subtotal:</td>
		                							<td>${{ $total }}</td>
		                						</tr><!-- End .summary-subtotal -->
		                						<tr class="summary-shipping">
                                                    <td>Shipping:</td>
                                                    <td>&nbsp;</td>
                                                </tr>
                                                @foreach(\App\Models\ShippingCharge::active()->get() as $charge)
                                                <tr class="summary-shipping-row">
                                                    <td>
                                                        <div class="custom-control custom-radio">
                                                            <input type="radio"
                                                                id="shipping-{{ $charge->id }}"
                                                                name="shipping"
                                                                value="{{ $charge->id }}"
                                                                data-price="{{ $charge->price }}"
                                                                class="custom-control-input">
                                                            <label class="custom-control-label" for="shipping-{{ $charge->id }}">
                                                                {{ $charge->name }}
                                                            </label>
                                                        </div>
                                                    </td>
                                                    <td>${{ number_format($charge->price, 2) }}</td>
                                                </tr>
                                                @endforeach
                                                <tr>
                                                    <td colspan="2">
                                                        <hr>
                                                         <div class="cart-discount">
                                                            <form>
                                                                <div class="input-group">
                                                                    <input type="text" name="code" class="form-control" placeholder="coupon code">
                                                                    <div class="input-group-append">
                                                                        <button id="apply-discount-form" class="btn btn-outline-primary-2" style="height: 4rem" type="button"><i class="icon-long-arrow-right"></i></button>
                                                                    </div><!-- .End .input-group-append -->
                                                                </div><!-- End .input-group -->
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                   <td>Discount:</td>
		                							<td id="discount-value">$0.00</td>
                                                </tr>
		                						<tr class="summary-total">
		                							<td>Total:</td>
		                							<td id="total-value">${{ $total }}</td>
		                						</tr><!-- End .summary-total -->
                                                <tr>
                                                    <input type="hidden" id="subtotal" value="{{ $total }}">
                                                    <input type="hidden" id="discount" value="0">
                                                </tr>
		                					</tbody>
		                				</table><!-- End .table table-summary -->

		                				<div class="accordion-summary" id="accordion-payment">
                                            <div class="card">
                                                <div class="card-header" id="heading-3">
                                                    <h2 class="card-title">
                                                        <input type="radio" name="payment_method" value="cod" class="d-none">
                                                        <a class="collapsed" role="button" data-toggle="collapse" href="#collapse-3" aria-expanded="false" aria-controls="collapse-3">
                                                            Cash on delivery
                                                        </a>
                                                    </h2>
                                                </div>
                                                <div id="collapse-3" class="collapse" aria-labelledby="heading-3" data-parent="#accordion-payment">
                                                    <div class="card-body">
                                                        <p>Pay for your order when it is delivered to your doorstep.</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="card">
                                                <div class="card-header" id="heading-4">
                                                    <h2 class="card-title">
                                                        <input type="radio" name="payment_method" value="paypal" class="d-none">
                                                        <a class="collapsed" role="button" data-toggle="collapse" href="#collapse-4" aria-expanded="false" aria-controls="collapse-4">
                                                            PayPal <small class="float-right paypal-link">What is PayPal?</small>
                                                        </a>
                                                    </h2>
                                                </div>
                                                <div id="collapse-4" class="collapse" aria-labelledby="heading-4" data-parent="#accordion-payment">
                                                    <div class="card-body">
                                                        <p>PayPal is a secure online payment system...</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="card">
                                                <div class="card-header" id="heading-5">
                                                    <h2 class="card-title">
                                                        <input type="radio" name="payment_method" value="stripe" class="d-none" checked>
                                                        <a role="button" data-toggle="collapse" href="#collapse-5" aria-expanded="true" aria-controls="collapse-5">
                                                            Credit Card (Stripe)
                                                            <img src="{{ url("public/front/assets/images/payments-summary.png") }}" alt="payments cards">
                                                        </a>
                                                    </h2>
                                                </div>
                                                <div id="collapse-5" class="collapse show" aria-labelledby="heading-5" data-parent="#accordion-payment">
                                                    <div class="card-body">
                                                        <p>Pay securely using your credit or debit card through Stripe.</p>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <!-- End .accordion -->

		                				<button type="submit" class="btn btn-outline-primary-2 btn-order btn-block">
		                					<span class="btn-text">Place Order</span>
		                					<span class="btn-hover-text">Proceed to Checkout</span>
		                				</button>
                                        <div id="order-message" class="mt-3"></div>
		                			</div><!-- End .summary -->
		                		</aside><!-- End .col-lg-3 -->
		                	</div><!-- End .row -->
            			</form>
	                </div><!-- End .container -->
                </div><!-- End .checkout -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->
@endsection
@push('script')
<script>
$(document).ready(function() {
    $('#apply-discount-form').on('click', function(e) {
        e.preventDefault();

        let code = $('input[name="code"]').val();

        $.ajax({
            url: '{{ route("client.discount.check") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                code: code
            },
            success: function(response) {
                $('#discount-message').remove();

                if(response.success) {
                    let discount_amount = parseFloat(response.discount_amount);
                    $('#discount').val(discount_amount);
                    $('#coupon_code').val(code);

                    $('#discount-value').text('$' + discount_amount.toFixed(2));
                    updateTotal();
                    $('<div id="discount-message" class="text-success m-2 text-center">Discount applied successfully!</div>').insertAfter('.cart-discount');
                } else {
                    $('#discount').val(0);

                    $('#discount-value').text('$0.00');
                    updateTotal();
                    $('<div id="discount-message" class="text-danger m-2 text-center">' + response.message + '</div>').insertAfter('.cart-discount');
                }
            },
            error: function(xhr) {
                $('#discount-message').remove();
                console.log(xhr.responseText);
            }
        });
    });

    $('input[name="shipping"]').on('change', function() {
        updateTotal();
        $('#shipping_id').val($(this).val());
    });

    $('#accordion-payment input[type="radio"]').on('change', function(){
        $('#payment_method').val($(this).val());
    });

    $('#accordion-payment .card-header a').on('click', function(){
        let radio = $(this).closest('.card-header').find('input[type="radio"]');
        radio.prop('checked', true).trigger('change');
    });

    function updateTotal() {
        let subtotal = parseFloat($('#subtotal').val());
        let discount = parseFloat($('#discount').val());

        let shipping = parseFloat($('input[name="shipping"]:checked').data('price')) || 0;

        let total = subtotal - discount + shipping;

        $('#total-value').text('$' + total.toFixed(2));
    }

    // Create Account Checbox
    $('#checkout-create-acc').change(function() {
        if ($(this).is(':checked')) {
            $('#account-fields').slideDown();
            $('#account-fields input').attr('required', true);
        } else {
            $('#account-fields').slideUp();
            $('#account-fields input').attr('required', false);
        }
    });

    // Place Order
    $('#placeOrderForm').on('submit', function(e) {
        e.preventDefault();

        $('#order-message').html('');

        if(!$('input[name="shipping"]:checked').length){
            $('#order-message').html('<div class="text-danger">⚠️ Please select a shipping method.</div>');
            return;
        }

        if(!$('#payment_method').val()){
            $('#order-message').html('<div class="text-danger">⚠️ Please select a payment method.</div>');
            return;
        }


        let $btn = $(this).find('button[type="submit"]');
        let oldBtnHtml = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Processing...');

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if(response.success) {
                    $('#order-message').html(`<div class="text-success">✅ ${response.message}</div>`);
                    $('#placeOrderForm')[0].reset();

                    if(response.redirect) {
                        setTimeout(() => window.location.href = response.redirect, 1000);
                    }
                } else {
                    $('#order-message').html(`<div class="text-danger">❌ ${response.message}</div>`);
                }
            },
            error: function(xhr) {
                if(xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMsg = Object.values(errors).flat().join('<br>');
                    $('#order-message').html(`<div class="text-danger">⚠️ ${errorMsg}</div>`);
                } else {
                    $('#order-message').html(`<div class="text-danger">❌ Something went wrong, please try again.</div>`);
                }
            },
            complete: function() {
                $btn.prop('disabled', false).html(oldBtnHtml);
            }
        });
    });
});

</script>
@endpush
