<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Channel;
use App\Models\ClickEventAggregate;
use App\Models\Country;
use App\Models\ModerationReport;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', [
            'summary' => [
                'liveChannels' => Channel::query()->live()->count(),
                'countries' => Country::query()->where('is_active', true)->count(),
                'joinClicks' => (int) ClickEventAggregate::query()->where('event_type', 'channel_join_click')->where('event_date', '>=', now()->subDays(6)->toDateString())->sum('count'),
                'openReports' => ModerationReport::query()->where('status', 'open')->count(),
            ],
        ]);
    }
}
