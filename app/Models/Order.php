<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Order
 *
 * Represents a customer order in the system.
 *
 * @package App\Models
 *
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string|null $company_name
 * @property string $country
 * @property string $street_address
 * @property string|null $apartment
 * @property string $city
 * @property string|null $state
 * @property string $postcode
 * @property string $phone
 * @property string $email
 * @property string|null $order_notes
 * @property string $status
 * @property int|null $shipping_id
 * @property float|null $shipping_amount
 * @property int|null $discount_id
 * @property string|null $coupon_code
 * @property string $payment_method
 * @property float $subtotal
 * @property float|null $discount
 * @property float $total
 * @property bool $is_paid
 * @property string|null $payment_provider
 * @property Carbon|null $paid_at
 * @property array|null $payment_data
 * @property int $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection|OrderItem[] $items
 * @property-read ShippingCharge|null $shipping
 */
class Order extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'company_name',
        'country',
        'street_address',
        'apartment',
        'city',
        'state',
        'postcode',
        'phone',
        'email',
        'order_notes',
        'status',
        'shipping_id',
        'shipping_amount',
        'discount_id',
        'coupon_code',
        'payment_method',
        'subtotal',
        'discount',
        'total',
        'is_paid',
        'payment_provider',
        'paid_at',
        'payment_data',
        'created_by',
    ];


    /**
     * Get all of the items for the Order
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the shipping that owns the Order
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function shipping(): BelongsTo
    {
        return $this->belongsTo(ShippingCharge::class);
    }
}
