<?php

use App\Models\Channel;
use App\Models\Country;
use App\Models\CountryContent;

test('launch readiness fails with no publishable inventory', function () {
    $this->artisan('directory:launch-readiness')
        ->expectsOutputToContain('No active published country page exists.')
        ->expectsOutputToContain('No live channel listing exists.')
        ->assertExitCode(1);
});

test('launch readiness passes with a complete reviewed owned listing', function () {
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria', 'seo_state' => 'published']);
    CountryContent::create(['country_id' => $country->id, 'locale' => 'en', 'intro' => 'Reviewed local introduction.', 'review_state' => 'published', 'published_at' => now()]);
    $channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Verified.', 'country_id' => $country->id, 'status' => 'live']);
    $channel->links()->create(['url' => 'https://t.me/exoticnigeria', 'is_primary' => true, 'is_active' => true]);

    $this->artisan('directory:launch-readiness')
        ->expectsOutputToContain('Ready for controlled launch.')
        ->assertExitCode(0);
});
