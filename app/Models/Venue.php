<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venue extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'address',
        'city',
        'state',
        'postal_code',
        'latitude',
        'longitude',
        'phone',
        'email',
        'amenities',
        'opening_time',
        'closing_time',
        'is_active'
    ];

    protected $casts = [
        'amenities' => 'array',
        'is_active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8'
    ];

    /**
     * Get the opening time formatted for HTML time input
     */
    public function getOpeningTimeAttribute($value)
    {
        return $value ? date('H:i', strtotime($value)) : null;
    }

    /**
     * Get the closing time formatted for HTML time input
     */
    public function getClosingTimeAttribute($value)
    {
        return $value ? date('H:i', strtotime($value)) : null;
    }

    /**
     * Get the grounds for the venue.
     */
    public function grounds(): HasMany
    {
        return $this->hasMany(Ground::class);
    }

    /**
     * Get the bookings for the venue.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get active grounds for the venue.
     */
    public function activeGrounds(): HasMany
    {
        return $this->hasMany(Ground::class)->where('is_active', true);
    }

    /**
     * Calculate distance from given coordinates
     */
    public function getDistanceFrom($latitude, $longitude)
    {
        if (!$this->latitude || !$this->longitude) {
            return null;
        }

        $earthRadius = 6371; // Earth's radius in kilometers

        $latFrom = deg2rad($latitude);
        $lonFrom = deg2rad($longitude);
        $latTo = deg2rad($this->latitude);
        $lonTo = deg2rad($this->longitude);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos($latFrom) * cos($latTo) *
             sin($lonDelta / 2) * sin($lonDelta / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
