<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $guarded = [];
    protected $casts = ['occurred_at' => 'datetime', 'amount' => 'float'];

    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function route(): BelongsTo { return $this->belongsTo(BusRoute::class, 'bus_route_id'); }
    public function vehicle(): BelongsTo { return $this->belongsTo(Vehicle::class); }
}
