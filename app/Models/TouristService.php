<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class TouristService extends Model
{
    use HasTranslations;

    protected $guarded = [];

    public array $translatable = ['name', 'desc', 'highlights', 'category'];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'is_combo' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
