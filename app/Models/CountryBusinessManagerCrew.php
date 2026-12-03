<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryBusinessManagerCrew extends Model
{
    protected $table = 'b0952_crew';

    protected $fillable = ['crew_name', 'role_title', 'phone_no', 'hired_on', 'overtime_ok', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
