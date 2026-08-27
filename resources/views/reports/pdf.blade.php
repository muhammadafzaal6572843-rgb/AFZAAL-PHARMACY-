<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Report PDF — {{ $setting->pharmacy_name }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #1e293b; font-size: 11px; margin: 0; padding: 20px; }
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; border-bottom: 2px solid #6366f1; padding-bottom: 10px; }
        .pharmacy-title { font-size: 20px; font-weight: bold; color: #4f46e5; }
        .pharmacy-sub { font-size: 10px; color: #64748b; margin-top: 4px; }
        .report-title { font-size: 16px; font-weight: bold; text-align: right; color: #0f172a; }
        .report-meta { font-size: 10px; text-align: right; color: #64748b; margin-top: 4px; }

        /* Metric boxes table */
        .metrics-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .metrics-table td { width: 25%; padding: 8px; vertical-align: top; }
        .metric-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px; text-align: center; }
        .metric-val { font-size: 15px; font-weight: bold; margin-bottom: 4px; }
        .metric-lbl { font-size: 9px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; }

        /* Data tables */
        .section-header { font-size: 13px; font-weight: bold; color: #1e293b; margin-top: 15px; margin-bottom: 8px; border-bottom: 1px solid #cbd5e1; padding-bottom: 4px; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .data-table th { background: #4f46e5; color: #ffffff; font-size: 10px; font-weight: bold; text-align: left; padding: 7px 10px; border: 1px solid #4f46e5; }
        .data-table td { padding: 6px 10px; border: 1px solid #e2e8f0; font-size: 10px; }
        .data-table tr:nth-child(even) { background: #f8fafc; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .badge { display: inline-block; padding: 2px 6px; border-radius: 4px; font-size: 9px; font-weight: bold; }
        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-danger  { background: #fee2e2; color: #b91c1c; }
        .badge-warning { background: #fef3c7; color: #b45309; }

        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 9px; color: #94a3b8; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 6px; }
    </style>
</head>
<body>
    <!-- Header -->
    <table class="header-table">
        <tr>
            <td style="width:50%">
                <div class="pharmacy-title">{{ $setting->pharmacy_name }}</div>
                <div class="pharmacy-sub">{{ $setting->address }} | Tel: {{ $setting->phone }}</div>
            </td>
            <td style="width:50%">
                <div class="report-title">
                    @if($reportType === 'sales') Sales Report
                    @elseif($reportType === 'purchases') Purchases Report
                    @elseif($reportType === 'expenses') Expenses Report
                    @elseif($reportType === 'stock') Stock Valuation Report
                    @elseif($reportType === 'top_selling') Top Selling Report
                    @else Profit & Loss / Financial Summary
                    @endif
                </div>
                <div class="report-meta">
                    Period: {{ $dateFrom->format('d M Y') }} to {{ $dateTo->format('d M Y') }}<br>
                    Generated: {{ now()->format('d M Y, h:i A') }}
                </div>
            </td>
        </tr>
    </table>

    <!-- Financial Performance Metrics (Always Shown) -->
    <div class="section-header">Financial Summary</div>
    <table class="metrics-table">
        <tr>
            <td>
                <div class="metric-card">
                    <div class="metric-val" style="color:#059669">{{ $setting->currency_symbol }}{{ number_format($totalSales, 0) }}</div>
                    <div class="metric-lbl">Total Sales ({{ $totalSalesCount }} txns)</div>
                </div>
            </td>
            <td>
                <div class="metric-card">
                    <div class="metric-val" style="color:#d97706">{{ $setting->currency_symbol }}{{ number_format($grossProfit, 0) }}</div>
                    <div class="metric-lbl">Gross Profit</div>
                </div>
            </td>
            <td>
                <div class="metric-card">
                    <div class="metric-val" style="color:#dc2626">{{ $setting->currency_symbol }}{{ number_format($totalExpenses, 0) }}</div>
                    <div class="metric-lbl">Total Expenses</div>
                </div>
            </td>
            <td>
                <div class="metric-card">
                    <div class="metric-val" style="color:{{ $netProfit >= 0 ? '#059669' : '#dc2626' }}">
                        {{ $setting->currency_symbol }}{{ number_format($netProfit, 0) }}
                    </div>
                    <div class="metric-lbl">{{ $netProfit >= 0 ? 'Net Profit' : 'Net Loss' }}</div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Detailed Section Content based on Report Type -->
    @if($reportType === 'summary' || $reportType === 'sales')
    <div class="section-header">Sales Transactions</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Invoice #</th>
                <th>Customer</th>
                <th>Salesman</th>
                <th class="text-right">Grand Total</th>
                <th class="text-right">Paid</th>
                <th class="text-right">Due</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $s)
            <tr>
                <td><strong>{{ $s->invoice_no }}</strong></td>
                <td>{{ $s->customer?->name ?? 'Walk-in Customer' }}</td>
                <td>{{ $s->user?->name ?? 'System' }}</td>
                <td class="text-right"><strong>{{ $setting->currency_symbol }}{{ number_format($s->grand_total, 2) }}</strong></td>
                <td class="text-right">{{ $setting->currency_symbol }}{{ number_format($s->paid_amount, 2) }}</td>
                <td class="text-right">{{ $setting->currency_symbol }}{{ number_format($s->due_amount, 2) }}</td>
                <td>
                    <span class="badge {{ $s->status === 'completed' ? 'badge-success' : 'badge-warning' }}">
                        {{ ucfirst($s->status) }}
                    </span>
                </td>
                <td>{{ $s->created_at->format('d M Y h:i A') }}</td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center">No sales recorded for this period.</td></tr>
            @endforelse
        </tbody>
    </table>
    @endif

    @if($reportType === 'purchases')
    <div class="section-header">Purchases History</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Purchase #</th>
                <th>Supplier</th>
                <th class="text-right">Total Amount</th>
                <th class="text-right">Paid Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($purchases as $p)
            <tr>
                <td><strong>{{ $p->purchase_no ?? 'PUR-'.$p->id }}</strong></td>
                <td>{{ $p->supplier?->name ?? 'N/A' }}</td>
                <td class="text-right"><strong>{{ $setting->currency_symbol }}{{ number_format($p->grand_total, 2) }}</strong></td>
                <td class="text-right">{{ $setting->currency_symbol }}{{ number_format($p->paid_amount, 2) }}</td>
                <td><span class="badge badge-success">{{ ucfirst($p->status ?? 'received') }}</span></td>
                <td>{{ $p->created_at->format('d M Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">No purchases recorded for this period.</td></tr>
            @endforelse
        </tbody>
    </table>
    @endif

    @if($reportType === 'expenses')
    <div class="section-header">Expenses Breakdown</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Title / Category</th>
                <th>Recorded By</th>
                <th class="text-right">Amount</th>
                <th>Date</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $e)
            <tr>
                <td><strong>{{ $e->title }}</strong></td>
                <td>{{ $e->user?->name ?? 'Admin' }}</td>
                <td class="text-right" style="color:#dc2626"><strong>{{ $setting->currency_symbol }}{{ number_format($e->amount, 2) }}</strong></td>
                <td>{{ \Carbon\Carbon::parse($e->expense_date)->format('d M Y') }}</td>
                <td>{{ $e->notes ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center">No expenses recorded for this period.</td></tr>
            @endforelse
        </tbody>
    </table>
    @endif

    @if($reportType === 'stock')
    <div class="section-header">Stock & Inventory Valuation</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Medicine Name</th>
                <th>Category</th>
                <th>Available Qty</th>
                <th class="text-right">Purchase Price</th>
                <th class="text-right">Sale Price</th>
                <th class="text-right">Total Stock Value</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stockReport as $m)
            <tr>
                <td><strong>{{ $m->name }}</strong></td>
                <td>{{ $m->category?->name ?? 'Uncategorized' }}</td>
                <td>
                    <span class="badge {{ $m->quantity <= $m->reorder_level ? 'badge-danger' : 'badge-success' }}">
                        {{ $m->quantity }} {{ $m->unit }}
                    </span>
                </td>
                <td class="text-right">{{ $setting->currency_symbol }}{{ number_format($m->purchase_price, 2) }}</td>
                <td class="text-right">{{ $setting->currency_symbol }}{{ number_format($m->sale_price, 2) }}</td>
                <td class="text-right"><strong>{{ $setting->currency_symbol }}{{ number_format($m->stock_value, 2) }}</strong></td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">No stock items available.</td></tr>
            @endforelse
        </tbody>
    </table>
    @endif

    @if($reportType === 'top_selling')
    <div class="section-header">Top Selling Medicines</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Rank</th>
                <th>Medicine Name</th>
                <th class="text-center">Total Qty Sold</th>
                <th class="text-right">Total Revenue Generated</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topSelling as $index => $item)
            <tr>
                <td>#{{ $index + 1 }}</td>
                <td><strong>{{ $item->medicine?->name ?? 'Medicine #'.$item->medicine_id }}</strong></td>
                <td class="text-center">{{ $item->total_qty }}</td>
                <td class="text-right"><strong>{{ $setting->currency_symbol }}{{ number_format($item->total_revenue, 2) }}</strong></td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center">No top selling medicines found for this period.</td></tr>
            @endforelse
        </tbody>
    </table>
    @endif

    <div class="footer">
        Generated automatically by {{ $setting->pharmacy_name }} Software System | Confidential
    </div>
</body>
</html>
