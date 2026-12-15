<?php

namespace App\Domain\TelegramPosting;

use App\Models\DirectoryOperationAlert;
use App\Models\TelegramPostCampaign;
use App\Models\TelegramPostTemplate;

class TelegramPostCampaignDispatcher
{
    public function dispatch(TelegramPostCampaign $campaign): int
    {
        $campaign->loadMissing(['channels', 'templates']);
        $templates = $campaign->templates->where('status', 'approved');

        if ($templates->isEmpty() || $campaign->channels->isEmpty()) {
            DirectoryOperationAlert::query()->updateOrCreate(
                ['fingerprint' => "telegram_campaign:{$campaign->id}"],
                ['type' => 'telegram_campaign', 'severity' => 'critical', 'message' => 'Telegram campaign could not create posts because it has no approved templates or target channels.', 'context' => ['campaign_id' => $campaign->id], 'status' => 'open', 'detected_at' => now(), 'resolved_at' => null],
            );

            return 0;
        }

        /** @var TelegramPostTemplate $template */
        $template = $templates->random();

        foreach ($campaign->channels as $channel) {
            $campaign->posts()->create([
                'telegram_post_template_id' => $template->id,
                'channel_id' => $channel->id,
                'author_id' => $campaign->author_id,
                'approved_by' => $campaign->approved_by,
                'body' => $template->body,
                'cta_url' => $template->cta_url,
                'button_label' => $template->button_label,
                'media_path' => $template->media_path,
                'media_type' => $template->media_type,
                'media_name' => $template->media_name,
                'status' => 'scheduled',
                'scheduled_at' => now(),
            ]);
        }

        $nextRunAt = $campaign->next_run_at?->copy()->addMinutes($campaign->interval_minutes) ?? now()->addMinutes($campaign->interval_minutes);

        while ($nextRunAt->lte(now())) {
            $nextRunAt->addMinutes($campaign->interval_minutes);
        }

        $campaign->update(['next_run_at' => $nextRunAt, 'last_dispatched_at' => now()]);

        return $campaign->channels->count();
    }
}
