<?php

use App\Jobs\CollectChannelMetrics;
use App\Models\Channel;
use App\Models\Country;
use App\Models\User;
use Illuminate\Support\Facades\Queue;

function collectionChannel(): Channel
{
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);

    return Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Official.', 'country_id' => $country->id]);
}

test('collection cannot be queued while the feature is disabled', function () {
    Queue::fake();
    config()->set('services.directory.telegram_collection.enabled', false);
    $channel = collectionChannel();
    $socials = User::factory()->create(['role' => 'socials']);

    $this->actingAs($socials)->post(route('admin.channels.collect-metrics.store', $channel))
        ->assertRedirect(route('admin.channels.edit', $channel));

    Queue::assertNothingPushed();
});

test('ready channels can queue the dormant collector only when enabled', function () {
    Queue::fake();
    config()->set('services.directory.telegram_collection.enabled', true);
    $channel = collectionChannel();
    $channel->telegramIntegrationReadiness()->create(['source' => 'telegram_bot_api', 'status' => 'ready', 'reviewed_at' => now()]);
    $socials = User::factory()->create(['role' => 'socials']);

    $this->actingAs($socials)->post(route('admin.channels.collect-metrics.store', $channel))
        ->assertRedirect(route('admin.channels.edit', $channel));

    Queue::assertPushed(CollectChannelMetrics::class, fn (CollectChannelMetrics $job): bool => $job->channel->is($channel));
});

test('the dormant collector records that no approved adapter exists', function () {
    config()->set('services.directory.telegram_collection.enabled', true);
    $channel = collectionChannel();
    $channel->telegramIntegrationReadiness()->create(['source' => 'telegram_bot_api', 'status' => 'ready', 'reviewed_at' => now()]);

    (new CollectChannelMetrics($channel))->handle();

    $this->assertDatabaseHas('channel_sync_runs', [
        'channel_id' => $channel->id,
        'status' => 'unavailable',
        'error_code' => 'collector_adapter_not_configured',
    ]);
});
