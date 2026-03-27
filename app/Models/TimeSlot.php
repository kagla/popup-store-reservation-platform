<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TimeSlot extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'popup_store_id',
        'date',
        'start_time',
        'end_time',
        'max_capacity',
        'current_bookings',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    /**
     * Get the popup store that owns the time slot.
     */
    public function popupStore(): BelongsTo
    {
        return $this->belongsTo(PopupStore::class);
    }

    /**
     * Get the reservations for the time slot.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Check if the time slot has available capacity.
     */
    public function isAvailable(): bool
    {
        return $this->current_bookings < $this->max_capacity;
    }
}
