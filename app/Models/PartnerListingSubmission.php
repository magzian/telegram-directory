<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerListingSubmission extends Model
{
    protected $fillable = ['channel_id', 'contact_name', 'contact_email', 'ownership_evidence', 'contact_consent_at', 'terms_version', 'compliance_status', 'reviewed_by', 'reviewed_at', 'review_notes'];

    protected function casts(): array
    {
        return ['contact_consent_at' => 'datetime', 'reviewed_at' => 'datetime'];
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
