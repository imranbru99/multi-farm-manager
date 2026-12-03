<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiFarmManagerParty extends Model
{
    protected $table = 'b0514_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'window_start', 'window_end', 'sequence_no'];

    protected $casts = ['credit_ok' => 'boolean', 'window_start' => 'datetime', 'window_end' => 'datetime'];
}
