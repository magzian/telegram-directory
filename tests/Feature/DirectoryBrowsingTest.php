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

test('expired primary links cannot be joined or counted as clicks', function () {
    $this->channel->links()->where('is_primary', true)->update(['expires_at' => now()->subMinute()]);

    $this->get("/channel/{$this->channel->slug}/join")->assertNotFound();

    $this->assertDatabaseMissing('click_event_aggregates', ['channel_id' => $this->channel->id, 'event_type' => 'channel_join_click']);
});

test('the sitemap contains only published country and live channel pages', function () {
    $hiddenCountry = Country::create(['name' => 'Kenya', 'iso_code' => 'KE', 'slug' => 'kenya', 'seo_state' => 'draft']);
    $hiddenChannel = Channel::create(['title' => 'Hidden', 'slug' => 'hidden-channel', 'summary' => 'Not public.', 'country_id' => $hiddenCountry->id, 'status' => 'live']);
    $draftChannel = Channel::create(['title' => 'Draft', 'slug' => 'draft-channel', 'summary' => 'Not public.', 'country_id' => $this->country->id, 'status' => 'draft']);

    $response = $this->get(route('sitemap'));

    $response->assertOk()->assertHeader('Content-Type', 'application/xml');
    $response->assertSee(route('countries.show', $this->country), false)
        ->assertSee(route('channels.show', $this->channel), false)
        ->assertDontSee(route('countries.show', $hiddenCountry), false)
        ->assertDontSee(route('channels.show', $hiddenChannel), false)
        ->assertDontSee(route('channels.show', $draftChannel), false);
});

test('filtered country pages use a canonical base URL and are not indexable', function () {
    $this->get('/nigeria?q=exotic')->assertInertia(fn (AssertableJson $page) => $page
        ->component('Directory/Country')
        ->where('seo.canonical_url', route('countries.show', $this->country))
        ->where('seo.robots', 'noindex,follow'));

    $this->get('/nigeria')->assertInertia(fn (AssertableJson $page) => $page
        ->where('seo.robots', 'index,follow'));
});
