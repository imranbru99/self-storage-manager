<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SelfStorageManagerCash extends Model
{
    protected $table = 'b0876_cash';

    protected $fillable = ['currency_code', 'money_note', 'net_amount', 'tax_amount', 'paid_amount', 'money_state'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
