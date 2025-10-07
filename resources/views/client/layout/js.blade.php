<!-- Plugins JS File -->
<script src="{{ url("public/front/assets/js/jquery.min.js") }}"></script>
<script src="{{ url("public/front/assets/js/bootstrap.bundle.min.js") }}"></script>
<script src="{{ url("public/front/assets/js/jquery.hoverIntent.min.js") }}"></script>
<script src="{{ url("public/front/assets/js/jquery.waypoints.min.js") }}"></script>
<script src="{{ url("public/front/assets/js/superfish.min.js") }}"></script>
<script src="{{ url("public/front/assets/js/owl.carousel.min.js") }}"></script>
<script src="{{ url("public/front/assets/js/bootstrap-input-spinner.js") }}"></script>
<script src="{{ url("public/front/assets/js/jquery.elevateZoom.min.js") }}"></script>
<script src="{{ url("public/front/assets/js/bootstrap-input-spinner.js") }}"></script>
<script src="{{ url("public/front/assets/js/jquery.magnific-popup.min.js") }}"></script>
@if (!request()->routeIs('client.products.show'))
    <script src="{{ url('public/front/assets/js/wNumb.js') }}"></script>
    <script src="{{ url('public/front/assets/js/nouislider.min.js') }}"></script>
@endif
<!-- Main JS File -->
<script src="{{ url("public/front/assets/js/main.js") }}"></script>

<!-- Search-->
<script>
$(function() {
    $('#q').on('keyup', function() {
        let query = $(this).val();

        if(query.length < 2){
            $('#search-results').empty();
            return;
        }

        $.ajax({
            url: "{{ route('client.products.search') }}",
            method: "POST",
            data: {
                q: query,
                _token: "{{ csrf_token() }}"
            },
            success: function(products) {
                let html = '';
                let productUrl = "{{ route('client.products.show', ':id') }}";
                let imageUrl = "{{ route('client.product.image', ':filename') }}";
                if(products.length > 0) {
                    html += '<ul class="list-group shadow rounded">';
                    $.each(products, function(i, product) {
                        let url = productUrl.replace(':id', product.id);
                        let img = imageUrl.replace(':filename', product.primary_image.filename);
                        html += `
                            <li class="list-group-item d-flex align-items-center" style="display:grid !important;grid-template-columns:1fr 4fr">
                                <img src="${img}" class="me-2 rounded" style="width:40px; height:40px; object-fit:cover;">
                                <a href="${url}">
                                    <div style="font-size:1.4rem;">
                                        <div class="fw-semibold">${product.title}</div>
                                        <small class="text-muted">${product.price}$</small>
                                    </div>
                                </a>
                            </li>
                        `;
                    });
                    html += '</ul>';
                } else {
                    html = '<div class="alert alert-warning mb-0" style="background:#cc9966">No products found</div>';
                }

                $('#search-results').html(html);
            }
        });
    });
});

// Cart
function updateCartDropdown(cart, total) {
    let html = '';
    let imageUrl = "{{ route('client.product.image', ':filename') }}";
    $.each(cart, function(key, item) {
        let img = imageUrl.replace(':filename', item.attributes.image);
        html += `
            <div class="product">
                <div class="product-cart-details">
                    <h4 class="product-title">
                        <a href="#">${item.name}</a>
                    </h4>
                    <span class="cart-product-info">
                        <span class="cart-product-qty">${item.quantity}</span>
                        x $${item.price}
                    </span>
                </div>
                <figure class="product-image-container">
                    <img src="${img}" alt="${item.name}" style="width:60px;">
                </figure>
                <a href="#" class="btn-remove" data-id="${item.id}" title="Remove Product" style="font-size:2rem">x</a>
            </div>`;
    });

    $('.dropdown-cart-products').html(html);
    $('.cart-total-price').text(`$${total}`);
}

// Load Cart
$(document).ready(function() {
    $.get("{{ route('cart.content') }}", function(res) {
        $('.cart-count').text(res.count);
        updateCartDropdown(res.cart, res.total);
    });
});

