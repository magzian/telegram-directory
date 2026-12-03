<?php

namespace App\Http\Controllers\Admin;

use App\Domain\ChannelOperations\ChannelChangeAuditor;
use App\Http\Controllers\Controller;
use App\Http\Requests\FeaturedPlacementRequest;
use App\Models\Channel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class FeaturedPlacementController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/FeaturedPlacements/Index', [
            'eligibleChannels' => Channel::query()->live()->where('owner_type', 'partner')->orderBy('title')->get(['id', 'title', 'slug']),
            'placements' => Channel::query()->where('owner_type', 'partner')->whereNotNull('featured_ends_at')->latest('featured_ends_at')->get()
                ->map(fn (Channel $channel) => [
                    ...$channel->only(['id', 'title', 'slug', 'feature_order', 'featured_starts_at', 'featured_ends_at']),
                    'placement_status' => $channel->isFeatureActive() ? 'active' : ($channel->is_featured ? 'scheduled' : 'expired'),
                ]),
        ]);
    }

    public function store(FeaturedPlacementRequest $request, ChannelChangeAuditor $auditor): RedirectResponse
    {
        $channel = Channel::query()->live()->where('owner_type', 'partner')->find($request->integer('channel_id'));

        if ($channel === null) {
            throw ValidationException::withMessages(['channel_id' => ['Select a live approved partner listing.']]);
        }

        $before = $auditor->snapshot($channel);
        $channel->update([
            ...$request->safe()->only(['featured_starts_at', 'featured_ends_at', 'feature_order']),
            'is_featured' => true,
        ]);
        $auditor->record($channel, 'featured_placement_scheduled', $before, $request->user());

        return to_route('admin.featured-placements.index')->with('success', 'Featured placement scheduled.');
    }
}
