<?php

namespace Modules\Product\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ProductWishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * Displays the user's wishlist.
     *
     * @return \Illuminate\View\View The view showing the list of wishlist items for the authenticated user.
     *
     * @note:
     * - Retrieves the authenticated user using `auth()->user()`.
     * - Fetches the user's wishlist items with the associated products, ordered by the latest added.
     * - The `with('product')` method eagerly loads the associated product data to minimize the number of database queries.
     */
    public function index()
    {
        $user = auth()->user();
        $items = $user->wishlists()->with('product')->latest()->get();

        return view('product::client.wishlist', compact('items'));
    }

    /**
     * Adds or removes a product from the user's wishlist.
     *
     * @param Request $request The incoming HTTP request containing the product_id.
     * @return \Illuminate\Http\JsonResponse A JSON response indicating the status and the updated wishlist count.
     *
     * @note:
     * - Validates the incoming request to ensure the product exists in the database.
     * - If the product is already in the user's wishlist, it is removed; otherwise, it is added.
     * - The response includes the new status (`added` or `removed`) and the updated wishlist count.
     */
    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = auth()->user();

        $wishlist = ProductWishlist::where('user_id', $user->id)
            ->where('product_id', $request->product_id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            $status = 'removed';
        } else {
            ProductWishlist::create([
                'user_id' => $user->id,
                'product_id' => $request->product_id,
            ]);
            $status = 'added';
        }

        $count = ProductWishlist::where('user_id', $user->id)->count();

        return response()->json([
            'status' => $status,
            'count'  => $count,
        ]);
    }
}
