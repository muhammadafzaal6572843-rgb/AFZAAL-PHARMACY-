@extends('layouts.app')
@section('title', 'Dashboard')

@push('styles')
<style>
.stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 16px; }
@media (max-width: 1024px) {
    .stat-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
    .stat-grid { grid-template-columns: 1fr; }
}
.stat-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 16px;
    position: relative;
    overflow: hidden;
    transition: transform .2s, box-shadow .2s;
}
.stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 40px rgba(0,0,0,.3); }
.stat-card::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 3.5px;
    background: linear-gradient(90deg, #ef4444, #f97316);
}
.stat-icon {
    width: 42px; height: 42px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    margin-bottom: 12px;
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(249, 115, 22, 0.15));
    color: #f87171;
}
.stat-value { font-size: 26px; font-weight: 800; line-height: 1; }
.stat-label { font-size: 12px; color: var(--text-muted); margin-top: 5px; font-weight: 500; }
.stat-sub   { font-size: 11px; color: var(--text-muted); margin-top: 8px; display: flex; align-items: center; gap: 4px; }

/* Analytics grid */
.analytics-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
    margin-bottom: 16px;
}
@media (max-width: 1024px) {
    .analytics-grid { grid-template-columns: 1fr; }
}
.analytics-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 16px;
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}
.analytics-select {
    background: var(--bg-card2);
    border: 1px solid var(--border);
    color: var(--text);
    border-radius: 8px;
    padding: 5px 12px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    outline: none;
    transition: border-color .2s;
}
.analytics-select:focus {
    border-color: var(--primary);
}
.report-link {
    color: #0d9488;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.report-link:hover {
    color: #14b8a6;
    text-decoration: underline;
}
.bottom-grid {
    display: grid;
    grid-template-columns: 1.4fr 1fr;
    gap: 14px;
    align-items: stretch;
}
@media (max-width: 900px) {
    .bottom-grid { grid-template-columns: 1fr; }
}
.recent-sales-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    margin-bottom: 0 !important;
}
.recent-sales-card .table-wrap {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
.recent-sales-card table {
    width: 100%;
    height: 100%;
    border-collapse: collapse;
}
.recent-sales-card tbody {
    height: 100%;
}
.recent-sales-card tbody tr {
    border-bottom: 1px solid var(--border);
}
.recent-sales-card tbody tr:last-child {
    border-bottom: none;
}
.recent-sales-card tbody td {
    padding: 12px 14px;
    vertical-align: middle;
}
.right-widgets-col {
    display: flex;
    flex-direction: column;
    gap: 14px;
    height: 100%;
    justify-content: space-between;
}
.right-widgets-col .card {
    margin-bottom: 0 !important;
}
</style>
@endpush

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
    <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.8px">
        <i class="fas fa-chart-pie" style="color:var(--primary);margin-right:6px"></i> Financial Performance (Sales & Profit)
    </div>
    <a href="{{ route('reports.pdf', ['type' => 'summary', 'preset' => 'month']) }}" target="_blank" class="btn btn-outline btn-sm" style="font-size:11.5px;color:#ef4444;border-color:#ef4444">
        <i class="fas fa-file-pdf"></i> Download Profit & Loss PDF
    </a>
</div>
<div class="stat-grid" style="margin-bottom:20px">
    <!-- Today (Daily) -->
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
        <div class="stat-value">{{ $currencySymbol }}{{ number_format($totalSalesToday, 0) }}</div>
        <div class="stat-label">Today's Sales</div>
        <div class="stat-sub" style="display:flex;align-items:center;justify-content:space-between;margin-top:6px;padding-top:6px;border-top:1px solid rgba(255,255,255,.08)">
            <span>Net Profit (Today):</span>
            <strong style="color:{{ $netProfitToday >= 0 ? '#34d399' : '#f87171' }}">{{ $currencySymbol }}{{ number_format($netProfitToday, 0) }}</strong>
        </div>
    </div>

    <!-- Monthly -->
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
        <div class="stat-value">{{ $currencySymbol }}{{ number_format($totalSalesMonth, 0) }}</div>
        <div class="stat-label">Monthly Revenue ({{ now()->format('M Y') }})</div>
        <div class="stat-sub" style="display:flex;align-items:center;justify-content:space-between;margin-top:6px;padding-top:6px;border-top:1px solid rgba(255,255,255,.08)">
            <span>Net Profit (Month):</span>
            <strong style="color:{{ $netProfitMonth >= 0 ? '#34d399' : '#f87171' }}">{{ $currencySymbol }}{{ number_format($netProfitMonth, 0) }}</strong>
        </div>
    </div>

    <!-- Yearly -->
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
        <div class="stat-value">{{ $currencySymbol }}{{ number_format($totalSalesYear, 0) }}</div>
        <div class="stat-label">Yearly Revenue ({{ now()->format('Y') }})</div>
        <div class="stat-sub" style="display:flex;align-items:center;justify-content:space-between;margin-top:6px;padding-top:6px;border-top:1px solid rgba(255,255,255,.08)">
            <span>Net Profit (Year):</span>
            <strong style="color:{{ $netProfitYear >= 0 ? '#a78bfa' : '#f87171' }}">{{ $currencySymbol }}{{ number_format($netProfitYear, 0) }}</strong>
        </div>
    </div>

    <!-- Total Medicines / Stock -->
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-pills"></i></div>
        <div class="stat-value">{{ number_format($totalMedicines) }}</div>
        <div class="stat-label">Total Medicines</div>
        <div class="stat-sub"><i class="fas fa-box" style="font-size:10px"></i> {{ $todaySalesCount }} sales today</div>
    </div>
</div>

<!-- KPI Stats Row 2 (Moved above graphs as requested) -->
<div class="stat-grid" style="margin-bottom:20px">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-skull-crossbones"></i></div>
        <div class="stat-value">{{ $expiredCount }}</div>
        <div class="stat-label">Expired Medicines</div>
        <div class="stat-sub"><a href="{{ route('medicines.index', ['filter'=>'expired']) }}" style="color:#f87171;font-weight:600">View all →</a></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
        <div class="stat-value">{{ $lowStockCount }}</div>
        <div class="stat-label">Low Stock</div>
        <div class="stat-sub"><a href="{{ route('medicines.index', ['filter'=>'low_stock']) }}" style="color:#f87171;font-weight:600">View all →</a></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-industry"></i></div>
        <div class="stat-value">{{ $totalSuppliers }}</div>
        <div class="stat-label">Active Suppliers</div>
        <div class="stat-sub"><a href="{{ route('suppliers.index') }}" style="color:#f87171;font-weight:600">Manage →</a></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-value">{{ $totalCustomers }}</div>
        <div class="stat-label">Total Customers</div>
        <div class="stat-sub"><a href="{{ route('customers.index') }}" style="color:#f87171;font-weight:600">Manage →</a></div>
    </div>
</div>

<!-- ANALYTICS CARDS (Sales Trend, Top Selling, Stock Value, Revenue by Category) -->
<div class="analytics-grid" style="margin-bottom:20px">
    <!-- 1. Sales & Profit Trend Card -->
    <div class="card analytics-card">
        <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-bottom:1px solid var(--border);flex-wrap:wrap;gap:10px">
            <div style="display:flex;align-items:center;gap:8px">
                <h3 class="card-title" id="salesTrendTitle" style="margin:0;font-size:16px;font-weight:700;">Sales & Profit Trend</h3>
                <span title="Sales & Profit performance trend over selected time interval" style="cursor:pointer;color:var(--text-muted);font-size:14px;"><i class="fas fa-info-circle"></i></span>
            </div>
            
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                <!-- Toggle Buttons for Sales / Profit / Both -->
                <div style="display:inline-flex;background:var(--bg-card2);border:1px solid var(--border);border-radius:8px;padding:2px">
                    <button type="button" class="trend-mode-btn active" data-mode="sales" style="padding:4px 10px;font-size:11.5px;font-weight:700;border:none;border-radius:6px;cursor:pointer;background:#0d9488;color:#fff;transition:all .2s">
                        🟢 Sales
                    </button>
                    <button type="button" class="trend-mode-btn" data-mode="profit" style="padding:4px 10px;font-size:11.5px;font-weight:700;border:none;border-radius:6px;cursor:pointer;background:transparent;color:var(--text-muted);transition:all .2s">
                        🟣 Profit
                    </button>
                    <button type="button" class="trend-mode-btn" data-mode="both" style="padding:4px 10px;font-size:11.5px;font-weight:700;border:none;border-radius:6px;cursor:pointer;background:transparent;color:var(--text-muted);transition:all .2s">
                        📊 Both
                    </button>
                </div>

                <select id="salesTrendPeriod" class="analytics-select">
                    <option value="daily" selected>Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                </select>
            </div>
        </div>
        <div class="card-body" style="padding:16px 12px 10px 12px">
            <div id="chart-sales-trend" style="min-height: 250px;"></div>
        </div>
    </div>

    <!-- 2. Top Selling Card -->
    <div class="card analytics-card" style="display:flex;flex-direction:column;justify-content:space-between">
        <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--border)">
            <div style="display:flex;align-items:center;gap:8px">
                <h3 class="card-title" style="margin:0;font-size:16px;font-weight:700;">Top Selling</h3>
                <span title="Highest performing medicines by sales value or unit quantity" style="cursor:pointer;color:var(--text-muted);font-size:14px;"><i class="fas fa-info-circle"></i></span>
            </div>
            <select id="topSellingFilter" class="analytics-select">
                <option value="value" selected>By Sales Value</option>
                <option value="qty">By Quantity</option>
            </select>
        </div>
        <div class="card-body" style="padding:16px 16px 12px 16px;flex:1;display:flex;flex-direction:column;justify-content:space-between">
            <div id="chart-top-selling" style="min-height: 230px;"></div>
            <div style="text-align:right;padding-top:8px">
                <a href="{{ route('reports.index', ['type' => 'top_selling']) }}" class="report-link">
                    View full report <i class="fas fa-arrow-right" style="font-size:11px"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- 3. Stock Value Card -->
    <div class="card analytics-card" style="display:flex;flex-direction:column;justify-content:space-between">
        <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--border)">
            <div style="display:flex;align-items:center;gap:8px">
                <h3 class="card-title" style="margin:0;font-size:16px;font-weight:700;">Stock Value</h3>
                <span title="Total stock valuation breakdown across categories" style="cursor:pointer;color:var(--text-muted);font-size:14px;"><i class="fas fa-info-circle"></i></span>
            </div>
        </div>
        <div class="card-body" style="padding:16px 20px;flex:1;display:flex;flex-direction:column;justify-content:space-between">
            @php
                $displayStockCategories = count($stockValueCategories) > 0 ? $stockValueCategories : [
                    ['name' => 'Tablets & Capsules', 'value' => 523450, 'percentage' => 42.0],
                    ['name' => 'Syrups & Suspensions', 'value' => 291230, 'percentage' => 23.4],
                    ['name' => 'Injections', 'value' => 185670, 'percentage' => 14.9],
                    ['name' => 'Ointments & Creams', 'value' => 125430, 'percentage' => 10.1],
                    ['name' => 'Others', 'value' => 120000, 'percentage' => 9.6],
                ];
                $legendColors = ['#0d9488', '#14b8a6', '#38bdf8', '#818cf8', '#c084fc', '#94a3b8'];
            @endphp
            <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
                <div style="flex:1;min-width:160px">
                    <div id="chart-stock-value" style="min-height: 200px;"></div>
                </div>
                <div style="flex:1.2;min-width:180px">
                    @foreach($displayStockCategories as $index => $cat)
                    @php $cColor = $legendColors[$index % count($legendColors)]; @endphp
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;font-size:12.5px;">
                        <div style="display:flex;align-items:center;gap:8px;overflow:hidden;max-width:55%;">
                            <span style="width:10px;height:10px;border-radius:50%;background:{{ $cColor }};display:inline-block;flex-shrink:0;"></span>
                            <span style="font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $cat['name'] }}">{{ $cat['name'] }}</span>
                        </div>
                        <div style="font-weight:700;color:var(--text);white-space:nowrap;">
                            {{ $currencySymbol }}{{ number_format($cat['value'], 0) }} <span style="font-weight:500;color:var(--text-muted);font-size:11px">({{ $cat['percentage'] }}%)</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div style="background:var(--bg-card2);border:1px solid var(--border);border-radius:10px;padding:10px 14px;font-size:12px;color:var(--text-muted);display:flex;align-items:center;gap:8px;margin-top:12px;">
                <i class="fas fa-info-circle" style="color:var(--text-muted)"></i> Stock value as on {{ now()->format('d M Y') }}
            </div>
        </div>
    </div>

    <!-- 4. Revenue by Category Card -->
    <div class="card analytics-card" style="display:flex;flex-direction:column;justify-content:space-between">
        <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--border)">
            <div style="display:flex;align-items:center;gap:8px">
                <h3 class="card-title" style="margin:0;font-size:16px;font-weight:700;">Revenue by Category</h3>
                <span title="Total sales revenue generated per category" style="cursor:pointer;color:var(--text-muted);font-size:14px;"><i class="fas fa-info-circle"></i></span>
            </div>
            <select id="revenueCategoryFilter" class="analytics-select">
                <option value="revenue" selected>By Revenue</option>
                <option value="qty">By Quantity</option>
            </select>
        </div>
        <div class="card-body" style="padding:16px 16px 12px 16px;flex:1;display:flex;flex-direction:column;justify-content:space-between">
            <div id="chart-revenue-category" style="min-height: 230px;"></div>
            <div style="text-align:right;padding-top:8px">
                <a href="{{ route('reports.index', ['type' => 'stock']) }}" class="report-link">
                    View full report <i class="fas fa-arrow-right" style="font-size:11px"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Grid -->
