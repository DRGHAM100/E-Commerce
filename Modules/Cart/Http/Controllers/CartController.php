<?php

namespace Modules\Cart\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Darryldecode\Cart\Facades\CartFacade as Cart;

class CartController extends Controller
{
    /**
     * Display the cart page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('cart::cart.index', [
            'count' => Cart::getContent()->count(),
            'content'  => Cart::getContent(),
            'total' => Cart::getTotal()
        ]);
    }

    /**
     * Add a product to the cart.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function add(Request $request)
    {
        $product = \App\Models\Product::findOrFail($request->product_id);
        $price = (float) str_replace(['$', ','],'',$request->price);
        Cart::add([
            'id' => $product->id,
            'name' => $product->title,
            'price' => $price,
            'quantity' => $request->qty ?? 1,
            'attributes' => [
                'image' => $product->images()->where('is_primary', true)->first()->filename ?? null,
                'size'  => $request->size ?? null,
                'color' => $request->color ?? null,
            ]
        ]);

        return response()->json([
            'status' => true,
            'count'  => Cart::getContent()->count(),
            'cart'   => Cart::getContent(),
            'total'  => Cart::getTotal(),
        ]);
    }

    /**
     * Update the quantity of a cart item.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request)
    {
        $request->validate([
            'id'  => 'required',
            'qty' => 'required|integer|min:1'
        ]);

        Cart::update($request->id, [
            'quantity' => [
                'relative' => false, // overwrite
                'value'    => $request->qty
            ]
        ]);

        $item = Cart::get($request->id);

        return response()->json([
            'status' => true,
            'item_total' => number_format($item->price * $item->quantity, 2, '.', ','),
            'grand_total' => number_format(Cart::getTotal(), 2, '.', ','),
            'cart' => Cart::getContent()
        ]);
    }

    /**
     * Return the cart contents as JSON.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function content()
    {
        return response()->json([
            'count' => Cart::getContent()->count(),
            'cart'  => Cart::getContent(),
            'total' => Cart::getTotal(),
        ]);
    }

    /**
     * Remove an item from the cart.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function remove(Request $request)
    {
        Cart::remove($request->id);

        return response()->json([
            'status' => true,
            'count' => Cart::getContent()->count(),
            'cart'  => Cart::getContent(),
            'total' => Cart::getTotal(),
        ]);
    }

}
