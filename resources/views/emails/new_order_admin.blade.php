<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Order Received</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color:#111; line-height:1.4;">
    <h2>New Order Received</h2>

    <p>Order <strong>{{ $order->order_number }}</strong> was placed by <strong>{{ $order->customer_name }}</strong>.</p>

    <p><strong>Customer</strong><br>
    {{ $order->customer_name }} — {{ $order->customer_email }} — {{ $order->customer_phone }}</p>

    <p><strong>Shipping</strong><br>
    {{ $order->shipping_address }}, {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>

    <p><strong>Totals</strong><br>
    Subtotal: PKR {{ number_format($order->subtotal) }}<br>
    Shipping: {{ $order->shipping_fee == 0 ? 'FREE' : 'PKR ' . number_format($order->shipping_fee) }}<br>
    Total: PKR {{ number_format($order->total) }}</p>

    <p><strong>Items</strong></p>
    <ul>
    @foreach($order->items as $item)
        <li>{{ $item->product_name }} x {{ $item->quantity }} — PKR {{ number_format($item->subtotal) }}</li>
    @endforeach
    </ul>

    <p>View the order in the admin panel to process it.</p>
</body>
</html>
