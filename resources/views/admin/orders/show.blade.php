@extends('admin.layouts.app')

@section('title', 'Order '.$order->order_number)
@section('page-title', 'Order Details')

@section('breadcrumb')
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Orders</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $order->order_number }}</li>
    </ol>
@endsection

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-section-title">Order {{ $order->order_number }}</h2>
            <p class="text-muted mb-0">Placed on {{ $order->created_at->format('M d, Y \a\t H:i') }}</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Back to Orders</a>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-header"><h5 class="mb-0">Order Items</h5></div>
                <div class="admin-card-body p-0">
                    <div class="table-responsive">
                        <table class="table admin-table mb-0">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>{{ $item->product_name }}</td>
                                        <td>£{{ number_format($item->price, 2) }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>£{{ number_format($item->subtotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total</th>
                                    <th>£{{ number_format($order->total, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card mb-4">
                <div class="admin-card-header"><h5 class="mb-0">Update Status</h5></div>
                <div class="admin-card-body">
                    <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <select name="status" class="form-select mb-3">
                            @foreach (\App\Models\Order::STATUSES as $value => $label)
                                <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary w-100">Update Status</button>
                    </form>
                </div>
            </div>

            <div class="admin-card mb-4">
                <div class="admin-card-header"><h5 class="mb-0">Payment</h5></div>
                <div class="admin-card-body">
                    <p class="mb-0"><strong>{{ $order->payment_method_label }}</strong></p>
                    @if ($order->payment_method === 'cash_on_delivery')
                        <small class="text-muted">Customer will pay on delivery</small>
                    @endif
                </div>
            </div>

            <div class="admin-card mb-4">
                <div class="admin-card-header"><h5 class="mb-0">Customer</h5></div>
                <div class="admin-card-body">
                    <p class="mb-1"><strong>{{ $order->customer_name }}</strong></p>
                    <p class="mb-1"><a href="mailto:{{ $order->customer_email }}">{{ $order->customer_email }}</a></p>
                    <p class="mb-1">{{ $order->customer_phone }}</p>
                    @if ($order->customer)
                        <a href="{{ route('admin.customers.show', $order->customer) }}" class="btn btn-sm btn-outline-primary mt-2">View Customer</a>
                    @endif
                </div>
            </div>

            <div class="admin-card">
                <div class="admin-card-header"><h5 class="mb-0">Shipping Address</h5></div>
                <div class="admin-card-body">
                    <p class="mb-0">
                        {{ $order->shipping_address }}<br>
                        {{ $order->shipping_city }}, {{ $order->shipping_postcode }}<br>
                        {{ $order->shipping_country }}
                    </p>
                    @if ($order->notes)
                        <hr>
                        <p class="mb-0"><strong>Notes:</strong><br>{{ $order->notes }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
