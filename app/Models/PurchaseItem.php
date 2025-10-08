<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseItem extends Model
{
    protected $fillable = ['purchase_id', 'medicine_id', 'batch_no', 'expiry_date', 'quantity', 'unit_cost'];
    protected $casts = ['expiry_date' => 'date'];
    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }
    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }
}
