<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $guarded = [];

    public function getLocalizedRoleAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->{"role_{$locale}"} ?? $this->role_vi;
    }
}
