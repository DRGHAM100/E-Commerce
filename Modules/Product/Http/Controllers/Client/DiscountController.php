<?php

namespace Modules\Product\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Discount;
use Darryldecode\Cart\Facades\CartFacade as Cart;

class DiscountController extends Controller
{
    /**
     * Validate and apply a discount code to the current cart total.
     *
     * This method checks if a discount code is valid and active, calculates
     * the discount amount, and returns the updated total.
     *
     * Steps:
     * 1. Validate the incoming request:
     *      - 'code': required string representing the discount code.
     * 2. Retrieve the current cart total using Cart::getTotal().
     * 3. Attempt to find a matching Discount:
     *      - Must be active.
     *      - Must either have no expiration date or an expiration date in the future.
     * 4. If no valid discount is found:
     *      - Return a JSON response with success=false, the current total,
     *        and an error message indicating the code is invalid or expired.
     * 5. Calculate the discount amount:
     *      - For 'percent' type: percentage of the total.
     *      - For 'fixed' type: fixed amount.
     * 6. Subtract the discount amount from the total (ensuring total >= 0).
     * 7. Return a JSON response with success=true, the discount amount, and the new total.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function check(Request $request)
    {
        $request->validate([
            'code' => 'required|string'
        ]);

        $total = Cart::getTotal();

        $discount = Discount::where('name', $request->code)
                            ->where('active', true)
                            ->where(function($q) {
                                $q->whereNull('expired_at')
                                ->orWhere('expired_at', '>', now());
                            })->first();

        if (!$discount) {
            return response()->json([
                'success' => false,
                'total'   => $total,
                'message' => 'Invalid or expired coupon code',
            ]);
        }

        $discountAmount = $discount->type == 'percent'
                        ? ($total * $discount->amount / 100)
                        : $discount->amount;

        $newTotal = max($total - $discountAmount, 0);

        return response()->json([
            'success' => true,
            'discount_amount' => $discountAmount,
            'total' => $newTotal
        ]);
    }

}
