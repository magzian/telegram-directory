<?php

namespace App\Domain\TelegramPosting;

use App\Models\DirectoryOperationAlert;
use App\Models\TelegramChannelPost;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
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
            $response = $this->send($post, $channel->telegram_chat_id);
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

        DirectoryOperationAlert::query()->where('fingerprint', "telegram_post:{$post->id}")
            ->update(['status' => 'resolved', 'resolved_at' => now()]);
    }

    private function send(TelegramChannelPost $post, string $chatId): Response
    {
        $url = 'https://api.telegram.org/bot'.config('services.directory.telegram_posting.token').'/';
        $button = $post->button_label && $post->cta_url
            ? ['inline_keyboard' => [[['text' => $post->button_label, 'url' => $post->cta_url]]]]
            : null;

        if (blank($post->media_path)) {
            return Http::acceptJson()->asJson()->connectTimeout(5)->timeout(15)->post($url.'sendMessage', array_filter([
                'chat_id' => $chatId,
                'text' => $post->messageText(),
                'reply_markup' => $button,
            ]));
        }

        $field = match ($post->media_type) {
            'image/jpeg', 'image/png', 'image/webp' => 'photo',
            'video/mp4' => 'video',
            default => 'document',
        };
        $method = match ($field) {
            'photo' => 'sendPhoto',
            'video' => 'sendVideo',
            default => 'sendDocument',
        };

        return Http::acceptJson()->connectTimeout(5)->timeout(30)
            ->attach($field, Storage::disk('local')->get($post->media_path), $post->media_name ?? basename($post->media_path))
            ->post($url.$method, array_filter(['chat_id' => $chatId, 'caption' => $post->messageText(), 'reply_markup' => $button ? json_encode($button) : null]));
    }

    private function markFailed(TelegramChannelPost $post, string $code, string $message): void
    {
        $post->update([
            'status' => 'failed',
            'failure_code' => $code,
            'failure_message' => $message,
        ]);

        DirectoryOperationAlert::query()->updateOrCreate(
            ['fingerprint' => "telegram_post:{$post->id}"],
            ['channel_id' => $post->channel_id, 'type' => 'telegram_post', 'severity' => 'critical', 'message' => 'Telegram post delivery needs manual verification.', 'context' => ['post_id' => $post->id, 'failure_code' => $code], 'status' => 'open', 'detected_at' => now(), 'resolved_at' => null],
        );
    }
}
