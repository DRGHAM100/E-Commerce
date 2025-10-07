<?php

namespace Modules\Payment\Services;

use Srmklive\PayPal\Services\PayPal as PayPalClient;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPaidMail;

/**
 * Class PayPalService
 *
 * Handles all PayPal payment operations.
 */
class PayPalService implements PaymentInterface
{
    /**
     * @var PayPalClient
     */
    protected $provider;

    /**
     * PayPalService constructor.
     *
     * Initializes PayPal client with API credentials and obtains access token.
     */
    public function __construct()
    {
        $this->provider = new PayPalClient();
        $this->provider->setApiCredentials(config('paypal'));
        $this->provider->getAccessToken();
    }

    /**
     * Create a PayPal payment order and redirect user to approval URL.
     *
     * @param Order $order
     * @return \Illuminate\Http\RedirectResponse|null
     */
    public function createPayment($order)
    {
        $orderData = [
            "intent" => "CAPTURE",
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => $order->total
                    ]
                ]
            ],
            "application_context" => [
                "return_url" => route('paypal.success', $order->id),
                "cancel_url" => route('paypal.cancel', $order->id),
            ]
        ];

        $response = $this->provider->createOrder($orderData);

        // Redirect user to PayPal approval URL
        foreach ($response['links'] as $link) {
            if ($link['rel'] === 'approve') {
                return redirect()->away($link['href']);
            }
        }

        // Optionally, handle error if approval link not found
        abort(500, 'Unable to create PayPal payment.');
    }

    /**
     * Handle successful PayPal payment.
     *
     * @param Order $order
     * @param array $data
     * @return Order
     */
    public function handleSuccess($order, $data)
    {
        $response = $this->provider->capturePaymentOrder($data['token'] ?? null);

        // Mark order as paid if payment completed
        if (isset($response['status']) && $response['status'] === 'COMPLETED') {
            $captureId = data_get($response, 'purchase_units.0.payments.captures.0.id')
                 ?? data_get($response, 'id');

            $order->update([
                'is_paid' => 1,
                'paid_at' => now(),
                'payment_provider' => 'paypal',
                'payment_id' => $captureId,
                'payment_data' => $response,
            ]);

            if ($order->email) {
                Mail::to($order->email)->queue(new OrderPaidMail($order));
            }
        }

        return $order;
    }

    /**
     * Handle cancelled PayPal payment.
     *
     * @param Order $order
     * @return Order
     */
    public function handleCancel($order)
    {
        // Currently just returns the order; can add logging or notifications
        return $order;
    }
}
