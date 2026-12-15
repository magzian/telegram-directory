<?php

namespace App\Domain\ChannelOperations;

use App\Models\Channel;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PartnerListingReviewer
{
    public function __construct(private ChannelChangeAuditor $auditor) {}

    public function review(Channel $channel, string $outcome, User $reviewer, ?string $reviewNotes = null): void
    {
        if ($channel->owner_type !== 'partner' || $channel->status !== 'pending_verification' || $channel->partnerSubmission === null) {
            throw ValidationException::withMessages(['channel' => ['Only pending partner listings can be reviewed.']]);
        }

        DB::transaction(function () use ($channel, $outcome, $reviewer, $reviewNotes): void {
            $before = $this->auditor->snapshot($channel);
            $approved = $outcome === 'approved';
            $channel->update([
                'status' => $approved ? 'live' : 'archived',
                'last_verified_at' => $approved ? now() : $channel->last_verified_at,
            ]);
            $channel->partnerSubmission->update([
                'compliance_status' => $approved ? 'approved' : 'rejected',
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
                'review_notes' => $reviewNotes,
            ]);
            $this->auditor->record($channel, $approved ? 'partner_approved' : 'partner_rejected', $before, $reviewer);
        });
    }
}
