<x-mail::message>
# Thank you for your order 🎉

Hello {{ $order->first_name }} {{ $order->last_name }},

We have successfully received your payment for order **#{{ $order->id }}**.

**Amount:** ${{ number_format($order->total, 2) }}
**Payment Method:** {{ $order->payment_provider ?? $order->payment_method }}
**Transaction ID:** {{ $order->payment_id ?? '---' }}
**Payment Date:** {{ optional($order->paid_at)->format('Y-m-d H:i') ?? now()->format('Y-m-d H:i') }}

<x-mail::button :url="route('orders.show', $order->id)">
View Order Details
</x-mail::button>

If you have any questions, our support team is here to help 😊

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
