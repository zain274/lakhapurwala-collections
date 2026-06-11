<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmation;
use App\Mail\NewOrderAdmin;

class CheckoutController extends Controller
{
    /**
     * Show checkout form
     */
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal    = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        $shippingFee = $subtotal >= 5000 ? 0 : 200; // Free shipping over PKR 5000
        $total       = $subtotal + $shippingFee;

        return view('checkout.index', compact('cart', 'subtotal', 'shippingFee', 'total'));
    }

    /**
     * Place order
     */
    public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_email'   => 'required|email',
            'customer_phone'   => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'shipping_city'    => 'required|string',
            'shipping_state'   => 'required|string',
            'shipping_zip'     => 'required|string',
            'payment_method'   => 'required|in:cod,bank_transfer,easypaisa,jazzcash',
            'notes'            => 'nullable|string|max:500',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal    = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        $shippingFee = $subtotal >= 5000 ? 0 : 200;
        $total       = $subtotal + $shippingFee;

        // Create order
        $order = Order::create([
            'order_number'     => Order::generateOrderNumber(),
            'customer_name'    => $request->customer_name,
            'customer_email'   => $request->customer_email,
            'customer_phone'   => $request->customer_phone,
            'shipping_address' => $request->shipping_address,
            'shipping_city'    => $request->shipping_city,
            'shipping_state'   => $request->shipping_state,
            'shipping_zip'     => $request->shipping_zip,
            'payment_method'   => $request->payment_method,
            'subtotal'         => $subtotal,
            'shipping_fee'     => $shippingFee,
            'total'            => $total,
            'status'           => 'pending',
            'notes'            => $request->notes,
        ]);

        // Create order items
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id'      => $order->id,
                'product_id'    => $item['product_id'],
                'product_name'  => $item['name'],
                'product_image' => $item['image'],
                'size'          => $item['size'],
                'color'         => $item['color'],
                'quantity'      => $item['quantity'],
                'price'         => $item['price'],
                'subtotal'      => $item['price'] * $item['quantity'],
            ]);
        }

        // Clear cart
        // send confirmation email to customer
        try {
            Mail::to($order->customer_email)->send(new OrderConfirmation($order));
        } catch (\Throwable $e) {
            // Don't block order placement on email failure; log if necessary
        }

        // notify admin
        $adminEmail = env('ADMIN_EMAIL', config('mail.from.address'));
        if ($adminEmail) {
            try {
                Mail::to($adminEmail)->send(new NewOrderAdmin($order));
            } catch (\Throwable $e) {
                // swallow admin email errors
            }
        }

        session()->forget('cart');

        return redirect()->route('checkout.success', $order)->with('success', 'Order placed successfully!');
    }

    /**
     * Order success page
     */
    public function success(Order $order)
    {
        $order->load('items');
        return view('checkout.success', compact('order'));
    }
}