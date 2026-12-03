<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiFarmManagerRecord extends Model
{
    protected $table = 'b0514_record';

    protected $fillable = ['field_code', 'crop_name', 'irrigated', 'quantity_count', 'tax_amount', 'renewal_on'];

    protected $casts = ['irrigated' => 'boolean', 'tax_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
