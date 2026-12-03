<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DirectoryOperationAlert extends Model
{
    protected $fillable = ['channel_id', 'fingerprint', 'type', 'severity', 'message', 'context', 'status', 'detected_at', 'resolved_at'];

    protected function casts(): array
    {
        return ['context' => 'array', 'detected_at' => 'datetime', 'resolved_at' => 'datetime'];
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class);
    }
}
