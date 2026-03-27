<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reservation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'order_uid',
        'user_id',
        'time_slot_id',
        'status',
        'payment_status',
        'payment_key',
        'total_amount',
        'qr_code_path',
        'checked_in',
        'checked_in_at',
    ];

    protected static function booted(): void
    {
        static::creating(function (Reservation $reservation) {
            $reservation->order_uid = (string) Str::uuid();
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'checked_in' => 'boolean',
            'checked_in_at' => 'datetime',
        ];
    }

    /**
     * Get the user that owns the reservation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the time slot that owns the reservation.
     */
    public function timeSlot(): BelongsTo
    {
        return $this->belongsTo(TimeSlot::class);
    }

    /**
     * Get the reservation products for the reservation.
     */
    public function reservationProducts(): HasMany
    {
        return $this->hasMany(ReservationProduct::class);
    }

    /**
     * Get the products for the reservation through the pivot table.
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'reservation_products')
            ->withPivot('quantity', 'unit_price');
    }
}
