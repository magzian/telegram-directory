<?php

namespace App\Domain\ChannelOperations;

use App\Models\Channel;
use App\Models\ChannelLink;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ChannelRegisterWriter
{
    public function __construct(private ChannelChangeAuditor $auditor) {}

    public function save(array $attributes, ?Channel $channel = null, ?User $actor = null): Channel
    {
        return DB::transaction(function () use ($attributes, $channel, $actor) {
            $before = $channel ? $this->auditor->snapshot($channel) : null;
            $channelData = Arr::except($attributes, ['primary_url', 'link_is_active']);
            $channel = $channel ? tap($channel)->update($channelData) : Channel::create($channelData);
            $this->savePrimaryLink($channel, $attributes);
            $this->auditor->record($channel, $before ? 'updated' : 'created', $before, $actor);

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
}
