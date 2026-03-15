<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Feature extends Model
{
    protected $guarded = [];

    public function rooms(): BelongsToMany
    {
        return $this->belongsToMany(Room::class, 'room_features')
            ->withTimestamps();
    }

    public function getLocalizedNameAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_vi;
    }
}
