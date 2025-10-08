<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'unit',
        'reorder_level',
        'default_cost_price',
        'default_sell_price',
        'tax_rate'
    ];
    protected $appends = ['on_hand'];
    protected $table = "drugs";
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }

    public function getOnHandAttribute(): int
    {
        // If withSum('batches as on_hand', 'quantity') was eager loaded, respect it.
        if (array_key_exists('on_hand', $this->attributes)) {
            return (int) $this->attributes['on_hand'];
        }
        return (int) $this->batches()->sum('quantity');
    }
}
