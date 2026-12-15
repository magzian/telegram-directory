<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TelegramChannelPost extends Model
{
    protected $fillable = ['channel_id', 'author_id', 'approved_by', 'body', 'cta_url', 'status', 'scheduled_at', 'published_at', 'telegram_message_id', 'failure_code', 'failure_message'];

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime', 'published_at' => 'datetime'];
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class);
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
        return trim(implode("\n\n", array_filter([$this->body, $this->cta_url])));
    }
}
