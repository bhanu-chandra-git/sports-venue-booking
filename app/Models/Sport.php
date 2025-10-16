<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sport extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'icon',
        'min_players',
        'max_players',
        'duration_minutes',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'min_players' => 'integer',
        'max_players' => 'integer',
        'duration_minutes' => 'integer'
    ];

    /**
     * Get the bookings for the sport.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get grounds that support this sport.
     * Note: This is a custom method, not a traditional relationship
     */
    public function getGroundsAttribute()
    {
        return Ground::whereJsonContains('available_sports', $this->id)->get();
    }

    /**
     * Get count of grounds that support this sport.
     */
    public function getGroundsCountAttribute()
    {
        return Ground::whereJsonContains('available_sports', $this->id)->count();
    }
}
