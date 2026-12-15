<?php

namespace App\Models;

use Database\Factories\TelegramPostCampaignFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TelegramPostCampaign extends Model
{
    /** @use HasFactory<TelegramPostCampaignFactory> */
    use HasFactory;

    protected $fillable = ['author_id', 'approved_by', 'name', 'status', 'interval_minutes', 'starts_at', 'ends_at', 'next_run_at', 'last_dispatched_at'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'next_run_at' => 'datetime', 'last_dispatched_at' => 'datetime'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function channels(): BelongsToMany
    {
        return $this->belongsToMany(Channel::class, 'telegram_post_campaign_channels');
    }

    public function templates(): BelongsToMany
    {
        return $this->belongsToMany(TelegramPostTemplate::class, 'telegram_post_campaign_template');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(TelegramChannelPost::class);
    }
}
