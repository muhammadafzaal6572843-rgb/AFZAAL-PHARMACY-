<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with(['user', 'payrolls' => function($q) {
            $q->latest(); // BUG-18 FIX: latest() yahan lagaya, relationship definition mein nahi
        }]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('designation', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('cnic', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $employees = $query->latest()->paginate(12)->withQueryString();

        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status', 'active')->count();
        $monthlyPayrollCommitment = Employee::where('status', 'active')->sum('salary');

        $systemUsers = User::active()->orderBy('name')->get();

        return view('employees.index', compact(
            'employees', 'totalEmployees', 'activeEmployees',
            'monthlyPayrollCommitment', 'systemUsers'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'designation'  => 'required|string|max:100',
            'phone'        => 'nullable|string|max:20',
            'cnic'         => 'nullable|string|max:30',
            'email'        => 'nullable|email|max:255',
            'salary'       => 'required|numeric|min:0',
            'joining_date' => 'nullable|date',
            'user_id'      => 'nullable|exists:users,id',
            'address'      => 'nullable|string|max:500',
        ]);

        Employee::create([
            'name'         => $request->name,
            'designation'  => $request->designation,
            'phone'        => $request->phone,
            'cnic'         => $request->cnic,
            'email'        => $request->email,
            'salary'       => round($request->salary),
            'joining_date' => $request->joining_date ?? now()->toDateString(),
            'status'       => 'active',
            'user_id'      => $request->user_id ?: null,
            'address'      => $request->address,
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee profile created successfully.');
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'designation'  => 'required|string|max:100',
            'phone'        => 'nullable|string|max:20',
            'cnic'         => 'nullable|string|max:30',
            'email'        => 'nullable|email|max:255',
            'salary'       => 'required|numeric|min:0',
            'joining_date' => 'nullable|date',
            'status'       => 'required|in:active,inactive',
            'user_id'      => 'nullable|exists:users,id',
            'address'      => 'nullable|string|max:500',
        ]);

        $employee->update([
            'name'         => $request->name,
            'designation'  => $request->designation,
            'phone'        => $request->phone,
            'cnic'         => $request->cnic,
            'email'        => $request->email,
            'salary'       => round($request->salary),
            'joining_date' => $request->joining_date,
            'status'       => $request->status,
            'user_id'      => $request->user_id ?: null,
            'address'      => $request->address,
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee details updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }

    public function payroll(Employee $employee)
    {
        $payrolls = $employee->payrolls()->with(['expense', 'user'])->paginate(15);
        return view('employees.payroll', compact('employee', 'payrolls'));
    }

    public function paySalary(Request $request, Employee $employee)
    {
        $request->validate([
            'salary_month'    => 'required|string|max:7', // YYYY-MM
            'basic_salary'    => 'required|numeric|min:0',
            'bonus_allowance' => 'nullable|numeric|min:0',
            'deduction'       => 'nullable|numeric|min:0',
            'payment_date'    => 'required|date',
            'payment_method'  => 'required|in:cash,bank_transfer,cheque',
            'notes'           => 'nullable|string|max:500',
        ]);

        // Prevent duplicate payment for same month
        $existing = Payroll::where('employee_id', $employee->id)
            ->where('salary_month', $request->salary_month)
            ->first();

        if ($existing) {
            return back()->with('error', "Salary for {$employee->name} for month {$request->salary_month} has already been paid on {$existing->payment_date->format('d M Y')}.");
        }

        DB::beginTransaction();
        try {
            $basic = (float)$request->basic_salary;
            $bonus = (float)($request->bonus_allowance ?? 0);
            $deduct = (float)($request->deduction ?? 0);
            $netSalary = round(max(0, $basic + $bonus - $deduct));

            $refNo = 'PAY-' . str_replace('-', '', $request->salary_month) . '-' . str_pad($employee->id, 3, '0', STR_PAD_LEFT);

            // Automatically create Expense record for financial P&L accuracy
            $expense = Expense::create([
                'category'     => 'Salaries',
                'title'        => 'Salary: ' . $employee->name . ' (' . $request->salary_month . ')',
                'amount'       => $netSalary,
                'expense_date' => $request->payment_date,
                'description'  => "Monthly salary disbursement for {$employee->name} ({$employee->designation}). Basic: ₨ {$basic}, Bonus: ₨ {$bonus}, Deduction: ₨ {$deduct}.",
                'user_id'      => auth()->id(),
            ]);

            // Create Payroll record
            $payroll = Payroll::create([
                'employee_id'     => $employee->id,
                'salary_month'    => $request->salary_month,
                'basic_salary'    => $basic,
                'bonus_allowance' => $bonus,
                'deduction'       => $deduct,
                'net_salary'      => $netSalary,
                'payment_date'    => $request->payment_date,
                'payment_method'  => $request->payment_method,
                'reference_no'    => $refNo,
                'notes'           => $request->notes,
                'expense_id'      => $expense->id,
                'user_id'         => auth()->id(),
            ]);

            DB::commit();
            return redirect()->route('employees.payroll', $employee)
                ->with('success', "Salary of ₨ " . number_format($netSalary, 0) . " successfully paid to {$employee->name} for {$request->salary_month}!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Salary payment failed: ' . $e->getMessage())->withInput();
        }
    }
}
