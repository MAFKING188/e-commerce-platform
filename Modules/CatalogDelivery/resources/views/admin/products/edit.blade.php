@section('title', 'Refine Product | LUWI Admin')

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

@section('scripts')
@vite('resources/js/variant-chips.js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const el = document.getElementById('media-gallery');
        if (el && Sortable) {
            Sortable.create(el, {
                animation: 150,
                onEnd: function() {
                    const order = Array.from(el.children).map(item => item.dataset.id);
                    updateVisualSequence({{ $product->id }}, order);
                }
            });
        }
    });

    function updateVisualSequence(productId, order) {
        fetch(`{{ url('admin/products') }}/${productId}/reorder-images`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ order: order })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                showToast(data.message, 'success');
            }
        });
    }

    function deleteVisual(productId, imageId, btn) {
        if (!confirm('Remove this visual?')) return;

        fetch(`{{ url('admin/products') }}/${productId}/images/${imageId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                btn.closest('.media-item').remove();
                showToast(data.message, 'success');
            }
        });
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('images');
        if (!input) return;

        const previewContainer = document.getElementById('image-previews');

        input.addEventListener('change', function () {
            if (!previewContainer) return;
            previewContainer.innerHTML = '';

            Array.from(this.files).forEach(function (file, index) {
                if (!file.type.startsWith('image/')) {
                    alert('"' + file.name + '" is not an image.');
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert('"' + file.name + '" exceeds 2MB limit.');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'image-preview-item';
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = 'Preview';
                    const span = document.createElement('span');
                    span.className = 'image-preview-name';
                    span.textContent = file.name;
                    wrapper.appendChild(img);
                    wrapper.appendChild(span);
                    previewContainer.appendChild(wrapper);
                };
                reader.readAsDataURL(file);
            });
        });
    });
</script>
@endsection
<x-app-layout>
@include('partials.admin-nav')

<div class="editor-stage">
    <div class="editor-header">
        <span class="stat-label">Inventory Management</span>
        <h1>Edit Product</h1>
    </div>

    <div class="editor-card">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="field-grid">
                <div class="form-group field-full">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="auth-input" value="{{ old('name', $product->name) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="auth-input">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Price ($)</label>
                    <input type="number" step="0.01" name="price" class="auth-input" value="{{ old('price', $product->price) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Stock Level</label>
                    <input type="number" name="stock" class="auth-input" value="{{ old('stock', $product->stock) }}" required>
                </div>

                <div class="form-group field-full">
                    <label class="form-label">Colors &amp; Sizes</label>

                    <div class="variant-selector">
                        <label class="variant-label">Colors</label>
                        <div class="variant-chips" id="color-chips">
                            <button type="button" class="variant-chip" data-value="Red">Red</button>
                            <button type="button" class="variant-chip" data-value="Blue">Blue</button>
                            <button type="button" class="variant-chip" data-value="Green">Green</button>
                            <button type="button" class="variant-chip" data-value="Black">Black</button>
                            <button type="button" class="variant-chip" data-value="White">White</button>
                            <input type="text" class="variant-custom-input" placeholder="+ Custom" id="custom-color-input" maxlength="50">
                        </div>
                        <input type="hidden" name="variant_colors" id="selected-colors" value="{{ json_encode($product->variants->pluck('color')->filter()->unique()->values()) }}">
                    </div>

                    <div class="variant-selector">
                        <label class="variant-label">Sizes</label>
                        <div class="variant-chips" id="size-chips">
                            <button type="button" class="variant-chip" data-value="XS">XS</button>
                            <button type="button" class="variant-chip" data-value="S">S</button>
                            <button type="button" class="variant-chip" data-value="M">M</button>
                            <button type="button" class="variant-chip" data-value="L">L</button>
                            <button type="button" class="variant-chip" data-value="XL">XL</button>
                            <button type="button" class="variant-chip" data-value="XXL">XXL</button>
                            <input type="text" class="variant-custom-input" placeholder="+ Custom" id="custom-size-input" maxlength="20">
                        </div>
                        <input type="hidden" name="variant_sizes" id="selected-sizes" value="{{ json_encode($product->variants->pluck('size')->filter()->unique()->values()) }}">
                    </div>

                    <div class="variant-selector">
                        <label class="variant-label" for="variant_stock">Stock per Variant</label>
                        <input type="number" name="variant_stock" id="variant_stock" class="auth-input" min="0" value="{{ old('variant_stock', $product->variants->first()?->stock ?? $product->stock) }}">
                    </div>
                </div>

                <div class="form-group field-full">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="auth-input no-resize" rows="6">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="form-group field-full">
                    <label class="form-label">Product Narrative Gallery (Drag to Reorder)</label>
                    <div class="media-gallery" id="media-gallery">
                        @foreach($product->images->sortBy('position') as $image)
                            <div class="media-item" data-id="{{ $image->id }}">
                                <img src="{{ asset($image->url) }}" alt="">
                                <div class="media-actions">
                                    <button type="button" class="media-btn" onclick="deleteVisual({{ $product->id }}, {{ $image->id }}, this)" title="Remove Visual"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6L6 18M6 6l12 12"/></svg></button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="form-group field-full">
                    <label class="form-label">Add Narrative Visuals</label>
                    <div id="image-previews" class="image-previews"></div>
                    <input type="file" name="images[]" id="images" accept="image/*" class="auth-input editor-input-plain" multiple>
                </div>
            </div>

            <div class="edit-actions">
                <button type="submit" class="btn btn-primary editor-submit-sm">Update Product Details</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-ghost editor-cancel-sm">Cancel</a>
            </div>
        </form>
    </div>
</div>

</x-app-layout>


