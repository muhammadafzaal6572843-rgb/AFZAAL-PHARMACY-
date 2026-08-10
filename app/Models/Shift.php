<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'start_time',
        'end_time',
        'starting_cash',
        'closing_cash',
        'total_sales',
        'total_transactions',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_time'    => 'datetime',
        'end_time'      => 'datetime',
        'starting_cash' => 'decimal:2',
        'closing_cash'  => 'decimal:2',
        'total_sales'   => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class, 'user_id', 'user_id')
                    ->whereBetween('created_at', [$this->start_time, $this->end_time ?? now()]);
    }

    public function getDurationAttribute(): string
    {
        $end = $this->end_time ?? now();
        $diff = $this->start_time ? $this->start_time->diff($end) : null;
        if (!$diff) return 'N/A';

        $parts = [];
        if ($diff->d > 0) $parts[] = $diff->d . 'd';
        if ($diff->h > 0) $parts[] = $diff->h . 'h';
        $parts[] = $diff->i . 'm';

        return implode(' ', $parts);
    }
}
