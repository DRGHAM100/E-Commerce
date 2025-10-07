<div class="col-6 col-md-4 col-lg-3">
    <div class="product product-11 mt-v3 text-center">
        <figure class="product-media">
            <a href="{{ route('client.products.show', $product->id) }}">
                <img style="object-fit:cover;height:200px;" src="{{ route('client.product.image', $product->images()->where('is_primary', true)->first()->filename) }}"
                     alt="{{ $product->title }}" class="product-image">
            </a>
            @if($product->created_at->gt(now()->subDays(7)))
                <span class="product-label label-new">NEW</span>
            @endif
        </figure>
        <div class="product-body">
            <h3 class="product-title">
                <a href="{{ route('client.products.show', $product->id) }}">
                    {{ $product->title }}
                </a>
            </h3>
            <div class="product-price">
                {{ number_format($product->price, 2) }} $
            </div>
        </div>
    </div>
</div>
