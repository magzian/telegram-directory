<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\CollectChannelMetrics;
use App\Models\Channel;
use Illuminate\Http\RedirectResponse;

class ChannelMetricCollectionController extends Controller
{
    public function store(Channel $channel): RedirectResponse
    {
        if (! config('services.directory.telegram_collection.enabled')) {
            return to_route('admin.channels.edit', $channel)->with('error', 'Telegram collection is disabled until approved credentials and an adapter are configured.');
        }

        if ($channel->telegramIntegrationReadiness?->status !== 'ready') {
            return to_route('admin.channels.edit', $channel)->with('error', 'Record a ready Telegram integration before queuing collection.');
        }

        CollectChannelMetrics::dispatch($channel)->onQueue(config('services.directory.telegram_collection.queue'));

        return to_route('admin.channels.edit', $channel)->with('success', 'Channel metric collection queued.');
    }
}
