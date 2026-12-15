<?php

use App\Models\Channel;
use App\Models\ChannelInviteLink;
use App\Models\Country;
use App\Models\User;

test('socials can register an approved default invite link', function () {
    $socials = User::factory()->create(['role' => 'socials']);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Official community.', 'country_id' => $country->id]);

    $this->actingAs($socials)->post(route('admin.channels.invite-links.store', $channel), [
        'url' => 'https://t.me/+directoryInvite',
        'source' => 'directory',
        'campaign' => 'nigeria-launch',
        'is_active' => true,
        'is_default' => true,
        'notes' => 'Approved by socials.',
    ])->assertRedirect(route('admin.channels.invite-links.index', $channel));

    $this->assertDatabaseHas('channel_invite_links', [
        'channel_id' => $channel->id,
        'url' => 'https://t.me/+directoryInvite',
        'source' => 'directory',
        'campaign' => 'nigeria-launch',
        'is_active' => true,
        'is_default' => true,
    ]);
});

test('a default invite link records aggregate source and campaign clicks without claiming joins', function () {
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Official community.', 'country_id' => $country->id, 'status' => 'live']);
    ChannelInviteLink::create(['channel_id' => $channel->id, 'code' => 'nigeria-directory', 'url' => 'https://t.me/+directoryInvite', 'source' => 'directory', 'campaign' => 'nigeria-launch', 'is_active' => true, 'is_default' => true, 'verified_at' => now()]);

    $this->get(route('channels.join', $channel))->assertRedirect('https://t.me/+directoryInvite');

    $this->assertDatabaseHas('click_event_aggregates', ['channel_id' => $channel->id, 'event_type' => 'channel_join_click', 'placement' => 'directory', 'campaign' => 'nigeria-launch', 'count' => 1]);
});

test('a campaign invite link cannot be used through a different channel route', function () {
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Official community.', 'country_id' => $country->id, 'status' => 'live']);
    $otherChannel = Channel::create(['title' => 'Exotic Kenya', 'slug' => 'exotic-kenya', 'summary' => 'Official community.', 'country_id' => $country->id, 'status' => 'live']);
    $inviteLink = ChannelInviteLink::create(['channel_id' => $channel->id, 'code' => 'nigeria-campaign', 'url' => 'https://t.me/+campaignInvite', 'source' => 'cross_promotion', 'campaign' => 'partner-swap', 'is_active' => true, 'verified_at' => now()]);

    $this->get(route('channels.join.invite', [$otherChannel, $inviteLink]))->assertNotFound();
});
