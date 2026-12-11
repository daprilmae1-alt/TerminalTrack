<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /** Get all settings as ['key' => 'value'], optionally only keys starting with $prefix. */
    public static function allAsArray(?string $prefix = null): array
    {
        $query = static::query();

        if ($prefix) {
            $query->where('key', 'like', $prefix . '%');
        }

        return $query->pluck('value', 'key')->all();
    }

    /** Save many key/value pairs at once. */
    public static function setMany(array $data): void
    {
        foreach ($data as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}