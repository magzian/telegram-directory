<?php

namespace App\Domain\ChannelOperations;

use App\Models\Channel;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PartnerListingReviewer
{
    public function __construct(private ChannelChangeAuditor $auditor) {}

    public function review(Channel $channel, string $outcome, User $reviewer): void
    {
        if ($channel->owner_type !== 'partner' || $channel->status !== 'pending_verification') {
            throw ValidationException::withMessages(['channel' => ['Only pending partner listings can be reviewed.']]);
        }

        DB::transaction(function () use ($channel, $outcome, $reviewer): void {
            $before = $this->auditor->snapshot($channel);
            $approved = $outcome === 'approved';
            $channel->update([
                'status' => $approved ? 'live' : 'archived',
                'last_verified_at' => $approved ? now() : $channel->last_verified_at,
            ]);
            $this->auditor->record($channel, $approved ? 'partner_approved' : 'partner_rejected', $before, $reviewer);
        });
    }
}
