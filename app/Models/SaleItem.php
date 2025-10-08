<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    protected $fillable = ['sale_id', 'medicine_id', 'quantity', 'unit_price'];
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }
    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }
}
