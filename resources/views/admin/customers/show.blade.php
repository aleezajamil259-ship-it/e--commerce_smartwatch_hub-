@extends('admin.layouts.app')

@section('title', $customer->full_name)
@section('page-title', 'Customer Details')

@section('breadcrumb')
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.customers.index') }}">Customers</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $customer->full_name }}</li>
    </ol>
@endsection

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-section-title">{{ $customer->full_name }}</h2>
            <p class="text-muted mb-0">Customer since {{ $customer->created_at->format('M d, Y') }}</p>
        </div>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Back to Customers</a>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-lg-4">
            <div class="admin-card">
                <div class="admin-card-header"><h5 class="mb-0">Contact Information</h5></div>
                <div class="admin-card-body">
                    <ul class="admin-info-list">
                        <li><span>Email</span><strong>{{ $customer->email }}</strong></li>
                        <li><span>Phone</span><strong>{{ $customer->phone }}</strong></li>
                        <li><span>Address</span><strong>{{ $customer->address }}</strong></li>
                        <li><span>City</span><strong>{{ $customer->city }}</strong></li>
                        <li><span>Postcode</span><strong>{{ $customer->postcode }}</strong></li>
                        <li><span>Country</span><strong>{{ $customer->country }}</strong></li>
                        <li><span>Total Orders</span><strong>{{ $customer->orders->count() }}</strong></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-header"><h5 class="mb-0">Order History</h5></div>
                <div class="admin-card-body p-0">
                    @if ($customer->orders->isEmpty())
                        <div class="admin-empty-state py-4">
                            <p class="mb-0">No orders placed yet.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table admin-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Items</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($customer->orders as $order)
                                        <tr>
                                            <td><code>{{ $order->order_number }}</code></td>
                                            <td>{{ $order->items_count }}</td>
                                            <td>£{{ number_format($order->total, 2) }}</td>
                                            <td>{{ $order->status_label }}</td>
                                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
