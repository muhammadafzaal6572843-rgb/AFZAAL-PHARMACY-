@extends('layouts.app')
@section('title', 'Employees & Staff Management')

@section('content')
<div class="page-header">
    <div>
        <h2><i class="fas fa-id-card" style="color:var(--primary);margin-right:8px"></i> Employees & Payroll Management</h2>
        <p>Manage pharmacy staff profiles, base salaries, and monthly payroll disbursements</p>
    </div>
    @can('create employees')
    <button class="btn btn-primary" onclick="openModal('addEmployeeModal')">
        <i class="fas fa-user-plus"></i> Add New Employee
    </button>
    @endcan
</div>

<!-- Stats Row -->
<div class="grid grid-3" style="margin-bottom:20px">
    <div class="card" style="padding:16px;display:flex;align-items:center;gap:14px;border-left:4px solid #6366f1">
        <div style="width:42px;height:42px;border-radius:12px;background:rgba(99,102,241,.15);color:#818cf8;display:flex;align-items:center;justify-content:center;font-size:18px">
            <i class="fas fa-users"></i>
        </div>
        <div>
            <div style="font-size:22px;font-weight:800">{{ number_format($totalEmployees) }}</div>
            <div style="font-size:12px;color:var(--text-muted);font-weight:600">Total Staff Members</div>
        </div>
    </div>

    <div class="card" style="padding:16px;display:flex;align-items:center;gap:14px;border-left:4px solid #10b981">
        <div style="width:42px;height:42px;border-radius:12px;background:rgba(16,185,129,.15);color:#34d399;display:flex;align-items:center;justify-content:center;font-size:18px">
            <i class="fas fa-user-check"></i>
        </div>
        <div>
            <div style="font-size:22px;font-weight:800">{{ number_format($activeEmployees) }}</div>
            <div style="font-size:12px;color:var(--text-muted);font-weight:600">Active Staff</div>
        </div>
    </div>

    <div class="card" style="padding:16px;display:flex;align-items:center;gap:14px;border-left:4px solid #f59e0b">
        <div style="width:42px;height:42px;border-radius:12px;background:rgba(245,158,11,.15);color:#fbbf24;display:flex;align-items:center;justify-content:center;font-size:18px">
            <i class="fas fa-money-check-alt"></i>
        </div>
        <div>
            <div style="font-size:22px;font-weight:800">₨ {{ number_format($monthlyPayrollCommitment, 0) }}</div>
            <div style="font-size:12px;color:var(--text-muted);font-weight:600">Monthly Payroll Commitment</div>
        </div>
    </div>
</div>

<!-- Filter & Search Bar -->
<div class="card" style="margin-bottom:20px;padding:14px 18px">
    <form method="GET" action="{{ route('employees.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center">
        <div style="flex:1;min-width:240px">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by name, designation, phone, CNIC...">
        </div>
        <div style="width:160px">
            <select name="status" class="form-control" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Search</button>
        @if(request()->anyFilled(['search', 'status']))
            <a href="{{ route('employees.index') }}" class="btn btn-outline btn-sm">Clear</a>
        @endif
    </form>
</div>

<!-- Employees Table -->
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Employee Name</th>
                    <th>Designation</th>
                    <th>Phone / CNIC</th>
                    <th>Base Salary</th>
                    <th>Joining Date</th>
                    <th>Status</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td>
                        <div style="font-weight:700;font-size:14px;color:var(--text)">{{ $emp->name }}</div>
                        @if($emp->user)
                            <div style="font-size:11px;color:var(--primary-light)"><i class="fas fa-shield-alt"></i> Linked User: {{ $emp->user->email }}</div>
                        @endif
                    </td>
                    <td><span class="badge badge-info" style="font-size:11.5px">{{ $emp->designation }}</span></td>
                    <td>
                        <div>{{ $emp->phone ?? 'N/A' }}</div>
                        @if($emp->cnic)<div style="font-size:11px;color:var(--text-muted)">CNIC: {{ $emp->cnic }}</div>@endif
                    </td>
                    <td style="font-weight:800;color:#34d399;font-size:14.5px">₨ {{ number_format($emp->salary, 0) }}</td>
                    <td>{{ $emp->joining_date ? $emp->joining_date->format('d M Y') : 'N/A' }}</td>
                    <td>
                        <span class="badge {{ $emp->status === 'active' ? 'badge-success' : 'badge-danger' }}">
                            {{ ucfirst($emp->status) }}
                        </span>
                    </td>
                    <td style="text-align:right">
                        <div style="display:flex;gap:6px;justify-content:flex-end;align-items:center">
                            @can('manage payroll')
                            <button type="button" class="btn btn-primary btn-sm" onclick="openPaySalaryModal({{ json_encode($emp) }})" style="background:#10b981;border-color:#10b981" title="Pay Monthly Salary">
                                <i class="fas fa-hand-holding-usd"></i> Pay Salary
                            </button>
                            @endcan
                            <a href="{{ route('employees.payroll', $emp->id) }}" class="btn btn-outline btn-sm" title="Salary History">
                                <i class="fas fa-history"></i> History
                            </a>
                            @can('edit employees')
                            <button type="button" class="btn btn-outline btn-sm" onclick="openEditModal({{ json_encode($emp) }})" title="Edit Employee">
                                <i class="fas fa-edit"></i>
                            </button>
                            @endcan
                            @can('delete employees')
                            <form action="{{ route('employees.destroy', $emp->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this employee profile?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline btn-sm" style="color:#f87171;border-color:rgba(239,68,68,.3)" title="Delete Employee">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="fas fa-id-card"></i>
                            <h3>No Employee Records Found</h3>
                            <p>Add your first pharmacy staff member to manage payroll</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($employees->hasPages())
    <div style="padding:16px">
        {{ $employees->links() }}
    </div>
    @endif
