<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TouristService extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'highlights_vi' => 'array',
            'highlights_en' => 'array',
            'is_combo' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ── Accessors ──

    public function getLocalizedNameAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"name_{$locale}"} ?? $this->name_vi;
    }

    public function getLocalizedDescAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"desc_{$locale}"} ?? $this->desc_vi;
    }

    public function getLocalizedHighlightsAttribute(): ?array
    {
        $locale = app()->getLocale();
        return $this->{"highlights_{$locale}"} ?? $this->highlights_vi;
    }

    public function getLocalizedCategoryAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"category_{$locale}"} ?? $this->category_vi;
    }
}
