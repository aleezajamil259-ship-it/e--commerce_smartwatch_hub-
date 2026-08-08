@extends('admin.layouts.app')

@section('title', 'Orders')
@section('page-title', 'Orders')

@section('breadcrumb')
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Orders</li>
    </ol>
@endsection

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-section-title">All Orders</h2>
            <p class="text-muted mb-0">View and manage customer orders.</p>
        </div>
    </div>

    <div class="admin-card mt-3 mb-4">
        <div class="admin-card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Filter by Status</label>
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        @foreach (\App\Models\Order::STATUSES as $value => $label)
                            <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-body p-0">
            @if ($orders->isEmpty())
                <div class="admin-empty-state py-5">
                    <i class="bi bi-cart-check"></i>
                    <p>No orders yet</p>
                    <small class="text-muted">Orders placed by customers will appear here.</small>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table admin-table mb-0">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td><code>{{ $order->order_number }}</code></td>
                                    <td>
                                        <strong>{{ $order->customer_name }}</strong>
                                        <br><small class="text-muted">{{ $order->customer_email }}</small>
                                    </td>
                                    <td>{{ $order->items_count }}</td>
                                    <td>£{{ number_format($order->total, 2) }}</td>
                                    <td>{{ $order->payment_method_label }}</td>
                                    <td>
                                        @php
                                            $badgeClass = match($order->status) {
                                                'completed' => 'bg-success-subtle text-success',
                                                'processing' => 'bg-info-subtle text-info',
                                                'cancelled' => 'bg-danger-subtle text-danger',
                                                default => 'bg-warning-subtle text-warning',
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $order->status_label }}</span>
                                    </td>
                                    <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        @if ($orders->hasPages())
            <div class="admin-card-footer">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
