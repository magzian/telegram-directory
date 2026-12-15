<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Channel extends Model
{
    protected $fillable = ['telegram_chat_id', 'username', 'title', 'slug', 'summary', 'description', 'locale', 'country_id', 'category_id', 'city', 'owner_type', 'status', 'is_featured', 'feature_order', 'featured_starts_at', 'featured_ends_at', 'last_verified_at'];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'featured_starts_at' => 'datetime', 'featured_ends_at' => 'datetime', 'last_verified_at' => 'datetime'];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function links(): HasMany
    {
        return $this->hasMany(ChannelLink::class);
    }

    public function inviteLinks(): HasMany
    {
        return $this->hasMany(ChannelInviteLink::class);
    }

    public function partnerSubmission(): HasOne
    {
        return $this->hasOne(PartnerListingSubmission::class);
    }

    public function partnerAgreements(): HasMany
    {
        return $this->hasMany(PartnerCrossPromotionAgreement::class);
    }

    public function snapshots(): HasMany
    {
        return $this->hasMany(ChannelMetricSnapshot::class);
    }

    public function latestMetricSnapshot(): HasOne
    {
        return $this->hasOne(ChannelMetricSnapshot::class)->latestOfMany('observed_at');
    }

    public function syncRuns(): HasMany
    {
        return $this->hasMany(ChannelSyncRun::class);
    }

    public function latestSyncRun(): HasOne
    {
        return $this->hasOne(ChannelSyncRun::class)->latestOfMany('started_at');
    }

    public function telegramIntegrationReadiness(): HasOne
    {
        return $this->hasOne(TelegramIntegrationReadiness::class);
    }

    public function telegramPosts(): HasMany
    {
        return $this->hasMany(TelegramChannelPost::class);
    }

    public function changeRecords(): HasMany
    {
        return $this->hasMany(ChannelChangeRecord::class);
    }

    public function scopeLive(Builder $query): void
    {
        $query->where('status', 'live');
    }

    public function scopePublicFeatured(Builder $query): void
    {
        $query->where('is_featured', true)->where(function (Builder $query): void {
            $query->where('owner_type', 'exotic')
                ->orWhere(fn (Builder $query) => $query->where('owner_type', 'partner')
                    ->whereNotNull('featured_starts_at')
                    ->whereNotNull('featured_ends_at')
                    ->where('featured_starts_at', '<=', now())
                    ->where('featured_ends_at', '>', now()));
        });
    }

    public function isFeatureActive(): bool
    {
        if (! $this->is_featured) {
            return false;
        }

        if ($this->owner_type === 'exotic') {
            return true;
        }

        return $this->featured_starts_at?->lte(now()) && $this->featured_ends_at?->isFuture();
    }

    public function primaryLink(): ?ChannelLink
    {
        return $this->links->firstWhere('is_primary', true);
    }
}
