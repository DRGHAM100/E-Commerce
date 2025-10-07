<footer class="footer footer-dark">
    <div class="footer-middle">
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-lg-3">
                    <div class="widget widget-about">
                        @if(!empty(Settings::get('footer_logo')))
                            <img src="{{ url("public/storage/".Settings::get('footer_logo'))}}" alt="Footer Logo" width="105" height="25">
                        @else
                            <img src="{{ url("public/front/assets/images/logo-footer.png")}}" class="footer-logo" alt="Footer Logo" width="105" height="25">
                        @endif
                        <p>
                            {{ Settings::get('footer_description') ?: 'Drgham Dakhol E-commerce offers premium products with fast delivery across the UAE. Contact us for any inquiries or support.' }}
                        </p>

                        <div class="social-icons">
                            <a href="{{ Settings::get('facebook_link') ?: 'javascript:;' }}" class="social-icon" title="Facebook">
                                <i class="icon-facebook-f"></i>
                            </a>
                            <a href="{{ Settings::get('x_link') ?: 'javascript:;' }}" class="social-icon" title="X">
                                <i class="icon-twitter"></i>
                            </a>
                            <a href="{{ Settings::get('instagram_link') ?: 'javascript:;' }}" class="social-icon" title="Instagram">
                                <i class="icon-instagram"></i>
                            </a>
                            <a href="{{ Settings::get('youtube_link') ?: 'javascript:;' }}" class="social-icon" title="Youtube">
                                <i class="icon-youtube"></i>
                            </a>
                            <a href="{{ Settings::get('pinterest_link') ?: 'javascript:;' }}" class="social-icon" title="Pinterest">
                                <i class="icon-pinterest"></i>
                            </a>
                        </div><!-- End .soial-icons -->
                    </div><!-- End .widget about-widget -->
                </div><!-- End .col-sm-6 col-lg-3 -->

                <div class="col-sm-6 col-lg-3">
                    <div class="widget">
                        <h4 class="widget-title">Useful Links</h4><!-- End .widget-title -->

                        <ul class="widget-list">
                            <li><a href="{{ route('about-us') }}">About us</a></li>
                            <li><a href="javascript:;">FAQ</a></li>
                            <li><a href="{{ route('contact-us') }}">Contact us</a></li>
                        </ul><!-- End .widget-list -->
                    </div><!-- End .widget -->
                </div><!-- End .col-sm-6 col-lg-3 -->

                <div class="col-sm-6 col-lg-3">
                    <div class="widget">
                        <h4 class="widget-title">Customer Service</h4><!-- End .widget-title -->

                        <ul class="widget-list">
                            <li><a href="{{ route('terms-conditions') }}">Terms and conditions</a></li>
                            <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                        </ul><!-- End .widget-list -->
                    </div><!-- End .widget -->
                </div><!-- End .col-sm-6 col-lg-3 -->

                <div class="col-sm-6 col-lg-3">
                    <div class="widget">
                        <h4 class="widget-title">My Account</h4><!-- End .widget-title -->

                        <ul class="widget-list">
                            <li><a href="{{ route('cart.index') }}">View Cart</a></li>
                            <li><a href="{{ route('wishlist.index') }}">My Wishlist</a></li>
                            <li><a href="javascript:;">Help</a></li>
                            @auth
                            <li><a href="{{ route('client.profile') }}">My Orders</a></li>
                            @endauth
                        </ul><!-- End .widget-list -->
                    </div><!-- End .widget -->
                </div><!-- End .col-sm-6 col-lg-3 -->
            </div><!-- End .row -->
        </div><!-- End .container -->
    </div><!-- End .footer-middle -->

    <div class="footer-bottom">
        <div class="container">
            <p class="footer-copyright">Copyright © {{ date("Y") }} Drgham Store. All Rights Reserved.</p><!-- End .footer-copyright -->
            <figure class="footer-payments">
                <img src="{{ url("public/front/assets/images/payments.png")}}" alt="Payment methods" width="272" height="20">
            </figure><!-- End .footer-payments -->
        </div><!-- End .container -->
    </div><!-- End .footer-bottom -->
</footer><!-- End .footer -->
