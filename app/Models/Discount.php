<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Discount
 *
 * Represents a discount in the system.
 *
 * @package App\Models
 *
 * @property int $id
 * @property string $name
 * @property string $type  Discount type (fixed or percent)
 * @property float $amount Discount value (amount or percentage)
 * @property \Illuminate\Support\Carbon|null $expired_at Expiration date of the discount
 * @property bool $active Whether the discount is active
 * @property int $created_by ID of the user who created the discount
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Discount extends Model
{
    use SoftDeletes; // Enables soft deletes (deleted records are not permanently removed)

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'type',
        'amount',
        'expired_at',
        'active',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'active'     => 'boolean',
    ];

    /**
     * Scope a query to only include active discounts.
     *
     * Usage: Discount::active()->get();
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('active', 1);
    }


    /**
     * Calculate the discount amount based on the subtotal.
     *
     * This method supports two discount types:
     * 1. 'percent' - calculates a percentage of the subtotal.
     * 2. 'fixed'   - applies a fixed amount, but does not exceed the subtotal.
     *
     * @param float $subtotal The total amount before discount.
     * @return float The calculated discount amount.
     */
    public function calculateDiscount($subtotal)
    {

        if ($this->type === 'percent') {
            return ($subtotal * $this->amount) / 100;
        }

        if ($this->type === 'fixed') {
            return min($this->amount, $subtotal);
        }

        return 0;
    }

}
