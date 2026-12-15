<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Channel;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class DirectoryController extends Controller
{
    public function home(Request $request): Response
    {
        return Inertia::render('Directory/Home', [
            'countries' => Country::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']),
            'featuredChannels' => $this->channels(Channel::query()->live()->publicFeatured()->orderBy('feature_order')),
            'seo' => ['canonical_url' => route('home'), 'robots' => 'index,follow'],
        ]);
    }

    public function country(Request $request, Country $country): Response
    {
        abort_unless($country->is_active && $country->seo_state === 'published', 404);
        $content = $country->contents()->where('locale', $country->default_locale)->where('review_state', 'published')->first();
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'ownership' => ['nullable', Rule::in(['exotic', 'partner'])],
            'category' => ['nullable', Rule::exists('categories', 'slug')],
            'language' => ['nullable', 'string', 'max:10'],
        ]);

        $channels = Channel::query()->live()->where('country_id', $country->id)
            ->when($filters['q'] ?? null, fn ($query, $term) => $query->where(fn ($search) => $search->where('title', 'like', "%{$term}%")->orWhere('summary', 'like', "%{$term}%")))
            ->when($filters['ownership'] ?? null, fn ($query, $ownership) => $query->where('owner_type', $ownership))
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->whereHas('category', fn ($categories) => $categories->where('slug', $category)))
            ->when($filters['language'] ?? null, fn ($query, $language) => $query->where('locale', $language))
            ->orderByRaw("case when owner_type = 'exotic' then 0 else 1 end")
            ->orderByRaw("case when is_featured = ? and (owner_type = 'exotic' or (owner_type = 'partner' and featured_starts_at <= ? and featured_ends_at > ?)) then 1 else 0 end desc", [true, now(), now()])
            ->orderBy('feature_order');

        return Inertia::render('Directory/Country', [
            'country' => [...$country->only(['name', 'slug', 'default_locale']), 'intro' => $content?->intro, 'meta_title' => $content?->meta_title, 'meta_description' => $content?->meta_description],
            'channels' => $this->channels($channels),
            'filters' => $filters,
            'filterOptions' => $this->filterOptions($country),
            'seo' => ['canonical_url' => route('countries.show', $country), 'robots' => $request->hasAny(['q', 'ownership', 'category', 'language']) ? 'noindex,follow' : 'index,follow'],
        ]);
    }

    public function channel(Channel $channel): Response
    {
        abort_unless($channel->status === 'live', 404);
        $channel->load(['country:id,name,slug', 'category:id,name,slug', 'links', 'latestMetricSnapshot']);

        return Inertia::render('Directory/Channel', [
            'channel' => $this->channelPayload($channel),
            'seo' => ['canonical_url' => route('channels.show', $channel), 'robots' => 'index,follow'],
        ]);
    }

    private function channels($query): array
    {
        return $query->with(['country:id,name,slug', 'category:id,name', 'latestMetricSnapshot'])->with('links:id,channel_id,url,is_primary,is_active,verified_at')
            ->get()->map(fn (Channel $channel) => $this->channelPayload($channel))->all();
    }

    private function filterOptions(Country $country): array
    {
        $liveChannels = fn ($query) => $query->live()->where('country_id', $country->id);

        return [
            'categories' => Category::query()->where('is_active', true)->whereHas('channels', $liveChannels)->orderBy('name')->get(['name', 'slug']),
            'languages' => Channel::query()->live()->where('country_id', $country->id)->whereNotNull('locale')->distinct()->orderBy('locale')->pluck('locale')->values(),
        ];
    }

    private function channelPayload(Channel $channel): array
    {
        $link = $channel->primaryLink();
        $snapshot = $channel->latestMetricSnapshot;

        return [
            'id' => $channel->id, 'title' => $channel->title, 'slug' => $channel->slug, 'summary' => $channel->summary,
            'description' => $channel->description, 'owner_type' => $channel->owner_type, 'is_featured' => $channel->isFeatureActive(),
            'last_verified_at' => $channel->last_verified_at?->toIso8601String(), 'country' => $channel->country?->only(['name', 'slug']),
            'category' => $channel->category?->only(['name', 'slug']), 'join_url' => $link?->availabilityStatus() === 'active' ? route('channels.join', $channel) : null,
            'subscriber_data' => [
                'count' => $snapshot?->sync_status === 'success' ? $snapshot->subscriber_count : null,
                'status' => $snapshot?->sync_status ?? 'unavailable',
                'observed_at' => $snapshot?->observed_at?->toIso8601String(),
            ],
        ];
    }
}
