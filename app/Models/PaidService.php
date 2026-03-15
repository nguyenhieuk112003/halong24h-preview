<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PaidService extends Model
{
    protected $guarded = [];

    public function rooms(): BelongsToMany
    {
        return $this->belongsToMany(Room::class, 'room_paid_services')
            ->withPivot('price_override_min', 'price_override_max', 'note')
            ->withTimestamps();
    }

    public function getLocalizedNameAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_vi;
    }

    public function getLocalizedDescriptionAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"description_{$locale}"} ?? $this->description_vi;
    }
}
