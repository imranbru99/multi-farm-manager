<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiFarmManagerSupply extends Model
{
    protected $table = 'b0514_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'lead_days', 'preferred', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
