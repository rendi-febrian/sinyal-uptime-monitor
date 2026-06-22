<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CheckLog extends Model
{
    protected $fillable = [
        'monitor_id',
        'status',
        'response_time_ms',
        'status_code',
        'error_message',
    ];

    protected function casts(): array
    {
        return [
            'response_time_ms' => 'integer',
            'status_code' => 'integer',
        ];
    }

    public function monitor(): BelongsTo
    {
        return $this->belongsTo(Monitor::class);
    }
}
