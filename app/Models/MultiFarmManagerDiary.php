<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiFarmManagerDiary extends Model
{
    protected $table = 'b0514_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'attachment_ref', 'minutes_spent', 'next_step'];

    protected $casts = ['happened_at' => 'datetime'];
}
