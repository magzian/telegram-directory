<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PartnerCrossPromotionAgreementRequest;
use App\Http\Requests\PartnerSubmissionRequest;
use App\Models\CampaignPlacement;
use App\Models\Channel;
use App\Models\PartnerCrossPromotionAgreement;
use App\Models\PartnerListingSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class PartnerSubmissionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/PartnerSubmissions/Index', [
            'eligibleChannels' => Channel::query()->where('owner_type', 'partner')->where('status', 'pending_verification')->doesntHave('partnerSubmission')
                ->with('country:id,name')->orderBy('title')->get()->map(fn (Channel $channel) => [...$channel->only(['id', 'title', 'slug']), 'country' => $channel->country?->name]),
            'approvedChannels' => Channel::query()->where('owner_type', 'partner')->whereHas('partnerSubmission', fn ($query) => $query->where('compliance_status', 'approved'))
                ->with('inviteLinks:id,channel_id,code,campaign,is_active')->orderBy('title')->get()->map(fn (Channel $channel) => [...$channel->only(['id', 'title']), 'invite_links' => $channel->inviteLinks->map->only(['id', 'code', 'campaign', 'is_active'])]),
            'campaignPlacements' => CampaignPlacement::query()->where('validation_status', 'verified')->orderBy('name')->get(['id', 'name']),
            'submissions' => PartnerListingSubmission::query()->with(['channel:id,title,slug', 'reviewer:id,name'])->latest()->get()
                ->map(fn (PartnerListingSubmission $submission) => [...$submission->only(['id', 'contact_name', 'contact_email', 'ownership_evidence', 'contact_consent_at', 'terms_version', 'compliance_status', 'reviewed_at', 'review_notes']), 'channel' => $submission->channel?->only(['title', 'slug']), 'reviewer' => $submission->reviewer?->name]),
            'agreements' => PartnerCrossPromotionAgreement::query()->with(['channel:id,title', 'campaignPlacement:id,name', 'inviteLink:id,code,campaign'])->latest()->get()
                ->map(fn (PartnerCrossPromotionAgreement $agreement) => [...$agreement->only(['id', 'deliverables', 'starts_at', 'ends_at', 'status', 'owner_team', 'proof_url']), 'channel' => $agreement->channel?->only(['title']), 'campaign' => $agreement->campaignPlacement?->name, 'invite_link' => $agreement->inviteLink?->only(['code', 'campaign'])]),
        ]);
    }

    public function store(PartnerSubmissionRequest $request): RedirectResponse
    {
        $channel = Channel::query()->where('owner_type', 'partner')->where('status', 'pending_verification')->find($request->integer('channel_id'));

        if ($channel === null) {
            throw ValidationException::withMessages(['channel_id' => ['Select a pending partner listing.']]);
        }

        PartnerListingSubmission::query()->create([...$request->safe()->except('contact_consent'), 'contact_consent_at' => now()]);

        return to_route('admin.partner-submissions.index')->with('success', 'Partner submission recorded for review.');
    }

    public function storeAgreement(PartnerCrossPromotionAgreementRequest $request): RedirectResponse
    {
        $channel = Channel::query()->with('partnerSubmission')->findOrFail($request->integer('channel_id'));

        if ($channel->owner_type !== 'partner' || $channel->partnerSubmission?->compliance_status !== 'approved') {
            throw ValidationException::withMessages(['channel_id' => ['Agreements require an approved partner submission.']]);
        }

        $data = $request->validated();

        if ($data['status'] === 'active' && ($data['campaign_placement_id'] === null || $data['channel_invite_link_id'] === null || $data['proof_url'] === null)) {
            throw ValidationException::withMessages(['status' => ['An active agreement requires a campaign placement, tracked invite link, and proof URL.']]);
        }

        if ($data['channel_invite_link_id'] !== null && ! $channel->inviteLinks()->whereKey($data['channel_invite_link_id'])->exists()) {
            throw ValidationException::withMessages(['channel_invite_link_id' => ['Select an invite link that belongs to the partner channel.']]);
        }

        PartnerCrossPromotionAgreement::query()->create([...$data, 'approved_by' => $data['status'] === 'active' ? $request->user()->id : null, 'approved_at' => $data['status'] === 'active' ? now() : null]);

        return to_route('admin.partner-submissions.index')->with('success', 'Cross-promotion agreement recorded.');
    }
}
