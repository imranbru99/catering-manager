<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringManagerSupply extends Model
{
    protected $table = 'b0114_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'preferred', 'min_order', 'warehouse_name', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
