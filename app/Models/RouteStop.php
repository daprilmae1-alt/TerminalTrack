<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class RouteStop extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    public function route(): BelongsTo { return $this->belongsTo(BusRoute::class, 'bus_route_id'); }
    public function fares(): HasMany { return $this->hasMany(Fare::class); }
}
