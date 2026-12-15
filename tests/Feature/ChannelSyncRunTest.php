<?php

use App\Models\Channel;
use App\Models\ChannelSyncRun;
use App\Models\Country;

test('channel sync runs record source status and permission failures', function () {
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Official.', 'country_id' => $country->id]);
    ChannelSyncRun::create(['channel_id' => $channel->id, 'source' => 'telegram_bot_api', 'status' => 'unavailable', 'started_at' => now(), 'finished_at' => now(), 'error_code' => 'permission_missing', 'error_message' => 'Bot admin access has not been approved.']);

    expect($channel->syncRuns()->first())
        ->status->toBe('unavailable')
        ->error_code->toBe('permission_missing');
});
