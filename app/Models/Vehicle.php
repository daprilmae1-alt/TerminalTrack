<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $guarded = [];

    /** Statuses that count as an "active unit" on the dashboard. */
    public const ACTIVE = ['active', 'on_trip', 'loading', 'on_queue'];

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }
}
