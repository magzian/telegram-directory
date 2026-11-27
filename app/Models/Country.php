<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    protected $fillable = ['name', 'iso_code', 'slug', 'default_locale', 'supported_locales', 'seo_state', 'is_active'];

    protected function casts(): array
    {
        return ['supported_locales' => 'array', 'is_active' => 'boolean'];
    }

    public function channels(): HasMany
    {
        return $this->hasMany(Channel::class);
    }

    public function contents(): HasMany
    {
        return $this->hasMany(CountryContent::class);
    }
}
