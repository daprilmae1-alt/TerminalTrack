<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait OwnedByCompany
{
    /** Only rows that belong to the logged-in company account. */
    public function scopeOwned(Builder $query): Builder
    {
        return $query->where($this->getTable() . '.user_id', auth()->id());
    }
}
