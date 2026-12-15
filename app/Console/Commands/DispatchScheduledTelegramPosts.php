<?php

namespace App\Console\Commands;

use App\Jobs\PublishTelegramChannelPost;
use App\Models\TelegramChannelPost;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('directory:dispatch-scheduled-telegram-posts')]
#[Description('Queue approved Telegram posts when their scheduled time arrives')]
class DispatchScheduledTelegramPosts extends Command
{
    public function handle(): int
    {
        if (! config('services.directory.telegram_posting.enabled') || blank(config('services.directory.telegram_posting.token'))) {
            $this->info('Telegram posting is disabled; scheduled posts were left untouched.');

            return self::SUCCESS;
        }

        $queued = 0;
        $scheduledAt = now();

        TelegramChannelPost::query()
            ->where('status', 'scheduled')
            ->where('scheduled_at', '<=', $scheduledAt)
            ->lazyById()
            ->each(function (TelegramChannelPost $post) use (&$queued): void {
                $claimed = TelegramChannelPost::query()
                    ->whereKey($post)
                    ->where('status', 'scheduled')
                    ->update(['status' => 'publishing']);

                if ($claimed !== 1) {
                    return;
                }

                PublishTelegramChannelPost::dispatch($post->id)->onQueue(config('services.directory.telegram_posting.queue'));
                $queued++;
            });

        $this->info("Queued {$queued} scheduled Telegram post(s).");

        return self::SUCCESS;
    }
}
