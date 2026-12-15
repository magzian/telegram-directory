<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChannelInviteLink extends Model
{
    protected $fillable = ['channel_id', 'code', 'url', 'source', 'campaign', 'is_active', 'is_default', 'starts_at', 'ends_at', 'verified_at', 'notes'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'is_default' => 'boolean', 'starts_at' => 'datetime', 'ends_at' => 'datetime', 'verified_at' => 'datetime'];
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class);
    }

    public function scopeAvailable(Builder $query): void
    {
        $query->where('is_active', true)
            ->whereNotNull('verified_at')
            ->where(fn (Builder $query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()));
    }
}
