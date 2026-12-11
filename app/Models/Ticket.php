<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $guarded = [];

    protected $casts = [
        'issued_at' => 'datetime',
        'cancelled_at'   => 'datetime',
        'refunded_at'    => 'datetime',
    ];

    /** Columns that, when filled, mean the passenger paid through GCash. */
    private const GCASH_HINTS = ['gcash_reference', 'gcash_ref', 'gcash_ref_no', 'gcash_number', 'gcash_name', 'reference_no', 'payment_proof'];

    /** payment_status values that count as paid. */
    private const PAID_VALUES = ['paid', 'verified', 'approved', 'completed'];

    public function user() { return $this->belongsTo(User::class); }
    public function trip() { return $this->belongsTo(Trip::class); }

    /** 'gcash' or 'cash' — usage: $ticket->pay_method */
    public function getPayMethodAttribute(): string
    {
        $m = strtolower(trim((string) ($this->attributes['payment_method'] ?? '')));
        if ($m !== '') {
            return str_contains($m, 'gcash') ? 'gcash' : 'cash';
        }

        foreach (self::GCASH_HINTS as $col) {
            if (!empty($this->attributes[$col] ?? null)) {
                return 'gcash';
            }
        }

        return 'cash';
    }

    /** true when paid — usage: $ticket->is_paid */
    public function getIsPaidAttribute(): bool
    {
        $s = strtolower(trim((string) ($this->attributes['payment_status'] ?? '')));
        if ($s !== '') {
            return in_array($s, self::PAID_VALUES, true);
        }

        // No status saved yet: GCash is paid online, cash is paid at the counter.
        return $this->pay_method === 'gcash';
    }

    /** Ticket price — usage: $ticket->price */
    public function getPriceAttribute(): float
    {
        return (float) ($this->amount ?? $this->trip?->fare ?? 0);
    }
}
