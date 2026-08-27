@extends('layouts.app')
@section('title', 'Medicine Returns & Refunds')

@section('content')
<div class="page-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px">
    <div>
        <h2 style="font-size:24px;font-weight:800;display:flex;align-items:center;gap:10px">
            <i class="fas fa-undo-alt" style="color:#ef4444"></i> Medicine Returns & Refunds
        </h2>
        <p style="font-size:13.5px;color:var(--text-muted);margin-top:4px">
            Process customer medicine returns, issue cash/credit refunds, and restore stock.
        </p>
    </div>

    <div style="display:flex;gap:10px">
        <a href="{{ route('returns.pdf', request()->all()) }}" target="_blank" class="btn btn-danger" style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:10px;font-weight:700;background:#ef4444;color:#fff;border:none">
            <i class="fas fa-file-pdf"></i> Export Returns PDF
        </a>
        <a href="{{ route('returns.create') }}" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:10px;font-weight:700">
            <i class="fas fa-plus-circle"></i> New Medicine Return
        </a>
    </div>
</div>

{{-- KPI Summary Cards --}}
<div class="stats-grid" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:16px;margin-bottom:24px">
    <div class="stat-card" style="background:var(--bg-card);border:1px solid var(--border);border-radius:14px;padding:18px;display:flex;align-items:center;gap:16px">
        <div style="width:48px;height:48px;border-radius:12px;background:rgba(239,68,68,.15);color:#ef4444;display:flex;align-items:center;justify-content:center;font-size:20px">
            <i class="fas fa-hand-holding-usd"></i>
        </div>
        <div>
            <div style="font-size:12px;color:var(--text-muted);font-weight:600;text-transform:uppercase">Refunds Issued Today</div>
            <div style="font-size:22px;font-weight:800;color:#ef4444;margin-top:2px">₨ {{ number_format($totalRefundsToday, 2) }}</div>
        </div>
    </div>

    <div class="stat-card" style="background:var(--bg-card);border:1px solid var(--border);border-radius:14px;padding:18px;display:flex;align-items:center;gap:16px">
        <div style="width:48px;height:48px;border-radius:12px;background:rgba(99,102,241,.15);color:#6366f1;display:flex;align-items:center;justify-content:center;font-size:20px">
            <i class="fas fa-box-open"></i>
        </div>
        <div>
            <div style="font-size:12px;color:var(--text-muted);font-weight:600;text-transform:uppercase">Returns Count Today</div>
            <div style="font-size:22px;font-weight:800;color:var(--text);margin-top:2px">{{ $totalReturnsToday }}</div>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="card" style="margin-bottom:24px;padding:18px">
    <form method="GET" action="{{ route('returns.index') }}" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(180px, 1fr));gap:14px;align-items:end">
        <div>
            <label class="form-label" style="font-size:12px">Search Return or Invoice #</label>
            <input type="text" name="search" class="form-control" placeholder="RET-..., INV-..., customer" value="{{ request('search') }}">
        </div>
        <div>
            <label class="form-label" style="font-size:12px">Refund Method</label>
            <select name="refund_method" class="form-control">
                <option value="">All Methods</option>
                <option value="cash" {{ request('refund_method') == 'cash' ? 'selected' : '' }}>💵 Cash Refund</option>
                <option value="credit" {{ request('refund_method') == 'credit' ? 'selected' : '' }}>💳 Credit Adjustment</option>
                <option value="card" {{ request('refund_method') == 'card' ? 'selected' : '' }}>💳 Card Refund</option>
            </select>
        </div>
        <div>
            <label class="form-label" style="font-size:12px">Date From</label>
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>
        <div>
            <label class="form-label" style="font-size:12px">Date To</label>
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
        <div style="display:flex;gap:8px">
            <button type="submit" class="btn btn-primary" style="flex:1"><i class="fas fa-filter"></i> Filter</button>
            <a href="{{ route('returns.index') }}" class="btn btn-outline" style="padding:8px 12px" title="Reset"><i class="fas fa-undo"></i></a>
        </div>
    </form>
</div>

{{-- Returns Log Table --}}
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
        <h3 class="card-title"><i class="fas fa-history" style="color:#ef4444;margin-right:8px"></i>Medicine Return Records</h3>
        <span style="font-size:12px;color:var(--text-muted)">Total Records: {{ $returns->total() }}</span>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Return No</th>
                    <th>Sale Invoice</th>
                    <th>Customer</th>
                    <th>Processed By</th>
                    <th>Returned Items</th>
                    <th>Total Refund</th>
                    <th>Method</th>
                    <th>Date</th>
                    <th>Receipt</th>
                </tr>
            </thead>
            <tbody>
                @forelse($returns as $ret)
                <tr>
                    <td style="font-weight:700;color:#ef4444">{{ $ret->return_no }}</td>
                    <td>
                        @if($ret->sale)
                            <a href="{{ route('pos.invoice', $ret->sale) }}" target="_blank" style="color:#a5b4fc;font-weight:600;text-decoration:none">
                                {{ $ret->sale->invoice_no }}
                            </a>
                        @else
                            <span style="color:var(--text-muted)">Direct Return</span>
                        @endif
                    </td>
                    <td>{{ $ret->customer?->name ?? 'Walk-in' }}</td>
                    <td style="color:var(--text-muted)">{{ $ret->user?->name ?? 'Staff' }}</td>
                    <td>
                        <span class="badge badge-info" style="font-family:monospace">
                            {{ $ret->items->sum('quantity') }} items
                        </span>
                    </td>
                    <td style="font-weight:800;color:#ef4444">₨ {{ number_format($ret->total_refund_amount, 2) }}</td>
                    <td><span class="badge badge-secondary">{{ ucfirst($ret->refund_method) }}</span></td>
                    <td style="font-size:12px;color:var(--text-muted)">{{ $ret->created_at->format('M d, Y @ h:i A') }}</td>
                    <td>
                        <a href="{{ route('returns.show', $ret) }}" class="btn btn-outline btn-sm" target="_blank" style="display:inline-flex;align-items:center;gap:4px">
                            <i class="fas fa-receipt"></i> Receipt
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align:center;padding:40px;color:var(--text-muted)">
                        <i class="fas fa-box-open" style="font-size:36px;opacity:.3;margin-bottom:10px;display:block"></i>
                        No medicine returns recorded yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($returns->hasPages())
    <div style="padding:16px">
        {{ $returns->links('vendor.pagination.custom') }}
    </div>
    @endif
</div>
@endsection
