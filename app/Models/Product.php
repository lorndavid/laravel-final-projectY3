<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id','supplier_id','name','barcode',
        'cost_price','sale_price','qty','image'
    ];

    public function category(){ return $this->belongsTo(Category::class); }
    public function supplier(){ return $this->belongsTo(Supplier::class); }

    public function promotions(){ return $this->hasMany(Promotion::class); }

    public function saleDetails(){ return $this->hasMany(SaleDetail::class); }
    public function stockTransactions(){ return $this->hasMany(StockTransaction::class); }

    public function getActivePromoLabelAttribute(): ?string
    {
        $today = now()->toDateString();

        $p = $this->promotions()
            ->where('is_active', true)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->latest()
            ->first();

        if(!$p) return null;

        return $p->type === 'percent' ? ($p->value.'% OFF') : ('$'.$p->value.' OFF');
    }
}
