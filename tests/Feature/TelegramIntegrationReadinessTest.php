<?php

use App\Models\Channel;
use App\Models\Country;
use App\Models\User;

test('socials can record Telegram integration readiness for a channel', function () {
    $socials = User::factory()->create(['role' => 'socials']);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Official.', 'country_id' => $country->id]);

    $this->actingAs($socials)->post(route('admin.channels.telegram-readiness.store', $channel), [
        'source' => 'telegram_bot_api',
        'status' => 'unavailable',
        'reason_code' => 'missing_admin_access',
        'notes' => 'The bot has not been added as a channel administrator.',
    ])->assertRedirect(route('admin.channels.edit', $channel));

    $this->assertDatabaseHas('telegram_integration_readiness', [
        'channel_id' => $channel->id,
        'source' => 'telegram_bot_api',
        'status' => 'unavailable',
        'reason_code' => 'missing_admin_access',
    ]);
});
