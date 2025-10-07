<?php

namespace Modules\Payment\Services;

use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPaidMail;

/**
 * Class StripeService
 *
 * Handles all Stripe payment operations using Stripe Checkout.
 */
class StripeService implements PaymentInterface
{
    /**
     * StripeService constructor.
     *
     * Initializes Stripe with API secret key from config.
     */
    public function __construct()
    {
        Stripe::setApiKey(config('stripe.secret'));
    }

    /**
     * Create a Stripe Checkout session and redirect user.
     *
     * @param Order $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function createPayment($order)
    {
        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => 'Order #' . $order->id],
                    'unit_amount' => $order->total * 100, // Stripe uses cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('stripe.success', $order->id),
            'cancel_url' => route('stripe.cancel', $order->id),
        ]);

        // Redirect user to Stripe Checkout
        return redirect($session->url);
    }

    /**
     * Handle successful Stripe payment.
     *
     * @param Order $order
     * @param array $data
     * @return Order
     */
    public function handleSuccess($order, $data)
    {
        if ($order->is_paid) {
            return $order;
        }

        try {
            $order->update([
                'is_paid' => 1,
                'paid_at' => now(),
                'payment_provider' => 'stripe',
                'payment_id' => $data['payment_intent'] ?? null,
                'payment_data' => $data,
            ]);

            if ($order->email) {
                Mail::to($order->email)->queue(new OrderPaidMail($order));
            }

        } catch (\Exception $e) {
            \Log::error('Stripe handleSuccess failed', [
                'order_id' => $order->id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }

        return $order;
    }

    /**
     * Handle cancelled Stripe payment.
     *
     * @param Order $order
     * @return Order
     */
    public function handleCancel($order)
    {
        // Can add logging or notification if needed
        return $order;
    }
}
