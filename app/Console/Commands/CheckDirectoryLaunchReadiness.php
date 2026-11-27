<?php

namespace App\Console\Commands;

use App\Models\Channel;
use App\Models\Country;
use App\Models\ModerationReport;
use Illuminate\Console\Command;

class CheckDirectoryLaunchReadiness extends Command
{
    protected $signature = 'directory:launch-readiness';

    protected $description = 'Check directory data that must be resolved before a controlled launch';

    public function handle(): int
    {
        $issues = [...$this->countryIssues(), ...$this->channelIssues(), ...$this->trustIssues()];

        if ($issues === []) {
            $this->info('Ready for controlled launch. Complete external compliance and backup checks before publishing.');

            return self::SUCCESS;
        }

        $this->error('Launch readiness checks failed:');
        foreach ($issues as $issue) {
            $this->line("- {$issue}");
        }

        return self::FAILURE;
    }

    private function countryIssues(): array
    {
        $countries = Country::query()->where('is_active', true)->where('seo_state', 'published')->get();
        $missingCopy = $countries->filter(fn (Country $country) => blank($country->contents()->where('locale', $country->default_locale)->where('review_state', 'published')->value('intro')));

        return [
            ...($countries->isEmpty() ? ['No active published country page exists.'] : []),
            ...$missingCopy->map(fn (Country $country) => "{$country->name} has no published local introduction."),
        ];
    }

    private function channelIssues(): array
    {
        $channels = Channel::query()->live()->with('links')->get();
        $invalidLinks = $channels->filter(fn (Channel $channel) => $channel->links->firstWhere('is_primary', true)?->availabilityStatus() !== 'active');

        return [
            ...($channels->isEmpty() ? ['No live channel listing exists.'] : []),
            ...$invalidLinks->map(fn (Channel $channel) => "{$channel->title} has no active, unexpired primary link."),
        ];
    }

    private function trustIssues(): array
    {
        $issues = [];

        if (Channel::query()->where('owner_type', 'partner')->where('status', 'pending_verification')->exists()) {
            $issues[] = 'Partner listings are waiting for moderation.';
        }

        if (ModerationReport::query()->where('status', 'open')->exists()) {
            $issues[] = 'Open moderation reports require review.';
        }

        return $issues;
    }
}
