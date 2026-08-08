<div class="row">
    <div class="col-lg-8">
        <div class="mb-3">
            <label for="name" class="form-label">Category Name <span class="text-danger">*</span></label>
            <input
                type="text"
                name="name"
                id="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $category->name ?? '') }}"
                placeholder="e.g. Men's Watches"
                required
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea
                name="description"
                id="description"
                rows="4"
                class="form-control @error('description') is-invalid @enderror"
                placeholder="Optional description for this category"
            >{{ old('description', $category->description ?? '') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label for="sort_order" class="form-label">Sort Order</label>
            <input
                type="number"
                name="sort_order"
                id="sort_order"
                min="0"
                class="form-control @error('sort_order') is-invalid @enderror"
                value="{{ old('sort_order', $category->sort_order ?? 0) }}"
            >
            @error('sort_order')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Lower numbers appear first.</div>
        </div>

        <div class="mb-3">
            <div class="form-check form-switch">
                <input
                    type="checkbox"
                    name="is_active"
                    id="is_active"
                    class="form-check-input"
                    value="1"
                    {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}
                >
                <label class="form-check-label" for="is_active">Active</label>
            </div>
            <div class="form-text">Inactive categories are hidden from the store.</div>
        </div>

        @isset($category)
            <div class="admin-form-meta">
                <p><span>Slug</span> <code>{{ $category->slug }}</code></p>
                <p><span>Created</span> {{ $category->created_at->format('M d, Y') }}</p>
                <p><span>Updated</span> {{ $category->updated_at->format('M d, Y') }}</p>
            </div>
        @endisset
    </div>
</div>

<div class="admin-form-actions">
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i>
        {{ $submitLabel ?? 'Save Category' }}
    </button>
</div>
