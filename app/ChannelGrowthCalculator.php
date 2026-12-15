<?php

namespace App;

use App\Models\ChannelMetricSnapshot;
use Illuminate\Support\Collection;

class ChannelGrowthCalculator
{
    /**
     * @param  Collection<int, ChannelMetricSnapshot>  $snapshots
     * @return array{current_subscribers: int|null, observed_at: string|null, growth_7d: array{subscriber_delta: int, percent: float|null, baseline_observed_at: string}|null, growth_30d: array{subscriber_delta: int, percent: float|null, baseline_observed_at: string}|null}
     */
    public function summarize(Collection $snapshots): array
    {
        $successfulSnapshots = $snapshots
            ->filter(fn (ChannelMetricSnapshot $snapshot): bool => $snapshot->sync_status === 'success' && $snapshot->subscriber_count !== null)
            ->sortByDesc('observed_at')
            ->values();
        $latestSnapshot = $successfulSnapshots->first();

        return [
            'current_subscribers' => $latestSnapshot?->subscriber_count,
            'observed_at' => $latestSnapshot?->observed_at->toIso8601String(),
            'growth_7d' => $this->growthFor($successfulSnapshots, $latestSnapshot, 7),
            'growth_30d' => $this->growthFor($successfulSnapshots, $latestSnapshot, 30),
        ];
    }

    /**
     * @param  Collection<int, ChannelMetricSnapshot>  $snapshots
     * @return array{subscriber_delta: int, percent: float|null, baseline_observed_at: string}|null
     */
    private function growthFor(Collection $snapshots, ?ChannelMetricSnapshot $latestSnapshot, int $days): ?array
    {
        if ($latestSnapshot === null) {
            return null;
        }

        $cutoff = $latestSnapshot->observed_at->copy()->subDays($days);
        $baseline = $snapshots->first(fn (ChannelMetricSnapshot $snapshot): bool => $snapshot->observed_at->lte($cutoff) && $snapshot->observed_at->gte($cutoff->copy()->subDay()));

        if ($baseline === null) {
            return null;
        }

        $subscriberDelta = $latestSnapshot->subscriber_count - $baseline->subscriber_count;

        return [
            'subscriber_delta' => $subscriberDelta,
            'percent' => $baseline->subscriber_count > 0 ? round(($subscriberDelta / $baseline->subscriber_count) * 100, 2) : null,
            'baseline_observed_at' => $baseline->observed_at->toIso8601String(),
        ];
    }
}
