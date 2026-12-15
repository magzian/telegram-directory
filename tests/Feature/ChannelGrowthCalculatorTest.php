<?php

use App\ChannelGrowthCalculator;
use App\Models\ChannelMetricSnapshot;

test('it calculates growth only when a baseline is close to the target period', function () {
    $observedAt = now();
    $calculator = new ChannelGrowthCalculator;

    $growth = $calculator->summarize(collect([
        new ChannelMetricSnapshot(['observed_at' => $observedAt, 'subscriber_count' => 125, 'sync_status' => 'success']),
        new ChannelMetricSnapshot(['observed_at' => $observedAt->copy()->subDays(7), 'subscriber_count' => 100, 'sync_status' => 'success']),
        new ChannelMetricSnapshot(['observed_at' => $observedAt->copy()->subDays(31), 'subscriber_count' => 80, 'sync_status' => 'success']),
    ]));

    expect($growth['current_subscribers'])->toBe(125)
        ->and($growth['growth_7d']['subscriber_delta'])->toBe(25)
        ->and($growth['growth_7d']['percent'])->toBe(25.0)
        ->and($growth['growth_30d']['subscriber_delta'])->toBe(45);
});

test('it reports insufficient history when no suitable baseline exists', function () {
    $observedAt = now();
    $calculator = new ChannelGrowthCalculator;

    $growth = $calculator->summarize(collect([
        new ChannelMetricSnapshot(['observed_at' => $observedAt, 'subscriber_count' => 125, 'sync_status' => 'success']),
        new ChannelMetricSnapshot(['observed_at' => $observedAt->copy()->subDays(10), 'subscriber_count' => 100, 'sync_status' => 'success']),
    ]));

    expect($growth['growth_7d'])->toBeNull()
        ->and($growth['growth_30d'])->toBeNull();
});
