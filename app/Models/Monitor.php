<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Monitor extends Model
{
    protected $fillable = [
        'name',
        'url',
        'status',
        'last_checked_at',
        'response_time_ms',
    ];

    protected function casts(): array
    {
        return [
            'last_checked_at' => 'datetime',
            'response_time_ms' => 'integer',
        ];
    }

    public function checkLogs(): HasMany
    {
        return $this->hasMany(CheckLog::class);
    }

    public function latestLog()
    {
        return $this->hasOne(CheckLog::class)->latestOfMany();
    }
}
