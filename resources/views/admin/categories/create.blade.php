@extends('admin.layouts.app')

@section('title', 'Add Category')
@section('page-title', 'Add Category')

@section('breadcrumb')
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Categories</a></li>
        <li class="breadcrumb-item active" aria-current="page">Add</li>
    </ol>
@endsection

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-section-title">Add Category</h2>
            <p class="text-muted mb-0">Create a new product category.</p>
        </div>
    </div>

    <div class="admin-card mt-4">
        <div class="admin-card-body">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                @include('admin.categories._form', ['submitLabel' => 'Create Category'])
            </form>
        </div>
    </div>
@endsection
