<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class CruiseCabin extends Model
{
    use HasTranslations;

    protected $guarded = [];

    public array $translatable = ['name', 'bed', 'desc'];

    public function cruise(): BelongsTo
    {
        return $this->belongsTo(Cruise::class);
    }
}
