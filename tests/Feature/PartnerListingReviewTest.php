<?php

use App\Models\Channel;
use App\Models\Country;
use App\Models\User;

test('socials cannot publish a new partner listing directly', function () {
    $socials = User::factory()->create(['role' => 'socials']);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);

    $this->actingAs($socials)->post(route('admin.channels.store'), [
        'title' => 'Partner Nigeria', 'slug' => 'partner-nigeria', 'summary' => 'Partner community.',
        'country_id' => $country->id, 'locale' => 'en', 'owner_type' => 'partner', 'status' => 'live',
        'is_featured' => false, 'primary_url' => 'https://t.me/partnernigeria', 'link_is_active' => true,
    ])->assertSessionHasErrors('status');

    expect(Channel::query()->where('slug', 'partner-nigeria')->exists())->toBeFalse();
});

test('moderators can approve pending partner listings with an audit record', function () {
    $moderator = User::factory()->create(['role' => 'moderator']);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create([
        'title' => 'Partner Nigeria', 'slug' => 'partner-nigeria', 'summary' => 'Partner community.',
        'country_id' => $country->id, 'locale' => 'en', 'owner_type' => 'partner', 'status' => 'pending_verification',
    ]);
    $channel->links()->create(['url' => 'https://t.me/partnernigeria', 'is_primary' => true, 'is_active' => true]);
    $channel->partnerSubmission()->create(['contact_name' => 'Partner Contact', 'contact_email' => 'partner@example.com', 'ownership_evidence' => 'Channel administrator confirmation.', 'contact_consent_at' => now(), 'terms_version' => 'partner-terms-2026-01']);

    $this->actingAs($moderator)->patch(route('admin.partner-reviews.review', $channel), ['outcome' => 'approved'])
        ->assertRedirect();

    expect($channel->refresh()->status)->toBe('live')
        ->and($channel->last_verified_at)->not->toBeNull();
    expect($channel->partnerSubmission->compliance_status)->toBe('approved')
        ->and($channel->partnerSubmission->reviewed_by)->toBe($moderator->id);
    $record = $channel->changeRecords()->latest()->firstOrFail();
    expect($record->action)->toBe('partner_approved')
        ->and($record->actor_id)->toBe($moderator->id)
        ->and($record->before['status'])->toBe('pending_verification')
        ->and($record->after['status'])->toBe('live');
});

test('viewers cannot access the partner review queue', function () {
    $this->actingAs(User::factory()->create(['role' => 'viewer']))
        ->get(route('admin.partner-reviews.index'))
        ->assertForbidden();
});
