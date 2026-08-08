@extends('admin.layouts.app')

@section('title', 'Add Product')
@section('page-title', 'Add Product')

@section('breadcrumb')
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Products</a></li>
        <li class="breadcrumb-item active" aria-current="page">Add</li>
    </ol>
@endsection

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-section-title">Add Product</h2>
            <p class="text-muted mb-0">Create a new watch product for your store.</p>
        </div>
    </div>

    <div class="admin-card mt-4">
        <div class="admin-card-body">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.products._form', ['submitLabel' => 'Create Product'])
            </form>
        </div>
    </div>
@endsection
