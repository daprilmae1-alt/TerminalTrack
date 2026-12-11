<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $guarded = [];

    protected $casts = [
        'notify_trips'      => 'boolean',
        'notify_unassigned' => 'boolean',
        'notify_daily'      => 'boolean',
        'include_fees'      => 'boolean',
        'rows_per_page'     => 'integer',
    ];

    /** Get (or create with defaults) the settings row of a company. */
    public static function forUser(int $userId): self
    {
        return static::firstOrCreate(['user_id' => $userId])->refresh();
    }
}