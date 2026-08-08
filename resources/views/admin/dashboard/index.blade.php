@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
    </ol>
@endsection

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="admin-stat-body">
                    <p class="admin-stat-label">Total Products</p>
                    <h3 class="admin-stat-value">{{ number_format($stats['products']) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon bg-success-subtle text-success">
                    <i class="bi bi-cart-check"></i>
                </div>
                <div class="admin-stat-body">
                    <p class="admin-stat-label">Total Orders</p>
                    <h3 class="admin-stat-value">{{ number_format($stats['orders']) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon bg-info-subtle text-info">
                    <i class="bi bi-people"></i>
                </div>
                <div class="admin-stat-body">
                    <p class="admin-stat-label">Customers</p>
                    <h3 class="admin-stat-value">{{ number_format($stats['customers']) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="admin-stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-currency-pound"></i>
                </div>
                <div class="admin-stat-body">
                    <p class="admin-stat-label">Revenue</p>
                    <h3 class="admin-stat-value">£{{ number_format($stats['revenue'], 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5 class="mb-0">Welcome to SmartWatch Hub Admin</h5>
                </div>
                <div class="admin-card-body">
                    <p class="text-muted mb-3">
                        This is your admin control panel for managing the SmartWatch Hub e-commerce platform.
                        Use the sidebar to navigate once more sections are added in the next phase.
                    </p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="admin-quick-action">
                                <i class="bi bi-plus-circle"></i>
                                <div>
                                    <strong>Add Products</strong>
                                    <p class="mb-0 text-muted small">Manage your watch catalog</p>
                                </div>
                                <span class="badge bg-secondary">Phase 2</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="admin-quick-action">
                                <i class="bi bi-receipt"></i>
                                <div>
                                    <strong>View Orders</strong>
                                    <p class="mb-0 text-muted small">Track customer purchases</p>
                                </div>
                                <span class="badge bg-secondary">Phase 2</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="admin-quick-action">
                                <i class="bi bi-gear"></i>
                                <div>
                                    <strong>Settings</strong>
                                    <p class="mb-0 text-muted small">Store &amp; admin preferences</p>
                                </div>
                                <span class="badge bg-secondary">Phase 2</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5 class="mb-0">Recent Activity</h5>
                </div>
                <div class="admin-card-body">
                    @if ($recentOrders->isEmpty())
                        <div class="admin-empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>No activity yet</p>
                            <small class="text-muted">New orders will appear here.</small>
                        </div>
                    @else
                        <div class="admin-activity-list">
                            @foreach ($recentOrders as $order)
                                @php
                                    $badgeClass = match($order->status) {
                                        'completed' => 'bg-success-subtle text-success',
                                        'processing' => 'bg-info-subtle text-info',
                                        'cancelled' => 'bg-danger-subtle text-danger',
                                        default => 'bg-warning-subtle text-warning',
                                    };
                                @endphp
                                <a href="{{ route('admin.orders.show', $order) }}" class="admin-activity-item">
                                    <span class="admin-activity-icon">
                                        <i class="bi bi-bag-check"></i>
                                    </span>
                                    <span class="admin-activity-content">
                                        <strong>{{ $order->order_number }}</strong>
                                        <small>{{ $order->customer_name }} · £{{ number_format($order->total, 2) }}</small>
                                        <small class="text-muted">{{ $order->created_at->diffForHumans() }}</small>
                                    </span>
                                    <span class="badge {{ $badgeClass }}">{{ $order->status_label }}</span>
                                </a>
                            @endforeach
                        </div>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary w-100 mt-3">
                            View All Orders
                        </a>
                    @endif
                </div>
            </div>

            <div class="admin-card mt-4">
                <div class="admin-card-header">
                    <h5 class="mb-0">System Info</h5>
                </div>
                <div class="admin-card-body">
                    <ul class="admin-info-list">
                        <li>
                            <span>Application</span>
                            <strong>{{ config('app.name') }}</strong>
                        </li>
                        <li>
                            <span>Environment</span>
                            <strong>{{ config('app.env') }}</strong>
                        </li>
                        <li>
                            <span>Laravel</span>
                            <strong>{{ app()->version() }}</strong>
                        </li>
                        <li>
                            <span>Database</span>
                            <strong>{{ config('database.connections.mysql.database') }}</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
