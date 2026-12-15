<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChannelLink extends Model
{
    protected $fillable = ['channel_id', 'url', 'purpose', 'invite_source', 'is_primary', 'is_active', 'expires_at', 'verified_at', 'last_checked_at', 'last_check_status'];

    protected function casts(): array
    {
        return ['is_primary' => 'boolean', 'is_active' => 'boolean', 'expires_at' => 'datetime', 'verified_at' => 'datetime', 'last_checked_at' => 'datetime'];
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class);
    }

    public function availabilityStatus(): string
    {
        if (! $this->is_active) {
            return 'inactive';
        }

        return $this->expires_at?->isPast() ? 'expired' : 'active';
    }
}
