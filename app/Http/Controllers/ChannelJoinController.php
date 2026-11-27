<?php

namespace App\Http\Controllers;

use App\Models\Channel;
use App\Models\ClickEventAggregate;
use Illuminate\Http\RedirectResponse;

class ChannelJoinController extends Controller
{
    public function __invoke(Channel $channel): RedirectResponse
    {
        abort_unless($channel->status === 'live', 404);
        $link = $channel->links()->where('is_primary', true)->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))->firstOrFail();

        ClickEventAggregate::query()->updateOrCreate([
            'event_date' => today(), 'channel_id' => $channel->id, 'country_id' => $channel->country_id,
            'event_type' => 'channel_join_click', 'placement' => 'directory', 'campaign' => '',
        ], ['count' => 0])->increment('count');

        return redirect()->away($link->url);
    }
}
