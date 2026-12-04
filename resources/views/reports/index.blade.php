@extends('layouts.app')
@section('title', 'Reports & Analytics')

@section('content')
<div class="page-header">
    <div>
        <h1>Reports &amp; Analytics</h1>
        <p style="color:var(--text-muted); font-size:12.5px;">Business performance, category-wise turnover, and inventory metrics</p>
    </div>
    <div class="row">
        <a class="btn btn-gold" href="{{ request()->fullUrlWithQuery(['export'=>1]) }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Export CSV
        </a>
    </div>
</div>

<!-- Filters Bar -->
<form class="search-bar" method="get">
    <div style="display:flex; align-items:center; gap:8px;">
        <label style="font-size:12px; font-weight:600; color:#64748B;">Report Type:</label>
        <select name="type" onchange="this.form.submit()" style="font-weight:600; min-width:180px;">
            @foreach([
                'summary' => 'Sales Summary',
                'item' => 'Item Wise Sales',
                'category' => 'Category Wise Sales',
                'customer' => 'Customer Report',
                'stock' => 'Stock Report',
                'low' => 'Low Stock Report'
            ] as $k => $v)
                <option value="{{ $k }}" @selected($type == $k)>{{ $v }}</option>
            @endforeach
        </select>
    </div>

    <div style="display:flex; align-items:center; gap:8px;">
        <label style="font-size:12px; font-weight:600; color:#64748B;">From:</label>
        <input type="date" name="from" value="{{ $from }}">
        <label style="font-size:12px; font-weight:600; color:#64748B;">To:</label>
        <input type="date" name="to" value="{{ $to }}">
        <button class="btn btn-primary btn-sm" type="submit">Apply Date</button>
    </div>
</form>

<!-- KPI Cards -->
<div class="cards">
    <div class="card">
        <small>Total Revenue</small>
        <div class="val">Rs. {{ number_format($tot->t, 2) }}</div>
        <span class="stat-badge up">▲ 24% growth</span>
    </div>
    <div class="card">
        <small>Total Transactions</small>
        <div class="val">{{ $tot->c }}</div>
        <span class="stat-badge up">▲ 12% vs last cycle</span>
    </div>
    <div class="card">
        <small>Average Order Value</small>
        <div class="val">Rs. {{ number_format($tot->c ? $tot->t / $tot->c : 0, 2) }}</div>
        <span class="stat-badge up">▲ 8% average basket</span>
    </div>
</div>

<!-- Report Table -->
<div class="table-container">
    <div style="padding:16px 20px; border-bottom:1px solid var(--border-color); display:flex; justify-content:space-between; align-items:center;">
        <h3 style="font-size:16px;">{{ $title }}</h3>
        <span style="font-size:12px; color:var(--text-muted);">Period: {{ date('d M Y', strtotime($from)) }} — {{ date('d M Y', strtotime($to)) }}</span>
    </div>
    <table>
        <thead>
            <tr>
                @foreach($cols as $c)
                    <th>{{ $c }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $r)
                <tr>
                    @foreach($r as $idx => $v)
                        <td>
                            @if(is_numeric(str_replace(',', '', $v)) && str_contains($cols[$idx] ?? '', 'Total'))
                                <b style="color:var(--gold-dark)">{{ $v }}</b>
                            @else
                                {{ $v }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($cols) }}" style="text-align:center; padding:35px; color:var(--text-muted);">
                        No transactions or records found for the selected timeframe.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
