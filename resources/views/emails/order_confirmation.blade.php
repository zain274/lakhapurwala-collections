<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Confirmation</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color:#111; line-height:1.4;">
    <h2>Order Confirmation</h2>

    <p>Hi {{ $order->customer_name }},</p>
    <p>Thanks for your order. Your order <strong>{{ $order->order_number }}</strong> has been received.</p>

    <p><strong>Order Summary</strong></p>
    <p>Subtotal: PKR {{ number_format($order->subtotal) }}<br>
    Shipping: {{ $order->shipping_fee == 0 ? 'FREE' : 'PKR ' . number_format($order->shipping_fee) }}<br>
    <strong>Total: PKR {{ number_format($order->total) }}</strong></p>

    <p><strong>Items</strong></p>
    <ul>
    @foreach($order->items as $item)
        <li>{{ $item->product_name }} x {{ $item->quantity }} — PKR {{ number_format($item->subtotal) }}</li>
    @endforeach
    </ul>

    <p>If you have any questions, reply to this email.</p>

    <p>Regards,<br>MyStore Team</p>
</body>
</html>
