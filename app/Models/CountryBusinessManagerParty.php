<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryBusinessManagerParty extends Model
{
    protected $table = 'b0952_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'due_on', 'priority_band', 'handler_name'];

    protected $casts = ['due_on' => 'date'];
}
