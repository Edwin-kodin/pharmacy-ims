<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $fillable = ['reference', 'sold_at', 'total'];
    protected $casts = ['sold_at' => 'datetime'];
    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}
