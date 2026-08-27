<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Medicine extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'generic_name',
        'manufacturer_name',
        'barcode',
        'batch_no',
        'rack_number',
        'unit',
        'purchase_price',
        'sale_price',
        'quantity',
        'expiry_date',
        'reorder_level',
        'description',
        'status',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'purchase_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(MedicineCategory::class, 'category_id');
    }

    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeLowStock($query)
    {
        return $query->whereRaw('quantity <= reorder_level')->where('quantity', '>', 0);
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('quantity', 0);
    }

    public function scopeExpired($query)
    {
        return $query->whereNotNull('expiry_date')->where('expiry_date', '<', Carbon::today());
    }

    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->whereNotNull('expiry_date')
            ->where('expiry_date', '>=', Carbon::today())
            ->where('expiry_date', '<=', Carbon::today()->addDays($days));
    }

    public function scopeNotExpired($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expiry_date')
              ->orWhere('expiry_date', '>=', Carbon::today());
        });
    }

    // Accessors
    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date && $this->expiry_date->lt(Carbon::today());
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->quantity <= $this->reorder_level;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->quantity == 0) return 'out_of_stock';
        if ($this->quantity <= $this->reorder_level) return 'low_stock';
        return 'in_stock';
    }

    public function getExpiryStatusAttribute(): string
    {
        if (!$this->expiry_date) return 'na';
        if ($this->expiry_date->isPast()) return 'expired';
        if ($this->expiry_date->lte(Carbon::today()->addDays(30))) return 'expiring_soon';
        return 'good';
    }

    /**
     * Clean medicine name for printing receipts/invoices.
     * Keeps medicine name & strength/power (e.g. Panadol 500mg, Risek 20mg Capsule)
     * and removes packaging details like (Strip of 10), (Box of 5), (Pack of 10), (Bottle of 30), etc.
     */
    public function getPrintNameAttribute(): string
    {
        $name = $this->name ?? '';
        // Remove packaging parenthesis like (Strip of 10), (Box of 10), (Pack of 10), (Bottle of 30), etc.
        $clean = preg_replace('/\s*\((?:strip|strips|pack|packs|box|boxes|bottle|bottles|tab|tabs|tablets|cap|caps|capsules|blister|vial|ampoule|pcs|pieces)?\s*(?:of)?\s*\d*\s*(?:strip|strips|pack|packs|box|boxes|bottle|bottles|tab|tabs|tablets|cap|caps|capsules|pcs|pieces)?\)/i', '', $name);
        // Also remove notes like (Old Stock), (New Stock)
        $clean = preg_replace('/\s*\((?:old\s+stock|new\s+stock)\)/i', '', $clean);
        return trim($clean ?: $name);
    }
}
