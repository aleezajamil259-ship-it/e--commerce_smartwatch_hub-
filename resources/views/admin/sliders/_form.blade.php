<div class="row">
    <div class="col-lg-8">
        <div class="mb-3">
            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
            <input
                type="text"
                name="title"
                id="title"
                class="form-control @error('title') is-invalid @enderror"
                value="{{ old('title', $slider->title ?? '') }}"
                placeholder="e.g. Apple Watch Series 9"
                required
            >
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="price_label" class="form-label">Price Label</label>
            <input
                type="text"
                name="price_label"
                id="price_label"
                class="form-control @error('price_label') is-invalid @enderror"
                value="{{ old('price_label', $slider->price_label ?? '') }}"
                placeholder="e.g. $799"
            >
            @error('price_label')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Shown above the title on the homepage slider.</div>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea
                name="description"
                id="description"
                rows="4"
                class="form-control @error('description') is-invalid @enderror"
                placeholder="Short promotional text for this slide..."
            >{{ old('description', $slider->description ?? '') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="button_text" class="form-label">Button Text</label>
                <input
                    type="text"
                    name="button_text"
                    id="button_text"
                    class="form-control @error('button_text') is-invalid @enderror"
                    value="{{ old('button_text', $slider->button_text ?? 'Purchase Now') }}"
                    placeholder="Purchase Now"
                >
                @error('button_text')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="button_link" class="form-label">Button Link</label>
                <input
                    type="text"
                    name="button_link"
                    id="button_link"
                    class="form-control @error('button_link') is-invalid @enderror"
                    value="{{ old('button_link', $slider->button_link ?? '') }}"
                    placeholder="e.g. /shop"
                >
                @error('button_link')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label for="image" class="form-label">
                Slide Image @unless(isset($slider))<span class="text-danger">*</span>@endunless
            </label>
            <input
                type="file"
                name="image"
                id="image"
                class="form-control @error('image') is-invalid @enderror"
                accept="image/jpeg,image/png,image/jpg,image/webp"
                @unless(isset($slider)) required @endunless
            >
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Background image for the slide. Max 4MB.</div>

            @if (isset($slider) && $slider->image)
                <div class="admin-product-preview mt-3">
                    <img src="{{ $slider->image_url }}" alt="{{ $slider->title }}">
                    <small class="text-muted d-block mt-1">Current image</small>
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label for="sort_order" class="form-label">Sort Order</label>
            <input
                type="number"
                name="sort_order"
                id="sort_order"
                min="0"
                class="form-control @error('sort_order') is-invalid @enderror"
                value="{{ old('sort_order', $slider->sort_order ?? 0) }}"
            >
            @error('sort_order')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Lower numbers appear first in the slider.</div>
        </div>

        <div class="mb-3">
            <div class="form-check form-switch">
                <input
                    type="checkbox"
                    name="is_active"
                    id="is_active"
                    class="form-check-input"
                    value="1"
                    {{ old('is_active', $slider->is_active ?? true) ? 'checked' : '' }}
                >
                <label class="form-check-label" for="is_active">Active</label>
            </div>
            <div class="form-text">Inactive slides are hidden from the homepage.</div>
        </div>

        @isset($slider)
            <div class="admin-form-meta">
                <p><span>Created</span> {{ $slider->created_at->format('M d, Y') }}</p>
                <p><span>Updated</span> {{ $slider->updated_at->format('M d, Y') }}</p>
            </div>
        @endisset
    </div>
</div>

<div class="admin-form-actions">
    <a href="{{ route('admin.sliders.index') }}" class="btn btn-outline-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i>
        {{ $submitLabel ?? 'Save Slider' }}
    </button>
</div>
