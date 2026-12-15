<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerCrossPromotionAgreement extends Model
{
    protected $fillable = ['channel_id', 'campaign_placement_id', 'channel_invite_link_id', 'deliverables', 'starts_at', 'ends_at', 'status', 'owner_team', 'proof_url', 'approved_by', 'approved_at'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'approved_at' => 'datetime'];
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class);
    }

    public function campaignPlacement(): BelongsTo
    {
        return $this->belongsTo(CampaignPlacement::class);
    }

    public function inviteLink(): BelongsTo
    {
        return $this->belongsTo(ChannelInviteLink::class, 'channel_invite_link_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
