@extends('admin.layouts.app')

@section('title', 'Products')
@section('page-title', 'Products')

@section('breadcrumb')
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Products</li>
    </ol>
@endsection

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-section-title">All Products</h2>
            <p class="text-muted mb-0">Manage watches and inventory for your store.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add Product
        </a>
    </div>

    <div class="admin-card mt-4">
        <div class="admin-card-body p-0">
            @if ($products->isEmpty())
                <div class="admin-empty-state py-5">
                    <i class="bi bi-box-seam"></i>
                    <p>No products yet</p>
                    <small class="text-muted">Add your first watch product to the catalog.</small>
                    <div class="mt-3">
                        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg"></i> Add Product
                        </a>
                    </div>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table admin-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Updated</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>
                                        <div class="admin-product-cell">
                                            @if ($product->image)
                                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="admin-product-thumb">
                                            @else
                                                <div class="admin-product-thumb admin-product-thumb-placeholder">
                                                    <i class="bi bi-image"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong>{{ $product->name }}</strong>
                                                @if ($product->sku)
                                                    <br><small class="text-muted">SKU: {{ $product->sku }}</small>
                                                @endif
                                                @if ($product->is_featured)
                                                    <br><span class="badge bg-warning-subtle text-warning">Featured</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $product->category?->name ?? '—' }}</td>
                                    <td>
                                        <strong>£{{ number_format($product->price, 2) }}</strong>
                                        @if ($product->compare_price)
                                            <br><small class="text-muted text-decoration-line-through">£{{ number_format($product->compare_price, 2) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($product->stock <= 0)
                                            <span class="badge bg-danger-subtle text-danger">Out of stock</span>
                                        @elseif ($product->stock <= 5)
                                            <span class="badge bg-warning-subtle text-warning">{{ $product->stock }} left</span>
                                        @else
                                            {{ $product->stock }}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($product->is_active)
                                            <span class="badge bg-success-subtle text-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>{{ $product->updated_at->format('M d, Y') }}</td>
                                    <td class="text-end">
                                        <div class="admin-table-actions">
                                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @if ($products->hasPages())
            <div class="admin-card-footer">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
