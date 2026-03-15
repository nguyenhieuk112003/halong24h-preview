<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BedroomLayout extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'has_ensuite' => 'boolean',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function getLocalizedLabelAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"label_{$locale}"} ?? $this->label_vi;
    }

    public function getLocalizedBedConfigAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"bed_config_{$locale}"} ?? $this->bed_config_vi;
    }
}
