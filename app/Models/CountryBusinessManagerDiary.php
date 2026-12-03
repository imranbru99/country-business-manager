<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryBusinessManagerDiary extends Model
{
    protected $table = 'b0952_diary';

    protected $fillable = ['entry_title', 'happened_on', 'closed_flag', 'entry_body', 'attachment_ref', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
