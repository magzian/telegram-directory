<?php

use App\Models\Channel;
use App\Models\Country;
use App\Models\User;

test('socials can record an authorized channel metric snapshot', function () {
    $socials = User::factory()->create(['role' => 'socials']);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Official.', 'country_id' => $country->id]);

    $this->actingAs($socials)->post(route('admin.channels.snapshots.store', $channel), ['subscriber_count' => 1234, 'post_count' => 25, 'source' => 'manual_authorized_review', 'sync_status' => 'success'])
        ->assertRedirect(route('admin.channels.edit', $channel));

    $this->assertDatabaseHas('channel_metric_snapshots', ['channel_id' => $channel->id, 'subscriber_count' => 1234, 'sync_status' => 'success']);
});
