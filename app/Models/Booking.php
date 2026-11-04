<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $guarded = [];
    protected $casts = ['boarded_at' => 'datetime'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function trip(): BelongsTo { return $this->belongsTo(Trip::class); }
}
