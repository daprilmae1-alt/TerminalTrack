<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    public const STATUSES = ['inactive', 'pending', 'active', 'suspended'];

    protected $fillable = [
        'user_id', 'name', 'contact_person', 'contact_number', 'address', 'status',
    ];

    /** Ang login account sa company (naa ang email ug password didto). */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function scopeSearch($query, ?string $term)
    {
        return $query->when($term, function ($q, $term) {
            $q->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('contact_person', 'like', "%{$term}%")
                  ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$term}%"));
            });
        });
    }

    public function scopeStatus($query, ?string $status)
    {
        return $query->when($status, fn ($q, $s) => $q->where('status', $s));
    }
}
