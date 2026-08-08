<header class="admin-navbar">
    <div class="admin-navbar-left">
        <h1 class="admin-page-title">@yield('page-title', 'Dashboard')</h1>
        @hasSection('breadcrumb')
            <nav aria-label="breadcrumb" class="admin-breadcrumb">
                @yield('breadcrumb')
            </nav>
        @endif
    </div>

    <div class="admin-navbar-right">
        <span class="admin-user-badge">
            <i class="bi bi-person-circle"></i>
            Administrator
        </span>
    </div>
</header>
