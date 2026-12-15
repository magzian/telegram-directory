<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChannelMetricSnapshotRequest;
use App\Models\Channel;
use Illuminate\Http\RedirectResponse;

class ChannelMetricSnapshotController extends Controller
{
    public function store(ChannelMetricSnapshotRequest $request, Channel $channel): RedirectResponse
    {
        $channel->snapshots()->create([...$request->validated(), 'observed_at' => now()]);

        return to_route('admin.channels.edit', $channel)->with('success', 'Channel metric snapshot recorded.');
    }
}
