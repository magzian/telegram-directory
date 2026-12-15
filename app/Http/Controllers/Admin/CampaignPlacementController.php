<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CampaignPlacementRequest;
use App\Models\CampaignPlacement;
use App\Models\ClickEventAggregate;
use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CampaignPlacementController extends Controller
{
    public function index(): Response
    {
        $referralClicks = ClickEventAggregate::query()
            ->where('event_type', 'exotic_outbound_click')
            ->where('event_date', '>=', now()->subDays(29)->toDateString())
            ->selectRaw('country_id, campaign, placement, SUM(count) as clicks')
            ->groupBy('country_id', 'campaign', 'placement')
            ->get()
            ->mapWithKeys(fn (ClickEventAggregate $event) => [$this->referralMetricKey($event->country_id, $event->campaign, $event->placement) => (int) $event->clicks]);

        return Inertia::render('Admin/CampaignPlacements/Index', [
            'countries' => Country::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'iso_code']),
            'placements' => CampaignPlacement::query()->with('country:id,name,iso_code')->latest()->get()
                ->map(fn (CampaignPlacement $placement) => [
                    ...$placement->only(['id', 'country_id', 'name', 'destination_url', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'placement', 'owner_team', 'starts_at', 'ends_at', 'validation_status', 'is_active', 'notes']),
                    'country' => $placement->country?->only(['name', 'iso_code']),
                    'tracked_url' => $placement->trackedUrl(),
                    'directory_url' => route('campaign-placements.redirect', $placement),
                    'referral_clicks_30d' => $referralClicks[$this->referralMetricKey($placement->country_id, $placement->utm_campaign, $placement->placement)] ?? 0,
                ]),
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

    private function referralMetricKey(?int $countryId, ?string $campaign, ?string $placement): string
    {
        return implode('|', [$countryId, $campaign, $placement]);
    }
}
