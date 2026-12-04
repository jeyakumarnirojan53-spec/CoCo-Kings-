@extends('layouts.app')
@section('title', $isEdit ? 'Edit Barcode Template' : 'Create Barcode Template')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $isEdit ? 'Edit Barcode Template' : 'Create Barcode Template' }}</h1>
        <p style="color:var(--text-muted); font-size:12.5px;">Design your product label template.</p>
    </div>
    <a href="{{ route('barcodes.templates') }}" class="btn btn-ghost">
        &larr; Back to Templates
    </a>
</div>

<div class="grid-2">
    <!-- Left Column: Template Settings -->
    <div class="chart-card">
        <div class="chart-header">
            <span class="chart-title">Template Settings</span>
        </div>

        <form method="post" action="{{ $isEdit ? route('barcodes.templates.update', $template) : route('barcodes.templates.store') }}" id="template-form">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="f-group">
                <label>Template Name *</label>
                <input name="name" id="tpl-name" value="{{ old('name', $template->name) }}" required placeholder="e.g. Default Template, Jewellery Tag, Box Label">
            </div>

            <div class="two-col">
                <div class="f-group">
                    <label>Label Width (mm) *</label>
                    <input type="number" name="width_mm" id="tpl-width" value="{{ old('width_mm', $template->width_mm ?: 50) }}" min="20" max="150" required>
                </div>
                <div class="f-group">
                    <label>Label Height (mm) *</label>
                    <input type="number" name="height_mm" id="tpl-height" value="{{ old('height_mm', $template->height_mm ?: 30) }}" min="15" max="150" required>
                </div>
            </div>

            <div class="f-group">
                <label>Barcode Type *</label>
                <select name="barcode_type" id="tpl-type">
                    <option value="Code 128" @selected(old('barcode_type', $template->barcode_type) == 'Code 128')>Code 128 (Standard)</option>
                    <option value="EAN-13" @selected(old('barcode_type', $template->barcode_type) == 'EAN-13')>EAN-13</option>
                    <option value="UPC" @selected(old('barcode_type', $template->barcode_type) == 'UPC')>UPC-A</option>
                    <option value="CODE39" @selected(old('barcode_type', $template->barcode_type) == 'CODE39')>Code 39</option>
                </select>
            </div>

            <div class="f-group" style="margin-top:16px;">
                <label style="margin-bottom:10px;">Fields to Display</label>
                <div style="display:flex; flex-direction:column; gap:10px;">
                    <label style="display:flex; align-items:center; gap:8px; font-weight:normal; cursor:pointer;">
                        <input type="checkbox" name="show_product_name" id="chk-name" value="1" @checked(old('show_product_name', $template->show_product_name ?? true)) style="width:auto;">
                        <span>Product Name</span>
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; font-weight:normal; cursor:pointer;">
                        <input type="checkbox" name="show_sku" id="chk-sku" value="1" @checked(old('show_sku', $template->show_sku ?? true)) style="width:auto;">
                        <span>SKU / Product Code</span>
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; font-weight:normal; cursor:pointer;">
                        <input type="checkbox" name="show_price" id="chk-price" value="1" @checked(old('show_price', $template->show_price ?? true)) style="width:auto;">
                        <span>Selling Price</span>
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; font-weight:normal; cursor:pointer;">
                        <input type="checkbox" name="show_barcode_number" id="chk-code" value="1" @checked(old('show_barcode_number', $template->show_barcode_number ?? true)) style="width:auto;">
                        <span>Barcode Number</span>
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; font-weight:normal; cursor:pointer; margin-top:6px; border-top:1px dashed var(--border-color); padding-top:8px;">
                        <input type="checkbox" name="is_default" id="chk-default" value="1" @checked(old('is_default', $template->is_default)) style="width:auto;">
                        <span style="font-weight:600; color:var(--navy-header);">Use as Default Template</span>
                    </label>
                </div>
            </div>

            <div class="row" style="margin-top:24px;">
                <button type="submit" class="btn btn-gold">
                    {{ $isEdit ? 'Update Template' : 'Save Template' }}
                </button>
                <a href="{{ $isEdit ? route('barcodes.templates') : route('barcodes.index') }}" class="btn btn-ghost">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <!-- Right Column: Live Preview -->
    <div class="chart-card">
        <div class="chart-header">
            <span class="chart-title">Live Preview</span>
            <span class="tag ok" id="preview-aspect">50 &times; 30 mm</span>
        </div>

        <div class="live-preview-container">
            <div class="barcode-label-box" id="preview-box">
                <div class="lbl-title" id="preview-prod-name">Cotton Saree</div>
                <div class="lbl-price" id="preview-prod-price">Rs. 2,350.00</div>
                <svg class="barcode-svg" id="preview-barcode-svg"></svg>
                <div class="lbl-code" id="preview-barcode-number">123456789012</div>
                <div class="lbl-sku" id="preview-sku">SKU: CS002</div>
            </div>

            <div style="margin-top:20px; display:inline-flex; align-items:center; gap:8px; background:#FFF; border:1px solid #CBD5E1; padding:6px 14px; border-radius:20px; font-size:12px; color:#475569;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <span>Template Size: <b id="preview-size-badge">{{ $template->width_mm ?: 50 }} mm &times; {{ $template->height_mm ?: 30 }} mm</b></span>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sampleBarcode = '123456789012';

    function renderLivePreview() {
        const widthMm = Number(document.getElementById('tpl-width').value) || 50;
        const heightMm = Number(document.getElementById('tpl-height').value) || 30;

        const showName = document.getElementById('chk-name').checked;
        const showPrice = document.getElementById('chk-price').checked;
        const showSku = document.getElementById('chk-sku').checked;
        const showCode = document.getElementById('chk-code').checked;

        document.getElementById('preview-prod-name').style.display = showName ? 'block' : 'none';
        document.getElementById('preview-prod-price').style.display = showPrice ? 'block' : 'none';
        document.getElementById('preview-sku').style.display = showSku ? 'block' : 'none';
        document.getElementById('preview-barcode-number').style.display = showCode ? 'block' : 'none';

        // Scale box proportionally
        const box = document.getElementById('preview-box');
        const scale = 5; // 1mm ≈ 5px in preview
        box.style.width = Math.max(180, Math.min(360, widthMm * scale)) + 'px';
        box.style.minHeight = Math.max(120, Math.min(260, heightMm * scale)) + 'px';

        document.getElementById('preview-aspect').textContent = widthMm + ' × ' + heightMm + ' mm';
        document.getElementById('preview-size-badge').textContent = widthMm + ' mm × ' + heightMm + ' mm';

        // Render Barcode
        try {
            JsBarcode('#preview-barcode-svg', sampleBarcode, {
                format: 'CODE128',
                displayValue: false,
                height: Math.max(28, Math.min(50, heightMm * 1.3)),
                margin: 0,
                lineColor: '#000000'
            });
        } catch (e) {
            console.error('Barcode render error', e);
        }
    }

    const inputs = ['tpl-width', 'tpl-height', 'tpl-type', 'chk-name', 'chk-price', 'chk-sku', 'chk-code'];
    inputs.forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', renderLivePreview);
            el.addEventListener('change', renderLivePreview);
        }
    });

    renderLivePreview();
});
</script>
@endsection
