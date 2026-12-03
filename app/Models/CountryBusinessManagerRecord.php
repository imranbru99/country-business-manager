<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryBusinessManagerRecord extends Model
{
    protected $table = 'b0952_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'desk_note', 'reference_code', 'source_name'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date'];
}
