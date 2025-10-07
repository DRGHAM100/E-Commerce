@extends('client.layout.app')

@section('content')
<main class="main">
    <nav aria-label="breadcrumb" class="breadcrumb-nav border-0 mb-0">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('client') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">About us</li>
            </ol>
        </div>
    </nav>

    <div class="container">
        <div class="page-header page-header-big text-center" style="background-image: url('{{ url("/public/front/assets/images/about-header-bg.jpg") }}')">
            <h1 class="page-title text-white">About Us<span class="text-white">Who We Are</span></h1>
        </div>
    </div>

    <div class="page-content pb-0">
        <div class="container">
            <!-- Vision & Mission -->
            <div class="row">
                <div class="col-lg-6 mb-3 mb-lg-0">
                    <h2 class="title">Our Vision</h2>
                    <p>To become the leading e-commerce platform that provides high-quality products, trusted services, and a seamless shopping experience for customers everywhere.</p>
                </div>
                <div class="col-lg-6">
                    <h2 class="title">Our Mission</h2>
                    <p>We aim to deliver an easy, secure, and enjoyable online shopping experience, offering competitive prices, flexible payment options, and fast delivery to ensure customer satisfaction and trust.</p>
                </div>
            </div>

            <div class="mb-5"></div>
        </div>

        <!-- Who We Are Section -->
        <div class="bg-light-2 pt-6 pb-5 mb-6 mb-lg-8">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 mb-3 mb-lg-0">
                        <h2 class="title">Who We Are</h2>
                        <p class="lead text-primary mb-3">An online shopping platform that combines quality, variety, and affordability.</p>
                        <p class="mb-2">
                            We provide our customers with a complete e-commerce experience that allows them to shop for what they need quickly and easily, while ensuring the best after-sales support.
                        </p>
                        <a href="#" class="btn btn-sm btn-minwidth btn-outline-primary-2">
                            <span>View Our News</span>
                            <i class="icon-long-arrow-right"></i>
                        </a>
                    </div>
                    <div class="col-lg-6 offset-lg-1">
                        <div class="about-images">
                            <img src="{{ url("/public/front/assets/images/about/img-1.jpg")}}" alt="" class="about-img-front">
                            <img src="{{ url("/public/front/assets/images/about/img-2.jpg")}}" alt="" class="about-img-back">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Brands Section -->
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="brands-text">
                        <h2 class="title">The Best Brands in One Place</h2>
                        <p>We bring together a wide range of trusted local and international brands to meet different needs and styles.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="brands-display">
                        <div class="row justify-content-center">
                            @for ($i = 1; $i <= 9; $i++)
                                <div class="col-6 col-sm-4">
                                    <a href="#" class="brand">
                                        <img src="{{ url("/public/front/assets/images/brands/{$i}.png")}}" alt="Brand {{ $i }}">
                                    </a>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-2"></div>

        <!-- Customer Testimonials -->
        <div class="about-testimonials bg-light-2 pt-6 pb-6">
            <div class="container">
                <h2 class="title text-center mb-3">What Our Customers Say</h2>

                <div class="owl-carousel owl-simple owl-testimonials-photo" data-toggle="owl"
                     data-owl-options='{
                         "nav": false,
                         "dots": true,
                         "margin": 20,
                         "loop": false,
                         "responsive": {
                             "1200": {
                                 "nav": true
                             }
                         }
                     }'>
                    <blockquote class="testimonial text-center">
                        <img src="{{ url("/public/front/assets/images/testimonials/user-1.jpg")}}" alt="user">
                        <p>“Amazing experience! The products arrived quickly and the quality was excellent. I highly recommend shopping here.”</p>
                        <cite>
                            John Smith
                            <span>Customer</span>
                        </cite>
                    </blockquote>

                    <blockquote class="testimonial text-center">
                        <img src="{{ url("/public/front/assets/images/testimonials/user-2.jpg")}}" alt="user">
                        <p>“Great service and very smooth shopping process. I found everything I needed in one place. Will definitely shop again!”</p>
                        <cite>
                            Sarah Johnson
                            <span>Customer</span>
                        </cite>
                    </blockquote>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
