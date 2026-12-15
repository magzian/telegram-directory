<?php

use App\Models\CampaignPlacement;
use App\Models\ClickEventAggregate;
use App\Models\Country;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function trackableCampaignPlacement(array $attributes = []): CampaignPlacement
{
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);

    return CampaignPlacement::create([
        'country_id' => $country->id,
        'name' => 'Nigeria channel card',
        'destination_url' => 'https://offers.exotic-online.com/nigeria',
        'utm_source' => 'telegram_directory',
        'utm_medium' => 'referral',
        'utm_campaign' => 'nigeria_launch',
        'utm_content' => 'country_card',
        'placement' => 'country_card',
        'owner_team' => 'marketing',
        'validation_status' => 'verified',
        'is_active' => true,
        ...$attributes,
    ]);
}

test('a current verified placement records an aggregate referral click before redirecting', function () {
    $placement = trackableCampaignPlacement();

    $this->get(route('campaign-placements.redirect', $placement))
        ->assertRedirect('https://offers.exotic-online.com/nigeria?utm_source=telegram_directory&utm_medium=referral&utm_campaign=nigeria_launch&utm_content=country_card&directory_country=NG&directory_placement=country_card');

    $this->assertDatabaseHas('click_event_aggregates', [
        'country_id' => $placement->country_id,
        'event_type' => 'exotic_outbound_click',
        'placement' => 'country_card',
        'campaign' => 'nigeria_launch',
        'count' => 1,
    ]);
});

test('inactive, unverified, and expired placements cannot redirect or record a click', function (array $attributes): void {
    $placement = trackableCampaignPlacement($attributes);

    $this->get(route('campaign-placements.redirect', $placement))->assertNotFound();

    $this->assertDatabaseMissing('click_event_aggregates', [
        'country_id' => $placement->country_id,
        'event_type' => 'exotic_outbound_click',
        'campaign' => $placement->utm_campaign,
    ]);
})->with([
    'inactive' => [['is_active' => false]],
    'unverified' => [['validation_status' => 'pending']],
    'expired' => [['ends_at' => now()->subMinute()]],
]);

test('campaign placements display their last 30 day aggregate referral clicks', function () {
    $placement = trackableCampaignPlacement();
    ClickEventAggregate::create([
        'event_date' => now()->subDays(2)->toDateString(),
        'country_id' => $placement->country_id,
        'event_type' => 'exotic_outbound_click',
        'placement' => $placement->placement,
        'campaign' => $placement->utm_campaign,
        'count' => 7,
    ]);
    ClickEventAggregate::create([
        'event_date' => now()->subDays(30)->toDateString(),
        'country_id' => $placement->country_id,
        'event_type' => 'exotic_outbound_click',
        'placement' => $placement->placement,
        'campaign' => $placement->utm_campaign,
        'count' => 99,
    ]);

    $this->actingAs(User::factory()->create(['role' => 'socials']))
        ->get(route('admin.campaign-placements.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('placements.0.referral_clicks_30d', 7)
            ->where('placements.0.directory_url', route('campaign-placements.redirect', $placement)));
});
