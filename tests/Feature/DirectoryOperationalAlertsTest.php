<?php

use App\Models\Channel;
use App\Models\ChannelMetricSnapshot;
use App\Models\ChannelSyncRun;
use App\Models\Country;

test('operational alert checks open and resolve sync and stale snapshot alerts', function () {
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Official community.', 'country_id' => $country->id]);
    ChannelSyncRun::create(['channel_id' => $channel->id, 'source' => 'telegram_bot_api', 'status' => 'failed', 'started_at' => now(), 'error_code' => 'request_failed']);
    ChannelMetricSnapshot::create(['channel_id' => $channel->id, 'observed_at' => now()->subHours(25), 'source' => 'telegram_bot_api', 'sync_status' => 'success']);

    $this->artisan('directory:check-operational-alerts --stale-after=24')->assertSuccessful();

    $this->assertDatabaseHas('directory_operation_alerts', ['fingerprint' => "channel_sync:{$channel->id}", 'status' => 'open', 'severity' => 'critical']);
    $this->assertDatabaseHas('directory_operation_alerts', ['fingerprint' => "stale_metric_snapshot:{$channel->id}", 'status' => 'open']);

    ChannelSyncRun::create(['channel_id' => $channel->id, 'source' => 'telegram_bot_api', 'status' => 'success', 'started_at' => now()->addMinute()]);
    ChannelMetricSnapshot::create(['channel_id' => $channel->id, 'observed_at' => now(), 'source' => 'telegram_bot_api', 'sync_status' => 'success']);

    $this->artisan('directory:check-operational-alerts --stale-after=24')->assertSuccessful();

    $this->assertDatabaseHas('directory_operation_alerts', ['fingerprint' => "channel_sync:{$channel->id}", 'status' => 'resolved']);
    $this->assertDatabaseHas('directory_operation_alerts', ['fingerprint' => "stale_metric_snapshot:{$channel->id}", 'status' => 'resolved']);
});
