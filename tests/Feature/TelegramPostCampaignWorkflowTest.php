<?php

use App\Models\Channel;
use App\Models\Country;
use App\Models\TelegramPostCampaign;
use App\Models\TelegramPostTemplate;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

function campaignTargetChannel(string $suffix = ''): Channel
{
    $country = Country::firstOrCreate(['iso_code' => 'NG'], ['name' => 'Nigeria', 'slug' => 'nigeria']);
    $channel = Channel::create(['telegram_chat_id' => '-100555'.$suffix, 'title' => 'Exotic Nigeria '.$suffix, 'slug' => 'exotic-nigeria-'.$suffix, 'summary' => 'Official.', 'country_id' => $country->id, 'owner_type' => 'exotic', 'status' => 'live']);
    $channel->telegramIntegrationReadiness()->create(['source' => 'telegram_bot_api', 'status' => 'ready', 'reviewed_at' => now()]);

    return $channel;
}

test('socials can save a media template as a draft and an administrator can approve it', function () {
    Storage::fake('local');
    $socials = User::factory()->create(['role' => 'socials']);
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($socials)->post(route('admin.telegram-post-templates.store'), [
        'name' => 'Nigeria evening',
        'body' => 'Approved offer copy.',
        'cta_url' => 'https://www.exotic-example.com/?utm_source=telegram',
        'button_label' => 'Open offer',
        'media' => UploadedFile::fake()->image('offer.jpg'),
    ])->assertRedirect(route('admin.telegram-posts.index'));

    $template = TelegramPostTemplate::query()->firstOrFail();
    expect($template->status)->toBe('draft');
    Storage::disk('local')->assertExists($template->media_path);

    $this->actingAs($admin)->patch(route('admin.telegram-post-templates.approve', $template))
        ->assertRedirect(route('admin.telegram-posts.index'));

    $this->assertDatabaseHas('telegram_post_templates', ['id' => $template->id, 'status' => 'approved', 'approved_by' => $admin->id]);
});

test('an active campaign randomly selects an approved template and creates one post per target channel', function () {
    Queue::fake();
    config()->set('services.directory.telegram_posting.enabled', true);
    config()->set('services.directory.telegram_posting.token', 'test-token');
    $author = User::factory()->create(['role' => 'socials']);
    $template = TelegramPostTemplate::create(['author_id' => $author->id, 'approved_by' => $author->id, 'name' => 'Approved template', 'body' => 'Campaign copy.', 'status' => 'approved', 'reviewed_at' => now()]);
    $firstChannel = campaignTargetChannel('1');
    $secondChannel = campaignTargetChannel('2');
    $campaign = TelegramPostCampaign::create(['author_id' => $author->id, 'approved_by' => $author->id, 'name' => 'Hourly rotation', 'status' => 'active', 'interval_minutes' => 60, 'starts_at' => now()->subHour(), 'next_run_at' => now()->subMinute()]);
    $campaign->templates()->attach($template);
    $campaign->channels()->attach([$firstChannel->id, $secondChannel->id]);

    $this->artisan('directory:dispatch-telegram-post-campaigns')
        ->expectsOutput('Created 2 Telegram campaign post(s).')
        ->assertSuccessful();

    $this->assertDatabaseHas('telegram_channel_posts', ['telegram_post_campaign_id' => $campaign->id, 'channel_id' => $firstChannel->id, 'telegram_post_template_id' => $template->id, 'status' => 'scheduled']);
    $this->assertDatabaseHas('telegram_channel_posts', ['telegram_post_campaign_id' => $campaign->id, 'channel_id' => $secondChannel->id, 'telegram_post_template_id' => $template->id, 'status' => 'scheduled']);
    $this->assertDatabaseHas('telegram_post_campaigns', ['id' => $campaign->id, 'status' => 'active']);
});

test('disabled delivery leaves active campaigns untouched', function () {
    config()->set('services.directory.telegram_posting.enabled', false);
    $campaign = TelegramPostCampaign::create(['name' => 'Paused by configuration', 'status' => 'active', 'interval_minutes' => 60, 'starts_at' => now()->subHour(), 'next_run_at' => now()->subMinute()]);

    $this->artisan('directory:dispatch-telegram-post-campaigns')
        ->expectsOutput('Telegram posting is disabled; campaigns were left untouched.')
        ->assertSuccessful();

    $this->assertDatabaseHas('telegram_post_campaigns', ['id' => $campaign->id, 'next_run_at' => $campaign->next_run_at]);
});
