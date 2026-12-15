<?php

namespace App\Http\Controllers\Admin;

use App\ChannelGrowthCalculator;
use App\Http\Controllers\Controller;
use App\Models\Channel;
use App\Models\ClickEventAggregate;
use App\Models\DirectoryOperationAlert;
use App\Models\ModerationReport;
use Inertia\Inertia;
use Inertia\Response;

class OperationsDashboardController extends Controller
{
    public function __invoke(ChannelGrowthCalculator $growthCalculator): Response
    {
        $linkIssues = Channel::query()->live()->with('links:id,channel_id,url,is_primary,is_active,expires_at,last_checked_at,last_check_status')->get()
            ->map(fn (Channel $channel) => $this->linkIssue($channel))->filter()->values();
        $syncIssues = Channel::query()->with('latestSyncRun:id,channel_id,source,status,started_at,error_code')
            ->get()->filter(fn (Channel $channel) => $channel->latestSyncRun && $channel->latestSyncRun->status !== 'success')
            ->take(20)->map(fn (Channel $channel) => [
                'id' => $channel->id,
                'title' => $channel->title,
                'slug' => $channel->slug,
                'source' => $channel->latestSyncRun->source,
                'status' => $channel->latestSyncRun->status,
                'error_code' => $channel->latestSyncRun->error_code,
                'started_at' => $channel->latestSyncRun->started_at->toIso8601String(),
            ])->values();
        $operationAlerts = DirectoryOperationAlert::query()
            ->where('status', 'open')
            ->with('channel:id,title,slug')
            ->latest('detected_at')
            ->limit(20)
            ->get()
            ->map(fn (DirectoryOperationAlert $alert) => [
                'id' => $alert->id,
                'type' => $alert->type,
                'severity' => $alert->severity,
                'message' => $alert->message,
                'detected_at' => $alert->detected_at->toIso8601String(),
                'channel' => $alert->channel?->only(['title', 'slug']),
            ]);
        $growthSignals = Channel::query()
            ->live()
            ->has('snapshots')
            ->with(['snapshots' => fn ($query) => $query
                ->where('sync_status', 'success')
                ->whereNotNull('subscriber_count')
                ->where('observed_at', '>=', now()->subDays(61))
                ->select(['id', 'channel_id', 'observed_at', 'subscriber_count', 'sync_status'])])
            ->get(['id', 'title', 'slug'])
            ->map(function (Channel $channel) use ($growthCalculator): array {
                $growth = $growthCalculator->summarize($channel->snapshots);

                return [...$channel->only(['id', 'title', 'slug']), ...$growth];
            })
            ->filter(fn (array $signal): bool => $signal['growth_7d'] !== null || $signal['growth_30d'] !== null)
            ->sortByDesc(fn (array $signal): int => $signal['growth_7d']['subscriber_delta'] ?? PHP_INT_MIN)
            ->take(10)
            ->values();

        return Inertia::render('Admin/Operations/Index', [
            'summary' => [
                'open_reports' => ModerationReport::query()->where('status', 'open')->count(),
                'pending_partners' => Channel::query()->where('owner_type', 'partner')->where('status', 'pending_verification')->count(),
                'link_issues' => $linkIssues->count(),
                'sync_issues' => $syncIssues->count(),
                'open_alerts' => $operationAlerts->count(),
            ],
            'linkIssues' => $linkIssues->all(),
            'syncIssues' => $syncIssues->all(),
            'operationAlerts' => $operationAlerts->all(),
            'growthSignals' => $growthSignals->all(),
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

        if ($state !== 'active') {
            return ['id' => $channel->id, 'title' => $channel->title, 'slug' => $channel->slug, 'state' => $state];
        }

        if ($link->last_check_status !== null && $link->last_check_status >= 400) {
            return ['id' => $channel->id, 'title' => $channel->title, 'slug' => $channel->slug, 'state' => 'check_failed'];
        }

        if ($link->last_checked_at?->lt(now()->subDay())) {
            return ['id' => $channel->id, 'title' => $channel->title, 'slug' => $channel->slug, 'state' => 'check_stale'];
        }

        return null;
    }
}
