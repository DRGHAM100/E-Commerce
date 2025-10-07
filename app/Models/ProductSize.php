<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductSize
 *
 * Represents a single size option that belongs to a product.
 * Each size has a display name (e.g., "S", "M", "Large") and an optional price delta.
 *
 * @package App\Models
 *
 * @property int $id
 * @property int $product_id
 * @property string $name         Name/label of the size (e.g., "S", "Medium")
 * @property string $price        Decimal string with 2 fraction digits (casted)
 * @property int $sort_order      Order for UI listing
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @property-read \App\Models\Product $product
 *
 * @method static \Illuminate\Database\Eloquent\Builder|static ordered()
 * @method static \Illuminate\Database\Eloquent\Builder|static forProduct(int $productId)
 * @method static \Illuminate\Database\Eloquent\Builder|static name(string $name)
 */
class ProductSize extends Model
{
    /**
     * Mass assignable attributes.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',
        'name',
        'price',
        'sort_order',
    ];

    /**
     * Attribute casting.
     *
     * - price: stored as DECIMAL(10,2), returned as a string with 2 decimals by Eloquent.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'product_id' => 'integer',
        'sort_order' => 'integer',
        'price'      => 'decimal:2',
    ];

    /**
     * Touch parent product's updated_at when a size changes.
     *
     * @var array<int, string>
     */
    protected $touches = ['product'];

    /**
     * Model boot: normalize fields before saving.
     * - Trim name to avoid duplicates like " M " vs "M"
     */
    protected static function booted(): void
    {
        static::saving(function (ProductSize $size) {
            $size->name = trim($size->name ?? '');
        });
    }

    /**
     * Relation: Size belongs to a Product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Scope: default ordering by sort_order then id.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Scope: filter by product_id.
     */
    public function scopeForProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    /**
     * Scope: filter by exact size name (normalized/trimmed).
     */
    public function scopeName($query, string $name)
    {
        return $query->where('name', trim($name));
    }

    /**
     * Accessor: nicely formatted price for display (e.g., 12.50).
     *
     * @return string
     */
    public function getPriceFormattedAttribute(): string
    {
        return number_format((float) $this->price, 2, '.', '');
    }
}
