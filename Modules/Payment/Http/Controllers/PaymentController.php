<?php

namespace Modules\Payment\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use Modules\Payment\Services\PaymentFactory;

class PaymentController extends Controller
{
    /**
     * Handle the checkout process.
     *
     * Checks if the cart has items and an order ID exists,
     * then delegates the payment creation to the appropriate service.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function checkout(Request $request)
    {
        $cartItems = Cart::getContent();

        // Validate cart and order
        if (!$cartItems->isEmpty() && !empty($request->order_id)) {
            $order_id = (int) base64_decode($request->order_id);
            $order = Order::findOrFail($order_id);

            // Create payment via factory (Paypal, Stripe, etc.)
            $paymentService = PaymentFactory::make($order->payment_method);

            return $paymentService->createPayment($order);
        }

        // Abort if cart empty or order ID missing
        abort(404);
    }

    /**
     * Handle PayPal payment success.
     *
     * @param int $orderId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function paypalSuccess($orderId)
    {
        $order = Order::findOrFail($orderId);

        // Delegate success handling to PayPal service
        $service = PaymentFactory::make('paypal');
        $service->handleSuccess($order, request()->all());

        // Redirect with success flash message
        return redirect('/')->with('payment_success', 'Your payment has been successfully completed 🎉');
    }

    /**
     * Handle PayPal payment cancellation.
     *
     * @param int $orderId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function paypalCancel($orderId)
    {
        $order = Order::findOrFail($orderId);

        // Delegate cancellation handling to PayPal service
        $service = PaymentFactory::make('paypal');
        $service->handleCancel($order);

        // Redirect with cancellation flash message
        return redirect('/')->with('payment_cancelled', 'Your payment has been cancelled');
    }

    /**
     * Handle Stripe payment success.
     *
     * @param int $orderId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function stripeSuccess($orderId)
    {
        $order = Order::findOrFail($orderId);

        // Delegate success handling to Stripe service
        $service = PaymentFactory::make('stripe');
        $service->handleSuccess($order, request()->all());

        // Redirect with success flash message
        return redirect('/')->with('payment_success', 'Your payment has been successfully completed 🎉');
    }

    /**
     * Handle Stripe payment cancellation.
     *
     * @param int $orderId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function stripeCancel($orderId)
    {
        $order = Order::findOrFail($orderId);

        // Delegate cancellation handling to Stripe service
        $service = PaymentFactory::make('stripe');
        $service->handleCancel($order);

        // Redirect with cancellation flash message
        return redirect('/')->with('payment_cancelled', 'Your payment has been cancelled');
    }
}
