<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservationProduct extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'reservation_id',
        'product_id',
        'quantity',
        'unit_price',
    ];

    /**
     * Get the reservation that owns the reservation product.
     */
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * Get the product that owns the reservation product.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
