@extends('client.layout.app')

@section('content')
<main class="main">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="breadcrumb-nav border-0 mb-0">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('client') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
            </ol>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="container">
        <div class="page-header page-header-big text-center" style="background-image: url('{{ url("/public/front/assets/images/page-header-bg.jpg") }}')">
            <h1 class="page-title">Privacy Policy<span>Your privacy matters to us</span></h1>
        </div>
    </div>

    <!-- Page Content -->
    <div class="page-content pb-6">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="privacy-content">
                        <h2 class="title mb-3">1. Introduction</h2>
                        <p>We respect your privacy and are committed to protecting your personal information. This Privacy Policy explains how we collect, use, and safeguard your data.</p>

                        <h2 class="title mb-3">2. Information We Collect</h2>
                        <p>We may collect personal information such as your name, email address, phone number, and payment information when you make a purchase or interact with our website.</p>

                        <h2 class="title mb-3">3. How We Use Your Information</h2>
                        <p>We use your information to process orders, improve our services, send promotional emails (if you opted in), and provide customer support.</p>

                        <h2 class="title mb-3">4. Sharing of Information</h2>
                        <p>We do not sell or rent your personal information to third parties. We may share data with trusted service providers who help us operate the website and fulfill orders.</p>

                        <h2 class="title mb-3">5. Cookies and Tracking</h2>
                        <p>Our website uses cookies to enhance your experience, analyze site traffic, and provide personalized content. You can disable cookies in your browser settings if you prefer.</p>

                        <h2 class="title mb-3">6. Data Security</h2>
                        <p>We implement reasonable security measures to protect your personal information from unauthorized access, disclosure, alteration, or destruction.</p>

                        <h2 class="title mb-3">7. Your Rights</h2>
                        <p>You have the right to access, update, or delete your personal information. To exercise these rights, please contact us using the details below.</p>

                        <h2 class="title mb-3">8. Changes to This Policy</h2>
                        <p>We may update this Privacy Policy from time to time. Changes will be posted on this page with the effective date, so please review it periodically.</p>

                        <h2 class="title mb-3">9. Contact Us</h2>
                        <p>If you have any questions about this Privacy Policy, please contact us:</p>
                        <ul>
                            <li>Phone: <a href="tel:+971569184468">+971 569184468</a></li>
                            <li>Email: <a href="mailto:drghamdakhol@gmail.com">drghamdakhol@gmail.com</a></li>
                            <li>Address: Dubai, United Arab Emirates</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
