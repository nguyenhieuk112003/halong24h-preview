<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getLocalizedTitleAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"title_{$locale}"} ?? $this->title_vi;
    }

    public function getLocalizedContentAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"content_{$locale}"} ?? $this->content_vi;
    }

    public function getLocalizedMetaTitleAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"meta_title_{$locale}"} ?? $this->meta_title_vi;
    }

    public function getLocalizedMetaDescriptionAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"meta_description_{$locale}"} ?? $this->meta_description_vi;
    }
}
