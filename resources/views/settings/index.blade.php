@extends('layouts.app')
@section('title', 'Settings')

@section('content')
<div class="page-header">
    <div>
        <h1>Settings &amp; Configuration</h1>
        <p style="color:var(--text-muted); font-size:12.5px;">Manage business profile, system preferences, receipts, and staff credentials</p>
    </div>
</div>

<form method="post" action="{{ route('settings.update') }}">
    @csrf
    <div class="settings-grid">
        <!-- 1. Business Information -->
        <div class="setting-card">
            <div class="setting-card-header">
                <h3>Business Information</h3>
                <span class="tag ok">Active Shop</span>
            </div>
            <div class="f-group">
                <label>Shop Name</label>
                <input name="shop_name" value="{{ \App\Models\Setting::get('shop_name', 'Textile Palace') }}" required>
            </div>
            <div class="f-group">
                <label>Address</label>
                <input name="address" value="{{ \App\Models\Setting::get('address', 'No. 37, Kachcheri Road, Jaffna') }}" required>
            </div>
            <div class="two-col">
                <div class="f-group">
                    <label>Phone Number</label>
                    <input name="phone" value="{{ \App\Models\Setting::get('phone', '021 222 3252') }}">
                </div>
                <div class="f-group">
                    <label>Email Address</label>
                    <input name="email" value="{{ \App\Models\Setting::get('email', 'info@textilepalace.lk') }}">
                </div>
            </div>
        </div>

        <!-- 2. System Preferences -->
        <div class="setting-card">
            <div class="setting-card-header">
                <h3>System Preferences</h3>
            </div>
            <div class="two-col">
                <div class="f-group">
                    <label>Language</label>
                    <select name="language">
                        <option value="English" selected>English</option>
                        <option value="Tamil">Tamil (தமிழ்)</option>
                        <option value="Sinhala">Sinhala (සිංහල)</option>
                    </select>
                </div>
                <div class="f-group">
                    <label>Currency Display</label>
                    <input name="currency" value="{{ \App\Models\Setting::get('currency', 'Rs.') }}">
                </div>
            </div>
            <div class="two-col">
                <div class="f-group">
                    <label>Date Format</label>
                    <select name="date_format">
                        <option value="dd MMM yyyy" selected>dd MMM yyyy</option>
                        <option value="yyyy-mm-dd">yyyy-mm-dd</option>
                    </select>
                </div>
                <div class="f-group">
                    <label>Default Tax %</label>
                    <input name="tax_pct" type="number" step="0.01" value="{{ \App\Models\Setting::get('tax_pct', '0') }}">
                </div>
            </div>
            <div class="f-group">
                <label>Receipt Footer Note</label>
                <input name="receipt_footer" value="{{ \App\Models\Setting::get('receipt_footer', 'Thank you! Visit us again.') }}">
            </div>
        </div>

        <!-- 3. Printer Settings -->
        <div class="setting-card">
            <div class="setting-card-header">
                <h3>Thermal Printer Settings</h3>
            </div>
            <div class="two-col">
                <div class="f-group">
                    <label>Receipt Printer</label>
                    <select name="printer_type">
                        <option value="Thermal Printer" selected>Thermal POS Printer</option>
                        <option value="Laser Printer">Standard A4 / Inkjet</option>
                    </select>
                </div>
                <div class="f-group">
                    <label>Paper Width</label>
                    <select name="paper_size">
                        <option value="58mm">58mm (Small Thermal)</option>
                        <option value="80mm" selected>80mm (Standard POS)</option>
                    </select>
                </div>
            </div>
            <div class="f-group">
                <label>Auto-Print on Sale Completion</label>
                <select name="auto_print">
                    <option value="Enabled" selected>Enabled (Opens Print Dialog Automatically)</option>
                    <option value="Disabled">Disabled (Manual Print Only)</option>
                </select>
            </div>
        </div>

        <!-- 4. Appearance -->
        <div class="setting-card">
            <div class="setting-card-header">
                <h3>Appearance &amp; Theme</h3>
            </div>
            <div class="two-col">
                <div class="f-group">
                    <label>UI Theme</label>
                    <select name="theme">
                        <option value="Navy & Gold" selected>Navy Blue &amp; Gold (Official)</option>
                        <option value="Classic Light">Classic Clean Light</option>
                    </select>
                </div>
                <div class="f-group">
                    <label>Accent Color Palette</label>
                    <div style="display:flex; gap:8px; margin-top:8px;">
                        <span style="width:24px; height:24px; border-radius:50%; background:#07152B; border:2px solid #D4AF37; display:inline-block;" title="Deep Navy"></span>
                        <span style="width:24px; height:24px; border-radius:50%; background:#D4AF37; display:inline-block;" title="Imperial Gold"></span>
                        <span style="width:24px; height:24px; border-radius:50%; background:#10B981; display:inline-block;" title="Emerald Green"></span>
                        <span style="width:24px; height:24px; border-radius:50%; background:#3B82F6; display:inline-block;" title="Royal Blue"></span>
                    </div>
                </div>
            </div>
            <p style="font-size:12px; color:var(--text-muted); margin-top:14px;">
                Version 1.0.0 &bull; Textile Palace POS System
            </p>
        </div>
    </div>

    <div style="margin-top:20px;">
        <button class="btn btn-gold" type="submit" @disabled(auth()->user()->role != 'admin')>
            Save All Preferences
        </button>
    </div>
