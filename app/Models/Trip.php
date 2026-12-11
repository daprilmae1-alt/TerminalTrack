<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    protected $guarded = [];

    protected $casts = ['trip_date' => 'date'];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function fareFor()
    {
        return $this->fare !== null && $this->fare !== '' ? (float) $this->fare : null;
    }
}
