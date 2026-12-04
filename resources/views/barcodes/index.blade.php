@extends('layouts.app')
@section('title', 'Barcode Management')

@section('content')
<div class="page-header">
    <div>
        <h1>Barcode Management</h1>
        <p style="color:var(--text-muted); font-size:12.5px;">Generate barcodes, manage templates and print labels.</p>
    </div>
    <a href="{{ route('barcodes.templates.create') }}" class="btn btn-gold">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        + Create Template
    </a>
</div>

<!-- 4 Metric Cards matching UI 1 -->
<div class="barcode-metrics">
    <!-- Total Products -->
    <div class="barcode-metric-card">
        <div class="barcode-metric-icon icon-green">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 5v14"/><path d="M8 5v14"/><path d="M12 5v14"/><path d="M17 5v14"/><path d="M21 5v14"/></svg>
        </div>
        <div class="barcode-metric-info">
            <small>Total Products</small>
            <b>{{ number_format($totalProducts) }}</b>
            <div class="sub-text">
                <span style="color:var(--success); font-weight:600;">▲ 12%</span>
                <span style="color:#64748B;">With Barcode: {{ number_format($withBarcode) }}</span>
            </div>
        </div>
    </div>

    <!-- Templates -->
    <div class="barcode-metric-card">
        <div class="barcode-metric-icon icon-blue">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
        </div>
        <div class="barcode-metric-info">
            <small>Templates</small>
            <b>{{ $templatesCount }}</b>
            <div class="sub-text">
                <span style="color:var(--text-muted);">1 Default Template</span>
            </div>
        </div>
    </div>

    <!-- Print Jobs -->
    <div class="barcode-metric-card">
        <div class="barcode-metric-icon icon-purple">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
        </div>
        <div class="barcode-metric-info">
            <small>Print Jobs</small>
            <b>{{ number_format($printJobsCount) }}</b>
            <div class="sub-text">
                <span style="color:var(--text-muted);">This Month</span>
            </div>
        </div>
    </div>

    <!-- Total Labels Printed -->
    <div class="barcode-metric-card">
        <div class="barcode-metric-icon icon-orange">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
        </div>
        <div class="barcode-metric-info">
            <small>Total Labels Printed</small>
            <b>{{ number_format($totalLabelsPrinted) }}</b>
            <div class="sub-text">
                <span style="color:var(--text-muted);">This Month</span>
            </div>
        </div>
    </div>
</div>

<!-- Two Columns: Print Product Labels (Left) & Saved Templates (Right) -->
<div class="grid-2">
    <!-- Left Column: Print Product Labels Form -->
    <div class="chart-card">
        <div class="chart-header">
            <span class="chart-title">Print Product Labels</span>
        </div>
        <form method="get" action="{{ route('barcodes.print') }}">
            <div class="f-group">
                <label>Select Product *</label>
                <select name="product_id" required id="print-product-select" onchange="updateLiveMiniPreview()">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" data-barcode="{{ $p->barcode ?: $p->code }}" data-name="{{ $p->name }}" data-price="{{ number_format($p->selling_price, 2) }}" data-sku="{{ $p->code }}">
                            {{ $p->name }} ({{ $p->code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="f-group">
                <label>Barcode Template *</label>
                <select name="template_id" required id="print-template-select">
                    @foreach($templates as $t)
                        <option value="{{ $t->id }}" @selected($t->is_default)>
                            {{ $t->name }} ({{ $t->width_mm }} &times; {{ $t->height_mm }} mm)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="f-group">
                <label>Label Quantity *</label>
                <input type="number" name="quantity" min="1" max="200" value="25" required>
            </div>

            <div style="margin-top:20px;">
                <button type="submit" class="btn btn-gold" style="width:100%; padding:12px; font-size:14px; font-weight:700;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                    Print Barcode Labels
                </button>
            </div>
        </form>
    </div>

    <!-- Right Column: Saved Templates Table -->
    <div class="chart-card">
        <div class="chart-header">
            <span class="chart-title">Saved Templates</span>
            <a href="{{ route('barcodes.templates') }}" style="color:var(--gold-dark); font-size:12.5px; font-weight:600;">View All</a>
        </div>
        <div class="table-container" style="box-shadow:none; border:none; margin-bottom:0;">
            <table>
                <thead>
                    <tr>
                        <th>Template Name</th>
                        <th>Size (mm)</th>
                        <th>Type</th>
                        <th>Default</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($templates->take(5) as $tpl)
                        <tr>
                            <td><b>{{ $tpl->name }}</b></td>
                            <td>{{ $tpl->width_mm }} &times; {{ $tpl->height_mm }}</td>
                            <td>{{ $tpl->barcode_type }}</td>
                            <td>
                                @if($tpl->is_default)
                                    <span class="tag ok">Yes</span>
                                @else
                                    <span class="tag inactive" style="background:#F1F5F9; color:#64748B;">No</span>
                                @endif
                            </td>
                            <td style="text-align:right; white-space:nowrap;">
                                <a href="{{ route('barcodes.templates.edit', $tpl) }}" class="btn btn-ghost btn-sm" title="Edit Template" style="padding:4px 8px;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                </a>
                                @if(!$tpl->is_default)
                                    <form method="post" action="{{ route('barcodes.templates.destroy', $tpl) }}" style="display:inline" onsubmit="return confirm('Delete template {{ $tpl->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-ghost btn-sm" style="color:var(--danger); padding:4px 8px;" title="Delete">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding:20px; color:var(--text-muted);">
                                No templates found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
