<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'venue_id',
        'ground_id',
        'sport_id',
        'booking_date',
        'start_time',
        'end_time',
        'total_amount',
        'status',
        'notes',
        'player_details',
        'payment_at',
        'payment_method',
        'payment_reference'
    ];

    protected $casts = [
        'booking_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'total_amount' => 'decimal:2',
        'player_details' => 'array',
        'payment_at' => 'datetime'
    ];

    /**
     * Get the user that owns the booking.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the venue for the booking.
     */
    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    /**
     * Get the ground for the booking.
     */
    public function ground(): BelongsTo
    {
        return $this->belongsTo(Ground::class);
    }

    /**
     * Get the sport for the booking.
     */
    public function sport(): BelongsTo
    {
        return $this->belongsTo(Sport::class);
    }

    /**
     * Calculate booking duration in hours.
     */
    public function getDurationHours(): float
    {
        $start = strtotime($this->start_time);
        $end = strtotime($this->end_time);
        return ($end - $start) / 3600;
    }

    /**
     * Check if booking can be cancelled.
     */
    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']) && 
               $this->booking_date > now()->toDateString();
    }

    /**
     * Check if booking is upcoming.
     */
    public function isUpcoming(): bool
    {
        return $this->booking_date >= now()->toDateString() && 
               in_array($this->status, ['confirmed', 'pending']);
    }
}
