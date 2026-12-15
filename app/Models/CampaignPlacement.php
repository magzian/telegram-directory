<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignPlacement extends Model
{
    protected $fillable = ['country_id', 'name', 'destination_url', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'placement', 'owner_team', 'starts_at', 'ends_at', 'validation_status', 'validated_at', 'is_active', 'notes'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'validated_at' => 'datetime', 'is_active' => 'boolean'];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function trackedUrl(): string
    {
        return url()->query($this->destination_url, [
            'utm_source' => $this->utm_source,
            'utm_medium' => $this->utm_medium,
            'utm_campaign' => $this->utm_campaign,
            'utm_content' => $this->utm_content,
            'directory_country' => $this->country?->iso_code,
            'directory_placement' => $this->placement,
        ]);
    }

    public function isAvailableForRedirect(): bool
    {
        return $this->is_active
            && $this->validation_status === 'verified'
            && ($this->starts_at === null || $this->starts_at->lte(now()))
            && ($this->ends_at === null || $this->ends_at->isFuture());
    }
}
