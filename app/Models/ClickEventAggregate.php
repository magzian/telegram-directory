<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClickEventAggregate extends Model
{
    protected $fillable = ['event_date', 'channel_id', 'country_id', 'event_type', 'placement', 'campaign', 'count'];

    protected function casts(): array
    {
        return ['event_date' => 'date'];
    }
}
