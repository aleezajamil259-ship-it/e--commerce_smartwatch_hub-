@extends('admin.layouts.app')

@section('title', 'Edit Slide')
@section('page-title', 'Edit Slide')

@section('breadcrumb')
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.sliders.index') }}">Sliders</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
@endsection

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-section-title">Edit Slide</h2>
            <p class="text-muted mb-0">Update slide <strong>{{ $slider->title }}</strong>.</p>
        </div>
    </div>

    <div class="admin-card mt-4">
        <div class="admin-card-body">
            <form action="{{ route('admin.sliders.update', $slider) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.sliders._form', ['submitLabel' => 'Update Slide'])
            </form>
        </div>
    </div>
@endsection
