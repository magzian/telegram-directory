<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClickEventAggregate extends Model
{
    protected $fillable = ['event_date', 'channel_id', 'country_id', 'event_type', 'placement', 'campaign', 'count'];

    protected function casts(): array
    {
        return ['event_date' => 'date'];
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
