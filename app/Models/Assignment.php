<?php

namespace App\Models;

use App\Models\Concerns\OwnedByCompany;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use OwnedByCompany;

    protected $guarded = [];

    public function staff()   { return $this->belongsTo(Staff::class); }
    public function vehicle() { return $this->belongsTo(Vehicle::class); }
    public function route()   { return $this->belongsTo(TerminalRoute::class, 'terminal_route_id'); }
}
