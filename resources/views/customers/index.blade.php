@extends('layouts.app')
@section('title', 'Customers')

@section('content')
<div class="page-header">
    <div>
        <h1>Customers</h1>
        <p style="color:var(--text-muted); font-size:12.5px;">Customer registry, credit tracking, and purchase history</p>
    </div>
    <button class="btn btn-gold" onclick="newRow('cu', '{{ route('customers.store') }}')">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        + Add Customer
    </button>
</div>

<form class="search-bar" method="get">
    <div style="flex:1; position:relative;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#64748B;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input name="q" value="{{ request('q') }}" placeholder="Search customer by name, phone or NIC..." style="padding-left:36px; width:100%;">
    </div>
    <select name="status" onchange="this.form.submit()" style="width:180px;">
        <option value="">All Customers</option>
        <option value="active" @selected(request('status')=='active')>Active</option>
        <option value="inactive" @selected(request('status')=='inactive')>Inactive</option>
    </select>
    <button class="btn btn-primary" type="submit">Filter</button>
    @if(request('q') || request('status'))
        <a href="{{ route('customers.index') }}" class="btn btn-ghost btn-sm">Clear</a>
    @endif
</form>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th style="width:60px;">No.</th>
                <th>Name</th>
                <th>Phone</th>
                <th>NIC</th>
                <th>Total Purchase</th>
                <th>Status</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $idx => $c)
                <tr>
                    <td>{{ $customers->firstItem() + $idx }}</td>
                    <td><b>{{ $c->name }}</b></td>
                    <td>{{ $c->phone ?: '-' }}</td>
                    <td><span style="font-family:monospace; color:#475569;">{{ $c->nic ?: '-' }}</span></td>
                    <td><b style="color:var(--gold-dark);">Rs. {{ number_format($c->sales_sum_total ?? 0, 2) }}</b></td>
                    <td><span class="tag {{ $c->status }}">{{ ucfirst($c->status) }}</span></td>
                    <td style="text-align:right; white-space:nowrap;">
                        <button class="btn btn-ghost btn-sm" data-url="{{ route('customers.update', $c) }}" data-row="{{ $c->toJson() }}" onclick="editRow('cu', this)">
                            Edit
                        </button>
                        <form method="post" action="{{ route('customers.destroy', $c) }}" style="display:inline" onsubmit="return confirm('Delete customer {{ $c->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-ghost btn-sm" style="color:var(--danger)">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:35px; color:var(--text-muted);">
                        No customers found. Click <b>+ Add Customer</b> to create one.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pager">
    {{ $customers->links('pagination') }}
</div>

<!-- Add / Edit Customer Modal -->
<div class="modal" id="cu">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Customer Information</h3>
            <button class="close-btn" onclick="closeModal('cu')">&times;</button>
        </div>
        <form method="post">
            @csrf
            <input type="hidden" name="_method" value="POST">
            <div class="f-group">
                <label>Customer Name *</label>
                <input name="name" required placeholder="Full Name or Business Name">
            </div>
            <div class="two-col">
                <div class="f-group">
                    <label>Phone Number *</label>
                    <input name="phone" placeholder="07X XXXXXXX">
                </div>
                <div class="f-group">
                    <label>NIC Number</label>
                    <input name="nic" placeholder="National Identity Card">
                </div>
            </div>
            <div class="f-group">
                <label>Address</label>
                <input name="address" placeholder="e.g. Jaffna, Colombo Road">
            </div>
            <div class="f-group">
                <label>Status</label>
                <select name="status">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="row" style="margin-top:18px;">
                <button type="submit" class="btn btn-gold">Save Customer</button>
                <button type="button" class="btn btn-ghost" onclick="closeModal('cu')">Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection
