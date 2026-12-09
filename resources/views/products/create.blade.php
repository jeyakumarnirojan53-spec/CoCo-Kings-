@extends('layouts.app')
@section('title', 'Add New Product')

@section('content')
<div class="page-header">
    <div>
        <h1>Add New Product</h1>
        <p style="color:var(--text-muted); font-size:12.5px;">Fill in the product details. Barcode will be generated automatically or you can enter manually.</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-ghost">
        &larr; Back to Product List
    </a>
</div>

<form method="post" action="{{ route('products.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="grid-2">
        <!-- Left Column -->
        <div class="chart-card">
            <div class="chart-header">
                <span class="chart-title">Basic Information</span>
            </div>

            <div class="f-group">
                <label>Product Name *</label>
                <input name="name" value="{{ old('name') }}" required placeholder="e.g. cake">
            </div>

            <div class="f-group">
                <label>Category *</label>
                <div style="display:flex; align-items:stretch; gap:8px;">
                    <select name="category_id" required style="flex:1; min-width:0;">
                        <option value="">Select Category</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Add Category Button -->
                    <button type="button"
                            class="btn btn-gold"
                            onclick="openModal('addCategoryModal')"
                            title="Add New Category"
                            aria-label="Add New Category"
                            style="width:44px; min-width:44px; padding:0; display:flex; align-items:center; justify-content:center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.5"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 5v14"></path>
                            <path d="M5 12h14"></path>
                        </svg>
                    </button>
                </div>
                <small style="color:var(--text-muted); font-size:11px;">
                    Click + to add a new category.
                </small>
            </div>

            <!-- <div class="f-group">
                <label>Brand</label>
                <select name="brand">
                    <option value="Textile Palace Heritage">Textile Palace Heritage</option>
                    <option value="Linen Club">Linen Club</option>
                    <option value="Raymond">Raymond</option>
                    <option value="Kanchipuram Silks">Kanchipuram Silks</option>
                    <option value="Ramraj Cotton">Ramraj Cotton</option>
                    <option value="Other">Other</option>
                </select>
            </div> -->

            <div class="f-group">
                <label>Description</label>
                <textarea name="description" rows="3" placeholder="Premium cotton saree with elegant design.">{{ old('description') }}</textarea>
            </div>

            <div class="f-group">
                <label>Product Image</label>
                <div class="image-upload-box" onclick="document.getElementById('product-image-file').click()">
                    <input type="file" name="image" id="product-image-file" accept="image/*" style="display:none;" onchange="previewImage(event)">
                    <div id="image-upload-content" style="display:flex; align-items:center; gap:14px;">
                        
                        <div style="text-align:left;">
                            <div style="font-weight:600; font-size:13px; color:var(--navy-header);">Click to upload image</div>
                            <div style="font-size:11px; color:var(--text-muted);">or drag and drop PNG, JPG, WEBP</div>
                        </div>
                    </div>
                    <img id="image-preview" class="preview-thumb" style="display:none;">
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="chart-card">
            <div class="chart-header">
                <span class="chart-title">Code, Pricing &amp; Stock</span>
            </div>

            <div class="f-group">
                <label>Product Code / SKU *</label>
                <input name="code" id="sku-input" value="{{ old('code', $suggestedCode) }}" required placeholder="e.g. CS002">
            </div>

            <div class="f-group">
                <label>Barcode</label>
                <div style="display:flex; gap:8px;">
                    <input name="barcode" id="barcode-input" value="{{ old('barcode', $suggestedBarcode) }}" placeholder="e.g. 123456789012" style="flex:1;">
                    <button type="button" class="btn btn-gold btn-sm" onclick="generateNewBarcode()" title="Generate Random Barcode">
                        ⚡ Generate
                    </button>
                </div>
            </div>

            <div class="two-col">
                <div class="f-group">
    <label>Unit of Measure *</label>
    <select name="unit" required>
        <option value="Pcs" selected>Pieces (Pcs)</option>
        <option value="Slice">Slice</option>
        <option value="Box">Box</option>
        <option value="Packet">Packet</option>
        <option value="Kg">Kilogram (Kg)</option>
        <option value="Gram">Gram (g)</option>
        <option value="Cup">Cup</option>
        <option value="Bottle">Bottle</option>
        <option value="Dozen">Dozen</option>
    </select>
</div>
                <div class="f-group">
                    <label>Status *</label>
                    <select name="status">
                        <option value="active" selected>Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="two-col">
                <div class="f-group">
                    <label>Purchase Price (Rs.) *</label>
                    <input type="number" step="0.01" name="purchase_price" value="{{ old('purchase_price', '1800.00') }}" required>
                </div>
                <div class="f-group">
                    <label>Selling Price (Rs.) *</label>
                    <input type="number" step="0.01" name="selling_price" value="{{ old('selling_price', '2350.00') }}" required>
                </div>
            </div>

            <div class="two-col">
                <div class="f-group">
                    <label>Opening Stock</label>
                    <input type="number" name="stock" value="{{ old('stock', '40') }}" min="0">
                </div>
                <div class="f-group">
                    <label>Reorder Alert Level *</label>
                    <input type="number" name="reorder_level" value="{{ old('reorder_level', '10') }}" min="0" required>
                </div>
            </div>

            <!-- <div class="f-group">
                <label>Quick Emoji Icon</label>
                <input name="emoji" maxlength="8" value="{{ old('emoji', '🥻') }}" placeholder="🥻, 👔, 👗, 👖, 👶">
            </div> -->

            <div class="row" style="margin-top:24px; justify-content:flex-end;">
                <a href="{{ route('products.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-gold" style="padding:10px 24px; font-weight:700;">
                    Save Product
                </button>
            </div>
        </div>
    </div>
</form>

<!-- Add Category Modal (kept outside the product form to avoid nested forms) -->
<div class="modal" id="addCategoryModal">
    <div class="modal-box" style="max-width:420px;">
        <div class="modal-header">
            <h3>Add New Category</h3>
            <button type="button" class="close-btn" onclick="closeModal('addCategoryModal')">&times;</button>
        </div>

        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            <div class="f-group">
                <label>Category Name *</label>
                <input type="text" name="name" required maxlength="100"
                       placeholder="Enter category name" autocomplete="off">
            </div>

            <div class="row" style="margin-top:18px; justify-content:flex-end;">
                <button type="button" class="btn btn-ghost" onclick="closeModal('addCategoryModal')">
                    Cancel
                </button>
                <button type="submit" class="btn btn-gold">
                    + Add Category
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function generateNewBarcode() {
    const randomBarcode = '123' + Math.floor(100000000 + Math.random() * 900000000);
    document.getElementById('barcode-input').value = randomBarcode;
}

function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            const preview = document.getElementById('image-preview');
            preview.src = e.target.result;
            preview.style.display = 'block';
            document.getElementById('image-upload-content').style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endsection
