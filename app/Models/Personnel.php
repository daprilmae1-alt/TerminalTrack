<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Personnel extends Model
{
    protected $table = 'personnel';
    protected $guarded = [];

    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function route(): BelongsTo { return $this->belongsTo(BusRoute::class, 'bus_route_id'); }
    public function assignments(): HasMany { return $this->hasMany(Assignment::class); }
}
