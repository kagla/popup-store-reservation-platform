<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'popup_store_id',
        'name',
        'description',
        'image',
        'price',
        'current_stock',
        'version',
    ];

    /**
     * Get the popup store that owns the product.
     */
    public function popupStore(): BelongsTo
    {
        return $this->belongsTo(PopupStore::class);
    }

    /**
     * Get the reservation products for the product.
     */
    public function reservationProducts(): HasMany
    {
        return $this->hasMany(ReservationProduct::class);
    }

    /**
     * Decrement stock using Optimistic Locking with version column.
     *
     * Updates the stock only if the current version matches,
     * then increments the version to prevent concurrent modifications.
     */
    public function decrementStock(int $quantity = 1): bool
    {
        $affected = static::where('id', $this->id)
            ->where('version', $this->version)
            ->where('current_stock', '>=', $quantity)
            ->update([
                'current_stock' => $this->current_stock - $quantity,
                'version' => $this->version + 1,
            ]);

        if ($affected > 0) {
            $this->current_stock -= $quantity;
            $this->version += 1;

            return true;
        }

        return false;
    }
}
