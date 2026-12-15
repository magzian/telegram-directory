<?php

namespace App\Http\Controllers;

use App\Models\CampaignPlacement;
use App\Models\ClickEventAggregate;
use Illuminate\Http\RedirectResponse;

class CampaignPlacementRedirectController extends Controller
{
    public function __invoke(CampaignPlacement $campaignPlacement): RedirectResponse
    {
        abort_unless($campaignPlacement->isAvailableForRedirect(), 404);

        ClickEventAggregate::query()->updateOrCreate([
            'event_date' => today(),
            'channel_id' => null,
            'country_id' => $campaignPlacement->country_id,
            'event_type' => 'exotic_outbound_click',
            'placement' => $campaignPlacement->placement,
            'campaign' => $campaignPlacement->utm_campaign,
        ], ['count' => 0])->increment('count');

        return redirect()->away($campaignPlacement->trackedUrl());
    }
}
