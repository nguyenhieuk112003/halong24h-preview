<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Carousel extends Model
{
    use HasTranslations;

    protected $guarded = [];

    public array $translatable = ['title', 'subtitle'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
