<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

/**
 * Class OrderItem
 *
 * Represents a single item within an order.
 *
 * @package App\Models
 *
 * @property int $id
 * @property int $order_id
 * @property int $product_id
 * @property float $product_price
 * @property int|null $color_id
 * @property string|null $color_name
 * @property int|null $product_size_id
 * @property string|null $size_name
 * @property float|null $size_price
 * @property int $quantity
 * @property float $total_price
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property-read Order $order
 * @property-read Product $product
 */
class OrderItem extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_id',
        'product_id',
        'product_price',
        'color_id',
        'color_name',
        'product_size_id',
        'size_name',
        'size_price',
        'quantity',
        'total_price',
    ];


    /**
     * Get the product that owns the OrderItem
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

}
