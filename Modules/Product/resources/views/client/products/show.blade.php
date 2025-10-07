@extends('client.layout.app')

@section('content')
        @php
            $reviews = $product->reviews()->latest()->take(5)->get();
            $reviewsCount = $product->reviewsCount();
        @endphp
        <main class="main">
            <nav aria-label="breadcrumb" class="breadcrumb-nav border-0 mb-0">
                <div class="container d-flex align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route("client") }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('client.category.products',$product->category->slug) }}">{{ $product->category->name }}</a></li>
                        @if($product->subCategory)
                            <li class="breadcrumb-item"><a href="{{ route('client.category.products',[$product->category->slug, $product->subCategory->slug]) }}">{{ $product->subCategory->name }}</a></li>
                        @endif
                        <li class="breadcrumb-item active" aria-current="page">{{ $product->title }}</li>
                    </ol>

                    <nav class="product-pager ml-auto" aria-label="Product">
                        <a class="product-pager-link product-pager-prev" href="#" aria-label="Previous" tabindex="-1">
                            <i class="icon-angle-left"></i>
                            <span>Prev</span>
                        </a>

                        <a class="product-pager-link product-pager-next" href="#" aria-label="Next" tabindex="-1">
                            <span>Next</span>
                            <i class="icon-angle-right"></i>
                        </a>
                    </nav><!-- End .pager-nav -->
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content">
                <div class="container">
                    <div class="product-details-top mb-2">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="product-gallery">
                                    <figure class="product-main-image">
                                        <img id="product-zoom" src="{{ route('client.product.image', $product->images()->where('is_primary', true)->first()->filename) }}" data-zoom-image="{{ route('client.product.image', $product->images()->where('is_primary', true)->first()->filename) }}" alt="product image">

                                        <a href="#" id="btn-product-gallery" class="btn-product-gallery">
                                            <i class="icon-arrows"></i>
                                        </a>
                                    </figure><!-- End .product-main-image -->

                                    <div id="product-zoom-gallery" class="product-image-gallery">
                                        @foreach ($product->images()->orderByDesc('is_primary')->get() as $image)
                                             <a class="product-gallery-item" href="#" data-image="{{ route('client.product.image', $image->filename) }}" data-zoom-image="{{ route('client.product.image', $image->filename) }}">
                                                <img style="object-fit:cover;height:100px;" src="{{ route('client.product.image', $image->filename) }}" alt="product side">
                                            </a>
                                        @endforeach
                                    </div><!-- End .product-image-gallery -->
                                </div><!-- End .product-gallery -->
                            </div><!-- End .col-md-6 -->

                            <div class="col-md-6">
                                <div class="product-details">
                                    <h1 class="product-title">{{ $product->title }}</h1><!-- End .product-title -->
                                    @php
                                        $avgRating = $product->averageRating();
                                        $reviewsCount = $product->reviewsCount();
                                        $width = ($avgRating / 5) * 100; // نسبة مئوية للنجوم
                                    @endphp
                                    <div class="ratings-container">
                                        <div class="ratings">
                                           <div class="ratings-val" style="width: {{ $width }}%;"></div>
                                        </div><!-- End .ratings -->
                                        <a class="ratings-text" href="#product-review-link" id="review-link">( {{ $reviewsCount }} Reviews )</a>
                                    </div><!-- End .rating-container -->

                                    <div class="product-price" data-base="{{ $product->price }}">
                                        ${{ number_format($product->price,2,'.',',') }}
                                    </div><!-- End .product-price -->

                                    <div class="product-content">
                                        <p>{{ $product->short_description }} </p>
                                    </div><!-- End .product-content -->
                                    @if(count($product->colors) > 0)
                                        <div class="details-filter-row details-row-size">
                                            <label>Color:</label>

                                            <div class="product-nav product-nav-dots product-colors">
                                                @foreach($product->colors as $key => $color)
                                                    <a href="#"
                                                    class="color-option {{ ($key == 0) ? 'active' : '' }}"
                                                    style="background: {{ $color->code }};"
                                                    data-color="{{ $color->id }}">
                                                    <span class="sr-only">{{ $color->name }}</span>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    <div class="details-filter-row details-row-size">
                                        <label for="size">Size:</label>
                                        <div class="select-custom">
                                            <select name="size" id="size" class="form-control">
                                                <option value="#" selected="selected">Select a size</option>
                                                @foreach($product->sizes as $size)
                                                    <option value="{{ $size->id }}" data-price="{{ $size->price ?? 0 }}">{{ $size->name }} @if(!empty($size->price)) (${{ number_format($size->price,2,'.',',') }}) @endif</option>
                                                @endforeach
                                            </select>
                                        </div><!-- End .select-custom -->
                                    </div><!-- End .details-filter-row -->

                                    <div class="details-filter-row details-row-size">
                                        <label for="qty">Qty:</label>
                                        <div class="product-details-quantity">
                                            <input type="number" id="qty" class="form-control" value="1" min="1" max="10" step="1" data-decimals="0" required>
                                        </div><!-- End .product-details-quantity -->
                                    </div><!-- End .details-filter-row -->

                                    <div class="product-details-action">
                                        <a href="#" class="btn-product btn-cart" id="add-to-cart" data-id="{{ $product->id }}">
                                            <span>Add to Cart</span>
                                        </a>

                                        <div class="details-action-wrapper">
                                            @auth
                                                @php
                                                    $inWishlist = auth()->user()->wishlists()->where('product_id', $product->id)->exists();
                                                @endphp
                                                <a href="#" class="btn-product btn-wishlist toggle-wishlist" title="Wishlist" data-id="{{ $product->id }}"><span>{{ $inWishlist ? 'Remove from wishlist' : 'Add to wishlist' }}</span></a>
                                            @endauth
                                        </div><!-- End .details-action-wrapper -->
                                    </div><!-- End .product-details-action -->

                                    <div class="product-details-footer">
                                        <div class="product-cat">
                                            <span>Category:</span>
                                            <a href="{{ route('client.category.products',$product->category->slug) }}">{{ $product->category->name }}</a>
                                            @if($product->subCategory)
                                            , <a href="{{ route('client.category.products',[$product->category->slug, $product->subCategory->slug])}}">{{ $product->subCategory->name }}</a>
                                            @endif
                                        </div><!-- End .product-cat -->

                                        <div class="social-icons social-icons-sm">
                                            <span class="social-label">Share:</span>
                                            <a href="#" class="social-icon" title="Facebook" target="_blank"><i class="icon-facebook-f"></i></a>
                                            <a href="#" class="social-icon" title="Twitter" target="_blank"><i class="icon-twitter"></i></a>
                                            <a href="#" class="social-icon" title="Instagram" target="_blank"><i class="icon-instagram"></i></a>
                                            <a href="#" class="social-icon" title="Pinterest" target="_blank"><i class="icon-pinterest"></i></a>
                                        </div>
                                    </div><!-- End .product-details-footer -->
                                </div><!-- End .product-details -->
                            </div><!-- End .col-md-6 -->
                        </div><!-- End .row -->
                    </div><!-- End .product-details-top -->
                </div><!-- End .container -->

                <div class="product-details-tab product-details-extended">
                    <div class="container">
                        <ul class="nav nav-pills justify-content-center" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="product-desc-link" data-toggle="tab" href="#product-desc-tab" role="tab" aria-controls="product-desc-tab" aria-selected="true">Description</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="product-info-link" data-toggle="tab" href="#product-info-tab" role="tab" aria-controls="product-info-tab" aria-selected="false">Additional information</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="product-shipping-link" data-toggle="tab" href="#product-shipping-tab" role="tab" aria-controls="product-shipping-tab" aria-selected="false">Shipping & Returns</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="product-review-link" data-toggle="tab" href="#product-review-tab" role="tab" aria-controls="product-review-tab" aria-selected="false">Reviews ({{ $reviewsCount }})</a>
                            </li>
                        </ul>
                    </div><!-- End .container -->

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="product-desc-tab" role="tabpanel" aria-labelledby="product-desc-link">
                            <div class="product-desc-content">
                                    <div class="container">
                                        {!! $product->description !!}
                                    </div><!-- End .container -->
                            </div><!-- End .product-desc-content -->
                        </div><!-- .End .tab-pane -->
                        <div class="tab-pane fade" id="product-info-tab" role="tabpanel" aria-labelledby="product-info-link">
                            <div class="product-desc-content">
                                <div class="container">
                                    {!! $product->additional_information !!}
                                </div><!-- End .container -->
                            </div><!-- End .product-desc-content -->
                        </div><!-- .End .tab-pane -->
                        <div class="tab-pane fade" id="product-shipping-tab" role="tabpanel" aria-labelledby="product-shipping-link">
                            <div class="product-desc-content">
                                <div class="container">
                                    {!! $product->shipping_and_returns !!}
                                </div><!-- End .container -->
                            </div><!-- End .product-desc-content -->
                        </div><!-- .End .tab-pane -->
                        <div class="tab-pane fade" id="product-review-tab" role="tabpanel" aria-labelledby="product-review-link">
                            <div class="reviews">
                                <div class="container">
                                    <h3>Reviews ({{ $product->reviewsCount() }})</h3>

                                    <div id="reviews-container">
                                        @php
                                            $reviews = $product->reviews()->latest()->take(5)->get();
                                        @endphp

                                        @include('product::client.products.product-reviews-load', ['reviews' => $reviews])
                                    </div>

                                    @if($product->reviewsCount() > 5)
                                        <div class="text-center mt-3">
                                            <button class="btn btn-secondary btn-sm" id="load-more-reviews" data-offset="5" data-product="{{ $product->id }}">
                                                Load More Reviews
                                            </button>
                                        </div>
                                    @endif
                                </div><!-- End .container -->
                            </div><!-- End .reviews -->
                        </div>
                        <!-- .End .tab-pane -->
                    </div><!-- End .tab-content -->
                </div><!-- End .product-details-tab -->

                <div class="container">
                    <h2 class="title text-center mb-4">You May Also Like</h2><!-- End .title text-center -->
                    <div class="owl-carousel owl-simple carousel-equal-height carousel-with-shadow" data-toggle="owl"
                        data-owl-options='{
                            "nav": false,
                            "dots": true,
                            "margin": 20,
                            "loop": false,
                            "responsive": {
                                "0": {
                                    "items":1
                                },
                                "480": {
                                    "items":2
                                },
                                "768": {
                                    "items":3
                                },
                                "992": {
                                    "items":4
                                },
                                "1200": {
                                    "items":4,
                                    "nav": true,
                                    "dots": false
                                }
                            }
                        }'>
                        @foreach($related_products as $related_product)
                        <div class="product product-7">
                            <figure class="product-media">
                                <a href="{{ route('client.products.show', $related_product->id) }}">
                                    <img src="{{ route('client.product.image', $related_product->images()->where('is_primary', true)->first()->filename) }}" alt="Product image" class="product-image">
                                </a>
                                <div class="product-action-vertical">
                                    @auth
                                        <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to wishlist</span></a>
                                    @endauth
                                    <a href="{{ route('client.products.show', $related_product->id) }}" class="btn-product-icon btn-quickview" title="Quick view"><span>Quick view</span></a>
                                </div><!-- End .product-action-vertical -->

                                <div class="product-action">
                                    <a href="#" class="btn-product btn-cart"><span>add to cart</span></a>
                                </div><!-- End .product-action -->
                            </figure><!-- End .product-media -->

                            <div class="product-body">
                                <div class="product-cat">
                                    <a href="javascript:;">{{ $related_product->category->name.', '.$related_product->subCategory->name }}</a>
                                </div><!-- End .product-cat -->
                                <h3 class="product-title"><a href="{{ route('client.products.show', $related_product->id) }}">{{ $related_product->title }}</a></h3><!-- End .product-title -->
                                <div class="product-price">
                                    ${{ number_format($related_product->price, 2, '.', ',') }}
                                </div><!-- End .product-price -->
                                 @php
                                    $avgRating = $related_product->averageRating();
                                    $reviewsCount = $related_product->reviewsCount();
                                    $width = ($avgRating / 5) * 100;
                                @endphp
                                <div class="ratings-container">
                                    <div class="ratings">
                                        <div class="ratings-val" style="width: {{ $width }}%;"></div>
                                    </div><!-- End .ratings -->
                                    <span class="ratings-text">( {{ $reviewsCount }} Reviews )</span>
                                </div><!-- End .rating-container -->

                                <div class="product-nav product-nav-dots">
                                    @foreach($related_product->colors as $color)
                                    <a href="#" class="active" style="background: {{ $color->code }};"><span class="sr-only">{{ $color->name }}</span></a>
                                    @endforeach
                                </div><!-- End .product-nav -->
                            </div><!-- End .product-body -->
                        </div><!-- End .product -->
                        @endforeach
                    </div><!-- End .owl-carousel -->
                </div><!-- End .container -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->
