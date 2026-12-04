<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - {{ \App\Models\Setting::get('shop_name','Textile Palace') }} POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pos.css') }}">
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
</head>
<body>
<div class="app-layout">
    <!-- Top Bar -->
    <header class="topbar">
        <div class="topbar-brand">
            <div class="lotus-logo">
                <svg width="28" height="24" viewBox="0 0 100 85" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M50 0C50 25 30 45 10 50C30 55 45 70 50 85C55 70 70 55 90 50C70 45 50 25 50 0Z" fill="#D4AF37"/>
                    <path d="M50 20C45 35 30 50 15 52C32 58 44 68 50 78C56 68 68 58 85 52C70 50 55 35 50 20Z" fill="#F4D068"/>
                    <circle cx="50" cy="50" r="6" fill="#07152B"/>
                </svg>
            </div>
            <div>
                <span class="brand-title">{{ strtoupper(\App\Models\Setting::get('shop_name','TEXTILE PALACE')) }}</span>
                <span class="brand-subtitle">Fashion for Every Occasion</span>
            </div>
        </div>
        <div class="topbar-search">
            <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            <input type="text" id="global-search" placeholder="Search..." onkeydown="handleGlobalSearch(event)">
        </div>
        <div class="topbar-actions">
            <div class="user-profile">
                <div class="avatar">{{ substr(auth()->user()->name ?? 'U', 0, 1) }}</div>
                <div class="user-meta">
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <span class="user-role">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
                <form method="post" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button class="logout-btn" title="Logout">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="body-wrapper">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <nav class="side-nav">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                    <span>Dashboard</span>
                </a>

                <!-- Sales -->
                <a href="{{ route('pos') }}" class="nav-item {{ request()->routeIs('pos*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <span>Sales</span>
                </a>

                <!-- Products Dropdown / Section with 3 sub-items -->
                @php
                    $isProductsActive = request()->routeIs('products*') || request()->routeIs('barcodes*');
                @endphp
                <div class="nav-group {{ $isProductsActive ? 'open' : '' }}">
                    <div class="nav-item nav-item-parent {{ $isProductsActive ? 'parent-active' : '' }}" onclick="toggleSubNav(this)">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                        <span>Products</span>
                        <svg class="chevron-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                    <div class="sub-nav">
                        <a href="{{ route('products.index') }}" class="sub-item {{ request()->routeIs('products.index') ? 'active' : '' }}">
                            <span class="sub-indicator"></span>
                            <span>Product List</span>
                        </a>
                        <a href="{{ route('products.create') }}" class="sub-item {{ request()->routeIs('products.create') ? 'active' : '' }}">
                            <span class="sub-indicator"></span>
                            <span>Add Product</span>
                        </a>
                        <a href="{{ route('barcodes.index') }}" class="sub-item {{ request()->routeIs('barcodes*') ? 'active' : '' }}">
                            <span class="sub-indicator"></span>
                            <span>Barcode Management</span>
                        </a>
                    </div>
                </div>

                <!-- Customers -->
                <a href="{{ route('customers.index') }}" class="nav-item {{ request()->routeIs('customers*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Customers</span>
                </a>

                <!-- Stock -->
                <a href="{{ route('stock.index') }}" class="nav-item {{ request()->routeIs('stock*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                    <span>Stock</span>
                </a>

                <!-- Reports -->
                <a href="{{ route('reports') }}" class="nav-item {{ request()->routeIs('reports*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    <span>Reports</span>
                </a>

                <!-- Settings -->
                <a href="{{ route('settings') }}" class="nav-item {{ request()->routeIs('settings*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
                    <span>Settings</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="shop-branch">
                    <span class="branch-name">{{ \App\Models\Setting::get('shop_name','Textile Palace') }}</span>
                    <span class="branch-loc">Jaffna</span>
                </div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <main class="main-content">
            @if(session('ok'))
                <div class="alert alert-success">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <span>{{ session('ok') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <div>
                        @foreach($errors->all() as $e)
                            <div>{{ $e }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
function toggleSubNav(el) {
    const group = el.closest('.nav-group');
    if (group) {
        group.classList.toggle('open');
    }
}

function handleGlobalSearch(e) {
    if (e.key === 'Enter') {
        const val = e.target.value.trim();
        if (val) {
            window.location.href = "{{ route('products.index') }}?q=" + encodeURIComponent(val);
        }
    }
}
</script>
</body>
</html>
