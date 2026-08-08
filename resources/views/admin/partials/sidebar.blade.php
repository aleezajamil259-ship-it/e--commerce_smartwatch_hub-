<aside class="admin-sidebar">
    <div class="admin-sidebar-brand">
        <a href="{{ route('admin.dashboard') }}">
            <i class="bi bi-smartwatch"></i>
            <span>SmartWatch Hub</span>
        </a>
        <small>Admin Panel</small>
    </div>

    <nav class="admin-sidebar-nav">
        <p class="admin-nav-label">Main</p>
        <ul>
            <li>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
        </ul>

        <p class="admin-nav-label">Catalog</p>
        <ul>
            <li>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    <span>Categories</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Products</span>
                </a>
            </li>
        </ul>

        <p class="admin-nav-label">Content</p>
        <ul>
            <li>
                <a href="{{ route('admin.sliders.index') }}" class="{{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}">
                    <i class="bi bi-images"></i>
                    <span>Sliders</span>
                </a>
            </li>
        </ul>

        <p class="admin-nav-label">Sales</p>
        <ul>
            <li>
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="bi bi-cart-check"></i>
                    <span>Orders</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Customers</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.contact-messages.index') }}" class="{{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}">
                    <i class="bi bi-envelope"></i>
                    <span>Messages</span>
                </a>
            </li>
        </ul>

    </nav>

    <div class="admin-sidebar-footer">
        <a href="{{ route('home') }}" target="_blank">
            <i class="bi bi-box-arrow-up-right"></i>
            <span>View Store</span>
        </a>
    </div>
</aside>
