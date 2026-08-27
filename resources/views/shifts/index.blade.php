@extends('layouts.app')
@section('title', 'Salesman Shift Log & Tracking')

@section('content')
<div class="page-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;margin-bottom:20px">
    <div>
        <p style="font-size:14px;color:var(--text-muted);margin:0">
            Track salesman shift start & end times, working durations, cash drawer balances, and total sales.
        </p>
    </div>

    <div>
        @php
            $myActiveShift = auth()->user()->activeShift;
        @endphp
        @if($myActiveShift)
            <button class="btn btn-danger" onclick="setLive12HTime('end'); openModal('endShiftModal')" style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:10px;font-weight:700">
                <i class="fas fa-stop-circle"></i> End My Shift
            </button>
        @else
            <button class="btn btn-primary" onclick="setLive12HTime('start'); openModal('startShiftModal')" style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:10px;font-weight:700">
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
            <label class="form-label" style="font-size:12px">Search Salesman</label>
            <input type="text" name="search" class="form-control" placeholder="Name or email..." value="{{ request('search') }}">
        </div>
        <div>
            <label class="form-label" style="font-size:12px">Staff Member</label>
            <select name="user_id" class="form-control">
                <option value="">All Salesmen/Staff</option>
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
                    <th>Salesman / User</th>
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
        {{ $shifts->links('vendor.pagination.custom') }}
    </div>
    @endif
</div>

