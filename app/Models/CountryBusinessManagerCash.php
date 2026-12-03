<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryBusinessManagerCash extends Model
{
    protected $table = 'b0952_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'paid_amount', 'receipt_sent', 'late_fee'];

    protected $casts = ['due_on' => 'date', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
