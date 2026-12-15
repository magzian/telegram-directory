<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTelegramPostCampaignRequest;
use App\Models\Channel;
use App\Models\TelegramPostCampaign;
use App\Models\TelegramPostTemplate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class TelegramPostCampaignController extends Controller
{
    public function store(StoreTelegramPostCampaignRequest $request): RedirectResponse
    {
        $templateIds = $request->collect('template_ids')->map(fn ($id): int => (int) $id);
        $channelIds = $request->collect('channel_ids')->map(fn ($id): int => (int) $id);

        if (TelegramPostTemplate::query()->whereIn('id', $templateIds)->where('status', 'approved')->count() !== $templateIds->count()) {
            throw ValidationException::withMessages(['template_ids' => ['Select only approved Telegram templates.']]);
        }

        if ($this->eligibleChannels()->whereIn('id', $channelIds)->count() !== $channelIds->count()) {
            throw ValidationException::withMessages(['channel_ids' => ['Select only live Exotic channels with a ready Bot API integration.']]);
        }

        $campaign = TelegramPostCampaign::query()->create([
            ...$request->safe()->only(['name', 'interval_minutes', 'starts_at', 'ends_at']),
            'author_id' => $request->user()->id,
        ]);
        $campaign->templates()->sync($templateIds);
        $campaign->channels()->sync($channelIds);

        return to_route('admin.telegram-posts.index')->with('success', 'Campaign saved as a draft pending administrator activation.');
    }

    public function activate(TelegramPostCampaign $telegramPostCampaign): RedirectResponse
    {
        if ($telegramPostCampaign->templates()->where('status', 'approved')->count() !== $telegramPostCampaign->templates()->count() || $telegramPostCampaign->channels()->count() === 0) {
            return to_route('admin.telegram-posts.index')->with('error', 'Campaign activation requires approved templates and at least one target channel.');
        }

        $telegramPostCampaign->update([
            'status' => 'active',
            'approved_by' => request()->user()->id,
            'next_run_at' => $telegramPostCampaign->starts_at,
        ]);

        return to_route('admin.telegram-posts.index')->with('success', 'Campaign activated. The scheduler will create one post per target channel at each interval.');
    }

    public function pause(TelegramPostCampaign $telegramPostCampaign): RedirectResponse
    {
        $telegramPostCampaign->update(['status' => 'paused']);

        return to_route('admin.telegram-posts.index')->with('success', 'Campaign paused. Future posts will not be created.');
    }

    /** @return Builder<Channel> */
    private function eligibleChannels(): Builder
    {
        return Channel::query()->live()->where('owner_type', 'exotic')->whereNotNull('telegram_chat_id')
            ->whereHas('telegramIntegrationReadiness', fn (Builder $query): Builder => $query->where('source', 'telegram_bot_api')->where('status', 'ready'));
    }
}
