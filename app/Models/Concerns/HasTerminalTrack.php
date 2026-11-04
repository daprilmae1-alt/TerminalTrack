<?php

namespace App\Models\Concerns;

use App\Models\{Booking, Company, Complaint, LostItem};
use Illuminate\Database\Eloquent\Relations\{HasMany, HasOne};

/**
 * Add to YOUR existing User model:   use \App\Models\Concerns\HasTerminalTrack;
 * Needs these users columns: role, phone, gender, date_of_birth, settings (the migration adds the missing ones).
 * role values used here: 'user' (passenger) and 'company'. Any other value (e.g. 'admin') is left alone.
 */
trait HasTerminalTrack
{
    public function isCompany(): bool { return $this->role === 'company'; }
    public function isPassenger(): bool { return $this->role === 'user'; }

    /** Label under the name in the top bar. */
    public function roleLabel(): string
    {
        return ['admin' => 'Administrator', 'company' => 'Company', 'user' => 'Passenger'][$this->role] ?? ucfirst((string) $this->role);
    }

    /** Named route of this account's landing page (null = not a company/passenger account). */
    public function homeRoute(): ?string
    {
        return ['company' => 'company.dashboard', 'user' => 'user.dashboard'][$this->role] ?? null;
    }

    /** Passenger settings (stored as JSON in users.settings). */
    public function setting(string $key, $default = null)
    {
        $defaults = ['booking_updates' => true, 'announcements' => true, 'promotions' => false, 'two_factor' => true,
                     'theme' => 'light', 'language' => 'English (US)', 'timezone' => '(GMT+8) Philippines'];

        return array_merge($defaults, (array) ($this->settings ?? []))[$key] ?? $default;
    }

    public function company(): HasOne { return $this->hasOne(Company::class); }
    public function bookings(): HasMany { return $this->hasMany(Booking::class); }
    public function complaints(): HasMany { return $this->hasMany(Complaint::class); }
    public function lostItems(): HasMany { return $this->hasMany(LostItem::class); }
}
