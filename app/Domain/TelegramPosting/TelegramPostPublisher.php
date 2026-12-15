<?php

namespace App\Domain\TelegramPosting;

use App\Models\TelegramChannelPost;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Throwable;

class TelegramPostPublisher
{
    public static function isEnabled(): bool
    {
        return config('services.directory.telegram_posting.enabled')
            && filled(config('services.directory.telegram_posting.token'));
    }

    public function publish(TelegramChannelPost $post): void
    {
        $post->loadMissing('channel.telegramIntegrationReadiness');

        if (! self::isEnabled()) {
            $this->markFailed($post, 'integration_disabled', 'Telegram posting is disabled or no approved bot token is configured.');

            return;
        }

        $channel = $post->channel;
        $readiness = $channel?->telegramIntegrationReadiness;

        if ($channel === null || $channel->owner_type !== 'exotic' || $channel->status !== 'live' || blank($channel->telegram_chat_id) || $readiness?->source !== 'telegram_bot_api' || $readiness->status !== 'ready') {
            $this->markFailed($post, 'channel_not_ready', 'The channel must be live, Exotic-owned, have a Telegram chat ID, and have a ready Bot API integration.');

            return;
        }

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->connectTimeout(5)
                ->timeout(15)
                ->post('https://api.telegram.org/bot'.config('services.directory.telegram_posting.token').'/sendMessage', [
                    'chat_id' => $channel->telegram_chat_id,
                    'text' => $post->messageText(),
                ]);
        } catch (ConnectionException) {
            $this->markFailed($post, 'connection_failed', 'The Telegram request could not be completed. Confirm delivery in Telegram before retrying manually.');

            return;
        } catch (Throwable $exception) {
            report($exception);
            $this->markFailed($post, 'publisher_exception', 'The Telegram request could not be completed. Confirm delivery in Telegram before retrying manually.');

            return;
        }

        $messageId = $response->json('result.message_id');

        if (! $response->successful() || ! $response->json('ok') || ! is_int($messageId)) {
            $this->markFailed($post, 'telegram_api_rejected', 'Telegram did not accept the post. Confirm delivery in Telegram before retrying manually.');

            return;
        }

        $post->update([
            'status' => 'published',
            'published_at' => now(),
            'telegram_message_id' => $messageId,
            'failure_code' => null,
            'failure_message' => null,
        ]);
    }

    private function markFailed(TelegramChannelPost $post, string $code, string $message): void
    {
        $post->update([
            'status' => 'failed',
            'failure_code' => $code,
            'failure_message' => $message,
        ]);
    }
}
