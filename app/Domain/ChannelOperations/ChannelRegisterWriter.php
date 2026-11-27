<?php

namespace App\Domain\ChannelOperations;

use App\Models\Channel;
use App\Models\ChannelChangeRecord;
use App\Models\ChannelLink;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ChannelRegisterWriter
{
    public function save(array $attributes, ?Channel $channel = null, ?User $actor = null): Channel
    {
        return DB::transaction(function () use ($attributes, $channel, $actor) {
            $before = $channel ? $this->snapshot($channel) : null;
            $channelData = Arr::except($attributes, ['primary_url', 'link_is_active']);
            $channel = $channel ? tap($channel)->update($channelData) : Channel::create($channelData);
            $this->savePrimaryLink($channel, $attributes);
            $after = $this->snapshot($channel->refresh());

            if ($before !== $after) {
                ChannelChangeRecord::query()->create([
                    'channel_id' => $channel->id,
                    'actor_id' => $actor?->id,
                    'action' => $before ? 'updated' : 'created',
                    'before' => $before,
                    'after' => $after,
                ]);
            }

            return $channel;
        });
    }

    private function savePrimaryLink(Channel $channel, array $attributes): void
    {
        $url = $attributes['primary_url'] ?? null;

        if (blank($url)) {
            return;
        }

        ChannelLink::query()->updateOrCreate(
            ['channel_id' => $channel->id, 'is_primary' => true],
            ['url' => $url, 'purpose' => 'primary', 'is_active' => $attributes['link_is_active'] ?? true, 'verified_at' => now()],
        );
    }

    private function snapshot(Channel $channel): array
    {
        $link = ChannelLink::query()->where('channel_id', $channel->id)->where('is_primary', true)->first();

        return [
            ...$channel->only(['telegram_chat_id', 'username', 'title', 'slug', 'summary', 'description', 'locale', 'country_id', 'category_id', 'city', 'owner_type', 'status', 'is_featured', 'feature_order']),
            'primary_url' => $link?->url,
            'link_is_active' => $link?->is_active,
        ];
    }
}
