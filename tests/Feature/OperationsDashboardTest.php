<?php

use App\Models\Channel;
use App\Models\ChannelMetricSnapshot;
use App\Models\ChannelSyncRun;
use App\Models\ClickEventAggregate;
use App\Models\Country;
use App\Models\DirectoryOperationAlert;
use App\Models\ModerationReport;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('directory operators can see link issues and recent join click totals', function () {
    $socials = User::factory()->create(['role' => 'socials']);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Official community.', 'country_id' => $country->id, 'status' => 'live']);
    $channel->links()->create(['url' => 'https://t.me/exoticnigeria', 'is_primary' => true, 'is_active' => true, 'expires_at' => now()->subMinute()]);
    ModerationReport::create(['channel_id' => $channel->id, 'reason_category' => 'broken_link']);
    ClickEventAggregate::create(['event_date' => today(), 'channel_id' => $channel->id, 'country_id' => $country->id, 'event_type' => 'channel_join_click', 'placement' => 'directory', 'campaign' => '', 'count' => 9]);

    $response = $this->actingAs($socials)->get(route('admin.operations.index'));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Admin/Operations/Index')
        ->where('summary.open_reports', 1)
        ->where('summary.link_issues', 1)
        ->where('linkIssues.0.state', 'expired')
        ->where('recentClicks.0.clicks', 9)
        ->where('recentClicks.0.channel.slug', 'exotic-nigeria'));
});

test('viewers cannot access directory operations', function () {
    $this->actingAs(User::factory()->create(['role' => 'viewer']))
        ->get(route('admin.operations.index'))
        ->assertForbidden();
});

test('directory operators can see automated link-check failures', function () {
    $socials = User::factory()->create(['role' => 'socials']);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Official community.', 'country_id' => $country->id, 'status' => 'live']);
    $channel->links()->create(['url' => 'https://t.me/exoticnigeria', 'is_primary' => true, 'is_active' => true, 'last_checked_at' => now(), 'last_check_status' => 500]);

    $this->actingAs($socials)->get(route('admin.operations.index'))
        ->assertInertia(fn (Assert $page) => $page->where('linkIssues.0.state', 'check_failed'));
});

test('directory operators can see channel sync permission gaps', function () {
    $socials = User::factory()->create(['role' => 'socials']);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Official community.', 'country_id' => $country->id]);
    ChannelSyncRun::create(['channel_id' => $channel->id, 'source' => 'telegram_bot_api', 'status' => 'unavailable', 'started_at' => now(), 'error_code' => 'permission_missing']);

    $this->actingAs($socials)->get(route('admin.operations.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('summary.sync_issues', 1)
            ->where('syncIssues.0.status', 'unavailable')
            ->where('syncIssues.0.error_code', 'permission_missing'));
});

test('directory operators can see open operational alerts', function () {
    $socials = User::factory()->create(['role' => 'socials']);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Official community.', 'country_id' => $country->id]);
    DirectoryOperationAlert::create(['channel_id' => $channel->id, 'fingerprint' => "channel_sync:{$channel->id}", 'type' => 'channel_sync', 'severity' => 'critical', 'message' => 'Channel metric sync is failed.', 'status' => 'open', 'detected_at' => now()]);

    $this->actingAs($socials)->get(route('admin.operations.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('summary.open_alerts', 1)
            ->where('operationAlerts.0.severity', 'critical')
            ->where('operationAlerts.0.channel.slug', 'exotic-nigeria'));
});

test('directory operators can see internal growth signals with sufficient snapshot history', function () {
    $socials = User::factory()->create(['role' => 'socials']);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Official community.', 'country_id' => $country->id, 'status' => 'live']);
    ChannelMetricSnapshot::create(['channel_id' => $channel->id, 'observed_at' => now()->subDays(7), 'subscriber_count' => 100, 'source' => 'manual_authorized_review', 'sync_status' => 'success']);
    ChannelMetricSnapshot::create(['channel_id' => $channel->id, 'observed_at' => now(), 'subscriber_count' => 125, 'source' => 'manual_authorized_review', 'sync_status' => 'success']);

    $this->actingAs($socials)->get(route('admin.operations.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('growthSignals.0.slug', 'exotic-nigeria')
            ->where('growthSignals.0.growth_7d.subscriber_delta', 25)
            ->where('growthSignals.0.growth_30d', null));
});
