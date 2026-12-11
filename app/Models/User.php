<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'google_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'birth_date'        => 'date',
            'password'          => 'hashed',
        ];
    }

    public function tickets()    { return $this->hasMany(Ticket::class); }
    public function complaints() { return $this->hasMany(Complaint::class); }
    public function lostItems()  { return $this->hasMany(LostItem::class); }

    /** Ang company nga gipanag-iya sa kani nga user (companies.user_id). */
    public function company(): HasOne
    {
        return $this->hasOne(Company::class);
    }
}