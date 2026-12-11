<?php

namespace App\Models;

use App\Models\Concerns\OwnedByCompany;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use OwnedByCompany;

    protected $table = 'staff';
    protected $guarded = [];

    public function route()
    {
        return $this->belongsTo(TerminalRoute::class, 'terminal_route_id');
    }

    public function assignment()
    {
        return $this->hasOne(Assignment::class)->latestOfMany();
    }
}
