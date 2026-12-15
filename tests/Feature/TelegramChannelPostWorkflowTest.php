<?php

use App\Domain\TelegramPosting\TelegramPostPublisher;
use App\Jobs\PublishTelegramChannelPost;
use App\Models\Channel;
use App\Models\Country;
use App\Models\TelegramChannelPost;
use App\Models\User;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

function postingChannel(array $attributes = []): Channel
{
    $country = Country::create(['name' => 'Nigeria', 'iso_code' => 'NG', 'slug' => 'nigeria']);
    $channel = Channel::create([
        'telegram_chat_id' => '-1001234567890',
        'title' => 'Exotic Nigeria',
        'slug' => 'exotic-nigeria',
        'summary' => 'Official channel.',
        'country_id' => $country->id,
        'owner_type' => 'exotic',
        'status' => 'live',
        ...$attributes,
    ]);
    $channel->telegramIntegrationReadiness()->create(['source' => 'telegram_bot_api', 'status' => 'ready', 'reviewed_at' => now()]);

    return $channel;
}

function postingPayload(Channel $channel): array
{
    return [
        'channel_id' => $channel->id,
        'body' => 'Tonight’s approved update is live.',
        'cta_url' => 'https://www.exotic-example.com/?utm_source=telegram&utm_medium=social&utm_campaign=nigeria',
    ];
}

test('socials can save a text post as a draft for a ready Exotic channel', function () {
    $channel = postingChannel();
    $socials = User::factory()->create(['role' => 'socials']);

    $this->actingAs($socials)
        ->post(route('admin.telegram-posts.store'), postingPayload($channel))
        ->assertRedirect(route('admin.telegram-posts.index'));

    $this->assertDatabaseHas('telegram_channel_posts', [
        'channel_id' => $channel->id,
        'author_id' => $socials->id,
        'status' => 'draft',
        'body' => 'Tonight’s approved update is live.',
    ]);
});

test('a draft cannot target a partner channel or a channel without ready Bot API access', function (array $attributes): void {
    $channel = postingChannel($attributes);
    $socials = User::factory()->create(['role' => 'socials']);

    if ($channel->owner_type === 'partner') {
        $channel->telegramIntegrationReadiness()->update(['status' => 'ready']);
    } else {
        $channel->telegramIntegrationReadiness()->update(['status' => 'unavailable']);
    }

    $this->actingAs($socials)
        ->from(route('admin.telegram-posts.index'))
        ->post(route('admin.telegram-posts.store'), postingPayload($channel))
        ->assertRedirect(route('admin.telegram-posts.index'))
        ->assertSessionHasErrors('channel_id');

    $this->assertDatabaseCount('telegram_channel_posts', 0);
})->with([
    'partner channel' => [['owner_type' => 'partner']],
    'unready Bot API channel' => [[]],
]);

test('only an administrator can approve a Telegram post', function () {
    $post = TelegramChannelPost::create([
        'channel_id' => postingChannel()->id,
        'author_id' => User::factory()->create(['role' => 'socials'])->id,
        'body' => 'Approved copy.',
    ]);
    $socials = User::factory()->create(['role' => 'socials']);

    $this->actingAs($socials)
        ->patch(route('admin.telegram-posts.approve', $post), [])
        ->assertForbidden();
});

test('an administrator can approve and schedule a draft', function () {
    $post = TelegramChannelPost::create([
        'channel_id' => postingChannel()->id,
        'author_id' => User::factory()->create(['role' => 'socials'])->id,
        'body' => 'Approved copy.',
    ]);
    $admin = User::factory()->create(['role' => 'admin']);
    $scheduledAt = now()->addHour();

    $this->actingAs($admin)
        ->patch(route('admin.telegram-posts.approve', $post), ['scheduled_at' => $scheduledAt->format('Y-m-d H:i:s')])
        ->assertRedirect(route('admin.telegram-posts.index'));

    $this->assertDatabaseHas('telegram_channel_posts', [
        'id' => $post->id,
        'approved_by' => $admin->id,
        'status' => 'scheduled',
    ]);
});

test('the scheduler atomically queues only due scheduled posts when posting is enabled', function () {
    Queue::fake();
    config()->set('services.directory.telegram_posting.enabled', true);
    config()->set('services.directory.telegram_posting.token', 'test-token');
    $post = TelegramChannelPost::create([
        'channel_id' => postingChannel()->id,
        'body' => 'Scheduled copy.',
        'status' => 'scheduled',
        'scheduled_at' => now()->subMinute(),
    ]);

    $this->artisan('directory:dispatch-scheduled-telegram-posts')
        ->expectsOutput('Queued 1 scheduled Telegram post(s).')
        ->assertSuccessful();

    $this->assertDatabaseHas('telegram_channel_posts', ['id' => $post->id, 'status' => 'publishing']);
    Queue::assertPushed(PublishTelegramChannelPost::class, fn (PublishTelegramChannelPost $job): bool => $job->telegramChannelPostId === $post->id);
});

test('the scheduler leaves scheduled posts untouched while posting is disabled', function () {
    Queue::fake();
    config()->set('services.directory.telegram_posting.enabled', false);
    $post = TelegramChannelPost::create([
        'channel_id' => postingChannel()->id,
        'body' => 'Scheduled copy.',
        'status' => 'scheduled',
        'scheduled_at' => now()->subMinute(),
    ]);

    $this->artisan('directory:dispatch-scheduled-telegram-posts')
        ->expectsOutput('Telegram posting is disabled; scheduled posts were left untouched.')
        ->assertSuccessful();

    $this->assertDatabaseHas('telegram_channel_posts', ['id' => $post->id, 'status' => 'scheduled']);
    Queue::assertNothingPushed();
});

test('a successful Bot API response records the Telegram message ID without a retry', function () {
    config()->set('services.directory.telegram_posting.enabled', true);
    config()->set('services.directory.telegram_posting.token', 'test-token');
    Http::fake([
        'https://api.telegram.org/bottest-token/sendMessage' => Http::response(['ok' => true, 'result' => ['message_id' => 456]], 200),
    ]);
    $post = TelegramChannelPost::create([
        'channel_id' => postingChannel()->id,
        'body' => 'Approved copy.',
        'cta_url' => 'https://www.exotic-example.com/?utm_source=telegram',
        'status' => 'publishing',
    ]);

    (new PublishTelegramChannelPost($post->id))->handle(app(TelegramPostPublisher::class));

    $this->assertDatabaseHas('telegram_channel_posts', [
        'id' => $post->id,
        'status' => 'published',
        'telegram_message_id' => 456,
    ]);
    Http::assertSent(function (Request $request): bool {
        return $request->url() === 'https://api.telegram.org/bottest-token/sendMessage'
            && $request['chat_id'] === '-1001234567890'
            && $request['text'] === "Approved copy.\n\nhttps://www.exotic-example.com/?utm_source=telegram";
    });
});
