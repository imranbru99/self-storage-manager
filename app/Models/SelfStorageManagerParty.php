<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SelfStorageManagerParty extends Model
{
    protected $table = 'b0876_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'open_balance', 'account_note', 'balance_due'];

    protected $casts = ['open_balance' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
