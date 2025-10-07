@extends('client.layout.app')

@section('content')
      <main class="main">
        	<div class="page-header text-center" style="background-image: url('{{ url("/public/front/assets/images/page-header-bg.jpg") }}')">
        		<div class="container">
        			<h1 class="page-title">{{ $category->name }}<span>Shop</span></h1>
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav mb-2">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('client') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript:;">Shop</a></li>
                        @if($category->category_id)
                        <li class="breadcrumb-item"><a href="{{ route('client.category.products',['slug' => $category->category->slug]) }}">{{ $category->category->name }}</a></li>
                        @endif
                        <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content">
                <div class="container">
                	<div class="row">
                		<div class="col-lg-9">
                			<div class="toolbox">
                				<div class="toolbox-left">
                					<div class="toolbox-info">
                                        Showing <span>{{ $products->firstItem() }} - {{ $products->lastItem() }}</span> of
                                        <span>{{ $products->total() }}</span> Products
                                    </div>
                				</div><!-- End .toolbox-left -->

                				<div class="toolbox-right">
                					<div class="toolbox-sort">
                						<label for="sortby">Sort by:</label>
                						<div class="select-custom">
											<select name="sortby" id="sortby" class="form-control">
												<option value="popularity" selected="selected">Most Popular</option>
												<option value="rating">Most Rated</option>
												<option value="date">Date</option>
											</select>
										</div>
                					</div><!-- End .toolbox-sort -->
                				</div><!-- End .toolbox-right -->
                			</div><!-- End .toolbox -->

                            <div class="products mb-3">
                                <div class="row justify-content-center">
                                    @include('product::client.products.partials.products_grid',['products' => $products])
                                </div><!-- End .row -->
                            </div><!-- End .products -->

                			<div class="d-flex justify-content-center mt-4">
                                {{ $products->links() }}
                            </div>

                		</div><!-- End .col-lg-9 -->
                		<aside class="col-lg-3 order-lg-first">
                			<div class="sidebar sidebar-shop">
                				<div class="widget widget-clean">
                					<label>Filters:</label>
                					<a href="#" class="sidebar-filter-clear">Clean All</a>
                				</div><!-- End .widget widget-clean -->

                				<div class="widget widget-collapsible">
    								<h3 class="widget-title">
									    <a data-toggle="collapse" href="#widget-1" role="button" aria-expanded="true" aria-controls="widget-1">
									        Category
									    </a>
									</h3><!-- End .widget-title -->

									<div class="collapse show" id="widget-1">
										<div class="widget-body">
											<div class="filter-items filter-items-count">
                                                @if($category->category_id)
                                                    @foreach($category->category->subCategories as $sub_category)
                                                        <div class="filter-item">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input change-category" value="{{ $sub_category->id }}" id="cat-{{ $sub_category->id }}">
                                                            <label class="custom-control-label" for="cat-{{ $sub_category->id }}">{{ $sub_category->name }}</label>
                                                        </div>
                                                        <span class="item-count">3</span>
                                                    </div>
                                                    @endforeach
                                                @else
                                                    @foreach($category->subCategories as $sub_category)
                                                        <div class="filter-item">
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input change-category" value="{{ $sub_category->id }}" id="cat-{{ $sub_category->id }}">
                                                                <label class="custom-control-label" for="cat-{{ $sub_category->id }}">{{ $sub_category->name }}</label>
                                                            </div>
                                                            <span class="item-count">{{ $sub_category->products->where('active', true)->count() }}</span>
                                                        </div>
                                                    @endforeach
                                                @endif

											</div>
										</div>
									</div>
        						</div>

        						<div class="widget widget-collapsible">
    								<h3 class="widget-title">
									    <a data-toggle="collapse" href="#widget-2" role="button" aria-expanded="true" aria-controls="widget-2">
									        Size
									    </a>
									</h3><!-- End .widget-title -->

									<div class="collapse show" id="widget-2">
										<div class="widget-body">
											<div class="filter-items">
												<div class="filter-item">
													<div class="custom-control custom-checkbox">
														<input type="checkbox" class="custom-control-input" id="size-1">
														<label class="custom-control-label" for="size-1">XS</label>
													</div><!-- End .custom-checkbox -->
												</div><!-- End .filter-item -->

												<div class="filter-item">
													<div class="custom-control custom-checkbox">
														<input type="checkbox" class="custom-control-input" id="size-2">
														<label class="custom-control-label" for="size-2">S</label>
													</div><!-- End .custom-checkbox -->
												</div><!-- End .filter-item -->

												<div class="filter-item">
													<div class="custom-control custom-checkbox">
														<input type="checkbox" class="custom-control-input" checked id="size-3">
														<label class="custom-control-label" for="size-3">M</label>
													</div><!-- End .custom-checkbox -->
												</div><!-- End .filter-item -->

												<div class="filter-item">
													<div class="custom-control custom-checkbox">
														<input type="checkbox" class="custom-control-input" checked id="size-4">
														<label class="custom-control-label" for="size-4">L</label>
													</div><!-- End .custom-checkbox -->
												</div><!-- End .filter-item -->

												<div class="filter-item">
													<div class="custom-control custom-checkbox">
														<input type="checkbox" class="custom-control-input" id="size-5">
														<label class="custom-control-label" for="size-5">XL</label>
													</div><!-- End .custom-checkbox -->
												</div><!-- End .filter-item -->

												<div class="filter-item">
													<div class="custom-control custom-checkbox">
														<input type="checkbox" class="custom-control-input" id="size-6">
														<label class="custom-control-label" for="size-6">XXL</label>
													</div><!-- End .custom-checkbox -->
												</div><!-- End .filter-item -->
											</div><!-- End .filter-items -->
										</div><!-- End .widget-body -->
									</div><!-- End .collapse -->
        						</div><!-- End .widget -->

        						<div class="widget widget-collapsible">
    								<h3 class="widget-title">
									    <a data-toggle="collapse" href="#widget-3" role="button" aria-expanded="true" aria-controls="widget-3">
									        Color
									    </a>
									</h3><!-- End .widget-title -->

									<div class="collapse show" id="widget-3">
										<div class="widget-body">
											<div class="filter-colors">
                                                @foreach ($colors as $color)
                                                    <a href="javascript:;" class="color-filter" data-color="{{ $color->id }}" style="background: {{ $color->code }};"><span class="sr-only">{{ $color->name }}</span></a>
                                                @endforeach
											</div><!-- End .filter-colors -->
										</div><!-- End .widget-body -->
									</div><!-- End .collapse -->
        						</div><!-- End .widget -->

        						<div class="widget widget-collapsible">
    								<h3 class="widget-title">
									    <a data-toggle="collapse" href="#widget-4" role="button" aria-expanded="true" aria-controls="widget-4">
									        Brand
									    </a>
									</h3><!-- End .widget-title -->

									<div class="collapse show" id="widget-4">
										<div class="widget-body">
											<div class="filter-items">
                                                @foreach($brands as $brand)
                                                    <div class="filter-item">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input change-brand" value="{{ $brand->id }}" id="brand-{{ $brand->id }}">
                                                            <label class="custom-control-label" for="brand-{{ $brand->id }}">{{ $brand->name }}</label>
                                                        </div>
                                                    </div>
                                                @endforeach
											</div><!-- End .filter-items -->
										</div><!-- End .widget-body -->
									</div><!-- End .collapse -->
        						</div><!-- End .widget -->

        						<div class="widget widget-collapsible">
    								<h3 class="widget-title">
									    <a data-toggle="collapse" href="#widget-5" role="button" aria-expanded="true" aria-controls="widget-5">
									        Price
									    </a>
									</h3><!-- End .widget-title -->

									<div class="collapse show" id="widget-5">
										<div class="widget-body">
                                            <div class="filter-price">
                                                <div class="filter-price-text">
                                                    Price Range:
                                                    <span id="filter-price-range"></span>
                                                </div><!-- End .filter-price-text -->

                                                <div id="price-slider"></div><!-- End #price-slider -->
                                            </div><!-- End .filter-price -->
										</div><!-- End .widget-body -->
									</div><!-- End .collapse -->
        						</div><!-- End .widget -->
                			</div><!-- End .sidebar sidebar-shop -->
                		</aside><!-- End .col-lg-3 -->
                	</div><!-- End .row -->
                </div><!-- End .container -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->
