<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Room extends Model
{
    use SoftDeletes, HasSlug;

    protected $guarded = [];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name_vi')
            ->saveSlugsTo('slug');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ── BelongsTo ──

    public function propertyType(): BelongsTo
    {
        return $this->belongsTo(PropertyType::class);
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function viewType(): BelongsTo
    {
        return $this->belongsTo(ViewType::class);
    }

    // ── HasMany ──

    public function images(): HasMany
    {
        return $this->hasMany(RoomImage::class)->orderBy('sort_order');
    }

    public function bedroomLayouts(): HasMany
    {
        return $this->hasMany(BedroomLayout::class)->orderBy('sort_order');
    }

    public function calendars(): HasMany
    {
        return $this->hasMany(RoomCalendar::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // ── BelongsToMany ──

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class, 'room_amenities')
            ->withPivot('is_free', 'note');
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class, 'room_features');
    }

    public function paidServices(): BelongsToMany
    {
        return $this->belongsToMany(PaidService::class, 'room_paid_services')
            ->withPivot('price_override_min', 'price_override_max', 'note');
    }

    // ── Accessors ──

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
