<?php

use App\Models\Channel;
use App\Models\Country;
use App\Models\ModerationReport;
use App\Models\User;

test('a moderator can suspend a reported channel and record a resolution', function () {
    $moderator = User::factory()->create(['role' => 'moderator']);
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create(['title' => 'Unsafe channel', 'slug' => 'unsafe-channel', 'summary' => 'Needs review.', 'country_id' => $country->id, 'status' => 'live']);
    $report = ModerationReport::create(['channel_id' => $channel->id, 'reason_category' => 'scam', 'details' => 'Impersonation report.']);

    $this->actingAs($moderator)->patch("/admin/moderation/{$report->id}", [
        'outcome' => 'suspend_listing',
        'resolution' => 'Listing suspended pending further review.',
    ])->assertRedirect();

    $this->assertDatabaseHas('moderation_reports', ['id' => $report->id, 'status' => 'resolved', 'reviewer_id' => $moderator->id]);
    $this->assertDatabaseHas('channels', ['id' => $channel->id, 'status' => 'suspended']);
});

test('socials users cannot access the moderation queue', function () {
    $socialsUser = User::factory()->create(['role' => 'socials']);

    $this->actingAs($socialsUser)->get('/admin/moderation')->assertForbidden();
});
