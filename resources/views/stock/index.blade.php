@extends('layouts.app')
@section('title', 'Stock Management')

@section('content')
<div class="page-header">
    <div>
        <h1>Stock Management</h1>
        <p style="color:var(--text-muted); font-size:12.5px;">Monitor inventory levels, reorder alerts, and stock adjustments</p>
    </div>
    <div class="row">
        @if($lowCount > 0)
            <a class="btn btn-red btn-sm" href="{{ route('stock.index', ['filter'=>'low']) }}">
                ⚠ Stock Alert ({{ $lowCount }})
            </a>
        @else
            <span class="tag ok" style="padding:6px 12px;">✔ Stock Levels Healthy</span>
        @endif
        <button class="btn btn-gold" onclick="openModal('sm')">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            + Add Stock
        </button>
    </div>
</div>

<form class="search-bar" method="get">
    <div style="flex:1; position:relative;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#64748B;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input name="q" value="{{ request('q') }}" placeholder="Search product name or code..." style="padding-left:36px; width:100%;">
    </div>
    @if(request('filter'))
        <input type="hidden" name="filter" value="low">
    @endif
    <button class="btn btn-primary" type="submit">Search</button>
    @if(request('filter') || request('q'))
        <a class="btn btn-ghost" href="{{ route('stock.index') }}">Reset Filter</a>
    @endif
</form>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Category</th>
                <th>Current Stock</th>
                <th>Reorder Level</th>
                <th>Status</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
                @php
                    $isOut = $p->stock <= 0;
                    $isLow = $p->stock <= $p->reorder_level;
                    $statusTag = $isOut ? 'out' : ($isLow ? 'low' : 'ok');
                    $statusText = $isOut ? 'Out of Stock' : ($isLow ? 'Low Stock' : 'OK');
                @endphp
                <tr>
                    <td>
                        <b>{{ $p->name }}</b>
                        <span style="font-family:monospace; color:#94A3B8; font-size:12px; margin-left:6px;">({{ $p->code }})</span>
                    </td>
                    <td>{{ $p->category->name ?? '-' }}</td>
                    <td>
                        <b style="font-size:15px; color:{{ $isOut ? 'var(--danger)' : ($isLow ? '#B45309' : 'inherit') }}">
                            {{ $p->stock }}
                        </b>
                    </td>
                    <td>{{ $p->reorder_level }}</td>
                    <td>
                        <span class="tag {{ $statusTag }}">● {{ $statusText }}</span>
                    </td>
                    <td style="text-align:right;">
                        <button class="btn btn-ghost btn-sm" onclick="quickAdjust({{ $p->id }})">
                            Adjust Stock
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:35px; color:var(--text-muted);">
                        No products match your filter criteria.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pager">
    {{ $products->links('pagination') }}
</div>

<!-- Recent Stock Movements -->
<div class="table-container" style="margin-top:24px;">
    <div style="padding:16px 20px; border-bottom:1px solid var(--border-color);">
        <h3 style="font-size:16px;">Recent Stock Audit Trail</h3>
    </div>
    <table>
        <thead>
            <tr>
                <th>Timestamp</th>
                <th>Product</th>
                <th>Action Type</th>
                <th>Qty Change</th>
                <th>Stock Balance</th>
                <th>Note / Supplier</th>
                <th>Staff</th>
            </tr>
        </thead>
        <tbody>
            @forelse($moves as $m)
                <tr>
                    <td>{{ $m->created_at->format('d M Y, h:i A') }}</td>
                    <td><b>{{ $m->product->name ?? '-' }}</b></td>
                    <td>
                        <span class="tag {{ $m->type == 'in' ? 'ok' : 'low' }}">{{ strtoupper($m->type) }}</span>
                    </td>
                    <td>
                        <b style="color:{{ $m->qty >= 0 ? 'var(--success)' : 'var(--danger)' }}">
                            {{ $m->qty > 0 ? '+' : '' }}{{ $m->qty }}
                        </b>
                    </td>
                    <td><b>{{ $m->balance }}</b></td>
                    <td>{{ $m->note ?: '-' }}</td>
                    <td>{{ $m->user->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:25px; color:var(--text-muted);">
                        No stock movement logs recorded yet.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Stock Adjust Modal -->
<div class="modal" id="sm">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Add / Adjust Stock</h3>
            <button class="close-btn" onclick="closeModal('sm')">&times;</button>
        </div>
        <form method="post" action="{{ route('stock.store') }}">
            @csrf
            <div class="f-group">
                <label>Select Product *</label>
                <select name="product_id" id="sp" required>
                    @foreach($all as $a)
                        <option value="{{ $a->id }}">{{ $a->name }} ({{ $a->code }}) — Current: {{ $a->stock }}</option>
                    @endforeach
                </select>
            </div>

            <div class="two-col">
                <div class="f-group">
                    <label>Adjustment Type *</label>
                    <select name="type">
                        <option value="in">Stock In (Purchased / Received)</option>
                        <option value="out">Stock Out (Damaged / Return)</option>
                        <option value="set">Direct Set (Physical Count Audit)</option>
                    </select>
                </div>
                <div class="f-group">
                    <label>Quantity *</label>
                    <input name="qty" type="number" min="1" required placeholder="e.g. 25">
                </div>
            </div>

            <div class="two-col">
                <div class="f-group">
                    <label>Cost / Purchase Price (Optional)</label>
                    <input name="cost" type="number" step="0.01" placeholder="Rs. 0.00">
                </div>
                <div class="f-group">
                    <label>Reference / Note</label>
                    <input name="note" placeholder="Supplier Bill / Audit">
                </div>
            </div>

            <div class="row" style="margin-top:18px;">
                <button type="submit" class="btn btn-gold">Update Stock</button>
                <button type="button" class="btn btn-ghost" onclick="closeModal('sm')">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function quickAdjust(prodId) {
    const sel = document.getElementById('sp');
    if (sel) sel.value = prodId;
    openModal('sm');
}
</script>
@endsection
