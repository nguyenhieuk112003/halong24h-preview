<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cruise extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'highlights_vi' => 'array',
            'highlights_en' => 'array',
            'amenities_vi' => 'array',
            'amenities_en' => 'array',
            'includes_vi' => 'array',
            'includes_en' => 'array',
            'excludes_vi' => 'array',
            'excludes_en' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ── HasMany ──

    public function cabins(): HasMany
    {
        return $this->hasMany(CruiseCabin::class)->orderBy('sort_order');
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(CruiseItinerary::class)->orderBy('sort_order');
    }

    // ── Accessors ──

    public function getLocalizedDescAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"desc_{$locale}"} ?? $this->desc_vi;
    }

    public function getLocalizedLongDescAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"long_desc_{$locale}"} ?? $this->long_desc_vi;
    }

    public function getLocalizedRouteAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"route_{$locale}"} ?? $this->route_vi;
    }

    public function getLocalizedHighlightsAttribute(): ?array
    {
        $locale = app()->getLocale();
        return $this->{"highlights_{$locale}"} ?? $this->highlights_vi;
    }

    public function getLocalizedAmenitiesAttribute(): ?array
    {
        $locale = app()->getLocale();
        return $this->{"amenities_{$locale}"} ?? $this->amenities_vi;
    }
}
