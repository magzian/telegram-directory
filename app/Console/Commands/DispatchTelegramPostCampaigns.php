<?php

namespace App\Console\Commands;

use App\Domain\TelegramPosting\TelegramPostCampaignDispatcher;
use App\Domain\TelegramPosting\TelegramPostPublisher;
use App\Models\TelegramPostCampaign;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('directory:dispatch-telegram-post-campaigns')]
#[Description('Create due Telegram campaign posts for each approved target channel')]
class DispatchTelegramPostCampaigns extends Command
{
    public function handle(TelegramPostCampaignDispatcher $dispatcher): int
    {
        if (! TelegramPostPublisher::isEnabled()) {
            $this->info('Telegram posting is disabled; campaigns were left untouched.');

            return self::SUCCESS;
        }

        $created = 0;

        TelegramPostCampaign::query()->where('status', 'active')->where('starts_at', '<=', now())
            ->where('next_run_at', '<=', now())->where(fn ($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()))
            ->each(function (TelegramPostCampaign $campaign) use ($dispatcher, &$created): void {
                $created += $dispatcher->dispatch($campaign);
            });

        $this->info("Created {$created} Telegram campaign post(s).");

        return self::SUCCESS;
    }
}
