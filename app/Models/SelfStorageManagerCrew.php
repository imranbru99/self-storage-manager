<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SelfStorageManagerCrew extends Model
{
    protected $table = 'b0876_crew';

    protected $fillable = ['phone_no', 'hired_on', 'skill_name', 'review_on', 'overtime_ok', 'crew_note'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
