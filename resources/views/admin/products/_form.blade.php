<div class="row">
    <div class="col-lg-8">
        <div class="mb-3">
            <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
            <input
                type="text"
                name="name"
                id="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $product->name ?? '') }}"
                placeholder="e.g. Apple Watch Series 9"
                required
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
            <select
                name="category_id"
                id="category_id"
                class="form-select @error('category_id') is-invalid @enderror"
                required
            >
                <option value="">Select a category</option>
                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ (string) old('category_id', $product->category_id ?? '') === (string) $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if ($categories->isEmpty())
                <div class="form-text text-warning">
                    No active categories found.
                    <a href="{{ route('admin.categories.create') }}">Create a category first</a>.
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea
                name="description"
                id="description"
                rows="5"
                class="form-control @error('description') is-invalid @enderror"
                placeholder="Product details, features, specifications..."
            >{{ old('description', $product->description ?? '') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="price" class="form-label">Price (£) <span class="text-danger">*</span></label>
                <input
                    type="number"
                    name="price"
                    id="price"
                    step="0.01"
                    min="0"
                    class="form-control @error('price') is-invalid @enderror"
                    value="{{ old('price', $product->price ?? '') }}"
                    required
                >
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="compare_price" class="form-label">Compare Price (£)</label>
                <input
                    type="number"
                    name="compare_price"
                    id="compare_price"
                    step="0.01"
                    min="0"
                    class="form-control @error('compare_price') is-invalid @enderror"
                    value="{{ old('compare_price', $product->compare_price ?? '') }}"
                >
                @error('compare_price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Optional original price for sale display.</div>
            </div>

            <div class="col-md-4 mb-3">
                <label for="stock" class="form-label">Stock <span class="text-danger">*</span></label>
                <input
                    type="number"
                    name="stock"
                    id="stock"
                    min="0"
                    class="form-control @error('stock') is-invalid @enderror"
                    value="{{ old('stock', $product->stock ?? 0) }}"
                    required
                >
                @error('stock')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="sku" class="form-label">SKU</label>
            <input
                type="text"
                name="sku"
                id="sku"
                class="form-control @error('sku') is-invalid @enderror"
                value="{{ old('sku', $product->sku ?? '') }}"
                placeholder="e.g. SWH-001"
            >
            @error('sku')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label for="image" class="form-label">Product Image</label>
            <input
                type="file"
                name="image"
                id="image"
                class="form-control @error('image') is-invalid @enderror"
                accept="image/jpeg,image/png,image/jpg,image/webp"
            >
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">JPEG, PNG, or WebP. Max 2MB.</div>

            @if (isset($product) && $product->image)
                <div class="admin-product-preview mt-3">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    <small class="text-muted d-block mt-1">Current image</small>
                </div>
            @endif
        </div>

        <div class="mb-3">
            <div class="form-check form-switch">
                <input
                    type="checkbox"
                    name="is_active"
                    id="is_active"
                    class="form-check-input"
                    value="1"
                    {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}
                >
                <label class="form-check-label" for="is_active">Active</label>
            </div>
            <div class="form-text">Inactive products are hidden from the store.</div>
        </div>

        <div class="mb-3">
            <div class="form-check form-switch">
                <input
                    type="checkbox"
                    name="is_featured"
                    id="is_featured"
                    class="form-check-input"
                    value="1"
                    {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}
                >
                <label class="form-check-label" for="is_featured">Featured</label>
            </div>
            <div class="form-text">Show on homepage featured sections.</div>
        </div>

        @isset($product)
            <div class="admin-form-meta">
                <p><span>Slug</span> <code>{{ $product->slug }}</code></p>
                <p><span>Category</span> {{ $product->category?->name ?? '—' }}</p>
                <p><span>Created</span> {{ $product->created_at->format('M d, Y') }}</p>
                <p><span>Updated</span> {{ $product->updated_at->format('M d, Y') }}</p>
            </div>
        @endisset
    </div>
</div>

<div class="admin-form-actions">
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary" {{ $categories->isEmpty() ? 'disabled' : '' }}>
        <i class="bi bi-check-lg"></i>
        {{ $submitLabel ?? 'Save Product' }}
    </button>
</div>
