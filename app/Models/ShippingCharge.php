<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class ShippingCharge
 *
 * Represents a shipping chaarge in the system.
 *
 * @package App\Models
 *
 * @property int $id
 * @property string $name
 * @property float $price
 * @property bool $active Whether the shipping charge is active
 * @property int $created_by ID of the user who created the discount
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class ShippingCharge extends Model
{
    use SoftDeletes; // Enables soft deletes (deleted records are not permanently removed)

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'price',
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
     * Scope a query to only include active shipping charges.
     *
     * Usage: ShippingCharge::active()->get();
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('active', 1);
    }
}
