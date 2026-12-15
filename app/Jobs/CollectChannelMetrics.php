<?php

namespace App\Jobs;

use App\Models\Channel;
use App\Models\ChannelSyncRun;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Attributes\WithoutRelations;
use Illuminate\Support\Facades\Log;

#[WithoutRelations]
class CollectChannelMetrics implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public function __construct(public Channel $channel) {}

    public function uniqueId(): string
    {
        return "channel-metrics-{$this->channel->getKey()}";
    }

    public function handle(): void
    {
        if (! config('services.directory.telegram_collection.enabled')) {
            Log::warning('Telegram metric collector job skipped because collection is disabled.', ['channel_id' => $this->channel->id]);

            return;
        }

        $readiness = $this->channel->telegramIntegrationReadiness;

        ChannelSyncRun::create([
            'channel_id' => $this->channel->id,
            'source' => $readiness?->source ?? 'telegram_bot_api',
            'status' => 'unavailable',
            'started_at' => now(),
            'finished_at' => now(),
            'error_code' => $readiness?->status === 'ready' ? 'collector_adapter_not_configured' : 'integration_not_ready',
            'error_message' => $readiness?->status === 'ready'
                ? 'No approved Telegram metric collector adapter is configured.'
                : 'Telegram integration readiness must be recorded as ready before collection can run.',
        ]);
    }
}
