<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class BedroomLayout extends Model
{
    use HasTranslations;

    protected $guarded = [];

    public array $translatable = ['label', 'bed_config'];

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
}
