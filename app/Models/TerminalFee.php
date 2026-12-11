<?php

namespace App\Models;

use App\Models\Concerns\OwnedByCompany;
use Illuminate\Database\Eloquent\Model;

class TerminalFee extends Model
{
    use OwnedByCompany;   // same company scoping as the Vehicle model

    protected $guarded = [];

    protected $casts = [
        'fee_date' => 'datetime',
        'amount'   => 'decimal:2',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}