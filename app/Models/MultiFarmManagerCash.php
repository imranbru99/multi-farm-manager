<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiFarmManagerCash extends Model
{
    protected $table = 'b0514_cash';

    protected $fillable = ['money_title', 'payer_name', 'reference_code', 'chase_on', 'approved_flag', 'money_note'];

    protected $casts = ['chase_on' => 'date', 'approved_flag' => 'boolean'];
}
