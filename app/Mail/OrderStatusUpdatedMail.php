<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $newStatus;
    public $note;

    public function __construct($order, $newStatus, $note = null)
    {
        $this->order = $order;
        $this->newStatus = $newStatus;
        $this->note = $note;
    }

    public function build()
    {
        return $this->subject('Your Order Status has been Updated')
                    ->view('emails.orders.order-status-updated');
    }
}

