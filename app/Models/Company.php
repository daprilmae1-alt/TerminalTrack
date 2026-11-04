<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Company extends Model
{
    protected $guarded = [];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function vehicles(): HasMany { return $this->hasMany(Vehicle::class); }
    public function personnel(): HasMany { return $this->hasMany(Personnel::class); }
    public function assignments(): HasMany { return $this->hasMany(Assignment::class); }
    public function trips(): HasMany { return $this->hasMany(Trip::class); }
    public function transactions(): HasMany { return $this->hasMany(Transaction::class); }

    public function isActive(): bool { return $this->status === 'Active'; }

    /** Money from completed ticket-sales records on a given day. */
    public function salesOn($day): float
    {
        return (float) $this->transactions()->where('type', 'Ticket Sales')->where('status', 'Completed')->whereDate('occurred_at', $day)->sum('amount');
    }

    /** Terminal fees recorded on a given day (paid or not). */
    public function feesOn($day): float
    {
        return (float) $this->transactions()->where('type', 'Fees')->whereDate('occurred_at', $day)->sum('amount');
    }

    /** Terminal fees still owed to the terminal (settled by the admin). */
    public function feesOwed(): float
    {
        return (float) $this->transactions()->where('type', 'Fees')->where('status', 'Pending')->sum('amount');
    }

    /** Passenger bookings made on this company's trips on a given day (cancelled ones excluded). */
    public function ticketsSoldOn($day): int
    {
        return Booking::whereHas('trip', fn ($q) => $q->where('company_id', $this->id))
            ->whereDate('created_at', $day)->where('status', '!=', 'Cancelled')->count();
    }
}
