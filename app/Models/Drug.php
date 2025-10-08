<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Drug extends Model
{
    protected $fillable = ['drug_name', 'category', 'supplier', 'batch_no', 'manufacturing_date', 'expiry_date', 'cost_price', 'selling_price', 'stock_quantity'];
}
