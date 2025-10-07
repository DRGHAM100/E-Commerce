<?php

namespace Modules\Payment\Services;

/**
 * Class PaymentFactory
 *
 * A simple factory to instantiate the correct payment service
 * based on the given payment method.
 */
class PaymentFactory
{
    /**
     * Create an instance of the appropriate payment service.
     *
     * @param string $paymentMethod
     * @return mixed
     *
     * @throws \Exception if payment method is not supported
     */
    public static function make(string $paymentMethod)
    {
        return match(strtolower($paymentMethod)) {
            'paypal' => new PayPalService(),
            'stripe' => new StripeService(),
            default => throw new \Exception("Payment method '{$paymentMethod}' is not supported."),
        };
    }
}
