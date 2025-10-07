@extends('client.layout.app')

@section('content')
<main class="main">
    <div class="container py-4">
        <div class="page-header text-center" style="background-image: url('{{ url("/public/front/assets/images/page-header-bg.jpg") }}')">
        		<div class="container">
        			<h1 class="page-title">My Wishlist</h1>
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav mb-3">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('client') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">My Wishlist</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

        @if($items->isEmpty())
            <p>You have no items in your wishlist.</p>
        @else
            <div class="row">
                    @foreach ($items as $item)
                        <div class="col-12 col-md-4 col-lg-4">
                            <div class="product product-7 text-center">
                                <figure class="product-media">
                                    <a href="{{ route("client.products.show",$item->product_id) }}">
                                        <img style="object-fit:cover;height:200px;"
                                            src="{{ route('client.product.image', $item->product->images()->where('is_primary', true)->first()->filename) }}"
                                            alt="{{ $item->product->name }}" class="product-image"
                                            data-primary="{{ route('client.product.image', $item->product->images()->where('is_primary', true)->first()->filename) }}">
                                    </a>
                                </figure><!-- End .product-media -->

                                <div class="product-body">
                                    <div class="product-cat">
                                        <a href="#">{{ $item->product->subCategory->name }}</a>
                                    </div><!-- End .product-cat -->
                                    <h3 class="product-title"><a href="{{ route("client.products.show",$item->product->id) }}">{{ $item->product->title }}</a></h3>
                                    <!-- End .product-title -->
                                    <div class="product-price">
                                        ${{ number_format($item->product->price, 2, '.', ',') }}
                                    </div><!-- End .product-price -->
                                    @php
                                        $avgRating = $item->product->averageRating();
                                        $reviewsCount = $item->product->reviewsCount();
                                        $width = ($avgRating / 5) * 100;
                                    @endphp
                                    <div class="ratings-container">
                                        <div class="ratings">
                                            <div class="ratings-val" style="width: {{ $width }}%;"></div>
                                        </div>
                                        <span class="ratings-text">( {{ $reviewsCount }} Reviews )</span>
                                    </div><!-- End .rating-container -->
                                </div><!-- End .product-body -->
                            </div><!-- End .product -->
                        </div><!-- End .col-sm-6 col-lg-4 -->
                @endforeach
            </div>
        @endif
    </div>
</main>
@endsection
