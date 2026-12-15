<?php

use App\Models\Channel;
use App\Models\Country;
use App\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;

function partnerPlacementChannel(): Channel
{
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);

    return Channel::create([
        'title' => 'Partner Nigeria',
        'slug' => 'partner-nigeria',
        'summary' => 'Approved partner community.',
        'country_id' => $country->id,
        'owner_type' => 'partner',
        'status' => 'live',
    ]);
}

test('socials can schedule a featured placement for a live partner listing', function () {
    $socials = User::factory()->create(['role' => 'socials']);
    $channel = partnerPlacementChannel();
    $startsAt = now()->addHour();
    $endsAt = now()->addWeek();

    $this->actingAs($socials)->post(route('admin.featured-placements.store'), [
        'channel_id' => $channel->id,
        'featured_starts_at' => $startsAt->toDateTimeString(),
        'featured_ends_at' => $endsAt->toDateTimeString(),
        'feature_order' => 1,
    ])->assertRedirect(route('admin.featured-placements.index'));

    expect($channel->refresh()->is_featured)->toBeTrue()
        ->and($channel->feature_order)->toBe(1)
        ->and($channel->featured_starts_at?->toDateTimeString())->toBe($startsAt->toDateTimeString())
        ->and($channel->featured_ends_at?->toDateTimeString())->toBe($endsAt->toDateTimeString());

    $record = $channel->changeRecords()->latest()->firstOrFail();
    expect($record->action)->toBe('featured_placement_scheduled')
        ->and($record->actor_id)->toBe($socials->id);
});

test('only channel operations roles can schedule featured placements', function () {
    $channel = partnerPlacementChannel();

    $this->actingAs(User::factory()->create(['role' => 'viewer']))
        ->post(route('admin.featured-placements.store'), [
            'channel_id' => $channel->id,
            'featured_starts_at' => now()->toDateTimeString(),
            'featured_ends_at' => now()->addWeek()->toDateTimeString(),
        ])
        ->assertForbidden();
});

test('public featured channel lists exclude a partner placement outside its time window', function () {
    $country = Country::create(['name' => 'Kenya', 'iso_code' => 'KE', 'slug' => 'kenya']);
    Channel::create([
        'title' => 'Expired Partner',
        'slug' => 'expired-partner',
        'summary' => 'No longer promoted.',
        'country_id' => $country->id,
        'owner_type' => 'partner',
        'status' => 'live',
        'is_featured' => true,
        'featured_starts_at' => now()->subWeek(),
        'featured_ends_at' => now()->subHour(),
    ]);
    $activePartner = Channel::create([
        'title' => 'Active Partner',
        'slug' => 'active-partner',
        'summary' => 'Currently promoted.',
        'country_id' => $country->id,
        'owner_type' => 'partner',
        'status' => 'live',
        'is_featured' => true,
        'featured_starts_at' => now()->subHour(),
        'featured_ends_at' => now()->addWeek(),
    ]);

    $this->get(route('home'))->assertInertia(fn (AssertableJson $page) => $page
        ->component('Directory/Home')
        ->has('featuredChannels', 1)
        ->where('featuredChannels.0.slug', $activePartner->slug));
});

test('the expiry command unfeatures elapsed partner placements and records the change', function () {
    $channel = partnerPlacementChannel();
    $channel->update([
        'is_featured' => true,
        'feature_order' => 1,
        'featured_starts_at' => now()->subWeek(),
        'featured_ends_at' => now()->subMinute(),
    ]);

    $this->artisan('directory:expire-featured-placements')
        ->expectsOutput('Expired 1 featured partner placements.')
        ->assertSuccessful();

    expect($channel->refresh()->is_featured)->toBeFalse()
        ->and($channel->feature_order)->toBeNull();
    $record = $channel->changeRecords()->latest()->firstOrFail();
    expect($record->action)->toBe('featured_placement_expired')
        ->and($record->actor_id)->toBeNull();
});
