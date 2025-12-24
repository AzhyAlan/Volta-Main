<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'user_id',
        'pc_id',
        'start_time',
        'end_time',
        'hours',
        'minutes',
        'group_id',
        'reservation_name',
        'reservation_phone',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'status' => 'string',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pc(): BelongsTo
    {
        return $this->belongsTo(PC::class, 'pc_id');
    }
}
