<?php

namespace Modules\Cart\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Darryldecode\Cart\Facades\CartFacade as Cart;

class CheckoutController extends Controller
{
    /**
     * Display the checkout page.
     *
     * Redirects to the cart page if the cart is empty.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        $count = Cart::getContent()->count();

        if(!$count) return redirect()->route('cart.index');

        return view('cart::checkout.index',[
            'count' => $count,
            'content'  => Cart::getContent(),
            'total' => Cart::getTotal()
        ]);
    }
}
