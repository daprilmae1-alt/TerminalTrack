<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasManyThrough};

class BusRoute extends Model
{
    protected $guarded = [];

    public function trips(): HasMany { return $this->hasMany(Trip::class); }
    public function bookings(): HasManyThrough { return $this->hasManyThrough(Booking::class, Trip::class); }
    public function stopList(): HasMany { return $this->hasMany(RouteStop::class)->orderBy('sort'); }
    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
}
