<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Cruise extends Model
{
    use HasTranslations;

    protected $guarded = [];

    public array $translatable = ['desc', 'long_desc', 'route', 'highlights', 'amenities', 'includes', 'excludes'];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'highlights' => 'array',
            'amenities' => 'array',
            'includes' => 'array',
            'excludes' => 'array',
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

}
