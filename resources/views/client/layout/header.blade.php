<header class="header">
    <div class="header-top">
        <div class="container">
            <div class="header-left">
                <div class="header-dropdown">
                    <a href="#">Usd</a>
                    <div class="header-menu">
                        <ul>
                            <li><a href="#">Eur</a></li>
                            <li><a href="#">Usd</a></li>
                        </ul>
                    </div><!-- End .header-menu -->
                </div><!-- End .header-dropdown -->

                <div class="header-dropdown">
                    <a href="#">Eng</a>
                    <div class="header-menu">
                        <ul>
                            <li><a href="#">English</a></li>
                        </ul>
                    </div><!-- End .header-menu -->
                </div><!-- End .header-dropdown -->
            </div><!-- End .header-left -->

            <div class="header-right">
                <ul class="top-menu">
                    <li>
                        <a href="#">Links</a>
                        <ul>
                            <li><a href="tel:{{ Settings::get('mobile') ?: '+971569184468' }}"><i class="icon-phone"></i>Call: {{ Settings::get('mobile') ?: '+971 569 184 468' }}</a></li>
                            @auth
                                <li><a href="{{ route('wishlist.index') }}"><i class="icon-heart-o"></i>My Wishlist <span class="wishlist-count">({{ auth()->user()->wishlists()->count() }})</span></a></li>
                            @else
                                <li><a href="javascript:;"><i class="icon-heart-o"></i>My Wishlist <span>(0)</span></a></li>
                            @endauth
                            <li><a href="{{ route("about-us") }}">About Us</a></li>
                            <li><a href="{{ route("contact-us") }}">Contact Us</a></li>
                            @guest
                                <li><a href="#signin-modal" data-toggle="modal"><i class="icon-user"></i>Login</a></li>
                            @endguest
                            @auth
                            <li>
                                <div class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                        {{ Auth::user()->name }}
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a href="{{ route('client.profile') }}" class="dropdown-item">
                                            My Account
                                        </a>
                                        <a class="dropdown-item" href="{{ route('client.logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            Logout
                                        </a>
                                        <form id="logout-form" action="{{ route('client.logout') }}" method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </div>
                                </div>
                            </li>
                            @endauth
                        </ul>
                    </li>
                </ul><!-- End .top-menu -->
            </div><!-- End .header-right -->
        </div><!-- End .container -->
    </div><!-- End .header-top -->

    <div class="header-middle sticky-header">
        <div class="container">
            <div class="header-left">
                <button class="mobile-menu-toggler">
                    <span class="sr-only">Toggle mobile menu</span>
                    <i class="icon-bars"></i>
                </button>

                <a href="{{ route('client') }}" class="logo">
                    @if(!empty(Settings::get('logo')))
                        <img src="{{ url("public/storage/".Settings::get('logo'))}}" alt="Molla Logo" width="105" height="25">
                    @else
                        <img src="{{ url("public/front/assets/images/logo.png")}}" alt="Molla Logo" width="105" height="25">
                    @endif

                </a>

                <nav class="main-nav">
                    <ul class="menu sf-arrows">
                        <li class="megamenu-container active">
                            <a href="{{ route('client') }}">Home</a>
                        </li>
                        <li>
                            <a href="javascript:;" class="sf-with-ul">Shop</a>

                            <div class="megamenu megamenu-md">
                                <div class="row no-gutters">
                                    <div class="col-md-12">
                                        <div class="menu-col">
                                            <div class="row" style="margin: 1rem">
                                                @php
                                                    $categories = \App\Models\Category::active()->with('subCategories')->get();
                                                @endphp
                                                @foreach ($categories as $category)
                                                     <div class="col-md-4">
                                                        <a href="{{ route("client.category.products",['slug' => $category->slug ]) }}" class="menu-title">{{ $category->name }}</a>
                                                        <ul>
                                                            @foreach ($category->subCategories->where('active',true) as $sub_category)
                                                                <li><a href="{{ route("client.category.products",['slug' => $category->slug, 'subslug' => $sub_category->slug ]) }}">{{ $sub_category->name }}</a></li>
                                                            @endforeach
                                                        </ul>
                                                        <br>
                                                    </div>
                                                @endforeach

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div><!-- End .megamenu megamenu-md -->
                        </li>
                    </ul><!-- End .menu -->
                </nav><!-- End .main-nav -->
            </div><!-- End .header-left -->

            <div class="header-right">
                <div class="header-search">
                    <a href="#" class="search-toggle" role="button" title="Search"><i class="icon-search"></i></a>

                    <form id="product-search-form">
                        @csrf
                        <div class="header-search-wrapper">
                            <label for="q" class="sr-only">ٍSearch</label>
                            <input type="search" class="form-control" name="q" id="q"
                                placeholder="Search.." autocomplete="off" required>
                            <div id="search-results" style="position: absolute;top:2rem;width:100%" class="mt-2"></div>
                        </div>
                    </form>
                </div>


                <div class="dropdown cart-dropdown">
                    <a href="#" class="dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-display="static">
                        <i class="icon-shopping-cart"></i>
                        <span class="cart-count">{{ Darryldecode\Cart\Facades\CartFacade::getContent()->count() }}</span>
                    </a>

                    <div class="dropdown-menu dropdown-menu-right">
                        <div class="dropdown-cart-products">
                        </div><!-- End .cart-product -->
                        <div class="dropdown-cart-total">
                            <span>Total</span>

                            <span class="cart-total-price">$0.00</span>
                        </div><!-- End .dropdown-cart-total -->

                        <div class="dropdown-cart-action">
                            <a href="{{ route('cart.index') }}" class="btn btn-primary">View Cart</a>
                            @if(Darryldecode\Cart\Facades\CartFacade::getContent()->count())
                                <a href="{{ route('checkout') }}" class="btn btn-outline-primary-2"><span>Checkout</span><i class="icon-long-arrow-right"></i></a>
                            @else
                                <a href="javascript:;" disabled class="btn btn-outline-primary-2" style="cursor: not-allowed"><span>Checkout</span><i class="icon-long-arrow-right"></i></a>
                            @endif
                        </div><!-- End .dropdown-cart-total -->
                    </div><!-- End .dropdown-menu -->
                </div><!-- End .cart-dropdown -->
            </div><!-- End .header-right -->
        </div><!-- End .container -->
    </div><!-- End .header-middle -->
</header><!-- End .header -->
@if(auth()->check() && !auth()->user()->hasVerifiedEmail())
    <p class="text-center" style="background: red;color:white">
        ⚠️ Your email is not verified. Please check your inbox to verify your account.
    </p>
@endif

@if(session('payment_success'))
    <p class="text-center" style="background: rgb(4, 161, 25);color:white">
        {{ session('payment_success') }}
    </p>
@endif

@if(session('payment_cancelled'))
    <p class="text-center" style="background: red;color:white">
        {{ session('payment_cancelled') }}
    </p>
@endif
