<?php

namespace App\Http\Controllers\Admin;

use App\Domain\ChannelOperations\PartnerListingReviewer;
use App\Http\Controllers\Controller;
use App\Models\Channel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class PartnerListingReviewController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/PartnerReviews/Index', [
            'channels' => Channel::query()->where('owner_type', 'partner')->where('status', 'pending_verification')
                ->with(['country:id,name', 'category:id,name', 'links:id,channel_id,url,is_primary,is_active'])
                ->oldest()->get()->map(fn (Channel $channel) => [
                    'id' => $channel->id, 'title' => $channel->title, 'slug' => $channel->slug, 'summary' => $channel->summary,
                    'country' => $channel->country?->name, 'category' => $channel->category?->name,
                    'primary_url' => $channel->links->firstWhere('is_primary', true)?->url,
                    'link_is_active' => $channel->links->firstWhere('is_primary', true)?->is_active,
                ]),
        ]);
    }

    public function review(Request $request, Channel $channel, PartnerListingReviewer $reviewer): RedirectResponse
    {
        $data = $request->validate(['outcome' => ['required', Rule::in(['approved', 'rejected'])]]);
        $reviewer->review($channel, $data['outcome'], $request->user());

        return back()->with('success', "Partner listing {$data['outcome']}.");
    }
}
