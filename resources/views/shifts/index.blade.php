@extends('layouts.app')
@section('title', 'Cashier Shift Log & Tracking')

@section('content')
<div class="page-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px">
    <div>
        <h2 style="font-size:24px;font-weight:800;display:flex;align-items:center;gap:10px">
            <i class="fas fa-business-time" style="color:#6366f1"></i> Cashier Shift Log & Tracking
        </h2>
        <p style="font-size:13.5px;color:var(--text-muted);margin-top:4px">
            Track cashier shift start & end times, working durations, cash drawer balances, and total sales.
        </p>
    </div>

    <div>
        @php
            $myActiveShift = auth()->user()->activeShift;
        @endphp
        @if($myActiveShift)
            <button class="btn btn-danger" onclick="openModal('endShiftModal')" style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:10px;font-weight:700">
                <i class="fas fa-stop-circle"></i> End My Shift
            </button>
        @else
            <button class="btn btn-primary" onclick="openModal('startShiftModal')" style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:10px;font-weight:700">
                <i class="fas fa-play-circle"></i> Start New Shift
            </button>
        @endif
    </div>
</div>

{{-- KPI Summary Cards --}}
<div class="stats-grid" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:16px;margin-bottom:24px">
    <div class="stat-card" style="background:var(--bg-card);border:1px solid var(--border);border-radius:14px;padding:18px;display:flex;align-items:center;gap:16px">
        <div style="width:48px;height:48px;border-radius:12px;background:rgba(16,185,129,.15);color:#10b981;display:flex;align-items:center;justify-content:center;font-size:20px">
            <i class="fas fa-user-clock"></i>
        </div>
        <div>
            <div style="font-size:12px;color:var(--text-muted);font-weight:600;text-transform:uppercase">Active Shifts Now</div>
            <div style="font-size:22px;font-weight:800;color:var(--text);margin-top:2px">{{ $activeShiftsCount }}</div>
        </div>
    </div>

    <div class="stat-card" style="background:var(--bg-card);border:1px solid var(--border);border-radius:14px;padding:18px;display:flex;align-items:center;gap:16px">
        <div style="width:48px;height:48px;border-radius:12px;background:rgba(99,102,241,.15);color:#6366f1;display:flex;align-items:center;justify-content:center;font-size:20px">
            <i class="fas fa-calendar-day"></i>
        </div>
        <div>
            <div style="font-size:12px;color:var(--text-muted);font-weight:600;text-transform:uppercase">Today's Shifts Total</div>
            <div style="font-size:22px;font-weight:800;color:var(--text);margin-top:2px">{{ $todayShiftsCount }}</div>
        </div>
    </div>

    <div class="stat-card" style="background:var(--bg-card);border:1px solid var(--border);border-radius:14px;padding:18px;display:flex;align-items:center;gap:16px">
        <div style="width:48px;height:48px;border-radius:12px;background:rgba(245,158,11,.15);color:#f59e0b;display:flex;align-items:center;justify-content:center;font-size:20px">
            <i class="fas fa-cash-register"></i>
        </div>
        <div>
            <div style="font-size:12px;color:var(--text-muted);font-weight:600;text-transform:uppercase">Today's Shift Sales</div>
            <div style="font-size:22px;font-weight:800;color:#34d399;margin-top:2px">₨ {{ number_format($todayShiftSales, 2) }}</div>
        </div>
    </div>
</div>