// Remove Items From Cart
$(document).on('click', '.btn-remove', function(e) {
    e.preventDefault();

    let btn = $(this);
    let productId = $(this).data('id');
    let currentRoute = "{{ Route::currentRouteName() }}";

    $.ajax({
        url: "{{ route('cart.remove') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            id: productId
        },
        success: function(res) {
            if(res.status) {
                $('.cart-count').text(res.count);
                updateCartDropdown(res.cart, res.total);

                if (currentRoute === "cart.index")
                {
                    btn.closest('tr').fadeOut(300, function() {
                        $(this).remove();
                    });

                    $('#sub-total').text("$"+res.total);

                    $('#grand-total').text("$"+res.total);
                }

            }
        }
    });
});

// Client Registration
$(document).ready(function() {
    $('#registerForm').on('submit', function(e) {
        e.preventDefault();

        $('#register-message').remove();

        let $btn = $('#registerForm button[type="submit"]');
        let btnOldHtml = $btn.html();

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Processing...');

        $.ajax({
            url: $(this).attr('action'),
            method: "POST",
            data: $(this).serialize(),
            success: function(response) {
                if(response.success) {
                    $('#registerForm .form-footer').append(`
                        <div id="register-message" class="mt-3 text-success">
                            ✅ ${response.message || "Registration successful! Please check your email for verification."}
                        </div>
                    `);
                    $('#registerForm')[0].reset();
                }
            },
            error: function(xhr) {
                if(xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMsg = Object.values(errors).join("⚠️ <br>");
                    $('#registerForm .form-footer').append(`
                        <div id="register-message" class="mt-3 text-danger">
                             ${errorMsg}
                        </div>
                    `);
                } else {
                    $('#registerForm .form-footer').append(`
                        <div id="register-message" class="mt-3 text-danger">
                            ❌ Something went wrong, please try again.
                        </div>
                    `);
                }
            },
            complete: function() {
                $btn.prop('disabled', false).html(btnOldHtml);
            }
        });
    });
});

// Client Login
$(document).ready(function() {
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();

        $('#login-message').remove();

        let $btn = $('#loginForm button[type="submit"]');
        let btnOldHtml = $btn.html();

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Logging in...');

        $.ajax({
            url: $(this).attr('action'),
            method: "POST",
            data: $(this).serialize(),
            success: function(response) {
                if(response.success) {
                    if(response.redirect) {
                        setTimeout(() => {
                            window.location.href = response.redirect;
                        }, 1000);
                    }
                } else {
                    $('#loginForm .form-footer').append(`
                        <div id="login-message" class="mt-3 text-danger">
                            ❌ ${response.message || "Invalid login credentials."}
                        </div>
                    `);
                }
            },
            error: function(xhr) {
                if(xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMsg = Object.values(errors).join("⚠️ <br>");
                    $('#loginForm .form-footer').append(`
                        <div id="login-message" class="mt-3 text-danger">
                             ${errorMsg}
                        </div>
                    `);
                }
                if(xhr.status === 401 || 403) {
                    $('#loginForm .form-footer').append(`
                        <div id="login-message" class="mt-3 text-danger">
                            ⚠️ ${xhr.responseJSON.message}
                        </div>
                    `);
                }
                else {
                    $('#loginForm .form-footer').append(`
                        <div id="login-message" class="mt-3 text-danger">
                            ❌ Something went wrong, please try again.
                        </div>
                    `);
                }
            },
            complete: function() {
                $btn.prop('disabled', false).html(btnOldHtml);
            }
        });
    });
});

// Toggle WishList
document.querySelectorAll('.toggle-wishlist').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        let productId = this.dataset.id;
        let btnEl = this;

        fetch("{{ route('wishlist.toggle') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Content-Type": "application/json",
            },
            body: JSON.stringify({ product_id: productId }),
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'added') {
                btnEl.classList.add('active');
                btnEl.querySelector('span').innerText = 'Remove from wishlist';
            } else {
                btnEl.classList.remove('active');
                btnEl.querySelector('span').innerText = 'Add to wishlist';
            }
            document.querySelector('.wishlist-count').innerText = "(" + data.count + ")";
        })
        .catch(err => console.error(err));
    });
});
</script>


