<?php

namespace App\Models;

use App\Models\Concerns\OwnedByCompany;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use OwnedByCompany;

    protected $guarded = [];

    public const ACTIVE = ['active', 'on_trip', 'loading', 'on_queue'];

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}