<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Http\Controllers\Admin\{
    BrandController,
    CategoryController,
    ColorController,
    ProductController,
    SubCategoryController,
    DiscountController,
    ShippingChargeController
};
use Modules\Product\Http\Controllers\Client\{
    ProductController as CLientProductController,
    DiscountController as ClientDiscountController,
    WishlistController
};

Route::prefix('admin')->middleware(['admin'])->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('sub-categories', SubCategoryController::class);
    Route::resource('brands', BrandController::class);
    Route::resource('colors', ColorController::class);
    Route::resource('products', ProductController::class);
    Route::get('product-image/{filename}', [ProductController::class, 'showImage'])->name('product.image');
    Route::resource('discounts', DiscountController::class);
    Route::resource('shipping-charges', ShippingChargeController::class);
});

Route::prefix('client')->middleware(['client'])->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
});

Route::post('discount/check', [ClientDiscountController::class, 'check'])->name('client.discount.check');

Route::get('product-image/{filename}', [CLientProductController::class, 'showImage'])->name('client.product.image');

Route::get('/products/filter', [CLientProductController::class, 'filter'])->name('client.products.filter');

Route::get('/products/{id}', [CLientProductController::class, 'show'])->name('client.products.show');

Route::post('/products/search', [CLientProductController::class, 'search'])->name('client.products.search');

Route::get('/products/{product}/reviews', [CLientProductController::class, 'loadMoreReviews'])->name('products.reviews.load');

Route::get('{slug}/{subslug?}', [CLientProductController::class, 'index'])->name('client.category.products');
