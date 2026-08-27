<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'salary_month',
        'basic_salary',
        'bonus_allowance',
        'deduction',
        'net_salary',
        'payment_date',
        'payment_method',
        'reference_no',
        'notes',
        'expense_id',
        'user_id',
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'bonus_allowance' => 'decimal:2',
        'deduction' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function expense()
    {
        return $this->belongsTo(Expense::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
