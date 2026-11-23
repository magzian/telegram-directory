<?php

use App\Models\Channel;
use App\Models\ChannelLink;
use App\Models\Country;
use Illuminate\Testing\Fluent\AssertableJson;

beforeEach(function () {
    $this->country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria', 'seo_state' => 'published']);
    $this->channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Verified community.', 'country_id' => $this->country->id, 'status' => 'live', 'owner_type' => 'exotic', 'is_featured' => true]);
    ChannelLink::create(['channel_id' => $this->channel->id, 'url' => 'https://t.me/example', 'is_primary' => true, 'is_active' => true]);
});

test('country directory only exposes live listings', function () {
    Channel::create(['title' => 'Draft', 'slug' => 'draft-channel', 'summary' => 'Not public.', 'country_id' => $this->country->id, 'status' => 'draft']);

    $this->get('/nigeria')->assertOk()->assertInertia(fn (AssertableJson $page) => $page
        ->component('Directory/Country')->has('channels', 1)->where('channels.0.slug', 'exotic-nigeria'));
});

test('join redirect records a click without claiming a confirmed join', function () {
    $this->get("/channel/{$this->channel->slug}/join")->assertRedirect('https://t.me/example');

    $this->assertDatabaseHas('click_event_aggregates', ['channel_id' => $this->channel->id, 'event_type' => 'channel_join_click', 'count' => 1]);
});
