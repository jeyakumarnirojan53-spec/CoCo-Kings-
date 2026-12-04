@extends('layouts.app')
@section('title', 'Print Barcode Labels')

@section('content')
<div class="page-header print-hide">
    <div>
        <h1>Print Barcode Labels</h1>
        <p style="color:var(--text-muted); font-size:12.5px;">Preview and print product barcode labels.</p>
    </div>
    <a href="{{ route('barcodes.index') }}" class="btn btn-ghost">
        &larr; Back to Barcodes
    </a>
</div>

<!-- Filter Toolbar matching UI 4 -->
<form class="search-bar print-hide" method="get" action="{{ route('barcodes.print') }}" style="gap:14px; flex-wrap:wrap;">
    <div style="flex:1; min-width:220px;">
        <label style="font-size:11px; font-weight:600; color:#64748B; display:block; margin-bottom:4px;">Product</label>
        <select name="product_id" style="width:100%;" onchange="this.form.submit()">
            @foreach($products as $p)
                <option value="{{ $p->id }}" @selected($product && $product->id == $p->id)>
                    {{ $p->name }} ({{ $p->code }})
                </option>
            @endforeach
        </select>
    </div>

    <div style="min-width:200px;">
        <label style="font-size:11px; font-weight:600; color:#64748B; display:block; margin-bottom:4px;">Template</label>
        <select name="template_id" style="width:100%;" onchange="this.form.submit()">
            @foreach($templates as $t)
                <option value="{{ $t->id }}" @selected($template && $template->id == $t->id)>
                    {{ $t->name }} ({{ $t->width_mm }} &times; {{ $t->height_mm }} mm)
                </option>
            @endforeach
        </select>
    </div>

    <div style="width:110px;">
        <label style="font-size:11px; font-weight:600; color:#64748B; display:block; margin-bottom:4px;">Quantity</label>
        <input type="number" name="quantity" min="1" max="200" value="{{ $quantity }}" style="width:100%;">
    </div>

    <div style="margin-top:auto;">
        <button type="submit" class="btn btn-primary" style="padding:9px 18px;">
            Preview
        </button>
    </div>
</form>

<!-- Labels Sheet Grid matching UI 4 -->
<div class="labels-sheet-grid" id="labels-grid">
    @for($i = 0; $i < $quantity; $i++)
        <div class="label-print-item">
            @if($template->show_product_name)
                <div style="font-weight:700; font-size:13px; margin-bottom:2px;">{{ $product->name }}</div>
            @endif

            @if($template->show_price)
                <div style="font-weight:800; font-size:14px; margin-bottom:4px;">Rs. {{ number_format($product->selling_price, 2) }}</div>
            @endif

            <svg class="barcode-render" data-barcode="{{ $product->barcode ?: $product->code }}" style="max-width:100%; height:40px; margin:2px 0;"></svg>

            @if($template->show_barcode_number)
                <div style="font-family:monospace; font-size:11px; font-weight:600; letter-spacing:0.5px;">{{ $product->barcode ?: $product->code }}</div>
            @endif

            @if($template->show_sku)
                <div style="font-size:10.5px; color:#444; margin-top:1px;">SKU: {{ $product->code }}</div>
            @endif
        </div>
    @endfor
</div>

<!-- Footer Bar matching UI 4 -->
<div class="footer-print-bar print-hide">
    <div style="font-size:13px; color:#475569;">
        <span>Label Size: <b>{{ $template->width_mm }} mm &times; {{ $template->height_mm }} mm</b></span>
        <span style="margin:0 10px; color:#CBD5E1;">|</span>
        <span>Total Labels: <b>{{ $quantity }}</b></span>
    </div>
    <button class="btn btn-gold" onclick="window.print()" style="padding:10px 24px; font-weight:700;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
        Print Labels
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const svgs = document.querySelectorAll('.barcode-render');
    svgs.forEach(svg => {
        const val = svg.dataset.barcode;
        try {
            JsBarcode(svg, val, {
                format: 'CODE128',
                displayValue: false,
                height: 38,
                margin: 0,
                lineColor: '#000000'
            });
        } catch(e) {
            console.error('JsBarcode render error', e);
        }
    });
});
</script>
@endsection