{{-- Current User Active Shift Banner --}}
@if($myActiveShift)
<div style="background:linear-gradient(135deg, rgba(16,185,129,.12), rgba(99,102,241,.1));border:1px solid rgba(16,185,129,.3);border-radius:14px;padding:18px 22px;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px">
    <div style="display:flex;align-items:center;gap:14px">
        <div style="width:12px;height:12px;border-radius:50%;background:#10b981;box-shadow:0 0 10px #10b981;animation:pulse 2s infinite"></div>
        <div>
            <div style="font-size:15px;font-weight:700">Your Current Shift is Active</div>
            <div style="font-size:13px;color:var(--text-muted);margin-top:2px">
                Started: <strong style="color:var(--text)">{{ $myActiveShift->start_time->format('M d, Y @ h:i A') }}</strong>
                · Duration: <strong style="color:#a5b4fc">{{ $myActiveShift->duration }}</strong>
            </div>
        </div>
    </div>
    <div style="display:flex;align-items:center;gap:20px">
        <div style="text-align:right">
            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase">Sales In Current Shift</div>
            <div style="font-size:18px;font-weight:800;color:#34d399">₨ {{ number_format($myActiveShift->total_sales, 2) }} ({{ $myActiveShift->total_transactions }} txns)</div>
        </div>
        <button class="btn btn-danger btn-sm" onclick="openModal('endShiftModal')" style="padding:8px 16px;border-radius:8px;font-weight:700">
            <i class="fas fa-stop-circle"></i> End Shift
        </button>
    </div>
</div>
@endif

{{-- Filters --}}
<div class="card" style="margin-bottom:24px;padding:18px">
    <form method="GET" action="{{ route('shifts.index') }}" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(180px, 1fr));gap:14px;align-items:end">
        <div>
            <label class="form-label" style="font-size:12px">Search Cashier</label>
            <input type="text" name="search" class="form-control" placeholder="Name or email..." value="{{ request('search') }}">
        </div>
        <div>
            <label class="form-label" style="font-size:12px">Staff Member</label>
            <select name="user_id" class="form-control">
                <option value="">All Cashiers/Staff</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label" style="font-size:12px">Shift Status</label>
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>🟢 Active Only</option>
                <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>⚪ Closed Only</option>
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
            <a href="{{ route('shifts.index') }}" class="btn btn-outline" style="padding:8px 12px" title="Reset"><i class="fas fa-undo"></i></a>
        </div>
    </form>
</div>

{{-- Shifts Table --}}
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
        <h3 class="card-title"><i class="fas fa-history" style="color:#6366f1;margin-right:8px"></i>Shift History Logs</h3>
        <span style="font-size:12px;color:var(--text-muted)">Total Records: {{ $shifts->total() }}</span>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Cashier / User</th>
                    <th>Shift Started</th>
                    <th>Shift Ended</th>
                    <th>Duration</th>
                    <th>Start Cash</th>
                    <th>Close Cash</th>
                    <th>Sales Generated</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shifts as $shift)
                <tr>
                    <td>
                        <div style="font-weight:700;color:var(--text)">{{ $shift->user->name ?? 'Deleted User' }}</div>
                        <div style="font-size:11px;color:var(--text-muted)">
                            {{ $shift->user ? ($shift->user->getRoleNames()->first() ?? 'Staff') : '' }}
                        </div>
                    </td>
                    <td>
                        <div style="font-weight:600">{{ $shift->start_time->format('M d, Y') }}</div>
                        <div style="font-size:12px;color:var(--text-muted)">{{ $shift->start_time->format('h:i A') }}</div>
                    </td>
                    <td>
                        @if($shift->end_time)
                            <div style="font-weight:600">{{ $shift->end_time->format('M d, Y') }}</div>
                            <div style="font-size:12px;color:var(--text-muted)">{{ $shift->end_time->format('h:i A') }}</div>
                        @else
                            <span style="color:#10b981;font-weight:700;font-size:12px">🟢 In Progress</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-info" style="font-family:monospace">{{ $shift->duration }}</span>
                    </td>
                    <td>₨ {{ number_format($shift->starting_cash, 2) }}</td>
                    <td>{{ $shift->closing_cash !== null ? '₨ ' . number_format($shift->closing_cash, 2) : '-' }}</td>
                    <td>
                        <div style="font-weight:800;color:#34d399">₨ {{ number_format($shift->total_sales, 2) }}</div>
                        <div style="font-size:11px;color:var(--text-muted)">{{ $shift->total_transactions }} transactions</div>
                    </td>
                    <td>
                        @if($shift->status === 'active')
                            <span class="badge badge-success">🟢 Active</span>
                        @else
                            <span class="badge badge-secondary">Closed</span>
                        @endif
                    </td>
                    <td>
                        @if($shift->status === 'active' && (auth()->id() == $shift->user_id || auth()->user()->hasRole('Super Admin')))
                            <button type="button" onclick="closeShiftAdmin('{{ $shift->id }}', '{{ $shift->user->name }}')" class="btn btn-outline btn-sm" style="color:#ef4444;border-color:#ef4444">
                                Close
                            </button>
                        @else
                            <span style="font-size:12px;color:var(--text-muted)">Completed</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align:center;padding:40px;color:var(--text-muted)">
                        <i class="fas fa-calendar-times" style="font-size:36px;opacity:.3;margin-bottom:10px;display:block"></i>
                        No shift logs found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($shifts->hasPages())
    <div style="padding:16px">
        {{ $shifts->links() }}
    </div>
    @endif
