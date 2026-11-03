<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeCollection extends Model
{
    protected $guarded = [];

    protected $casts = ['collected_on' => 'date', 'amount' => 'decimal:2'];
}