@endsection
@push('script')
<script>
// Image
function viewImageWhenMouseEnter(){
    document.querySelectorAll('.product-nav-thumbs img').forEach(img => {
        img.addEventListener('mouseenter', function() {
            let product = this.closest('.product');
            let mainImg = product.querySelector('.product-image');
            mainImg.src = this.src;
        });

        img.addEventListener('mouseleave', function() {
            let product = this.closest('.product');
            let mainImg = product.querySelector('.product-image');
            mainImg.src = mainImg.getAttribute('data-primary');
        });
    });
}
viewImageWhenMouseEnter();

// Filter
$(document).ready(function() {

    let sortBy = 'popularity';
    let selectedCategories = [];
    let selectedColors = [];
    let selectedBrands = [];
    let minPrice = 0;
    let maxPrice = 0;
    let page = null;

    // Event delegation for pagination links
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        let pageUrl = $(this).attr('href');
        page = pageUrl.split('page=')[1]; // extract ?page=N
        fetchProducts(page);
    });

    function fetchProducts(page) {
        $.ajax({
            url: "{{ route('client.products.filter') }}",
            type: 'GET',
            data: {
                categories: selectedCategories,
                colors: selectedColors,
                brands: selectedBrands,
                sort: sortBy,
                price_min: minPrice,
                price_max: maxPrice,
                page: page
            },
            success: function(response) {
                $('.products .row').html(response.html);
                $('.d-flex.justify-content-center').html(response.pagination);
                $('.toolbox-info').html(
                    `Showing <span>${response.from} - ${response.to}</span> of <span>${response.total}</span> Products`
                );
                viewImageWhenMouseEnter();
            }
        });
    }

    $('#sortby').on('change', function() {
        sortBy = $(this).val();
        fetchProducts(0);
    });

    $('.change-category').on('change', function() {
        selectedCategories = $('.change-category:checked').map(function() { return $(this).val(); }).get();
        fetchProducts(0);
    });

    $(document).on('click', '.color-filter', function(e) {
        e.preventDefault();
        let colorId = $(this).data('color');
        if(selectedColors.includes(colorId)) {
            selectedColors = selectedColors.filter(id => id != colorId);
            $(this).removeClass('active');
        } else {
            selectedColors.push(colorId);
            $(this).addClass('active');
        }
        fetchProducts(0);
    });


    $('.change-brand').on('change', function() {
        selectedBrands = $('.change-brand:checked').map(function() { return $(this).val(); }).get();
        fetchProducts(0);
    });

    const priceSliderEl = document.getElementById('price-slider');
    const priceRangeEl  = document.getElementById('filter-price-range');

    if (typeof noUiSlider === 'undefined') {
        console.error('noUiSlider library not loaded. تأكد من تضمين wNumb.js و nouislider.min.js قبل هذا السكربت.');
        return;
    }

    if (!priceSliderEl) {
        console.error('#price-slider element not found.');
        return;
    }

    priceSliderEl.noUiSlider.updateOptions({
        start: [1, 10000],
        range: {
            min: 1,
            max: 10000
        }
    });

    priceSliderEl.noUiSlider.on('update', function (values) {
        if (priceRangeEl) priceRangeEl.textContent = values.join(' - ');
    });


    priceSliderEl.noUiSlider.on('change', function (values) {
        minPrice = parseInt(values[0].replace(/[^0-9]/g, ''), 10);
        maxPrice = parseInt(values[1].replace(/[^0-9]/g, ''), 10);

        fetchProducts(0);
    });

    //  Clean All
    $('.sidebar-filter-clear').on('click', function(e) {
        e.preventDefault();
        selectedCategories = [];
        selectedColors = [];
        selectedBrands = [];
        $('.change-category, .change-brand').prop('checked', false);
        $('.color-filter').removeClass('active');

        const priceSliderEl = document.getElementById('price-slider');
        if (priceSliderEl && priceSliderEl.noUiSlider) {
            priceSliderEl.noUiSlider.set([1, 10000]);
        }

        minPrice = 1;
        maxPrice = 10000;

        fetchProducts(0);
    });

});

</script>
@endpush
