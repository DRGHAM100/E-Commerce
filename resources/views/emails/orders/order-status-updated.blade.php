<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Status Update</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; background: #f9f9f9; padding:20px;">

    <div style="max-width:600px; margin:auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1);">

        <h2 style="color:#1131a4;">Hello {{ $order->first_name }} {{ $order->last_name }},</h2>

        <p>Your order has been updated:</p>

        <table width="100%" cellpadding="8" cellspacing="0" border="0" style="margin:20px 0; border-collapse: collapse;">
            <tr style="background:#f2f2f2;">
                <td><strong>Order Number:</strong></td>
                <td>#{{ $order->id }}</td>
            </tr>
            <tr>
                <td><strong>Status:</strong></td>
                <td style="color:#1131a4; font-weight:bold;">{{ ucfirst($newStatus) }}</td>
            </tr>
            <tr style="background:#f2f2f2;">
                <td><strong>Total Amount:</strong></td>
                <td>{{ number_format($order->total, 2) }}$</td>
            </tr>
            <tr>
                <td><strong>Order Date:</strong></td>
                <td>{{ \Carbon\Carbon::parse($order->created_at)->format('Y-m-d H:i') }}</td>
            </tr>
        </table>

        <p>If you have any questions, feel free to reply to this email.</p>

        <p style="margin-top:30px; color:#555;">Thank you for choosing us!<br>Best regards,<br><strong>Drgham</strong></p>
    </div>
</body>
</html>
