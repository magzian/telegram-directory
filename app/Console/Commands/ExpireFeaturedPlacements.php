<?php

namespace App\Console\Commands;

use App\Domain\ChannelOperations\ChannelChangeAuditor;
use App\Models\Channel;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('directory:expire-featured-placements')]
#[Description('Expire time-limited partner featured placements and record an audit trail')]
class ExpireFeaturedPlacements extends Command
{
    public function handle(ChannelChangeAuditor $auditor): int
    {
        $expiredChannels = Channel::query()->where('owner_type', 'partner')->where('is_featured', true)
            ->whereNotNull('featured_ends_at')->where('featured_ends_at', '<=', now())->get();

        foreach ($expiredChannels as $channel) {
            $before = $auditor->snapshot($channel);
            $channel->update(['is_featured' => false, 'feature_order' => null]);
            $auditor->record($channel, 'featured_placement_expired', $before, null);
        }

        $this->info("Expired {$expiredChannels->count()} featured partner placements.");

        return self::SUCCESS;
    }
}
