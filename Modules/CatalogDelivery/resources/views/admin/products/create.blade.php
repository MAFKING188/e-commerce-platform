@section('title', 'Curate New Piece | LUWI')

@section('scripts')
@vite('resources/js/image-cropper.js')
@vite('resources/js/variant-chips.js')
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
        <span class="cat-badge">Inventory Management</span>
        <h1>Curate New Piece</h1>
        <p class="editor-subtitle">Expand the archive with a new item of exceptional design.</p>
    </div>

    <div class="editor-card">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="field-grid">
                <div class="form-group field-full">
                    <label class="form-label">Piece Designation</label>
                    <input type="text" name="name" class="auth-input" placeholder="e.g. Minimalist Oak Table" value="{{ old('name') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Collection / Category</label>
                    <select name="category_id" class="auth-input" required>
                        <option value="">Select Collection</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Value ($)</label>
                    <input type="number" step="0.01" name="price" class="auth-input" placeholder="0.00" value="{{ old('price') }}" required>
                </div>

                <div class="form-group field-full">
                    <label class="form-label">Initial Availability (Stock)</label>
                    <input type="number" name="stock" class="auth-input" placeholder="0" value="{{ old('stock', 0) }}" required>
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
                        <input type="hidden" name="variant_colors" id="selected-colors" value="[]">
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
                        <input type="hidden" name="variant_sizes" id="selected-sizes" value="[]">
                    </div>

                    <div class="variant-selector">
                        <label class="variant-label" for="variant_stock">Stock per Variant</label>
                        <input type="number" name="variant_stock" id="variant_stock" class="auth-input" min="0" value="{{ old('variant_stock', old('stock', 0)) }}">
                    </div>
                </div>

                <div class="form-group field-full">
                    <label class="form-label">The Story (Description)</label>
                    <textarea name="description" class="auth-input no-resize" rows="6" placeholder="Describe the craftsmanship and vision behind this piece...">{{ old('description') }}</textarea>
                </div>

                <div class="form-group field-full">
                    <label class="form-label">Visual Narrative (Narrative Images)</label>
                    <div class="image-upload-zone">
                        <svg class="upload-icon" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="M17 8l-5-5-5 5"/><path d="M12 3v12"/></svg>
                        <div id="image-previews" class="image-previews"></div>
                        <div class="file-input-wrapper">
                            <span class="btn btn-ghost upload-btn">Select Assets</span>
                            <input type="file" name="images[]" id="images" accept="image/*" multiple required>
                        </div>
                        <p class="upload-hint">High-resolution JPG or PNG recommended. Select one or more.</p>
                    </div>

                    <div id="crop-modal" class="crop-modal">
                        <div class="crop-modal-content">
                            <h3>Crop Image</h3>
                            <p>Adjust the crop area, then click Confirm.</p>
                            <div class="crop-image-wrapper">
                                <img id="crop-canvas" src="" alt="Crop">
                            </div>
                            <div class="crop-modal-actions">
                                <button type="button" id="crop-cancel" class="btn-secondary">Cancel</button>
                                <button type="button" id="crop-confirm" class="btn-primary">Confirm &amp; Next</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="editor-actions">
                <button type="submit" class="btn btn-primary editor-submit">Add Piece to Archive</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost editor-cancel">Discard</a>
            </div>
        </form>
    </div>
</div>

</x-app-layout>
