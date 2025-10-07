@extends('client.layout.app')

@section('content')
 <main class="main">
        	<div class="page-header text-center" style="background-image: url('{{ url("/public/front/assets/images/page-header-bg.jpg") }}')">
        		<div class="container">
        			<h1 class="page-title">My Account<span>Shop</span></h1>
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav mb-3">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('client') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">My Account</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content">
            	<div class="dashboard">
	                <div class="container">
	                	<div class="row">
                            <div class="col-md-12">
                                @if(session('success'))
                                    <div class="alert alert-success mt-2">{{ session('success') }}</div><br>
                                @endif

                                @if($errors->any())
                                    <div class="alert alert-danger mt-2">
                                        <ul class="mb-0">
                                            @foreach($errors->all() as $err)
                                                <li>{{ $err }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <br>
                                @endif
                            </div>
	                		<aside class="col-md-4 col-lg-3">
	                			<ul class="nav nav-dashboard flex-column mb-3 mb-md-0" role="tablist">
								    <li class="nav-item">
								        <a class="nav-link active" id="tab-dashboard-link" data-toggle="tab" href="#tab-dashboard" role="tab" aria-controls="tab-dashboard" aria-selected="true">Dashboard</a>
								    </li>
								    <li class="nav-item">
								        <a class="nav-link" id="tab-orders-link" data-toggle="tab" href="#tab-orders" role="tab" aria-controls="tab-orders" aria-selected="false">Orders</a>
								    </li>
								    <li class="nav-item">
								        <a class="nav-link" id="tab-account-link" data-toggle="tab" href="#tab-account" role="tab" aria-controls="tab-account" aria-selected="false">Account Details</a>
								    </li>
								    <li class="nav-item">
								        <a class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" href="javascript:;">Sign Out</a>
								    </li>
								</ul>
	                		</aside><!-- End .col-lg-3 -->

	                		<div class="col-md-8 col-lg-9">
	                			<div class="tab-content">
								    <div class="tab-pane fade show active" id="tab-dashboard" role="tabpanel" aria-labelledby="tab-dashboard-link">
								    	<p>Hello <span class="font-weight-normal text-dark">{{ auth()->user()->name }}</span>,
								    	<br>
								    	From your account dashboard you can view your <a href="#tab-orders" onclick="document.getElementById('tab-orders-link').click()" class="tab-trigger-link link-underline">recent orders</a>, manage your shipping and billing addresses, and <a href="#tab-account" onclick="document.getElementById('tab-account-link').click()" class="tab-trigger-link">edit your password and account details</a>.</p>
								    </div><!-- .End .tab-pane -->

								    <div class="tab-pane fade" id="tab-orders" role="tabpanel" aria-labelledby="tab-orders-link">
                                        <div id="orders-container" class="text-center py-4">
                                            <div class="spinner-border text-primary d-none" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- .End .tab-pane -->

								    <div class="tab-pane fade" id="tab-account" role="tabpanel" aria-labelledby="tab-account-link">
								    	    <form action="{{ route('client.profile.update') }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <label>Full Name *</label>
                                                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="form-control" required>
                                                <small class="form-text">This will be how your name will be displayed in the account section and in reviews</small>

                                                <label>Email address *</label>
                                                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-control" required>

                                                <label>Current password (leave blank to leave unchanged)</label>
                                                <input type="password" name="current_password" class="form-control">

                                                <label>New password (leave blank to leave unchanged)</label>
                                                <input type="password" name="password" class="form-control">

                                                <label>Confirm new password</label>
                                                <input type="password" name="password_confirmation" class="form-control mb-2">

                                                <button type="submit" class="btn btn-outline-primary-2">
                                                    <span>SAVE CHANGES</span>
                                                    <i class="icon-long-arrow-right"></i>
                                                </button>
                                            </form>
								    </div><!-- .End .tab-pane -->
								</div>
	                		</div><!-- End .col-lg-9 -->
	                	</div><!-- End .row -->
	                </div><!-- End .container -->
                </div><!-- End .dashboard -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->
@endsection
@push('script')
<script>
document.addEventListener("DOMContentLoaded", function() {
    let ordersLoaded = false;

    document.getElementById('tab-orders-link').addEventListener('click', function() {
        if (!ordersLoaded) {
            let container = document.getElementById('orders-container');
            let spinner = container.querySelector('.spinner-border');
            spinner.classList.remove('d-none');

            fetch("{{ route('my-orders.index') }}")
                .then(response => response.json())
                .then(data => {
                    spinner.classList.add('d-none');
                    container.innerHTML = data.html;
                    ordersLoaded = true;

                    const modal = new bootstrap.Modal(document.getElementById('orderModal'));
                    const modalBody = document.getElementById('order-modal-body');

                    document.querySelectorAll('.view-order-btn').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const orderId = this.dataset.id;
                            modal.show();
                            modalBody.innerHTML = `
                                <div class="text-center py-5">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </div>
                            `;

                            fetch("{{ route('my-orders.show', ':id') }}".replace(':id', orderId))
                                .then(res => res.text())
                                .then(html => {
                                    modalBody.innerHTML = html;
                                })
                                .catch(err => {
                                    modalBody.innerHTML = "<p class='text-danger text-center py-3'>Failed to load order details.</p>";
                                });
                        });
                    });

                    document.querySelectorAll('.review-btn').forEach(btn => {
                        btn.addEventListener('click', function(){
                            const orderId = this.dataset.orderId;
                            const productId = this.dataset.productId;

                            const modal = new bootstrap.Modal(document.getElementById('reviewModal'));
                            const modalBody = document.getElementById('review-modal-body');

                            modal.show();
                            modalBody.innerHTML = `<div class="text-center py-5">
                                                        <div class="spinner-border text-primary" role="status"></div>
                                                    </div>`;

                            fetch("{{ route('my-orders.review-view', ':id') }}".replace(':id', orderId))
                                .then(res => res.text())
                                    .then(html => {
                                    modalBody.innerHTML = html;

                                    modalBody.querySelectorAll('.review-form').forEach(form => {
                                        form.addEventListener('submit', function(e){
                                            e.preventDefault();

                                            const formData = new FormData(this);

                                            fetch("{{ route('review.store') }}", {
                                                method: "POST",
                                                headers: {
                                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                                },
                                                body: formData
                                            })
                                            .then(res => res.json())
                                            .then(res => {
                                                if(res.success){
                                                    form.innerHTML = "<p class='text-success'>Review submitted successfully!</p>";
                                                } else {
                                                    form.innerHTML = "<p class='text-danger'>Failed to submit review.</p>";
                                                }
                                            })
                                            .catch(() => {
                                                form.innerHTML = "<p class='text-danger'>Error submitting review.</p>";
                                            });
                                        });
                                    });
                                })
                                .catch(()=> modalBody.innerHTML="<p class='text-danger'>Failed to load reviews</p>");
                        });
                    });



                })
                .catch(err => {
                    spinner.classList.add('d-none');
                    container.innerHTML = "<p class='text-danger'>Error loading orders</p>";
                });
        }
    });
});
</script>
@endpush

