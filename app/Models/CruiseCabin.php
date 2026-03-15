<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CruiseCabin extends Model
{
    protected $guarded = [];

    public function cruise(): BelongsTo
    {
        return $this->belongsTo(Cruise::class);
    }

    public function getLocalizedNameAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_vi;
    }

    public function getLocalizedBedAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"bed_{$locale}"} ?? $this->bed_vi;
    }

    public function getLocalizedDescAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"desc_{$locale}"} ?? $this->desc_vi;
    }
}
