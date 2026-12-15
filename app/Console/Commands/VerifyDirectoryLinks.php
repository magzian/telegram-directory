<?php

namespace App\Console\Commands;

use App\Models\ChannelLink;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

#[Signature('directory:verify-links {--limit=100 : Maximum links to check}')]
#[Description('Verify active primary Telegram link destinations.')]
class VerifyDirectoryLinks extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $links = ChannelLink::query()->where('is_primary', true)->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->orderBy('last_checked_at')->limit((int) $this->option('limit'))->get();

        foreach ($links as $link) {
            $this->verify($link);
        }

        $this->info("Checked {$links->count()} primary links.");

        return self::SUCCESS;
    }

    private function verify(ChannelLink $link): void
    {
        try {
            $response = Http::connectTimeout(5)->timeout(10)->retry([100, 250], throw: false)->head($link->url);
            $status = $response->status();
            $attributes = ['last_checked_at' => now(), 'last_check_status' => $status];

            if ($response->successful() || $response->redirect()) {
                $attributes['verified_at'] = now();
            }

            if (in_array($status, [404, 410], true)) {
                $attributes['is_active'] = false;
            }

            $link->update($attributes);
        } catch (ConnectionException) {
            $link->update(['last_checked_at' => now(), 'last_check_status' => null]);
        }
    }
}
