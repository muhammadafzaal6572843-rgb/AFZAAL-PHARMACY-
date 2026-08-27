<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'return_id',
        'medicine_id',
        'quantity',
        'unit_price',
        'refund_subtotal',
    ];

    protected $casts = [
        'unit_price'      => 'decimal:2',
        'refund_subtotal' => 'decimal:2',
    ];

    // M3 FIX: 'return' PHP ka reserved keyword hai — saleReturn() naam behtar hai
    public function saleReturn()
    {
        return $this->belongsTo(SaleReturn::class, 'return_id');
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }
}
