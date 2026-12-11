<?php

namespace App\Models;

use App\Models\Concerns\OwnedByCompany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class TerminalRoute extends Model
{
    use OwnedByCompany;

    protected $table = 'terminal_routes';
    protected $guarded = [];

    public function stops()
    {
        return $this->hasMany(RouteStop::class)->orderBy('position');
    }

    protected function name(): Attribute
    {
        return Attribute::get(fn () => $this->origin . ' – ' . $this->destination);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
