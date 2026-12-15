<?php

namespace App\Http\Controllers;

use App\Models\Channel;
use App\Models\ChannelInviteLink;
use App\Models\ClickEventAggregate;
use Illuminate\Http\RedirectResponse;

class ChannelJoinController extends Controller
{
    public function __invoke(Channel $channel, ?ChannelInviteLink $inviteLink = null): RedirectResponse
    {
        abort_unless($channel->status === 'live', 404);
        $inviteLink ??= $channel->inviteLinks()->available()->where('is_default', true)->first();
        $link = $inviteLink ?? $channel->links()->where('is_primary', true)->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))->firstOrFail();

        if ($inviteLink !== null) {
            abort_unless($inviteLink->channel_id === $channel->id && $inviteLink->is_active && $inviteLink->verified_at !== null, 404);
            abort_unless($inviteLink->starts_at === null || $inviteLink->starts_at->lte(now()), 404);
            abort_unless($inviteLink->ends_at === null || $inviteLink->ends_at->isFuture(), 404);
        }

        ClickEventAggregate::query()->updateOrCreate([
            'event_date' => today(), 'channel_id' => $channel->id, 'country_id' => $channel->country_id,
            'event_type' => 'channel_join_click', 'placement' => $inviteLink?->source ?? 'directory', 'campaign' => $inviteLink?->campaign ?? '',
        ], ['count' => 0])->increment('count');

        return redirect()->away($link->url);
    }
}
