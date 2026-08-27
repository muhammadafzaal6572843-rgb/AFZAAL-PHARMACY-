@extends('layouts.app')
@section('title', 'Salary History - ' . $employee->name)

@section('content')
<div class="page-header">
    <div>
        <h2><i class="fas fa-history" style="color:var(--primary);margin-right:8px"></i> Salary Payment History</h2>
        <p>Employee: <strong style="color:var(--text)">{{ $employee->name }}</strong> ({{ $employee->designation }})</p>
    </div>
    <div style="display:flex;gap:10px">
        <a href="{{ route('employees.index') }}" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i> Back to Employees
        </a>
    </div>
</div>

<!-- Employee Header Card -->
<div class="card" style="margin-bottom:20px;padding:20px">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px">
        <div style="display:flex;align-items:center;gap:16px">
            <div style="width:52px;height:52px;border-radius:14px;background:linear-gradient(135deg,var(--primary),var(--secondary));display:flex;align-items:center;justify-content:center;font-size:22px;color:#fff">
                <i class="fas fa-user-tie"></i>
            </div>
            <div>
                <h3 style="margin:0;font-size:18px;font-weight:800">{{ $employee->name }}</h3>
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;display:flex;align-items:center;gap:10px">
                    <span><i class="fas fa-briefcase" style="color:var(--primary)"></i> {{ $employee->designation }}</span>
                    <span>•</span>
                    <span><i class="fas fa-phone"></i> {{ $employee->phone ?? 'N/A' }}</span>
                    <span>•</span>
                    <span><i class="fas fa-id-card"></i> CNIC: {{ $employee->cnic ?? 'N/A' }}</span>
                </div>
            </div>
        </div>

        <div style="text-align:right">
            <div style="font-size:11.5px;color:var(--text-muted);font-weight:600">Base Monthly Salary</div>
            <div style="font-size:22px;font-weight:800;color:#34d399">₨ {{ number_format($employee->salary, 0) }}</div>
        </div>
    </div>
</div>

<!-- Salary Disbursements History Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-receipt" style="color:#10b981;margin-right:8px"></i> Payroll Records</h3>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Ref No</th>
                    <th>Salary Month</th>
                    <th>Basic Salary</th>
                    <th>Bonus / Allowance</th>
                    <th>Deductions</th>
                    <th>Net Salary Paid</th>
                    <th>Payment Date</th>
                    <th>Method</th>
                    <th>Processed By</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payrolls as $pay)
                <tr>
                    <td><span style="font-weight:700;color:var(--primary-light)">{{ $pay->reference_no }}</span></td>
                    <td><span class="badge badge-info" style="font-size:12px">{{ $pay->salary_month }}</span></td>
                    <td>₨ {{ number_format($pay->basic_salary, 0) }}</td>
                    <td style="color:#34d399">+₨ {{ number_format($pay->bonus_allowance, 0) }}</td>
                    <td style="color:#f87171">-₨ {{ number_format($pay->deduction, 0) }}</td>
                    <td style="font-weight:800;color:#10b981;font-size:15px">₨ {{ number_format($pay->net_salary, 0) }}</td>
                    <td>{{ $pay->payment_date ? $pay->payment_date->format('d M Y') : 'N/A' }}</td>
                    <td>
                        <span class="badge badge-outline" style="text-transform:uppercase;font-size:11px">
                            {{ str_replace('_', ' ', $pay->payment_method) }}
                        </span>
                    </td>
                    <td style="font-size:12px;color:var(--text-muted)">{{ $pay->user?->name ?? 'System Admin' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="9">
                        <div class="empty-state">
                            <i class="fas fa-file-invoice-dollar"></i>
                            <h3>No Salary Payments Recorded Yet</h3>
                            <p>No payroll disbursements have been processed for {{ $employee->name }}.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payrolls->hasPages())
    <div style="padding:16px">
        {{ $payrolls->links() }}
    </div>
    @endif
</div>
@endsection
