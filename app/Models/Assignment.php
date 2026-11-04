<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assignment extends Model
{
    protected $guarded = [];

    public function personnel(): BelongsTo { return $this->belongsTo(Personnel::class); }
    public function vehicle(): BelongsTo { return $this->belongsTo(Vehicle::class); }
    public function route(): BelongsTo { return $this->belongsTo(BusRoute::class, 'bus_route_id'); }
}
