@foreach ($products as $product)
    <div class="col-12 col-md-4 col-lg-4">
        <div class="product product-7 text-center">
            <figure class="product-media">
                <span class="product-label label-new">New</span>
                <a href="{{ route("client.products.show",$product->id) }}">
                    <img style="object-fit:cover;height:200px;"
                        src="{{ route('client.product.image', $product->images()->where('is_primary', true)->first()->filename) }}"
                        alt="{{ $product->name }}" class="product-image"
                        data-primary="{{ route('client.product.image', $product->images()->where('is_primary', true)->first()->filename) }}">
                </a>
            </figure><!-- End .product-media -->

            <div class="product-body">
                <div class="product-cat">
                    <a href="#">{{ $product->subCategory->name }}</a>
                </div><!-- End .product-cat -->
                <h3 class="product-title"><a href="{{ route("client.products.show",$product->id) }}">{{ $product->title }}</a></h3>
                <!-- End .product-title -->
                <div class="product-price">
                    ${{ number_format($product->price, 2, '.', ',') }}
                </div><!-- End .product-price -->
                @php
                        $avgRating = $product->averageRating();
                        $reviewsCount = $product->reviewsCount();
                        $width = ($avgRating / 5) * 100;
                    @endphp
                <div class="ratings-container">
                    <div class="ratings">
                        <div class="ratings-val" style="width: {{ $width }}%;"></div>
                    </div><!-- End .ratings -->
                    <span class="ratings-text">( {{ $reviewsCount }} Reviews )</span>
                </div><!-- End .rating-container -->

                <div class="product-nav product-nav-thumbs">
                    @foreach ($product->images()->where('is_primary', false)->limit(3)->get() as $image)
                        <a href="#" class="thumb-item">
                            <img style="object-fit:cover;height:30px;"src="{{ route('client.product.image', $image->filename) }}"
                                alt="{{ $product->name }}">
                        </a>
                    @endforeach
                </div><!-- End .product-nav -->
            </div><!-- End .product-body -->
        </div><!-- End .product -->
    </div><!-- End .col-sm-6 col-lg-4 -->
@endforeach