</div>

<!-- ==========================================
     ADD EMPLOYEE MODAL
     ========================================== -->
<div class="modal-overlay" id="addEmployeeModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-user-plus" style="color:var(--primary);margin-right:8px"></i> Add New Employee</h3>
            <button class="modal-close" onclick="closeModal('addEmployeeModal')"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('employees.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Employee Name *</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g. Ali Raza">
                </div>
                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label">Designation / Role *</label>
                        <select name="designation" class="form-control" required>
                            <option value="Pharmacist">Pharmacist</option>
                            <option value="Cashier">Cashier</option>
                            <option value="Salesman">Salesman</option>
                            <option value="Store Manager">Store Manager</option>
                            <option value="Helper">Helper / Assistant</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Monthly Base Salary (PKR) *</label>
                        <input type="number" name="salary" class="form-control" required min="0" step="500" placeholder="e.g. 50000">
                    </div>
                </div>
                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" placeholder="e.g. 0300-1234567">
                    </div>
                    <div class="form-group">
                        <label class="form-label">CNIC Number</label>
                        <input type="text" name="cnic" class="form-control" placeholder="e.g. 35202-1234567-1">
                    </div>
                </div>
                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label">Joining Date</label>
                        <input type="date" name="joining_date" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Link System User Account (Optional)</label>
                        <select name="user_id" class="form-control">
                            <option value="">None (Independent Staff)</option>
                            @foreach($systemUsers as $u)
                                <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="Home address details..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addEmployeeModal')">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Employee</button>
            </div>
        </form>
    </div>
</div>

<!-- ==========================================
     EDIT EMPLOYEE MODAL
     ========================================== -->
<div class="modal-overlay" id="editEmployeeModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-edit" style="color:var(--primary);margin-right:8px"></i> Edit Employee Profile</h3>
            <button class="modal-close" onclick="closeModal('editEmployeeModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="editEmployeeForm" method="POST">
            @csrf @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Employee Name *</label>
                    <input type="text" name="name" id="edit_name" class="form-control" required>
                </div>
                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label">Designation / Role *</label>
                        <select name="designation" id="edit_designation" class="form-control" required>
                            <option value="Pharmacist">Pharmacist</option>
                            <option value="Cashier">Cashier</option>
                            <option value="Salesman">Salesman</option>
                            <option value="Store Manager">Store Manager</option>
                            <option value="Helper">Helper / Assistant</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Monthly Base Salary (PKR) *</label>
                        <input type="number" name="salary" id="edit_salary" class="form-control" required min="0" step="500">
                    </div>
                </div>
                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" id="edit_phone" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status *</label>
                        <select name="status" id="edit_status" class="form-control" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label">CNIC Number</label>
                        <input type="text" name="cnic" id="edit_cnic" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Joining Date</label>
                        <input type="date" name="joining_date" id="edit_joining_date" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Link System User Account (Optional)</label>
                    <select name="user_id" id="edit_user_id" class="form-control">
                        <option value="">None (Independent Staff)</option>
                        @foreach($systemUsers as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Address</label>
                    <textarea name="address" id="edit_address" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('editEmployeeModal')">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- ==========================================
     PAY SALARY MODAL
     ========================================== -->
<div class="modal-overlay" id="paySalaryModal">
    <div class="modal">
        <div class="modal-header" style="background:rgba(16,185,129,.1)">
            <h3 style="color:#10b981"><i class="fas fa-hand-holding-usd" style="margin-right:8px"></i> Process Monthly Salary Payment</h3>
            <button class="modal-close" onclick="closeModal('paySalaryModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="paySalaryForm" method="POST">
            @csrf
            <div class="modal-body">
                <div style="background:var(--bg-card2);border:1px solid var(--border);border-radius:12px;padding:12px 16px;margin-bottom:16px;display:flex;justify-content:space-between;align-items:center">
                    <div>
                        <div style="font-size:15px;font-weight:800;color:var(--text)" id="pay_emp_name">--</div>
                        <div style="font-size:12px;color:var(--text-muted)" id="pay_emp_role">--</div>
                    </div>
                    <div style="text-align:right">
                        <div style="font-size:11px;color:var(--text-muted)">Base Monthly Salary</div>
                        <div style="font-size:16px;font-weight:800;color:#34d399" id="pay_emp_base_salary">₨ 0</div>
                    </div>
                </div>

                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label">Salary Month *</label>
                        <input type="month" name="salary_month" id="pay_salary_month" class="form-control" required value="{{ date('Y-m') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Payment Date *</label>
                        <input type="date" name="payment_date" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>
                </div>

                <div class="grid grid-3">
                    <div class="form-group">
                        <label class="form-label">Basic Salary (PKR) *</label>
                        <input type="number" name="basic_salary" id="pay_basic" class="form-control" required min="0" oninput="calculateNetSalary()">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Bonus / Allowance</label>
                        <input type="number" name="bonus_allowance" id="pay_bonus" class="form-control" min="0" value="0" oninput="calculateNetSalary()">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deduction</label>
                        <input type="number" name="deduction" id="pay_deduct" class="form-control" min="0" value="0" oninput="calculateNetSalary()">
                    </div>
                </div>

                <!-- Live Net Payable Box -->
                <div style="background:var(--bg-card2);border:2px solid #10b981;border-radius:12px;padding:12px 16px;margin-bottom:16px;display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:14px;font-weight:700;color:var(--text)">Net Amount to Pay:</span>
                    <span style="font-size:22px;font-weight:800;color:#10b981" id="pay_net_display">₨ 0</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Payment Method *</label>
                    <select name="payment_method" class="form-control" required>
                        <option value="cash" selected>Cash Payment</option>
                        <option value="bank_transfer">Bank Transfer / Online</option>
                        <option value="cheque">Cheque</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Notes / Remarks</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Paid in full for current month..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('paySalaryModal')">Cancel</button>
                <button type="submit" class="btn btn-primary" style="background:#10b981;border-color:#10b981">
                    <i class="fas fa-check-circle"></i> Confirm & Pay Salary
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openEditModal(emp) {
    document.getElementById('editEmployeeForm').action = '/employees/' + emp.id;
    document.getElementById('edit_name').value = emp.name;
    document.getElementById('edit_designation').value = emp.designation;
    document.getElementById('edit_salary').value = Math.round(emp.salary);
    document.getElementById('edit_phone').value = emp.phone || '';
    document.getElementById('edit_cnic').value = emp.cnic || '';
    document.getElementById('edit_status').value = emp.status;
    document.getElementById('edit_joining_date').value = emp.joining_date ? emp.joining_date.substring(0, 10) : '';
    document.getElementById('edit_user_id').value = emp.user_id || '';
    document.getElementById('edit_address').value = emp.address || '';
    openModal('editEmployeeModal');
}

function openPaySalaryModal(emp) {
    document.getElementById('paySalaryForm').action = '/employees/' + emp.id + '/pay-salary';
    document.getElementById('pay_emp_name').textContent = emp.name;
    document.getElementById('pay_emp_role').textContent = emp.designation;
    document.getElementById('pay_emp_base_salary').textContent = '₨ ' + Math.round(emp.salary).toLocaleString();

    document.getElementById('pay_basic').value = Math.round(emp.salary);
    document.getElementById('pay_bonus').value = 0;
    document.getElementById('pay_deduct').value = 0;

    calculateNetSalary();
    openModal('paySalaryModal');
}

function calculateNetSalary() {
    const basic = parseFloat(document.getElementById('pay_basic').value) || 0;
    const bonus = parseFloat(document.getElementById('pay_bonus').value) || 0;
    const deduct = parseFloat(document.getElementById('pay_deduct').value) || 0;
    const net = Math.max(0, Math.round(basic + bonus - deduct));
    document.getElementById('pay_net_display').textContent = '₨ ' + net.toLocaleString();
}
</script>
@endpush
@endsection
