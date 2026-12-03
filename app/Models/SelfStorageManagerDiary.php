<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SelfStorageManagerDiary extends Model
{
    protected $table = 'b0876_diary';

    protected $fillable = ['location_name', 'severity', 'minutes_spent', 'cost_impact', 'next_step', 'diary_note'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
