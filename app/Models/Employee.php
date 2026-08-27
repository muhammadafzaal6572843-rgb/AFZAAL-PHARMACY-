<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'designation',
        'phone',
        'cnic',
        'email',
        'address',
        'salary',
        'joining_date',
        'status',
        'user_id',
    ];

    protected $casts = [
        'salary' => 'decimal:2',
        'joining_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // BUG-18 FIX: latest() relationship definition se hata diya — query level par lagana behtar hai
    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }
}
