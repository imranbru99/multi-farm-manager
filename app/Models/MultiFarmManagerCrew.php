<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiFarmManagerCrew extends Model
{
    protected $table = 'b0514_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'hours_week', 'active_crew', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
