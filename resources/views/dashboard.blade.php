@extends('layouts.app')
@section('title', 'Dashboard')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,700&family=Montserrat:wght@500;600;700;800&display=swap" rel="stylesheet">
@section('content')
<style>

/* ===============================
   RESPONSIVE DASHBOARD
================================ */

.dashboard-container {
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
    min-width: 0;
}

.dashboard-container * {
    box-sizing: border-box;
}

/* Welcome Banner */

.welcome-banner {
    position: relative;
    background:
        linear-gradient(
            rgba(15, 42, 86, 0.45),
            rgba(15, 42, 86, 0.55)
        ),
        url('https://images.unsplash.com/photo-1544441893-675973e31985?auto=format&fit=crop&w=1200&q=80')
        center / cover no-repeat;

    border-radius: 12px;
    padding: 40px 30px;
    color: #fff;
    margin-bottom: 24px;
    overflow: hidden;
    width: 100%;
}

.welcome-banner > div {
    text-align: center;
    max-width: 100%;
}

.welcome-banner h2 {
    font-family: 'Playfair Display', Georgia, serif !important;
    font-size: clamp(24px, 3vw, 38px) !important;
    font-weight: 800 !important;
    word-break: break-word;
    overflow-wrap: anywhere;
    line-height: 1.3;
}

.welcome-banner p {
    overflow-wrap: anywhere;
}

/* Dashboard Stats Cards */

.cards-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 24px;
    width: 100%;
}

.dashboard-card {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    min-width: 0;
    width: 100%;
}

.dashboard-card > div {
    min-width: 0;
}

.dashboard-card small {
    overflow-wrap: anywhere;
}

.dashboard-card div[style*="font-size: 22px"] {
    overflow-wrap: anywhere;
}

/* Main Grid */

.main-grid {
    display: grid;
    grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
    gap: 24px;
    margin-bottom: 24px;
    width: 100%;
}

.main-grid > * {
    min-width: 0;
}

/* Sales Chart */

#salesOverviewChart {
    width: 100% !important;
    height: 100% !important;
}

.main-grid .dashboard-card canvas {
    max-width: 100%;
}

/* Promo Card */

.promo-card {
    position: relative;
    border-radius: 12px;
    overflow: hidden;

    background:
        linear-gradient(
            rgba(0, 0, 0, 0.4),
            rgba(0, 0, 0, 0.7)
        ),
        url('https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=600&q=80')
        center / cover no-repeat;

    padding: 24px;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    color: #fff;
    min-height: 220px;
    width: 100%;
}

.promo-card h3 {
    overflow-wrap: anywhere;
}

/* Recent Orders */

.dashboard-container table {
    width: 100%;
    border-collapse: collapse;
}

.dashboard-container th,
.dashboard-container td {
    white-space: nowrap;
}

.dashboard-container table tbody tr:hover {
    background: #fff7f9;
    transition: background 0.2s ease;
}

/* ===============================
   LARGE TABLET
================================ */

@media (max-width: 1200px) {

    .cards-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .main-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 20px;
    }

    .promo-card {
        min-height: 250px;
    }

    .welcome-banner {
        padding: 32px 24px;
    }
}

/* ===============================
   TABLET
================================ */

@media (max-width: 768px) {

    .dashboard-container {
        padding: 0;
    }

    .welcome-banner {
        padding: 28px 18px;
        margin-bottom: 18px;
        border-radius: 10px;
    }

    .welcome-banner h2 {
        font-size: 27px !important;
    }

    .cards-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 18px;
    }

    .dashboard-card {
        padding: 16px;
        border-radius: 10px;
    }

    .main-grid {
        gap: 16px;
        margin-bottom: 18px;
    }

    .promo-card {
        min-height: 220px;
        padding: 20px;
    }

    .main-grid .dashboard-card {
        overflow: hidden;
    }

    .main-grid .dashboard-card > div:last-child {
        height: 220px !important;
    }
}

/* ===============================
   MOBILE
================================ */

@media (max-width: 480px) {

    .welcome-banner {
        padding: 24px 12px;
    }

    .welcome-banner h2 {
        font-size: 23px !important;
        letter-spacing: 0 !important;
    }

    .welcome-banner p:first-child {
        font-size: 10px !important;
        letter-spacing: 2px !important;
    }

    .welcome-banner p:last-child {
        font-size: 10px !important;
        letter-spacing: 1px !important;
    }

    .cards-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 12px;
    }

    .dashboard-card {
        padding: 15px;
    }

    .main-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 14px;
    }

    .main-grid .dashboard-card {
        padding: 15px;
    }

    .main-grid .dashboard-card > div:first-child {
        flex-wrap: wrap;
        gap: 10px;
    }

    .main-grid .dashboard-card > div:last-child {
        height: 200px !important;
    }

    .promo-card {
        min-height: 200px;
        padding: 18px;
    }

    .dashboard-container table {
        min-width: 550px;
    }

    .dashboard-container th,
    .dashboard-container td {
        padding: 10px 12px !important;
        font-size: 12px;
    }
}

