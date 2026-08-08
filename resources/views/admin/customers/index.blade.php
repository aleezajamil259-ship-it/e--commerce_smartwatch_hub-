@extends('admin.layouts.app')

@section('title', 'Customers')
@section('page-title', 'Customers')

@section('breadcrumb')
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Customers</li>
    </ol>
@endsection

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-section-title">All Customers</h2>
            <p class="text-muted mb-0">Customers who have placed orders on SmartWatch Hub.</p>
        </div>
    </div>

    <div class="admin-card mt-4">
        <div class="admin-card-body p-0">
            @if ($customers->isEmpty())
                <div class="admin-empty-state py-5">
                    <i class="bi bi-people"></i>
                    <p>No customers yet</p>
                    <small class="text-muted">Customers are created when orders are placed.</small>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table admin-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Location</th>
                                <th>Orders</th>
                                <th>Joined</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($customers as $customer)
                                <tr>
                                    <td>{{ $customer->id }}</td>
                                    <td><strong>{{ $customer->full_name }}</strong></td>
                                    <td>{{ $customer->email }}</td>
                                    <td>{{ $customer->phone }}</td>
                                    <td>{{ $customer->city }}, {{ $customer->country }}</td>
                                    <td>{{ $customer->orders_count }}</td>
                                    <td>{{ $customer->created_at->format('M d, Y') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-outline-primary">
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
        @if ($customers->hasPages())
            <div class="admin-card-footer">{{ $customers->links() }}</div>
        @endif
    </div>
@endsection
