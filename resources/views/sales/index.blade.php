@extends('layouts.app')
@section('title', 'Sales History')

@section('content')
<div class="page-header">
    <div>
        <h2>Sales History</h2>
        <p>{{ $isSalesman ? 'Showing your personal sales only (use this total for closing shift)' : 'All completed sales transactions' }}</p>
    </div>
    <div style="display:flex;gap:10px;align-items:center">
        @if(!$isSalesman)
        <a href="{{ route('reports.pdf', array_merge(request()->all(), ['type' => 'sales'])) }}" target="_blank" class="btn btn-danger" style="background:#ef4444;color:#fff;border:none">
            <i class="fas fa-file-pdf"></i> Export Sales PDF
        </a>
        @endif
        <a href="{{ route('shifts.index') }}" class="btn btn-outline" style="border-radius:10px">
            <i class="fas fa-business-time"></i> Salesman Shifts
        </a>
        <a href="{{ route('pos.index') }}" class="btn btn-primary" style="border-radius:10px">
            <i class="fas fa-cash-register"></i> New Sale (POS)
        </a>
    </div>
</div>

@if($isSalesman)
{{-- Salesman Personal Shift Sales Widget --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:14px;margin-bottom:20px">
    <div class="card" style="padding:16px 20px;background:linear-gradient(135deg, rgba(16,185,129,.12), rgba(16,185,129,.04));border:1px solid rgba(16,185,129,.3);border-radius:14px;display:flex;align-items:center;gap:14px">
        <div style="width:44px;height:44px;border-radius:12px;background:#10b981;color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px">
            <i class="fas fa-cash-register"></i>
        </div>
        <div>
            <div style="font-size:11.5px;color:var(--text-muted);font-weight:700;text-transform:uppercase">Active Shift Total Sales</div>
            <div style="font-size:22px;font-weight:800;color:#10b981;margin-top:2px">₨ {{ number_format($activeShiftSalesTotal, 2) }}</div>
            <div style="font-size:11px;color:var(--text-muted);margin-top:2px">{{ $activeShiftSalesCount }} transactions during active shift</div>
        </div>
    </div>

    <div class="card" style="padding:16px 20px;background:linear-gradient(135deg, rgba(99,102,241,.12), rgba(99,102,241,.04));border:1px solid rgba(99,102,241,.3);border-radius:14px;display:flex;align-items:center;gap:14px">
        <div style="width:44px;height:44px;border-radius:12px;background:#6366f1;color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px">
            <i class="fas fa-calendar-day"></i>
        </div>
        <div>
            <div style="font-size:11.5px;color:var(--text-muted);font-weight:700;text-transform:uppercase">My Total Sales Today</div>
            <div style="font-size:22px;font-weight:800;color:#818cf8;margin-top:2px">₨ {{ number_format($todaySalesTotal, 2) }}</div>
            <div style="font-size:11px;color:var(--text-muted);margin-top:2px">All sales made today by {{ auth()->user()->name }}</div>
        </div>
    </div>
</div>
@endif

<div class="card" style="margin-bottom:20px">
    <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap">
        <div class="search-bar" style="flex:2;min-width:200px">
            <i class="fas fa-search"></i>
            <input type="text" name="search" class="form-control" placeholder="Search invoice number..." value="{{ request('search') }}">
        </div>
        <input type="date" name="date_from" class="form-control" style="flex:1;min-width:150px" value="{{ request('date_from') }}">
        <input type="date" name="date_to" class="form-control" style="flex:1;min-width:150px" value="{{ request('date_to') }}">
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ route('sales.index') }}" class="btn btn-outline">Reset</a>
    </form>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Invoice</th><th>Customer</th><th>Salesman</th><th>Total</th><th>Paid</th><th>Due</th><th>Method</th><th>Status</th><th>Date</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                <tr>
                    <td style="color:#a5b4fc;font-weight:600">{{ $sale->invoice_no }}</td>
                    <td>{{ $sale->customer?->name ?? 'Walk-in' }}</td>
                    <td style="color:var(--text-muted)">{{ $sale->user?->name }}</td>
                    <td style="font-weight:700">₨{{ number_format($sale->grand_total, 2) }}</td>
                    <td style="color:#34d399">₨{{ number_format($sale->paid_amount, 2) }}</td>
                    <td style="color:{{ $sale->due_amount > 0 ? '#f59e0b' : 'var(--text-muted)' }}">₨{{ number_format($sale->due_amount, 2) }}</td>
                    <td><span class="badge badge-info">{{ ucfirst($sale->payment_method) }}</span></td>
                    <td><span class="badge {{ $sale->status === 'completed' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($sale->status) }}</span></td>
                    <td style="font-size:12px;color:var(--text-muted)">{{ $sale->created_at->format('M d, Y') }}</td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('pos.invoice', $sale) }}" class="btn btn-outline btn-sm" target="_blank" title="View Invoice">
                                <i class="fas fa-file-invoice"></i> Invoice
                            </a>
                            <a href="{{ route('pos.invoice.pdf', $sale) }}" class="btn btn-outline btn-sm" style="color:#ef4444;border-color:#ef4444" title="Download Invoice PDF">
                                <i class="fas fa-file-pdf"></i> PDF
                            </a>
                            <a href="{{ route('returns.create', ['sale_id' => $sale->id]) }}" class="btn btn-outline btn-sm" style="color:#f59e0b;border-color:#f59e0b" title="Return Medicine">
                                <i class="fas fa-undo-alt"></i> Return
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10"><div class="empty-state"><i class="fas fa-shopping-cart"></i><h3>No Sales</h3><p>Make your first sale from the POS</p><a href="{{ route('pos.index') }}" class="btn btn-primary" style="margin-top:16px">Open POS</a></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:20px">{{ $sales->links('vendor.pagination.custom') }}</div>
</div>
@endsection
