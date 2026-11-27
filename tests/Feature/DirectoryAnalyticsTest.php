<?php

use App\Models\Channel;
use App\Models\Country;

test('consented aggregate directory events are recorded without visitor identities', function () {
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria', 'seo_state' => 'published']);
    $channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Verified.', 'country_id' => $country->id, 'status' => 'live']);

    $this->withCookie('directory_analytics_consent', 'granted')->post(route('directory.analytics.store'), [
        'event_type' => 'channel_card_impression', 'channel_slug' => $channel->slug, 'placement' => 'country',
    ])->assertNoContent();

    $this->assertDatabaseHas('click_event_aggregates', ['channel_id' => $channel->id, 'country_id' => $country->id, 'event_type' => 'channel_card_impression', 'count' => 1]);
});

test('directory events are ignored before analytics consent', function () {
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria', 'seo_state' => 'published']);

    $this->post(route('directory.analytics.store'), ['event_type' => 'directory_page_view', 'country_slug' => $country->slug])
        ->assertNoContent();

    $this->assertDatabaseCount('click_event_aggregates', 0);
});
