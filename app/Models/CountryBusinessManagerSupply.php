<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryBusinessManagerSupply extends Model
{
    protected $table = 'b0952_supply';

    protected $fillable = ['supplier_name', 'item_name', 'lead_days', 'next_delivery', 'preferred', 'warehouse_name'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