@endsection
@push('script')
<script>
// Update Price When Change Size
document.addEventListener('DOMContentLoaded', function () {
    let sizeSelect = document.getElementById('size');
    let priceDiv = document.querySelector('.product-price');
    let basePrice = parseFloat(priceDiv.dataset.base);

    sizeSelect.addEventListener('change', function () {
        let selectedOption = this.options[this.selectedIndex];
        let extraPrice = parseFloat(selectedOption.getAttribute('data-price')) || 0;

        let newPrice = basePrice + extraPrice;

        priceDiv.textContent = '$' + newPrice.toFixed(2);
    });
});

// Cart
$(document).on('click', '#add-to-cart', function(e) {
    e.preventDefault();

    let productId = $(this).data('id');
    let qty = $('#qty').val() || 1;
    let size = $('#size').val();
    let color = $('.product-nav-dots.product-colors a.active span').text();
    let price = $('.product-price').text();
    $.ajax({
        url: "{{ route('cart.add') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            product_id: productId,
            qty: qty,
            size: size,
            color: color,
            price: price,
        },
        success: function(res) {
            if(res.status) {
                $('.cart-count').text(res.count);
                updateCartDropdown(res.cart, res.total);
            }
        }
    });
});

// Change Color
document.addEventListener("DOMContentLoaded", function() {
    let colorOptions = document.querySelectorAll('.product-nav.product-nav-dots a');

    colorOptions.forEach(function(el) {
        el.addEventListener('click', function(e) {
            e.preventDefault();

            colorOptions.forEach(a => a.classList.remove('active'));

            this.classList.add('active');

            let colorInput = document.querySelector('input[name="color_id"]');
            if(colorInput) {
                colorInput.value = this.dataset.color;
            }
        });
    });
});


// Load More Reviews
document.addEventListener('click', function(e){
    if(e.target && e.target.id === 'load-more-reviews'){
        const btn = e.target;
        const offset = btn.dataset.offset;
        const productId = btn.dataset.product;

        fetch("{{ route('products.reviews.load', ':id') }}".replace(':id', productId) + `?offset=${offset}`, {
            headers: {'X-Requested-With':'XMLHttpRequest'}
        })
        .then(res => res.text())
        .then(html => {
            document.getElementById('reviews-container').insertAdjacentHTML('beforeend', html);
            btn.dataset.offset = parseInt(offset) + 5;

            if(document.getElementById('reviews-container').children.length >= {{ $reviewsCount }}){
                btn.remove();
            }
        })
        .catch(err => console.log(err));
    }
});

</script>
@endpush
