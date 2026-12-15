<?php

namespace App\Models;

use Database\Factories\TelegramPostTemplateFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TelegramPostTemplate extends Model
{
    /** @use HasFactory<TelegramPostTemplateFactory> */
    use HasFactory;

    protected $fillable = ['author_id', 'approved_by', 'name', 'body', 'cta_url', 'button_label', 'media_path', 'media_type', 'media_name', 'status', 'reviewed_at'];

    protected function casts(): array
    {
        return ['reviewed_at' => 'datetime'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function campaigns(): BelongsToMany
    {
        return $this->belongsToMany(TelegramPostCampaign::class, 'telegram_post_campaign_template');
    }
}
