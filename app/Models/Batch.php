<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Batch extends Model
{
    protected $fillable = ['medicine_id', 'batch_no', 'expiry_date', 'quantity', 'cost_price'];
    protected $casts = ['expiry_date' => 'date'];

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }
}
