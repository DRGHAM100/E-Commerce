<?php

namespace Modules\Payment\Services;

/**
 * Interface PaymentInterface
 *
 * Defines the contract for all payment service implementations.
 */
interface PaymentInterface
{
    /**
     * Initiate a payment for the given order.
     *
     * @param mixed $order
     * @return mixed
     */
    public function createPayment($order);

    /**
     * Handle a successful payment callback.
     *
     * @param mixed $order
     * @param array $data Data returned from the payment gateway
     * @return mixed
     */
    public function handleSuccess($order, array $data);

    /**
     * Handle a cancelled or failed payment.
     *
     * @param mixed $order
     * @return mixed
     */
    public function handleCancel($order);
}
