<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <div class="brand-link">
            <!--begin::Brand Image-->
            <img src="{{ url('public/assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
                class="brand-image opacity-75 shadow" />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">E-Commerce</span>
            <!--end::Brand Text-->
        </div>
        <!--end::Brand Link-->
    </div>
    <!--end::Sidebar Brand-->
    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation"
                aria-label="Main navigation" data-accordion="false" id="navigation">
                <li class="nav-item">
                    <a href="{{ url('admin/dashboard') }}" class="nav-link {{ Request::segment(2) === 'dashboard' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('list.index') }}" class="nav-link {{ Request::segment(2) === 'list' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-people"></i>
                        <p>Admin</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('clients.index') }}" class="nav-link {{ Request::segment(2) === 'clients' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-people"></i>
                        <p>Clients</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/orders') }}" class="nav-link {{ Request::segment(2) === 'orders' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-bag-check"></i>
                        <p>Orders</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/categories') }}" class="nav-link {{ Request::segment(2) === 'categories' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-list"></i>
                        <p>Category</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/sub-categories') }}" class="nav-link {{ Request::segment(2) === 'sub-categories' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-list"></i>
                        <p>Sub Category</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/colors') }}" class="nav-link {{ Request::segment(2) === 'colors' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-palette"></i>
                        <p>Colors</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/brands') }}" class="nav-link {{ Request::segment(2) === 'brands' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-tags"></i>
                        <p>Brand</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/products') }}" class="nav-link {{ Request::segment(2) === 'products' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-box"></i>
                        <p>Product</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/discounts') }}" class="nav-link {{ Request::segment(2) === 'discounts' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-tag"></i>
                        <p>Discounts</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/shipping-charges') }}" class="nav-link {{ Request::segment(2) === 'shipping-charges' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-truck"></i>
                        <p>Shipping Charges</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/system/settings') }}" class="nav-link {{ Request::segment(3) === 'settings' ? 'active' : '' }}">
                        <i class="nav-icon bi bi-gear"></i>
                        <p>System Settings</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-pencil-square"></i>
                        <p>
                            Forms
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="./forms/general.html" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>General Elements</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
            <!--end::Sidebar Menu-->
        </nav>
    </div>
    <!--end::Sidebar Wrapper-->
</aside>