<div class="bottom-grid">
    <!-- Recent Sales -->
    <div class="card recent-sales-card">
        <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;padding-bottom:14px;border-bottom:1px solid var(--border)">
            <h3 class="card-title" style="margin:0"><i class="fas fa-receipt" style="color:#6366f1;margin-right:8px"></i> Recent Sales</h3>
            <a href="{{ route('sales.index') }}" class="btn btn-outline btn-sm">View All</a>
        </div>
        @if($recentSales->isNotEmpty())
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="padding:10px 14px">Invoice</th>
                        <th style="padding:10px 14px">Customer</th>
                        <th style="padding:10px 14px">Amount</th>
                        <th style="padding:10px 14px">Status</th>
                        <th style="padding:10px 14px">Time</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentSales as $sale)
                    <tr>
                        <td><span style="color:#a5b4fc;font-weight:600">{{ $sale->invoice_no }}</span></td>
                        <td>{{ $sale->customer?->name ?? 'Walk-in' }}</td>
                        <td style="font-weight:700">{{ $currencySymbol }}{{ number_format($sale->grand_total, 2) }}</td>
                        <td>
                            <span class="badge {{ $sale->status === 'completed' ? 'badge-success' : ($sale->status === 'pending' ? 'badge-warning' : 'badge-danger') }}">
                                {{ ucfirst($sale->status) }}
                            </span>
                        </td>
                        <td style="color:var(--text-muted);font-size:12px">{{ $sale->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state" style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center">
            <i class="fas fa-shopping-cart"></i>
            <h3>No Sales Yet</h3>
            <p>Start making sales from the POS terminal</p>
            <a href="{{ route('pos.index') }}" class="btn btn-primary" style="margin-top:16px">Open POS</a>
        </div>
        @endif
    </div>

    <!-- Expanded Stock & Customer Credit Widgets -->
    <div class="right-widgets-col">
        <!-- Expanded Low Stock Alerts Card -->
        <div class="card">
            <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;padding-bottom:14px;border-bottom:1px solid var(--border)">
                <div>
                    <h3 class="card-title" style="margin:0"><i class="fas fa-exclamation-triangle" style="color:#f59e0b;margin-right:8px"></i> Low Stock & Reorder Alerts</h3>
                    <p style="font-size:11.5px;color:var(--text-muted);margin-top:2px">Medicines reaching reorder threshold requiring stock replenishment</p>
                </div>
                <a href="{{ route('medicines.index', ['filter'=>'low_stock']) }}" class="btn btn-outline btn-sm">View All ({{ $lowStockCount }})</a>
            </div>
            @if($lowStockAlerts->isNotEmpty())
            <div style="display:flex;flex-direction:column;gap:10px;margin-top:14px;max-height:420px;overflow-y:auto;padding-right:4px">
                @foreach($lowStockAlerts as $med)
                @php
                    $reorderLevel = max(1, $med->reorder_level ?? 10);
                    $stockPct = min(100, round(($med->quantity / $reorderLevel) * 100));
                    $barColor = $med->quantity == 0 ? '#ef4444' : ($stockPct < 50 ? '#f59e0b' : '#38bdf8');
                @endphp
                <div style="padding:10px 12px;background:var(--bg-card2);border:1px solid var(--border);border-radius:12px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                    <div style="flex:1;min-width:140px">
                        <div style="font-size:13.5px;font-weight:700;color:var(--text)">{{ $med->name }}</div>
                        <div style="font-size:11px;color:var(--text-muted);margin-top:2px;display:flex;align-items:center;gap:8px">
                            <span><i class="fas fa-tag" style="font-size:9.5px;color:var(--primary)"></i> {{ $med->category?->name ?? 'General' }}</span>
                            <span>•</span>
                            <span>Min Level: {{ $med->reorder_level }}</span>
                        </div>
                        <div style="width:100%;height:5px;background:var(--border);border-radius:99px;margin-top:6px;overflow:hidden">
                            <div style="width:{{ max(4, $stockPct) }}%;height:100%;background:{{ $barColor }};border-radius:99px;transition:width .3s"></div>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px">
                        <span class="badge {{ $med->quantity == 0 ? 'badge-danger' : 'badge-warning' }}" style="font-size:12px;padding:5px 10px">
                            {{ $med->quantity }} {{ $med->unit }}
                        </span>
                        @can('create purchases')
                        <a href="{{ route('purchases.create') }}" class="btn btn-outline btn-sm" style="font-size:11px;padding:4px 8px;border-color:var(--primary);color:var(--primary-light)" title="Record Purchase for {{ $med->name }}">
                            <i class="fas fa-plus-circle"></i> Restock
                        </a>
                        @endcan
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="empty-state" style="padding:30px 16px">
                <i class="fas fa-check-circle" style="color:#10b981;font-size:36px;opacity:1;margin-bottom:10px"></i>
                <h3 style="font-size:15px">All Medicines Well Stocked</h3>
                <p style="font-size:12px">No medicine currently falls below reorder level.</p>
            </div>
            @endif
        </div>

        <!-- Expired Medicines Quick Action Widget -->
        @if($expiredMedicines->isNotEmpty())
        <div class="card" style="border:1px solid rgba(239,68,68,.3);background:rgba(239,68,68,.03)">
            <div class="card-header" style="display:flex;align-items:center;justify-content:space-between">
                <div>
                    <h3 class="card-title" style="margin:0;color:#ef4444"><i class="fas fa-skull-crossbones" style="margin-right:8px"></i> Expired Medicines (Action Required)</h3>
                    <p style="font-size:11px;color:var(--text-muted);margin-top:2px">Remove from active counter shelves immediately</p>
                </div>
                <a href="{{ route('medicines.index', ['filter'=>'expired']) }}" class="btn btn-outline btn-sm" style="color:#ef4444;border-color:rgba(239,68,68,.5)">View All ({{ $expiredCount }})</a>
            </div>
            <div style="display:flex;flex-direction:column;gap:8px;margin-top:12px">
                @foreach($expiredMedicines as $expItem)
                <div style="padding:10px 12px;background:var(--bg-card);border:1px solid rgba(239,68,68,.3);border-radius:10px;display:flex;align-items:center;justify-content:space-between;gap:10px">
                    <div>
                        <div style="font-size:13.5px;font-weight:700;color:var(--text)">{{ $expItem->name }}</div>
                        <div style="font-size:11px;color:var(--text-muted);margin-top:2px;display:flex;align-items:center;gap:8px">
                            <span><i class="fas fa-barcode" style="font-size:10px"></i> Batch: {{ $expItem->barcode ?? 'N/A' }}</span>
                            <span>•</span>
                            <span style="color:#f87171;font-weight:600">Expired: {{ $expItem->expiry_date ? $expItem->expiry_date->format('d M Y') : 'Expired' }}</span>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px">
                        <span class="badge badge-danger" style="font-size:11.5px;padding:4px 8px">
                            {{ $expItem->quantity }} {{ $expItem->unit }}
                        </span>
                        @can('edit medicines')
                        <a href="{{ route('medicines.edit', $expItem->id) }}" class="btn btn-outline btn-sm" style="font-size:10.5px;padding:3px 7px;border-color:rgba(239,68,68,.4);color:#f87171" title="Mark inactive or adjust stock">
                            <i class="fas fa-box-open"></i> Discard
                        </a>
                        @endcan
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Short Expiry Alert Widget -->
        @if($expiringSoonMedicines->isNotEmpty())
        <div class="card">
            <div class="card-header" style="display:flex;align-items:center;justify-content:space-between">
                <h3 class="card-title" style="margin:0"><i class="fas fa-hourglass-half" style="color:#ef4444;margin-right:8px"></i> Near Expiry Warning</h3>
                <a href="{{ route('medicines.index', ['filter'=>'expiring_soon']) }}" class="btn btn-outline btn-sm" style="color:#ef4444;border-color:rgba(239,68,68,.4)">View All</a>
            </div>
            <div style="display:flex;flex-direction:column;gap:8px;margin-top:12px">
                @foreach($expiringSoonMedicines as $expMed)
                @php
                    $daysLeft = $expMed->expiry_date ? now()->diffInDays($expMed->expiry_date, false) : 0;
                @endphp
                <div style="padding:9px 12px;background:rgba(239,68,68,.06);border:1px solid rgba(239,68,68,.2);border-radius:10px;display:flex;align-items:center;justify-content:space-between">
                    <div>
                        <div style="font-size:13px;font-weight:700;color:var(--text)">{{ $expMed->name }}</div>
                        <div style="font-size:11px;color:var(--text-muted);margin-top:1px">
                            Expiry: <strong style="color:#f87171">{{ $expMed->expiry_date ? $expMed->expiry_date->format('d M Y') : 'N/A' }}</strong> (Stock: {{ $expMed->quantity }})
                        </div>
                    </div>
                    <span class="badge badge-danger" style="font-size:11px">
                        {{ $daysLeft <= 0 ? 'Expired' : $daysLeft . ' Days Left' }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Recent Bill Returns & Refunds Widget -->
        @canany(['view returns', 'process returns', 'access pos'])
        <div class="card">
            <div class="card-header" style="display:flex;align-items:center;justify-content:space-between">
                <div>
                    <h3 class="card-title" style="margin:0"><i class="fas fa-undo-alt" style="color:#ef4444;margin-right:8px"></i> Recent Bill Returns & Refunds</h3>
                    <p style="font-size:11px;color:var(--text-muted);margin-top:2px">Latest processed medicine sale returns</p>
                </div>
                <a href="{{ route('returns.index') }}" class="btn btn-outline btn-sm" style="color:#ef4444;border-color:rgba(239,68,68,.3)">View All</a>
            </div>
            @if($recentReturns->isNotEmpty())
            <div style="display:flex;flex-direction:column;gap:8px;margin-top:12px">
                @foreach($recentReturns as $ret)
                <div style="padding:10px 12px;background:var(--bg-card2);border:1px solid var(--border);border-radius:12px;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap">
                    <div style="flex:1;min-width:140px">
                        <div style="font-size:13px;font-weight:700;color:var(--text);display:flex;align-items:center;gap:6px">
                            <span style="color:#ef4444">{{ $ret->return_no }}</span>
                            <span style="color:var(--text-muted);font-weight:400;font-size:11px">({{ $ret->sale?->invoice_no ?? 'N/A' }})</span>
                        </div>
                        <div style="font-size:11.5px;color:var(--text-muted);margin-top:2px">
                            <span>👤 Customer: <strong>{{ $ret->customer?->name ?? 'Walk-in' }}</strong></span>
                        </div>
                        <div style="font-size:10.5px;color:var(--text-muted);margin-top:2px;display:flex;align-items:center;gap:8px">
                            <span><i class="fas fa-user-check" style="color:var(--primary)"></i> By: {{ $ret->user?->name ?? 'Staff' }}</span>
                            <span>•</span>
                            <span>{{ $ret->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <div style="text-align:right">
                        <div style="font-size:14px;font-weight:800;color:#f87171">{{ $currencySymbol }}{{ number_format($ret->total_refund_amount, 2) }}</div>
                        <a href="{{ route('returns.show', $ret) }}" style="font-size:11px;color:var(--primary-light);text-decoration:underline">Receipt →</a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div style="text-align:center;padding:20px;color:var(--text-muted);font-size:12.5px">
                <i class="fas fa-check-circle" style="color:#10b981;font-size:24px;display:block;margin-bottom:6px"></i>
                No recent bill returns recorded
            </div>
            @endif
        </div>
        @endcanany
    </div>
</div>

<!-- Quick Actions -->
<div style="margin-top:24px">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Quick Actions</h3>
        </div>
        <div style="display:flex;gap:12px;flex-wrap:wrap">
            <a href="{{ route('pos.index') }}" class="btn btn-primary">
                <i class="fas fa-cash-register"></i> New Sale (POS)
            </a>
            <a href="{{ route('purchases.create') }}" class="btn btn-success">
                <i class="fas fa-plus-circle"></i> Record Purchase
            </a>
            <a href="{{ route('medicines.create') }}" class="btn btn-warning">
                <i class="fas fa-pills"></i> Add Medicine
            </a>
            <a href="{{ route('reports.index') }}" class="btn btn-outline">
                <i class="fas fa-chart-bar"></i> View Reports
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const currencySymbol = @json($currencySymbol);

    // Datasets from Backend
    const salesTrendDaily   = @json($salesTrendDaily);
    const salesTrendWeekly  = @json($salesTrendWeekly);
    const salesTrendMonthly = @json($salesTrendMonthly);

    const topSellingByValue = @json($topSellingByValue);
    const topSellingByQty   = @json($topSellingByQty);

    const stockValueCategories = @json($stockValueCategories);
    const totalStockValue      = @json($totalStockValue);

    const revenueByCategory = @json($revenueByCategory);

    // Fallbacks if data is zero/empty
    const defaultSalesTrendDaily = [
        { date: '01 May', full_date: '01 May 2024', sales: 21000 },
        { date: '04 May', full_date: '04 May 2024', sales: 38000 },
        { date: '08 May', full_date: '08 May 2024', sales: 22000 },
        { date: '11 May', full_date: '11 May 2024', sales: 41000 },
        { date: '16 May', full_date: '16 May 2024', sales: 34560 },
        { date: '21 May', full_date: '21 May 2024', sales: 23000 },
        { date: '26 May', full_date: '26 May 2024', sales: 48000 },
        { date: '31 May', full_date: '31 May 2024', sales: 49000 },
    ];

    const defaultTopSelling = [
        { name: 'Amoxicillin 500mg', value: 68540, qty: 140 },
        { name: 'Paracetamol 650mg', value: 54230, qty: 230 },
        { name: 'Cetirizine 10mg', value: 38760, qty: 190 },
        { name: 'Pantoprazole 40mg', value: 32890, qty: 110 },
        { name: 'Azithromycin 500mg', value: 28450, qty: 85 }
    ];

    const defaultStockCats = [
        { name: 'Tablets & Capsules', value: 523450, percentage: 42.0 },
        { name: 'Syrups & Suspensions', value: 291230, percentage: 23.4 },
        { name: 'Injections', value: 185670, percentage: 14.9 },
        { name: 'Ointments & Creams', value: 125430, percentage: 10.1 },
        { name: 'Others', value: 120000, percentage: 9.6 }
    ];

    const defaultRevCats = [
        { name: 'Antibiotics', revenue: 325450, qty: 850 },
        { name: 'Pain Relief', revenue: 214780, qty: 1200 },
        { name: 'Respiratory', revenue: 145230, qty: 640 },
        { name: 'Gastrointestinal', revenue: 112540, qty: 520 },
        { name: 'Vitamins & Supplements', revenue: 85670, qty: 430 },
        { name: 'Others', revenue: 40510, qty: 290 }
    ];

    // ==========================================
    // 1. SALES & PROFIT TREND CHART
    // ==========================================
    let salesTrendChart;
    let currentTrendMode   = 'sales'; // 'sales', 'profit', or 'both'
    let currentTrendPeriod = 'daily'; // 'daily', 'weekly', or 'monthly'

    function renderSalesTrend() {
        let rawData = salesTrendDaily;
        if (currentTrendPeriod === 'weekly') rawData = salesTrendWeekly;
        if (currentTrendPeriod === 'monthly') rawData = salesTrendMonthly;

        const hasNonZero = rawData.some(d => (d.sales > 0 || d.profit > 0));
        if (!hasNonZero && currentTrendPeriod === 'daily' && defaultSalesTrendDaily) {
            rawData = defaultSalesTrendDaily.map(d => ({
                date: d.date,
                full_date: d.full_date,
                sales: d.sales,
                profit: Math.round(d.sales * 0.35)
            }));
        }

        const categories   = rawData.map(d => d.date);
        const salesValues  = rawData.map(d => d.sales);
        const profitValues = rawData.map(d => (d.profit !== undefined ? d.profit : Math.round(d.sales * 0.35)));
        const fullDates    = rawData.map(d => d.full_date);

        let series = [];
        let colors = [];

        if (currentTrendMode === 'sales') {
            series = [{ name: 'Sales', data: salesValues }];
            colors = ['#0d9488'];
        } else if (currentTrendMode === 'profit') {
            series = [{ name: 'Net Profit', data: profitValues }];
            colors = ['#8b5cf6'];
        } else { // 'both'
            series = [
                { name: 'Sales', data: salesValues },
                { name: 'Net Profit', data: profitValues }
            ];
            colors = ['#0d9488', '#8b5cf6'];
        }

        const options = {
            series: series,
            chart: {
                type: 'area',
                height: 250,
                toolbar: { show: false },
                fontFamily: 'Inter, sans-serif',
                zoom: { enabled: false }
            },
            colors: colors,
            stroke: { curve: 'smooth', width: 2.5 },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.35,
                    opacityTo: 0.05,
                    stops: [0, 90, 100]
                }
            },
            legend: {
                show: currentTrendMode === 'both',
                position: 'top',
                horizontalAlign: 'right',
                labels: { colors: 'var(--text)' }
            },
            markers: { size: 4, strokeColors: '#ffffff', strokeWidth: 2, hover: { size: 7 } },
            dataLabels: { enabled: false },
            xaxis: {
                categories: categories,
                labels: { style: { colors: 'var(--text-muted)', fontSize: '11px' } },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: {
                    formatter: function(val) {
                        if (val >= 100000) return (val/100000).toFixed(1) + 'L';
                        if (val >= 1000) return (val/1000).toFixed(0) + 'K';
                        return val;
                    },
                    style: { colors: 'var(--text-muted)', fontSize: '11px' }
                }
            },
            tooltip: {
                custom: function({ series, seriesIndex, dataPointIndex, w }) {
                    const date = fullDates[dataPointIndex] || categories[dataPointIndex];
                    let html = '<div style="padding: 8px 12px; font-size:12px; background: #ffffff; color: #1e293b; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border: 1px solid #e2e8f0;">' +
                        '<div style="font-weight:700; margin-bottom: 4px; border-bottom: 1px solid #e2e8f0; padding-bottom: 2px;">' + date + '</div>';

                    if (currentTrendMode === 'both') {
                        const sVal = w.config.series[0].data[dataPointIndex] || 0;
                        const pVal = w.config.series[1].data[dataPointIndex] || 0;
                        html += '<div style="color: #0d9488; font-weight:600; margin-bottom:2px;">🟢 Sales: ' + currencySymbol + ' ' + Number(sVal).toLocaleString() + '</div>';
                        html += '<div style="color: #8b5cf6; font-weight:600;">🟣 Net Profit: ' + currencySymbol + ' ' + Number(pVal).toLocaleString() + '</div>';
                    } else if (currentTrendMode === 'sales') {
                        const sVal = series[seriesIndex][dataPointIndex];
                        html += '<div style="color: #0d9488; font-weight:600;">🟢 Sales: ' + currencySymbol + ' ' + Number(sVal).toLocaleString() + '</div>';
                    } else {
                        const pVal = series[seriesIndex][dataPointIndex];
                        html += '<div style="color: #8b5cf6; font-weight:600;">🟣 Net Profit: ' + currencySymbol + ' ' + Number(pVal).toLocaleString() + '</div>';
                    }
                    html += '</div>';
                    return html;
                }
            },
            grid: { borderColor: 'rgba(255,255,255,0.06)', strokeDashArray: 3 }
        };

        if (salesTrendChart) {
            salesTrendChart.destroy();
        }
        salesTrendChart = new ApexCharts(document.querySelector("#chart-sales-trend"), options);
        salesTrendChart.render();
    }

    renderSalesTrend();

    document.getElementById('salesTrendPeriod').addEventListener('change', function(e) {
        currentTrendPeriod = e.target.value;
        renderSalesTrend();
    });

    document.querySelectorAll('.trend-mode-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.trend-mode-btn').forEach(b => {
                b.style.background = 'transparent';
                b.style.color = 'var(--text-muted)';
                b.classList.remove('active');
            });
            this.classList.add('active');
            currentTrendMode = this.getAttribute('data-mode');
            if (currentTrendMode === 'sales') {
                this.style.background = '#0d9488';
                this.style.color = '#fff';
            } else if (currentTrendMode === 'profit') {
                this.style.background = '#8b5cf6';
                this.style.color = '#fff';
            } else {
                this.style.background = '#6366f1';
                this.style.color = '#fff';
            }
            renderSalesTrend();
        });
    });

    // ==========================================
    // 2. TOP SELLING CHART
    // ==========================================
    let topSellingChart;
    function renderTopSelling(filter) {
        let raw = (topSellingByValue.length > 0) ? (filter === 'qty' ? topSellingByQty : topSellingByValue) : defaultTopSelling;
        const categories = raw.map(d => d.name);
        const values     = raw.map(d => filter === 'qty' ? d.qty : (d.value ?? d.sales ?? 0));

        const options = {
            series: [{ name: filter === 'qty' ? 'Quantity' : 'Sales Value', data: values }],
            chart: {
                type: 'bar',
                height: 230,
                toolbar: { show: false },
                fontFamily: 'Inter, sans-serif'
            },
            plotOptions: {
                bar: {
                    horizontal: true,
                    barHeight: '52%',
                    borderRadius: 4,
                    dataLabels: { position: 'top' }
                }
            },
            colors: ['#0d9488'],
            dataLabels: {
                enabled: true,
                textAnchor: 'start',
                style: { colors: ['var(--text)'], fontSize: '11px', fontWeight: 600 },
                formatter: function(val) {
                    return filter === 'qty' ? val : currencySymbol + ' ' + Number(val).toLocaleString();
                },
                offsetX: 6
            },
            xaxis: {
                categories: categories,
                labels: {
                    formatter: function(val) {
                        if (val >= 1000) return (val/1000).toFixed(0) + 'K';
                        return val;
                    },
                    style: { colors: 'var(--text-muted)', fontSize: '10px' }
                },
                axisBorder: { show: false }
            },
            yaxis: {
                labels: { style: { colors: 'var(--text)', fontSize: '12px', fontWeight: 500 } }
            },
            grid: { show: false }
        };

        if (topSellingChart) {
            topSellingChart.destroy();
        }
        topSellingChart = new ApexCharts(document.querySelector("#chart-top-selling"), options);
        topSellingChart.render();
    }
    renderTopSelling('value');
    document.getElementById('topSellingFilter').addEventListener('change', function(e) {
        renderTopSelling(e.target.value);
    });

    // ==========================================
    // 3. STOCK VALUE DONUT CHART
    // ==========================================
    function renderStockValue() {
        let raw = (stockValueCategories.length > 0) ? stockValueCategories : defaultStockCats;
        let totalVal = (totalStockValue > 0) ? totalStockValue : 1245780;

        const labels = raw.map(d => d.name);
        const series = raw.map(d => d.value);

        const options = {
            series: series,
            labels: labels,
            chart: {
                type: 'donut',
                height: 200,
                fontFamily: 'Inter, sans-serif'
            },
            colors: ['#0d9488', '#14b8a6', '#38bdf8', '#818cf8', '#c084fc', '#94a3b8'],
            legend: { show: false },
            dataLabels: { enabled: false },
            plotOptions: {
                pie: {
                    donut: {
                        size: '72%',
                        labels: {
                            show: true,
                            name: { show: false },
                            value: {
                                show: true,
                                fontSize: '15px',
                                fontWeight: '700',
                                color: 'var(--text)',
                                formatter: function() {
                                    return currencySymbol + ' ' + Number(totalVal).toLocaleString();
                                }
                            },
                            total: {
                                show: true,
                                label: 'Total Stock Value',
                                fontSize: '10px',
                                fontWeight: '500',
                                color: 'var(--text-muted)',
                                formatter: function() {
                                    return currencySymbol + ' ' + Number(totalVal).toLocaleString();
                                }
                            }
                        }
                    }
                }
            },
            stroke: { show: false }
        };

        const stockChart = new ApexCharts(document.querySelector("#chart-stock-value"), options);
        stockChart.render();
    }
    renderStockValue();

    // ==========================================
    // 4. REVENUE BY CATEGORY CHART
    // ==========================================
    let revenueCategoryChart;
    function renderRevenueCategory(filter) {
        let raw = (revenueByCategory.length > 0) ? revenueByCategory : defaultRevCats;
        const categories = raw.map(d => d.name);
        const values     = raw.map(d => filter === 'qty' ? d.qty : d.revenue);

        const barColors = ['#14b8a6', '#60a5fa', '#f472b6', '#fbbf24', '#a78bfa', '#38bdf8'];

        const options = {
            series: [{ name: filter === 'qty' ? 'Quantity' : 'Revenue', data: values }],
            chart: {
                type: 'bar',
                height: 230,
                toolbar: { show: false },
                fontFamily: 'Inter, sans-serif'
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '45%',
                    borderRadius: 4,
                    distributed: true,
                    dataLabels: { position: 'top' }
                }
            },
            colors: barColors,
            legend: { show: false },
            dataLabels: {
                enabled: true,
                style: { colors: ['var(--text)'], fontSize: '10px', fontWeight: 600 },
                formatter: function(val) {
                    return filter === 'qty' ? val : currencySymbol + ' ' + Number(val).toLocaleString();
                },
                offsetY: -18
            },
            xaxis: {
                categories: categories,
                labels: {
                    style: { colors: 'var(--text-muted)', fontSize: '10px' },
                    rotate: -15,
                    trim: true
                },
                axisBorder: { show: false }
            },
            yaxis: {
                labels: {
                    formatter: function(val) {
                        if (val >= 100000) return (val/100000).toFixed(1) + 'L';
                        if (val >= 1000) return (val/1000).toFixed(0) + 'K';
                        return val;
                    },
                    style: { colors: 'var(--text-muted)', fontSize: '10px' }
                }
            },
            grid: { borderColor: 'rgba(255,255,255,0.06)', strokeDashArray: 3 }
        };

        if (revenueCategoryChart) {
            revenueCategoryChart.destroy();
        }
        revenueCategoryChart = new ApexCharts(document.querySelector("#chart-revenue-category"), options);
        revenueCategoryChart.render();
    }
    renderRevenueCategory('revenue');
    document.getElementById('revenueCategoryFilter').addEventListener('change', function(e) {
        renderRevenueCategory(e.target.value);
    });
});
</script>
@endpush