{{-- Modal: Start Shift --}}
<div class="modal-backdrop" id="startShiftModal">
    <div class="modal-box" style="max-width:480px">
        <div class="modal-header">
            <h3><i class="fas fa-play-circle" style="color:#6366f1;margin-right:8px"></i>Start Salesman Shift</h3>
            <button class="modal-close" onclick="closeModal('startShiftModal')">&times;</button>
        </div>
        <form method="POST" action="{{ route('shifts.start') }}" style="padding:22px">
            @csrf

            @if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Admin'))
            <div style="margin-bottom:16px">
                <label class="form-label" style="font-size:12px;font-weight:700">Select Salesman / Staff <span style="color:#ef4444">*</span></label>
                <select name="user_id" class="form-control" required>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ $u->id == auth()->id() ? 'selected' : '' }}>
                            {{ $u->name }} ({{ $u->getRoleNames()->first() ?? 'Staff' }})
                        </option>
                    @endforeach
                </select>
            </div>
            @else
            <div style="margin-bottom:16px">
                <label class="form-label" style="font-size:12px;font-weight:700">Salesman / User</label>
                <input type="text" class="form-control" value="{{ auth()->user()->name }} ({{ auth()->user()->email }})" readonly style="opacity:.85;background:var(--bg)">
            </div>
            @endif

            {{-- ⏰ Shift Start Date & 12-Hour Time --}}
            <div style="display:grid;grid-template-columns:1fr 1.2fr;gap:12px;margin-bottom:18px">
                <div>
                    <label class="form-label" style="font-size:12px;font-weight:700">
                        <i class="fas fa-calendar-alt" style="color:#10b981;margin-right:4px"></i> Start Date <span style="color:#ef4444">*</span>
                    </label>
                    <input type="date" id="startShiftDate" class="form-control" value="{{ now()->format('Y-m-d') }}" required onchange="syncStartDateTime()" style="font-weight:600">
                </div>
                <div>
                    <label class="form-label" style="font-size:12px;font-weight:700">
                        <i class="fas fa-clock" style="color:#10b981;margin-right:4px"></i> Start Time <span style="color:#ef4444">*</span>
                    </label>
                    <div style="display:flex;gap:5px;align-items:center">
                        <select id="startShiftHour" class="form-control" style="padding:8px 4px;text-align:center;font-weight:700" onchange="syncStartDateTime()">
                            @for($h=1; $h<=12; $h++)
                                <option value="{{ sprintf('%02d', $h) }}" {{ now()->format('h') == sprintf('%02d', $h) ? 'selected' : '' }}>{{ sprintf('%02d', $h) }}</option>
                            @endfor
                        </select>
                        <span style="font-weight:bold">:</span>
                        <select id="startShiftMin" class="form-control" style="padding:8px 4px;text-align:center;font-weight:700" onchange="syncStartDateTime()">
                            @for($m=0; $m<60; $m++)
                                <option value="{{ sprintf('%02d', $m) }}" {{ now()->format('i') == sprintf('%02d', $m) ? 'selected' : '' }}>{{ sprintf('%02d', $m) }}</option>
                            @endfor
                        </select>
                        <select id="startShiftAmPm" class="form-control" style="padding:8px 6px;font-weight:800;color:#10b981" onchange="syncStartDateTime()">
                            <option value="AM" {{ now()->format('A') == 'AM' ? 'selected' : '' }}>AM</option>
                            <option value="PM" {{ now()->format('A') == 'PM' ? 'selected' : '' }}>PM</option>
                        </select>
                    </div>
                </div>
            </div>
            <input type="hidden" name="start_time" id="finalStartTime" value="{{ now()->format('Y-m-d H:i:s') }}">

            <div style="margin-bottom:16px">
                <label class="form-label" style="font-size:12px;font-weight:700">Starting Cash in Drawer (₨) <span style="color:#ef4444">*</span></label>
                <input type="number" step="0.01" min="0" name="starting_cash" class="form-control" placeholder="0.00" value="0.00" required>
                <small style="color:var(--text-muted);font-size:11px;margin-top:3px;display:block">Opening cash balance inside the cash register at start.</small>
            </div>

            <div style="margin-bottom:20px">
                <label class="form-label" style="font-size:12px;font-weight:700">Shift Notes (Optional)</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Counter #1, Morning shift handover..."></textarea>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px">
                <button type="button" class="btn btn-outline" onclick="closeModal('startShiftModal')">Cancel</button>
                <button type="submit" class="btn btn-primary" style="padding:10px 20px;font-weight:700">
                    <i class="fas fa-play"></i> Start Shift Now
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: End Shift --}}
<div class="modal-backdrop" id="endShiftModal">
    <div class="modal-box" style="max-width:480px">
        <div class="modal-header">
            <h3><i class="fas fa-stop-circle" style="color:#ef4444;margin-right:8px"></i>End Salesman Shift</h3>
            <button class="modal-close" onclick="closeModal('endShiftModal')">&times;</button>
        </div>
        <form method="POST" action="{{ route('shifts.end') }}" id="endShiftForm" style="padding:22px">
            @csrf
            <input type="hidden" name="shift_id" id="adminShiftId">

            <div id="adminShiftNotice" style="display:none;background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.3);padding:10px 14px;border-radius:12px;font-size:13px;color:#f87171;margin-bottom:16px">
                <i class="fas fa-user-shield" style="margin-right:4px"></i> Closing shift for <strong id="adminShiftUser" style="color:#fff"></strong>
            </div>

            @if($myActiveShift)
            <div style="background:var(--bg-card2);border:1px solid var(--border);border-radius:12px;padding:12px 14px;margin-bottom:16px;font-size:12.5px">
                <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                    <span style="color:var(--text-muted)">Shift Started At:</span>
                    <strong style="color:#10b981">{{ $myActiveShift->start_time->format('h:i A (d M Y)') }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                    <span style="color:var(--text-muted)">Opening Cash:</span>
                    <strong>₨ {{ number_format($myActiveShift->starting_cash, 2) }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span style="color:var(--text-muted)">Current Duration:</span>
                    <span class="badge badge-info" style="font-family:monospace">{{ $myActiveShift->duration }}</span>
                </div>
            </div>
            @endif

            {{-- ⏰ Shift Close Date & 12-Hour Time --}}
            <div style="display:grid;grid-template-columns:1fr 1.2fr;gap:12px;margin-bottom:18px">
                <div>
                    <label class="form-label" style="font-size:12px;font-weight:700">
                        <i class="fas fa-calendar-alt" style="color:#ef4444;margin-right:4px"></i> Close Date <span style="color:#ef4444">*</span>
                    </label>
                    <input type="date" id="endShiftDate" class="form-control" value="{{ now()->format('Y-m-d') }}" required onchange="syncEndDateTime()" style="font-weight:600">
                </div>
                <div>
                    <label class="form-label" style="font-size:12px;font-weight:700">
                        <i class="fas fa-clock" style="color:#ef4444;margin-right:4px"></i> End Time <span style="color:#ef4444">*</span>
                    </label>
                    <div style="display:flex;gap:5px;align-items:center">
                        <select id="endShiftHour" class="form-control" style="padding:8px 4px;text-align:center;font-weight:700" onchange="syncEndDateTime()">
                            @for($h=1; $h<=12; $h++)
                                <option value="{{ sprintf('%02d', $h) }}" {{ now()->format('h') == sprintf('%02d', $h) ? 'selected' : '' }}>{{ sprintf('%02d', $h) }}</option>
                            @endfor
                        </select>
                        <span style="font-weight:bold">:</span>
                        <select id="endShiftMin" class="form-control" style="padding:8px 4px;text-align:center;font-weight:700" onchange="syncEndDateTime()">
                            @for($m=0; $m<60; $m++)
                                <option value="{{ sprintf('%02d', $m) }}" {{ now()->format('i') == sprintf('%02d', $m) ? 'selected' : '' }}>{{ sprintf('%02d', $m) }}</option>
                            @endfor
                        </select>
                        <select id="endShiftAmPm" class="form-control" style="padding:8px 6px;font-weight:800;color:#ef4444" onchange="syncEndDateTime()">
                            <option value="AM" {{ now()->format('A') == 'AM' ? 'selected' : '' }}>AM</option>
                            <option value="PM" {{ now()->format('A') == 'PM' ? 'selected' : '' }}>PM</option>
                        </select>
                    </div>
                </div>
            </div>
            <input type="hidden" name="end_time" id="finalEndTime" value="{{ now()->format('Y-m-d H:i:s') }}">

            <div style="margin-bottom:16px">
                <label class="form-label" style="font-size:12px;font-weight:700">Closing Cash in Drawer (₨) <span style="color:#ef4444">*</span></label>
                <input type="number" step="0.01" min="0" name="closing_cash" class="form-control" placeholder="0.00" value="0.00" required>
                <small style="color:var(--text-muted);font-size:11px;margin-top:3px;display:block">Count total physical cash inside the register drawer at close.</small>
            </div>

            <div style="margin-bottom:20px">
                <label class="form-label" style="font-size:12px;font-weight:700">Closing Notes / Handover (Optional)</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Closing handover notes or cash discrepancies..."></textarea>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px">
                <button type="button" class="btn btn-outline" onclick="closeModal('endShiftModal')">Cancel</button>
                <button type="submit" class="btn btn-danger" style="padding:10px 20px;font-weight:700">
                    <i class="fas fa-stop-circle"></i> Close & End Shift
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function syncStartDateTime() {
    const d = document.getElementById('startShiftDate').value;
    const h = parseInt(document.getElementById('startShiftHour').value, 10);
    const m = document.getElementById('startShiftMin').value;
    const ampm = document.getElementById('startShiftAmPm').value;
    
    let h24 = h;
    if (ampm === 'PM' && h < 12) h24 = h + 12;
    if (ampm === 'AM' && h === 12) h24 = 0;
    
    const hStr = String(h24).padStart(2, '0');
    document.getElementById('finalStartTime').value = `${d} ${hStr}:${m}:00`;
}

function syncEndDateTime() {
    const d = document.getElementById('endShiftDate').value;
    const h = parseInt(document.getElementById('endShiftHour').value, 10);
    const m = document.getElementById('endShiftMin').value;
    const ampm = document.getElementById('endShiftAmPm').value;
    
    let h24 = h;
    if (ampm === 'PM' && h < 12) h24 = h + 12;
    if (ampm === 'AM' && h === 12) h24 = 0;
    
    const hStr = String(h24).padStart(2, '0');
    document.getElementById('finalEndTime').value = `${d} ${hStr}:${m}:00`;
}

function setLive12HTime(prefix) {
    const now = new Date();
    const pad = (n) => String(n).padStart(2, '0');
    const yyyy = now.getFullYear();
    const mm = pad(now.getMonth() + 1);
    const dd = pad(now.getDate());
    
    let h24 = now.getHours();
    const mins = pad(now.getMinutes());
    const ampm = h24 >= 12 ? 'PM' : 'AM';
    let h12 = h24 % 12;
    if (h12 === 0) h12 = 12;
    const h12Str = pad(h12);
    
    const dateEl = document.getElementById(prefix + 'ShiftDate');
    const hourEl = document.getElementById(prefix + 'ShiftHour');
    const minEl = document.getElementById(prefix + 'ShiftMin');
    const ampmEl = document.getElementById(prefix + 'ShiftAmPm');
    
    if (dateEl) dateEl.value = `${yyyy}-${mm}-${dd}`;
    if (hourEl) hourEl.value = h12Str;
    if (minEl) minEl.value = mins;
    if (ampmEl) ampmEl.value = ampm;
    
    if (prefix === 'start') syncStartDateTime();
    if (prefix === 'end') syncEndDateTime();
}

function closeShiftAdmin(shiftId, userName) {
    document.getElementById('adminShiftId').value = shiftId;
    document.getElementById('adminShiftUser').textContent = userName;
    document.getElementById('adminShiftNotice').style.display = 'block';
    setLive12HTime('end');
    openModal('endShiftModal');
}

// Auto-sync on page load
document.addEventListener('DOMContentLoaded', function() {
    setLive12HTime('start');
    setLive12HTime('end');
});
</script>
@endpush
@endsection
