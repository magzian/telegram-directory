<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Channel;
use App\Models\ClickEventAggregate;
use App\Models\ModerationReport;
use Inertia\Inertia;
use Inertia\Response;

class OperationsDashboardController extends Controller
{
    public function __invoke(): Response
    {
        $linkIssues = Channel::query()->live()->with('links:id,channel_id,url,is_primary,is_active,expires_at')->get()
            ->map(fn (Channel $channel) => $this->linkIssue($channel))->filter()->values();

        return Inertia::render('Admin/Operations/Index', [
            'summary' => [
                'open_reports' => ModerationReport::query()->where('status', 'open')->count(),
                'pending_partners' => Channel::query()->where('owner_type', 'partner')->where('status', 'pending_verification')->count(),
                'link_issues' => $linkIssues->count(),
            ],
            'linkIssues' => $linkIssues->all(),
            'recentClicks' => ClickEventAggregate::query()->where('event_type', 'channel_join_click')->where('event_date', '>=', now()->subDays(6)->toDateString())
                ->selectRaw('channel_id, country_id, SUM(count) as clicks')->groupBy('channel_id', 'country_id')->orderByDesc('clicks')->limit(20)
                ->with(['channel:id,title,slug', 'country:id,name'])->get()
                ->map(fn (ClickEventAggregate $event) => ['channel' => $event->channel?->only(['title', 'slug']), 'country' => $event->country?->name, 'clicks' => (int) $event->clicks]),
        ]);
    }

    private function linkIssue(Channel $channel): ?array
    {
        $link = $channel->links->firstWhere('is_primary', true);
        $state = $link?->availabilityStatus() ?? 'missing';

        return $state === 'active' ? null : ['id' => $channel->id, 'title' => $channel->title, 'slug' => $channel->slug, 'state' => $state];
    }
}
