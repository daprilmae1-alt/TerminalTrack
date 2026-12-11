<?php

namespace App\Models;

use App\Models\Concerns\OwnedByCompany;
use Illuminate\Database\Eloquent\Model;

class SalesRecord extends Model
{
    use OwnedByCompany;

    protected $guarded = [];
    protected $casts = ['recorded_at' => 'datetime', 'amount' => 'float'];

    public function route()   { return $this->belongsTo(TerminalRoute::class, 'terminal_route_id'); }
    public function vehicle() { return $this->belongsTo(Vehicle::class); }
}
