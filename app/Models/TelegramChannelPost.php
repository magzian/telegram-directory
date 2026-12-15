<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TelegramChannelPost extends Model
{
    protected $fillable = ['telegram_post_template_id', 'telegram_post_campaign_id', 'channel_id', 'author_id', 'approved_by', 'body', 'cta_url', 'button_label', 'media_path', 'media_type', 'media_name', 'status', 'scheduled_at', 'published_at', 'telegram_message_id', 'failure_code', 'failure_message'];

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime', 'published_at' => 'datetime'];
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(TelegramPostTemplate::class, 'telegram_post_template_id');
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(TelegramPostCampaign::class, 'telegram_post_campaign_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function messageText(): string
    {
        return trim(implode("\n\n", array_filter([$this->body, $this->button_label ? null : $this->cta_url])));
    }
}
