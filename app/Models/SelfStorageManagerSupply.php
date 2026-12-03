<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SelfStorageManagerSupply extends Model
{
    protected $table = 'b0876_supply';

    protected $fillable = ['warehouse_name', 'currency_code', 'last_cost', 'next_delivery', 'min_order', 'contract_until'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'contract_until' => 'date'];
}
