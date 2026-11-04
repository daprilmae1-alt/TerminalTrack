<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fare extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    public function stop(): BelongsTo { return $this->belongsTo(RouteStop::class, 'route_stop_id'); }
}
