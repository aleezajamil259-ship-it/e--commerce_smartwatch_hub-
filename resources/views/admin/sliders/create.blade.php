@extends('admin.layouts.app')

@section('title', 'Add Slide')
@section('page-title', 'Add Slide')

@section('breadcrumb')
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.sliders.index') }}">Sliders</a></li>
        <li class="breadcrumb-item active" aria-current="page">Add</li>
    </ol>
@endsection

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-section-title">Add Slide</h2>
            <p class="text-muted mb-0">Create a new homepage hero slide.</p>
        </div>
    </div>

    <div class="admin-card mt-4">
        <div class="admin-card-body">
            <form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.sliders._form', ['submitLabel' => 'Create Slide'])
            </form>
        </div>
    </div>
@endsection
