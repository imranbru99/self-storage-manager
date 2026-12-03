<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SelfStorageManagerRecord extends Model
{
    protected $table = 'b0876_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'desk_note', 'priority_band', 'money_amount'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'money_amount' => 'decimal:2'];
}
