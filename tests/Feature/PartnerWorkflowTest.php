<?php

use App\Models\CampaignPlacement;
use App\Models\Channel;
use App\Models\ChannelInviteLink;
use App\Models\Country;
use App\Models\User;

test('socials can record a consented partner submission for a pending listing', function () {
    $socials = User::factory()->create(['role' => 'socials']);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Partner Nigeria', 'slug' => 'partner-nigeria', 'summary' => 'Partner community.', 'country_id' => $country->id, 'owner_type' => 'partner', 'status' => 'pending_verification']);

    $this->actingAs($socials)->post(route('admin.partner-submissions.store'), [
        'channel_id' => $channel->id,
        'contact_name' => 'Partner Contact',
        'contact_email' => 'partner@example.com',
        'ownership_evidence' => 'The owner provided Telegram administrator confirmation.',
        'contact_consent' => true,
        'terms_version' => 'partner-terms-2026-01',
    ])->assertRedirect(route('admin.partner-submissions.index'));

    $this->assertDatabaseHas('partner_listing_submissions', ['channel_id' => $channel->id, 'contact_email' => 'partner@example.com', 'compliance_status' => 'pending']);
});

test('active agreements require an approved submission and tracked proof', function () {
    $socials = User::factory()->create(['role' => 'socials']);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Partner Nigeria', 'slug' => 'partner-nigeria', 'summary' => 'Partner community.', 'country_id' => $country->id, 'owner_type' => 'partner', 'status' => 'live']);
    $channel->partnerSubmission()->create(['contact_name' => 'Partner Contact', 'contact_email' => 'partner@example.com', 'ownership_evidence' => 'Confirmation.', 'contact_consent_at' => now(), 'terms_version' => 'partner-terms-2026-01', 'compliance_status' => 'approved']);
    $campaign = CampaignPlacement::create(['country_id' => $country->id, 'name' => 'Nigeria launch card', 'destination_url' => 'https://offers.exotic-online.com/nigeria', 'utm_source' => 'telegram_directory', 'utm_medium' => 'referral', 'utm_campaign' => 'nigeria_launch', 'utm_content' => 'country_card', 'placement' => 'country_card', 'owner_team' => 'marketing', 'validation_status' => 'verified']);
    $inviteLink = ChannelInviteLink::create(['channel_id' => $channel->id, 'code' => 'partner-campaign', 'url' => 'https://t.me/+partnerInvite', 'source' => 'cross_promotion', 'campaign' => 'nigeria_launch', 'is_active' => true, 'verified_at' => now()]);

    $payload = ['channel_id' => $channel->id, 'campaign_placement_id' => $campaign->id, 'channel_invite_link_id' => $inviteLink->id, 'deliverables' => 'One approved post and proof of publication.', 'starts_at' => now()->toDateTimeString(), 'ends_at' => now()->addWeek()->toDateTimeString(), 'status' => 'active', 'owner_team' => 'partnerships', 'proof_url' => 'https://proof.exotic-online.com/post/123'];

    $this->actingAs($socials)->post(route('admin.partner-agreements.store'), $payload)
        ->assertRedirect(route('admin.partner-submissions.index'));

    $this->assertDatabaseHas('partner_cross_promotion_agreements', ['channel_id' => $channel->id, 'campaign_placement_id' => $campaign->id, 'channel_invite_link_id' => $inviteLink->id, 'status' => 'active']);
});
