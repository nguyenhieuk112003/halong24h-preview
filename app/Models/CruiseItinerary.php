<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class CruiseItinerary extends Model
{
    use HasTranslations;

    protected $guarded = [];

    public array $translatable = ['title', 'items'];

    protected function casts(): array
    {
        return [
            'items' => 'array',
        ];
    }

    public function cruise(): BelongsTo
    {
        return $this->belongsTo(Cruise::class);
    }
}
