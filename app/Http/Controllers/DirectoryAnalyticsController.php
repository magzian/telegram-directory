<?php

namespace App\Http\Controllers;

use App\Models\Channel;
use App\Models\ClickEventAggregate;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class DirectoryAnalyticsController extends Controller
{
    public function store(Request $request): Response
    {
        if ($request->cookie('directory_analytics_consent') !== 'granted') {
            return response()->noContent();
        }

        $data = $request->validate([
            'event_type' => ['required', Rule::in(['directory_page_view', 'directory_filter', 'channel_card_impression'])],
            'country_slug' => ['nullable', 'string', 'max:255'],
            'channel_slug' => ['nullable', 'string', 'max:255'],
            'placement' => ['nullable', Rule::in(['country', 'featured', 'channel'])],
        ]);
        $channel = filled($data['channel_slug'] ?? null) ? Channel::query()->live()->where('slug', $data['channel_slug'])->firstOrFail() : null;
        $country = $channel?->country ?? Country::query()->where('slug', $data['country_slug'] ?? '')->where('is_active', true)->where('seo_state', 'published')->firstOrFail();

        ClickEventAggregate::query()->updateOrCreate([
            'event_date' => today(), 'channel_id' => $channel?->id, 'country_id' => $country->id,
            'event_type' => $data['event_type'], 'placement' => $data['placement'] ?? 'directory', 'campaign' => '',
        ], ['count' => 0])->increment('count');

        return response()->noContent();
    }
}
