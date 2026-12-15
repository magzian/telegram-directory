<?php

namespace App\Domain\ChannelOperations;

use App\Models\Channel;
use App\Models\ChannelChangeRecord;
use App\Models\ChannelLink;
use App\Models\User;

class ChannelChangeAuditor
{
    public function snapshot(Channel $channel): array
    {
        $link = ChannelLink::query()->where('channel_id', $channel->id)->where('is_primary', true)->first();

        return [
            ...$channel->only(['telegram_chat_id', 'username', 'title', 'slug', 'summary', 'description', 'locale', 'country_id', 'category_id', 'city', 'owner_type', 'status', 'is_featured', 'feature_order', 'featured_starts_at', 'featured_ends_at']),
            'primary_url' => $link?->url,
            'link_is_active' => $link?->is_active,
        ];
    }

    public function record(Channel $channel, string $action, ?array $before, ?User $actor): void
    {
        $after = $this->snapshot($channel->refresh());

        if ($before === $after) {
            return;
        }

        ChannelChangeRecord::query()->create([
            'channel_id' => $channel->id,
            'actor_id' => $actor?->id,
            'action' => $action,
            'before' => $before,
            'after' => $after,
        ]);
    }
}