/* ===============================
   SMALL MOBILE
================================ */

@media (max-width: 360px) {

    .welcome-banner h2 {
        font-size: 20px !important;
    }

    .dashboard-card {
        padding: 12px;
    }

    .promo-card {
        padding: 15px;
    }
}

    /* Responsive Dashboard Container */
   .dashboard-container {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }

    /* Welcome Banner - Clean Fabric background without saree overlay */
    .welcome-banner {
        position: relative; 
        background: linear-gradient(rgba(15, 42, 86, 0.75), rgba(15, 42, 86, 0.85)), url('https://images.unsplash.com/photo-1544441893-675973e31985?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat; 
        border-radius: 12px; 
        padding: 40px; 
        color: #fff; 
        margin-bottom: 24px; 
        overflow: hidden;
    }
    /* Cards Grid */
    .cards-grid {
        display: grid; 
        grid-template-columns: repeat(4, minmax(0, 1fr)); 
        gap: 20px; 
        margin-bottom: 24px;
    }

    /* Main Content Grid (Chart + Promo Card) */
    .main-grid {
        display: grid; 
        grid-template-columns: 2fr 1fr; 
        gap: 24px; 
        margin-bottom: 24px;
    }

    /* Card Item Style */
    .dashboard-card {
        background: #fff; 
        padding: 20px; 
        border-radius: 12px; 
        box-shadow: 0 2px 4px rgba(0,0,0,0.02); 
        min-width: 0; /* Prevents flex/grid overflow */
    }

    /* Promo Card Style */
    .promo-card {
        position: relative; 
        border-radius: 12px; 
        overflow: hidden; 
        background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=600&q=80') center/cover no-repeat; 
        padding: 24px; 
        display: flex; 
        flex-direction: column; 
        justify-content: flex-end; 
        color: #fff;
        min-height: 220px;
    }

    /* Tablet breakpoint */
    @media (max-width: 1024px) {
        .cards-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .main-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Mobile breakpoint */
    @media (max-width: 640px) {
        .welcome-banner {
            padding: 24px 16px;
        }
        .welcome-banner h2 {
            font-size: 24px !important;
        }
        .cards-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .dashboard-card {
            padding: 16px;
        }
    }
</style>

<div class="dashboard-container">

    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <div>
            <p style="text-transform: uppercase; letter-spacing: 2px; font-size: 11px; color: var(--gold, #D4AF37); margin-bottom: 6px; font-weight: 600;">Welcome to</p>
            <h2 style="font-size: 32px; font-family: serif; font-weight: bold; margin-bottom: 8px; word-break: break-word;">{{ \App\Models\Setting::get('shop_name', 'Textile Palace') }}</h2>
            <p style="font-size: 12px; letter-spacing: 1px; color: #e2e8f0; margin: 0;">FABRICS &nbsp;&bull;&nbsp; FASHION &nbsp;&bull;&nbsp; QUALITY</p>
        </div>
    </div>

    <!-- Cards Grid -->
    <div class="cards-grid">
        <div class="dashboard-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                <small style="color: #64748b; font-weight: 500;">Total Sales</small>
                <div style="background: rgba(30, 64, 175, 0.1); color: #1E40AF; padding: 6px 10px; border-radius: 8px;">🛒</div>
            </div>
            <div style="font-size: 22px; font-weight: bold; color: #0f172a; margin-bottom: 8px; word-break: break-all;">Rs. {{ number_format($todaySales, 2) }}</div>
            @if($change !== null)
                <span style="font-size: 11px; font-weight: 600; color: {{ $change >= 0 ? '#10B981' : '#EF4444' }}">
                    {{ $change >= 0 ? '▲' : '▼' }} {{ abs($change) }}% vs last month
                </span>
            @else
                <span style="font-size: 11px; font-weight: 600; color: #10B981;">▲ 12% vs last month</span>
            @endif
        </div>

        <div class="dashboard-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                <small style="color: #64748b; font-weight: 500;">Products</small>
                <div style="background: rgba(245, 158, 11, 0.1); color: #F59E0B; padding: 6px 10px; border-radius: 8px;">📦</div>
            </div>
            <div style="font-size: 22px; font-weight: bold; color: #0f172a; margin-bottom: 8px;">{{ $products }}</div>
            <span style="font-size: 11px; font-weight: 600; color: #10B981;">▲ 8% vs last month</span>
        </div>

        <div class="dashboard-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                <small style="color: #64748b; font-weight: 500;">Customers</small>
                <div style="background: rgba(16, 185, 129, 0.1); color: #10B981; padding: 6px 10px; border-radius: 8px;">👥</div>
            </div>
            <div style="font-size: 22px; font-weight: bold; color: #0f172a; margin-bottom: 8px;">{{ $customers }}</div>
            <span style="font-size: 11px; font-weight: 600; color: #10B981;">▲ 15% vs last month</span>
        </div>

        <div class="dashboard-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                <small style="color: #64748b; font-weight: 500;">Stock Items</small>
                <div style="background: rgba(139, 92, 246, 0.1); color: #8B5CF6; padding: 6px 10px; border-radius: 8px;">📚</div>
            </div>
            <div style="font-size: 22px; font-weight: bold; color: #0f172a; margin-bottom: 8px;">3,420</div>
            <span style="font-size: 11px; font-weight: 600; color: #10B981;">▲ 6% vs last month</span>
        </div>
    </div>

    <!-- Main Section: Sales Overview Chart & Promo Card -->
    <div class="main-grid">
        <div class="dashboard-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <span style="font-weight: bold; color: #0f172a; font-size: 15px;">Sales Overview</span>
                <div style="font-size: 11px; border: 1px solid #e2e8f0; padding: 4px 8px; border-radius: 6px; color: #475569; background: #f8fafc;">
                    Last 7 Days ▼
                </div>
            </div>
            <div style="position: relative; width: 100%; height: 240px;">
                <canvas id="salesOverviewChart"></canvas>
            </div>
        </div>

        <!-- <div class="promo-card">
            <h3 style="font-family: serif; font-style: italic; font-size: 20px; margin: 0 0 4px 0;">Premium Quality</h3>
            <p style="text-transform: uppercase; letter-spacing: 1.5px; font-size: 11px; color: var(--gold, #D4AF37); margin-bottom: 10px; font-weight: 600;">Fabrics</p>
            <p style="font-size: 12px; color: #cbd5e1; margin-bottom: 14px; line-height: 1.4;">For Every Style, For Every Story.</p>
            <a href="{{ route('pos') }}" style="background: transparent; border: 1px solid var(--gold, #D4AF37); color: #fff; padding: 6px 14px; border-radius: 6px; font-size: 11px; text-decoration: none; width: fit-content; font-weight: 500;">Explore Products &rarr;</a>
        </div> -->
    </div>

    <!-- Recent Orders Table Section -->
    <div class="dashboard-card" style="padding: 0; overflow: hidden; margin-bottom: 24px;">
        <div style="padding: 16px 20px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 15px; font-weight: bold; color: #0f172a; margin: 0;">📋 Recent Orders</h3>
            <a href="{{ route('pos') }}" style="color: #2563eb; font-size: 12px; font-weight: 600; text-decoration: none;">View All &rarr;</a>
        </div>
        <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px; min-width: 550px;">
                <thead>
                    <tr style="color: #64748b; border-bottom: 1px solid #f1f5f9; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">
                        <th style="padding: 12px 16px;">Order ID</th>
                        <th style="padding: 12px 16px;">Customer</th>
                        <th style="padding: 12px 16px;">Amount</th>
                        <th style="padding: 12px 16px;">Status</th>
                        <th style="padding: 12px 16px; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent as $s)
                        <tr style="border-bottom: 1px solid #f8fafc;">
                            <td style="padding: 12px 16px;"><b style="color: #0f172a;">{{ $s->invoice_no }}</b></td>
                            <td style="padding: 12px 16px; color: #334155;">{{ $s->customer->name ?? 'Walk-in Customer' }}</td>
                            <td style="padding: 12px 16px;"><b style="color: #0f172a;">Rs. {{ number_format($s->total, 2) }}</b></td>
                            <td style="padding: 12px 16px;">
                                <span style="background: #d1fae5; color: #065f46; padding: 3px 8px; border-radius: 20px; font-size: 11px; font-weight: 600;">Delivered</span>
                            </td>
                            <td style="padding: 12px 16px; text-align: right;">
                                <a href="{{ route('receipt', $s) }}" target="_blank" style="background: #f1f5f9; padding: 4px 10px; border-radius: 4px; text-decoration: none; color: #334155; font-size: 11px;">Receipt</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 30px; color: #64748b;">
                                No recent sales recorded yet. Head over to <b>Sales (Billing)</b> to make your first transaction.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx1 = document.getElementById('salesOverviewChart');
    if (ctx1) {
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: @json($chart['labels']),
                datasets: [{
                    label: 'Sales (Rs.)',
                    data: @json($chart['data']),
                    borderColor: '#1E40AF',
                    backgroundColor: 'rgba(30, 64, 175, 0.05)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2.5,
                    pointBackgroundColor: '#D4AF37',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F1F5F9' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }
});
</script>
@endsection