<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MoneyAim extends Model
{
    protected $table = 'money_aims';

    protected $fillable = ['aim', 'amount', 'by_date', 'habit', 'on_track'];

    protected $casts = ['amount' => 'decimal:2', 'by_date' => 'date', 'on_track' => 'boolean'];
}
