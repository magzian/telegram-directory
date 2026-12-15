<?php

namespace App\Http\Controllers\Admin;

use App\Domain\TelegramPosting\TelegramPostPublisher;
use App\Http\Controllers\Controller;
use App\Http\Requests\ApproveTelegramChannelPostRequest;
use App\Http\Requests\StoreTelegramChannelPostRequest;
use App\Jobs\PublishTelegramChannelPost;
use App\Models\Channel;
use App\Models\TelegramChannelPost;
use App\Models\TelegramPostCampaign;
use App\Models\TelegramPostTemplate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class TelegramChannelPostController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/TelegramPosts/Index', [
            'postingEnabled' => TelegramPostPublisher::isEnabled(),
            'eligibleChannels' => $this->eligibleChannels()->get(['id', 'title', 'telegram_chat_id']),
            'templates' => TelegramPostTemplate::query()->with(['author:id,name', 'approver:id,name'])->latest()->get()
                ->map(fn (TelegramPostTemplate $template) => [...$template->only(['id', 'name', 'body', 'cta_url', 'button_label', 'media_name', 'media_type', 'status', 'reviewed_at']), 'author' => $template->author?->only(['name']), 'approver' => $template->approver?->only(['name'])]),
            'campaigns' => TelegramPostCampaign::query()->with(['channels:id,title', 'templates:id,name', 'author:id,name', 'approver:id,name'])->latest()->get()
                ->map(fn (TelegramPostCampaign $campaign) => [...$campaign->only(['id', 'name', 'status', 'interval_minutes', 'starts_at', 'ends_at', 'next_run_at', 'last_dispatched_at']), 'channels' => $campaign->channels->map->only(['id', 'title']), 'templates' => $campaign->templates->map->only(['id', 'name']), 'author' => $campaign->author?->only(['name']), 'approver' => $campaign->approver?->only(['name'])]),
            'posts' => TelegramChannelPost::query()
                ->with(['channel:id,title,telegram_chat_id', 'author:id,name', 'approver:id,name'])
                ->latest()
                ->get()
                ->map(fn (TelegramChannelPost $post) => [
                    ...$post->only(['id', 'channel_id', 'author_id', 'approved_by', 'body', 'cta_url', 'status', 'scheduled_at', 'published_at', 'telegram_message_id', 'failure_code', 'failure_message', 'created_at']),
                    'channel' => $post->channel?->only(['id', 'title', 'telegram_chat_id']),
                    'author' => $post->author?->only(['id', 'name']),
                    'approver' => $post->approver?->only(['id', 'name']),
                ]),
        ]);
    }

    public function store(StoreTelegramChannelPostRequest $request): RedirectResponse
    {
        $channel = $this->eligibleChannels()->find($request->integer('channel_id'));

        if ($channel === null) {
            throw ValidationException::withMessages(['channel_id' => ['Select a live Exotic channel with a ready Bot API integration.']]);
        }

        TelegramChannelPost::query()->create([
            ...$request->safe()->only(['channel_id', 'body', 'cta_url', 'scheduled_at']),
            'author_id' => $request->user()->id,
        ]);

        return to_route('admin.telegram-posts.index')->with('success', 'Telegram post saved as a draft.');
    }

    public function approve(ApproveTelegramChannelPostRequest $request, TelegramChannelPost $telegramChannelPost): RedirectResponse
    {
        if ($telegramChannelPost->status !== 'draft') {
            throw ValidationException::withMessages(['post' => ['Only drafts can be approved.']]);
        }

        $scheduledAt = $request->date('scheduled_at') ?? $telegramChannelPost->scheduled_at;

        $telegramChannelPost->update([
            'approved_by' => $request->user()->id,
            'scheduled_at' => $scheduledAt,
            'status' => $scheduledAt?->isFuture() ? 'scheduled' : 'approved',
            'failure_code' => null,
            'failure_message' => null,
        ]);

        return to_route('admin.telegram-posts.index')->with('success', $scheduledAt?->isFuture() ? 'Telegram post approved and scheduled.' : 'Telegram post approved for manual publishing.');
    }

    public function publish(TelegramChannelPost $telegramChannelPost): RedirectResponse
    {
        if (! TelegramPostPublisher::isEnabled()) {
            return to_route('admin.telegram-posts.index')->with('error', 'Telegram posting is disabled until an approved bot token is configured.');
        }

        $claimed = TelegramChannelPost::query()
            ->whereKey($telegramChannelPost)
            ->where('status', 'approved')
            ->update(['status' => 'publishing']);

        if ($claimed !== 1) {
            return to_route('admin.telegram-posts.index')->with('error', 'Only an approved post can be queued for publishing.');
        }

        PublishTelegramChannelPost::dispatch($telegramChannelPost->id)->onQueue(config('services.directory.telegram_posting.queue'));

        return to_route('admin.telegram-posts.index')->with('success', 'Telegram post queued. Confirm the recorded Telegram message ID before considering delivery complete.');
    }

    /**
     * @return Builder<Channel>
     */
    private function eligibleChannels(): Builder
    {
        return Channel::query()
            ->live()
            ->where('owner_type', 'exotic')
            ->whereNotNull('telegram_chat_id')
            ->whereHas('telegramIntegrationReadiness', fn (Builder $query): Builder => $query
                ->where('source', 'telegram_bot_api')
                ->where('status', 'ready'))
            ->orderBy('title');
    }
}
