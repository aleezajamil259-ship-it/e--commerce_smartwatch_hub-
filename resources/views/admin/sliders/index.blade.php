@extends('admin.layouts.app')

@section('title', 'Sliders')
@section('page-title', 'Sliders')

@section('breadcrumb')
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Sliders</li>
    </ol>
@endsection

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-section-title">Homepage Sliders</h2>
            <p class="text-muted mb-0">Manage hero slider slides on the homepage.</p>
        </div>
        <a href="{{ route('admin.sliders.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add Slide
        </a>
    </div>

    <div class="admin-card mt-4">
        <div class="admin-card-body p-0">
            @if ($sliders->isEmpty())
                <div class="admin-empty-state py-5">
                    <i class="bi bi-images"></i>
                    <p>No slides yet</p>
                    <small class="text-muted">Add slides to display on the homepage hero section.</small>
                    <div class="mt-3">
                        <a href="{{ route('admin.sliders.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg"></i> Add Slide
                        </a>
                    </div>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table admin-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Slide</th>
                                <th>Price Label</th>
                                <th>Button</th>
                                <th>Sort</th>
                                <th>Status</th>
                                <th>Updated</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sliders as $slider)
                                <tr>
                                    <td>{{ $slider->id }}</td>
                                    <td>
                                        <div class="admin-product-cell">
                                            <img src="{{ $slider->image_url }}" alt="{{ $slider->title }}" class="admin-product-thumb admin-slider-thumb">
                                            <div>
                                                <strong>{{ $slider->title }}</strong>
                                                @if ($slider->description)
                                                    <br><small class="text-muted">{{ str()->limit($slider->description, 60) }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $slider->price_label ?? '—' }}</td>
                                    <td>
                                        @if ($slider->button_text)
                                            {{ $slider->button_text }}
                                            @if ($slider->button_link)
                                                <br><small class="text-muted">{{ $slider->button_link }}</small>
                                            @endif
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ $slider->sort_order }}</td>
                                    <td>
                                        @if ($slider->is_active)
                                            <span class="badge bg-success-subtle text-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>{{ $slider->updated_at->format('M d, Y') }}</td>
                                    <td class="text-end">
                                        <div class="admin-table-actions">
                                            <a href="{{ route('admin.sliders.edit', $slider) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.sliders.destroy', $slider) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this slide?');">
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

        @if ($sliders->hasPages())
            <div class="admin-card-footer">
                {{ $sliders->links() }}
            </div>
        @endif
    </div>
@endsection
