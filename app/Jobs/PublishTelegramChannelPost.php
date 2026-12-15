<?php

namespace App\Jobs;

use App\Domain\TelegramPosting\TelegramPostPublisher;
use App\Models\TelegramChannelPost;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class PublishTelegramChannelPost implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public function __construct(public int $telegramChannelPostId) {}

    public function handle(TelegramPostPublisher $publisher): void
    {
        $post = TelegramChannelPost::query()->find($this->telegramChannelPostId);

        if ($post?->status !== 'publishing') {
            return;
        }

        $publisher->publish($post);
    }
}
