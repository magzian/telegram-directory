<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CountryContent extends Model
{
    protected $fillable = ['country_id', 'locale', 'meta_title', 'meta_description', 'intro', 'review_state', 'published_at'];

    protected function casts(): array
    {
        return ['faqs' => 'array', 'published_at' => 'datetime'];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
