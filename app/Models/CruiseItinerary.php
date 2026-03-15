<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CruiseItinerary extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'items_vi' => 'array',
            'items_en' => 'array',
        ];
    }

    public function cruise(): BelongsTo
    {
        return $this->belongsTo(Cruise::class);
    }

    public function getLocalizedTitleAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"title_{$locale}"} ?? $this->title_vi;
    }

    public function getLocalizedItemsAttribute(): ?array
    {
        $locale = app()->getLocale();
        return $this->{"items_{$locale}"} ?? $this->items_vi;
    }
}
