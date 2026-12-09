@extends('layouts.app')
@section('title', 'Product List')

@section('content')
<div class="page-header">
    <div>
        <h1>Product List</h1>
        <p style="color:var(--text-muted); font-size:12.5px;">Manage textile inventory, barcodes, pricing, and stock items</p>
    </div>
    <div class="row">
        <button class="btn btn-ghost" onclick="openModal('cm')">Manage Categories</button>
        <a href="{{ route('barcodes.index') }}" class="btn btn-ghost">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 5v14"/><path d="M8 5v14"/><path d="M12 5v14"/><path d="M17 5v14"/><path d="M21 5v14"/></svg>
            Barcode Hub
        </a>
        <a href="{{ route('products.create') }}" class="btn btn-gold">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            + Add Product
        </a>
    </div>
</div>

<form class="search-bar" method="get">
    <div style="flex:1; position:relative;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#64748B;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input name="q" value="{{ request('q') }}" placeholder="Search product by name, code or barcode..." style="padding-left:36px; width:100%;">
    </div>
    <select name="category" onchange="this.form.submit()" style="width:200px;">
        <option value="">All Categories</option>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
        @endforeach
    </select>
    <button class="btn btn-primary" type="submit">Filter</button>
    @if(request('q') || request('category'))
        <a href="{{ route('products.index') }}" class="btn btn-ghost btn-sm">Clear</a>
    @endif
</form>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th style="width:45px;">Icon</th>
                <th>Product Name</th>
                <th>Code</th>
                <th>Barcode</th>
                <th>Category</th>
                <th>Purchase</th>
                <th>Selling Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
                <tr>
                    <!-- <td style="font-size:22px; text-align:center;">
                        @if($p->image)
                            <img src="{{ $p->image }}" style="width:32px; height:32px; border-radius:6px; object-fit:cover;">
                        @else
                            {{ $p->emoji ?: '🛍️' }}
                        @endif
                    </td> -->
<td style="font-size:22px; text-align:center;">
    @if($p->image)
        <img src="{{ asset(ltrim($p->image, '/')) }}"
     alt="{{ $p->name }}"
     style="width:40px;
            height:40px;
            border-radius:6px;
            object-fit:cover;">
    @else
        {{ $p->emoji ?: '🛍️' }}
    @endif
</td>
                    <td>
                        <b>{{ $p->name }}</b>
                        @if($p->brand)
                            <br><small style="color:#64748B;">{{ $p->brand }}</small>
                        @endif
                    </td>
                    <td><span style="font-family:monospace; background:#F1F5F9; padding:2px 6px; border-radius:4px; font-weight:600;">{{ $p->code }}</span></td>
                    <td>
                        @if($p->barcode)
                            <a href="{{ route('barcodes.print', ['product_id' => $p->id]) }}" title="Print barcode label" style="font-family:monospace; color:var(--navy-header); font-weight:600; text-decoration:underline;">
                                {{ $p->barcode }}
                            </a>
                        @else
                            <span style="color:#94A3B8;">-</span>
                        @endif
                    </td>
                    <td>{{ $p->category->name ?? '-' }}</td>
                    <td>Rs. {{ number_format($p->purchase_price, 2) }}</td>
                    <td><b style="color:var(--gold-dark);">Rs. {{ number_format($p->selling_price, 2) }}</b></td>
                    <td>
                        <b class="{{ $p->stock <= 0 ? 'stat-badge down' : ($p->stock <= $p->reorder_level ? 'stat-badge down' : '') }}">
                            {{ $p->stock }} {{ $p->unit ?: 'Pcs' }}
                        </b>
                    </td>
                    <td>
                        <span class="tag {{ $p->status }}">{{ ucfirst($p->status) }}</span>
                    </td>
                    <td style="text-align:right; white-space:nowrap;">
                        <a href="{{ route('barcodes.print', ['product_id' => $p->id]) }}" class="btn btn-ghost btn-sm" title="Print Barcode Labels">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                        </a>
                        <button class="btn btn-ghost btn-sm" data-url="{{ route('products.update', $p) }}" data-row="{{ $p->toJson() }}" onclick="editRow('pm', this)">
                            Edit
                        </button>
                        <form method="post" action="{{ route('products.destroy', $p) }}" style="display:inline" onsubmit="return confirm('Delete {{ $p->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-ghost btn-sm" style="color:var(--danger)">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align:center; padding:35px; color:var(--text-muted);">
                        No products found. Click <b>+ Add Product</b> to create one.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pager">
    {{ $products->links('pagination') }}
</div>

<!-- Quick Edit Product Modal -->
<div class="modal" id="pm">
    <div class="modal-box">
        <div class="modal-header">
            <h3 id="pm-title">Edit Product</h3>
            <button class="close-btn" onclick="closeModal('pm')">&times;</button>
        </div>
        <form method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" value="POST">
            <div class="two-col">
                <div class="f-group">
                    <label>Product Code / SKU *</label>
                    <input name="code" required>
                </div>
                <div class="f-group">
                    <label>Barcode</label>
                    <input name="barcode">
                </div>
            </div>

            <div class="f-group">
                <label>Product Name *</label>
                <input name="name" required>
            </div>

            <div class="two-col">
                <div class="f-group">
                    <label>Category *</label>
                    <select name="category_id" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- <div class="f-group">
                    <label>Brand</label>
                    <input name="brand">
                </div> -->
            </div>

            <div class="two-col">
                <div class="f-group">
                    <label>Purchase Price (Rs.) *</label>
                    <input name="purchase_price" type="number" step="0.01" required>
                </div>
                <div class="f-group">
                    <label>Selling Price (Rs.) *</label>
                    <input name="selling_price" type="number" step="0.01" required>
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

            <div class="two-col">
                <!-- <div class="f-group">
                    <label>Emoji Icon</label>
                    <input name="emoji" maxlength="8">
                </div> -->
                <div class="f-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="row" style="margin-top:18px;">
                <button type="submit" class="btn btn-gold">Update Product</button>
                <button type="button" class="btn btn-ghost" onclick="closeModal('pm')">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Manage Categories Modal -->
<div class="modal" id="cm">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Manage Categories</h3>
            <button class="close-btn" onclick="closeModal('cm')">&times;</button>
        </div>
        <div style="margin-bottom:16px; display:flex; flex-wrap:wrap; gap:8px;">
            @foreach($categories as $c)
                <span style="background:#F1F5F9; border:1px solid #CBD5E1; padding:4px 10px; border-radius:20px; font-size:12.5px; display:inline-flex; align-items:center; gap:6px;">
                    {{ $c->name }}
                    <form method="post" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('Delete category {{ $c->name }}?')" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="border:none; background:none; color:var(--danger); cursor:pointer; font-size:14px;">✕</button>
                    </form>
                </span>
            @endforeach
        </div>
        <form method="post" action="{{ route('categories.store') }}" class="row">
            @csrf
            <input name="name" placeholder="New Category Name" required style="flex:1;">
            <button class="btn btn-gold" type="submit">+ Add</button>
        </form>
    </div>
</div>
@endsection
