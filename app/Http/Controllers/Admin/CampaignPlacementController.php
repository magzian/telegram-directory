<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CampaignPlacementRequest;
use App\Models\CampaignPlacement;
use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CampaignPlacementController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/CampaignPlacements/Index', [
            'countries' => Country::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'iso_code']),
            'placements' => CampaignPlacement::query()->with('country:id,name,iso_code')->latest()->get()
                ->map(fn (CampaignPlacement $placement) => [...$placement->only(['id', 'country_id', 'name', 'destination_url', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'placement', 'owner_team', 'starts_at', 'ends_at', 'validation_status', 'is_active', 'notes']), 'country' => $placement->country?->only(['name', 'iso_code']), 'tracked_url' => $placement->trackedUrl()]),
        ]);
    }

    public function store(CampaignPlacementRequest $request): RedirectResponse
    {
        CampaignPlacement::query()->create([...$request->validated(), 'validated_at' => $request->input('validation_status') === 'verified' ? now() : null]);

        return to_route('admin.campaign-placements.index')->with('success', 'Campaign placement registered.');
    }

    public function update(CampaignPlacementRequest $request, CampaignPlacement $campaignPlacement): RedirectResponse
    {
        $campaignPlacement->update([...$request->validated(), 'validated_at' => $request->input('validation_status') === 'verified' ? now() : null]);

        return to_route('admin.campaign-placements.index')->with('success', 'Campaign placement updated.');
    }
}
