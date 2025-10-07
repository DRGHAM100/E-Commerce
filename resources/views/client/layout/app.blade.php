<!DOCTYPE html>
<html lang="en">


<!-- molla/index-2.html  22 Nov 2019 09:55:32 GMT -->
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ !empty($meta_title) ? $meta_title : Settings::get('website_name') }}</title>
    @if(!empty($meta_keywords))
        <meta name="keywords" content="{{ $meta_keywords }}">
    @endif
    @if(!empty($meta_description))
        <meta name="description" content="{{ $meta_description }}">
    @endif
    <meta name="author" content="Drgham Zaref Dakhol">
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/icons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/icons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/icons/favicon-16x16.png">
    <link rel="manifest" href="{{ url("public/front/assets/images/icons/site.html") }}">
    <link rel="mask-icon" href="{{ url("public/front/assets/images/icons/safari-pinned-tab.svg") }}" color="#666666">
    <link rel="shortcut icon" href="{{ url("public/front/assets/images/icons/favicon.ico") }}">
    <meta name="apple-mobile-web-app-title" content="Molla">
    <meta name="application-name" content="Molla">
    <meta name="msapplication-TileColor" content="#cc9966">
    <meta name="msapplication-config" content="assets/images/icons/browserconfig.xml">
    <meta name="theme-color" content="#ffffff">
    <!-- Plugins CSS File -->
    <link rel="stylesheet" href="{{ url("public/front/assets/css/bootstrap.min.css") }}">
    <link rel="stylesheet" href="{{ url("public/front/assets/css/plugins/owl-carousel/owl.carousel.css") }}">
    <link rel="stylesheet" href="{{ url("public/front/assets/css/plugins/magnific-popup/magnific-popup.css") }}">
    <!-- Main CSS File -->
    <link rel="stylesheet" href="{{ url("public/front/assets/css/style.css") }}">
    <link rel="stylesheet" href="{{ url("public/front/assets/css/plugins/nouislider/nouislider.css") }}">
</head>

<body>
    <div class="page-wrapper">
        @include('client.layout.header')

        @yield('content')

        @include('client.layout.footer')
    </div><!-- End .page-wrapper -->

    <button id="scroll-top" title="Back to Top"><i class="icon-arrow-up"></i></button>

    @include('client.layout.mobile-menu')

    @include('client.layout.auth-modal')

    @include('client.layout.newsletter')

    @include('client.layout.js')

    @stack('script')
</body>
</html>