</form>

<!-- Users & Roles Section -->
<div class="table-container" style="margin-top:30px;">
    <div style="padding:16px 20px; border-bottom:1px solid var(--border-color); display:flex; justify-content:space-between; align-items:center;">
        <h3 style="font-size:16px;">Staff Users &amp; Permissions</h3>
        @if(auth()->user()->role == 'admin')
            <button class="btn btn-gold btn-sm" onclick="openModal('um')">+ Add New Staff</button>
        @endif
    </div>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email (Login)</th>
                <th>Role</th>
                <th>Joined</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
                <tr>
                    <td><b>{{ $u->name }}</b></td>
                    <td><span style="font-family:monospace;">{{ $u->email }}</span></td>
                    <td>
                        <span class="tag {{ $u->role == 'admin' ? 'ok' : 'low' }}">{{ strtoupper($u->role) }}</span>
                    </td>
                    <td>{{ $u->created_at->format('d M Y') }}</td>
                    <td style="text-align:right;">
                        @if(auth()->user()->role == 'admin' && $u->id != auth()->id())
                            <form method="post" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Remove user account for {{ $u->name }}?')" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-ghost btn-sm" style="color:var(--danger)">Delete</button>
                            </form>
                        @else
                            <span style="font-size:11px; color:var(--text-muted);">(Current User)</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Add User Modal -->
<div class="modal" id="um">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Add New Staff User</h3>
            <button class="close-btn" onclick="closeModal('um')">&times;</button>
        </div>
        <form method="post" action="{{ route('users.store') }}">
            @csrf
            <div class="f-group">
                <label>Staff Full Name *</label>
                <input name="name" required placeholder="e.g. Nirojan J.">
            </div>
            <div class="f-group">
                <label>Email Address (Username) *</label>
                <input name="email" type="email" required placeholder="staff@textilepalace.lk">
            </div>
            <div class="two-col">
                <div class="f-group">
                    <label>Password (min 6 chars) *</label>
                    <input name="password" type="password" minlength="6" required placeholder="••••••••">
                </div>
                <div class="f-group">
                    <label>Access Role *</label>
                    <select name="role">
                        <option value="cashier">Cashier (Billing &amp; Stock View)</option>
                        <option value="admin">Admin (Full Control)</option>
                    </select>
                </div>
            </div>
            <div class="row" style="margin-top:18px;">
                <button type="submit" class="btn btn-gold">Create Staff Account</button>
                <button type="button" class="btn btn-ghost" onclick="closeModal('um')">Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection
