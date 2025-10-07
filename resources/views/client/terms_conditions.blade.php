@extends('client.layout.app')

@section('content')
<main class="main">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="breadcrumb-nav border-0 mb-0">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('client') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active" aria-current="page">Terms & Conditions</li>
            </ol>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="container">
        <div class="page-header page-header-big text-center" style="background-image: url('{{ url("/public/front/assets/images/page-header-bg.jpg") }}')">
            <h1 class="page-titl">Terms & Conditions<span>Please read carefully</span></h1>
        </div>
    </div>

    <!-- Page Content -->
    <div class="page-content pb-6">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="terms-content">
                        <h2 class="title mb-3">1. Introduction</h2>
                        <p>Welcome to our e-commerce platform. By using our website, you agree to comply with and be bound by the following terms and conditions. Please review them carefully.</p>

                        <h2 class="title mb-3">2. Use of Website</h2>
                        <p>You agree to use our website for lawful purposes only. Any unauthorized use of this website may give rise to a claim for damages or be a criminal offense.</p>

                        <h2 class="title mb-3">3. Products and Pricing</h2>
                        <p>We make every effort to display accurate information regarding products, pricing, and availability. However, errors may occur, and we reserve the right to correct them at any time without prior notice.</p>

                        <h2 class="title mb-3">4. Orders and Payments</h2>
                        <p>All orders are subject to acceptance and availability. Payment must be made in full before products are shipped. We accept various secure payment methods as indicated on our website.</p>

                        <h2 class="title mb-3">5. Shipping and Delivery</h2>
                        <p>We aim to deliver products within the estimated delivery time. However, we are not responsible for delays caused by third-party carriers, customs, or unforeseen circumstances.</p>

                        <h2 class="title mb-3">6. Returns and Refunds</h2>
                        <p>Returns are accepted in accordance with our return policy. Products must be returned in their original condition. Refunds will be processed after the returned item has been inspected.</p>

                        <h2 class="title mb-3">7. Privacy</h2>
                        <p>Your privacy is important to us. We collect and use personal information according to our privacy policy. By using our website, you consent to such practices.</p>

                        <h2 class="title mb-3">8. Limitation of Liability</h2>
                        <p>We are not liable for any damages resulting from the use or inability to use our website or products, except as required by law.</p>

                        <h2 class="title mb-3">9. Changes to Terms</h2>
                        <p>We reserve the right to update or modify these terms at any time. Changes will be posted on this page with the effective date.</p>

                        <h2 class="title mb-3">10. Contact Us</h2>
                        <p>If you have any questions regarding these Terms & Conditions, please contact us at:</p>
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
