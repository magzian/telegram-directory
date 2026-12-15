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
            'channels' => Channel::query()->where('owner_type', 'partner')->where('status', 'pending_verification')->whereHas('partnerSubmission')
                ->with(['country:id,name', 'category:id,name', 'links:id,channel_id,url,is_primary,is_active', 'partnerSubmission:id,channel_id,ownership_evidence,contact_consent_at,terms_version'])
                ->oldest()->get()->map(fn (Channel $channel) => [
                    'id' => $channel->id, 'title' => $channel->title, 'slug' => $channel->slug, 'summary' => $channel->summary,
                    'country' => $channel->country?->name, 'category' => $channel->category?->name,
                    'primary_url' => $channel->links->firstWhere('is_primary', true)?->url,
                    'link_is_active' => $channel->links->firstWhere('is_primary', true)?->is_active,
                    'ownership_evidence' => $channel->partnerSubmission?->ownership_evidence,
                    'contact_consent_at' => $channel->partnerSubmission?->contact_consent_at?->toIso8601String(),
                    'terms_version' => $channel->partnerSubmission?->terms_version,
                ]),
        ]);
    }

    public function review(Request $request, Channel $channel, PartnerListingReviewer $reviewer): RedirectResponse
    {
        $data = $request->validate(['outcome' => ['required', Rule::in(['approved', 'rejected'])], 'review_notes' => ['nullable', 'string', 'max:2000']]);
        $reviewer->review($channel, $data['outcome'], $request->user(), $data['review_notes'] ?? null);

        return back()->with('success', "Partner listing {$data['outcome']}.");
    }
}
