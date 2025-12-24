<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PC extends Model
{
    protected $table = 'pcs';
    
    protected $fillable = [
        'name',
        'status',
        'specifications',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'pc_id');
    }

    public function activeReservation()
    {
        return $this->hasOne(Reservation::class)
            ->where('status', 'active')
            ->orWhere('status', 'pending');
    }
}