</div>

{{-- Modal: Start Shift --}}
<div class="modal-backdrop" id="startShiftModal">
    <div class="modal-box" style="max-width:440px">
        <div class="modal-header">
            <h3><i class="fas fa-play-circle" style="color:#6366f1;margin-right:8px"></i>Start Cashier Shift</h3>
            <button class="modal-close" onclick="closeModal('startShiftModal')">&times;</button>
        </div>
        <form method="POST" action="{{ route('shifts.start') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Starting Cash in Drawer (₨)</label>
                    <input type="number" step="0.01" name="starting_cash" class="form-control" placeholder="0.00" value="0.00" min="0">
                    <p style="font-size:11px;color:var(--text-muted);margin-top:4px">Enter opening cash balance in the register drawer</p>
                </div>
                <div class="form-group">
                    <label class="form-label">Notes (Optional)</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Opening shift notes..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('startShiftModal')">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Start Shift Now</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: End Shift --}}
<div class="modal-backdrop" id="endShiftModal">
    <div class="modal-box" style="max-width:440px">
        <div class="modal-header">
            <h3><i class="fas fa-stop-circle" style="color:#ef4444;margin-right:8px"></i>End Cashier Shift</h3>
            <button class="modal-close" onclick="closeModal('endShiftModal')">&times;</button>
        </div>
        <form method="POST" action="{{ route('shifts.end') }}" id="endShiftForm">
            @csrf
            <input type="hidden" name="shift_id" id="adminShiftId">
            <div class="modal-body">
                <div id="adminShiftNotice" style="display:none;background:rgba(239,68,68,.1);border:1px solid #ef4444;padding:10px;border-radius:8px;font-size:13px;margin-bottom:12px">
                    Closing shift for <strong id="adminShiftUser"></strong>
                </div>
                <div class="form-group">
                    <label class="form-label">Closing Cash in Drawer (₨)</label>
                    <input type="number" step="0.01" name="closing_cash" class="form-control" placeholder="0.00" value="0.00" min="0">
                    <p style="font-size:11px;color:var(--text-muted);margin-top:4px">Count total cash present in drawer at shift end</p>
                </div>
                <div class="form-group">
                    <label class="form-label">Closing Notes / Handover</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Handover notes or cash discrepancies..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('endShiftModal')">Cancel</button>
                <button type="submit" class="btn btn-danger"><i class="fas fa-stop-circle"></i> Close & End Shift</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function closeShiftAdmin(shiftId, userName) {
    document.getElementById('adminShiftId').value = shiftId;
    document.getElementById('adminShiftUser').textContent = userName;
    document.getElementById('adminShiftNotice').style.display = 'block';
    openModal('endShiftModal');
}
</script>
@endpush
@endsection
