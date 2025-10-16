<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ground extends Model
{
    use HasFactory;

    protected $fillable = [
        'venue_id',
        'name',
        'description',
        'surface_type',
        'length',
        'width',
        'hourly_rate',
        'available_sports',
        'facilities',
        'is_active'
    ];

    protected $casts = [
        'available_sports' => 'array',
        'facilities' => 'array',
        'is_active' => 'boolean',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'hourly_rate' => 'decimal:2'
    ];

    /**
     * Get the venue that owns the ground.
     */
    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    /**
     * Get the bookings for the ground.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get sports available for this ground.
     */
    public function getSportsAttribute()
    {
        if (!$this->available_sports) {
            return collect();
        }
        
        return Sport::whereIn('id', $this->available_sports)
                   ->where('is_active', true)
                   ->get();
    }

    /**
     * Check if ground supports a specific sport.
     */
    public function supportsSport($sportId): bool
    {
        return in_array($sportId, $this->available_sports ?? []);
    }

    /**
     * Check if ground is available for booking at given time.
     */
    public function isAvailable($date, $startTime, $endTime): bool
    {
        return !$this->bookings()
                    ->where('booking_date', $date)
                    ->where(function ($query) use ($startTime, $endTime) {
                        $query->whereBetween('start_time', [$startTime, $endTime])
                              ->orWhereBetween('end_time', [$startTime, $endTime])
                              ->orWhere(function ($q) use ($startTime, $endTime) {
                                  $q->where('start_time', '<=', $startTime)
                                    ->where('end_time', '>=', $endTime);
                              });
                    })
                    ->whereIn('status', ['confirmed', 'pending'])
                    ->exists();
    }
}
