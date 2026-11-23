<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChannelMetricSnapshot extends Model
{
    protected $fillable = ['channel_id', 'observed_at', 'subscriber_count', 'post_count', 'source', 'sync_status'];

    protected function casts(): array
    {
        return ['observed_at' => 'datetime'];
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class);
    }
}
