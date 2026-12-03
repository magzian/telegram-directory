<?php

use App\Models\Country;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function campaignPlacementPayload(Country $country): array
{
    return [
        'country_id' => $country->id,
        'name' => 'Nigeria launch card',
        'destination_url' => 'https://offers.exotic-online.com/nigeria',
        'utm_source' => 'telegram_directory',
        'utm_medium' => 'referral',
        'utm_campaign' => 'nigeria_launch',
        'utm_content' => 'country_card',
        'placement' => 'country_card',
        'owner_team' => 'marketing',
        'validation_status' => 'verified',
        'is_active' => true,
    ];
}

test('socials can register an active verified campaign placement', function () {
    $socials = User::factory()->create(['role' => 'socials']);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);

    $this->actingAs($socials)->post(route('admin.campaign-placements.store'), campaignPlacementPayload($country))
        ->assertRedirect(route('admin.campaign-placements.index'));

    $this->assertDatabaseHas('campaign_placements', ['country_id' => $country->id, 'name' => 'Nigeria launch card', 'utm_campaign' => 'nigeria_launch', 'validation_status' => 'verified', 'is_active' => true]);

    $this->actingAs($socials)->get(route('admin.campaign-placements.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('placements.0.tracked_url', 'https://offers.exotic-online.com/nigeria?utm_source=telegram_directory&utm_medium=referral&utm_campaign=nigeria_launch&utm_content=country_card&directory_country=NG&directory_placement=country_card'));
});

test('an unverified campaign placement cannot be activated', function () {
    $socials = User::factory()->create(['role' => 'socials']);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $payload = campaignPlacementPayload($country);
    $payload['validation_status'] = 'pending';

    $this->actingAs($socials)->from(route('admin.campaign-placements.index'))->post(route('admin.campaign-placements.store'), $payload)
        ->assertRedirect(route('admin.campaign-placements.index'))
        ->assertSessionHasErrors('is_active');

    $this->assertDatabaseMissing('campaign_placements', ['name' => 'Nigeria launch card']);
});
