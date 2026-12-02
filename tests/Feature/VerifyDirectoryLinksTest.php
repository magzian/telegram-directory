<?php

use App\Models\Channel;
use App\Models\Country;
use Illuminate\Support\Facades\Http;

test('link verification refreshes successful primary links', function () {
    Http::fake(['https://t.me/*' => Http::response('', 302)]);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Official.', 'country_id' => $country->id, 'status' => 'live']);
    $link = $channel->links()->create(['url' => 'https://t.me/exoticnigeria', 'is_primary' => true, 'is_active' => true]);

    $this->artisan('directory:verify-links')->assertSuccessful();

    expect($link->refresh()->verified_at)->not->toBeNull()
        ->and($link->last_check_status)->toBe(302)
        ->and($link->is_active)->toBeTrue();
});

test('link verification disables definitive missing destinations', function () {
    Http::fake(['https://t.me/*' => Http::response('', 404)]);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Exotic Nigeria', 'slug' => 'exotic-nigeria', 'summary' => 'Official.', 'country_id' => $country->id, 'status' => 'live']);
    $link = $channel->links()->create(['url' => 'https://t.me/missing', 'is_primary' => true, 'is_active' => true]);

    $this->artisan('directory:verify-links')->assertSuccessful();

    expect($link->refresh()->is_active)->toBeFalse()
        ->and($link->last_check_status)->toBe(404);
});
