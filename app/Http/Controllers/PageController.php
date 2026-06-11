<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function sizeGuide()
    {
        return view('pages.size-guide');
    }

    public function shippingPolicy()
    {
        return view('pages.shipping-policy');
    }

    public function returns()
    {
        return view('pages.returns');
    }

    public function trackOrder()
    {
        return view('pages.track-order');
    }

    public function trackOrderApi(Request $request)
    {
        try {
            $orderNumber = $request->input('order');
            $email       = $request->input('email');

            if (!$orderNumber || !$email) {
                return response()->json(['found' => false], 400);
            }

            $order = Order::where('order_number', $orderNumber)
                          ->where('customer_email', $email)
                          ->with('items')
                          ->first();

            if (!$order) {
                return response()->json(['found' => false], 404);
            }

            $items = $order->items->map(function($item) {
                return [
                    'product_name' => $item->product_name,
                    'quantity'     => $item->quantity,
                    'price'        => $item->price,
                ];
            });

            return response()->json([
                'found'            => true,
                'order' => [
                    'order_number'    => $order->order_number,
                    'customer_name'   => $order->customer_name,
                    'customer_email'  => $order->customer_email,
                    'status'          => $order->status,
                    'total_amount'    => $order->total,
                    'payment_method'  => ucwords(str_replace('_', ' ', $order->payment_method)),
                    'created_at'      => $order->created_at->toIso8601String(),
                    'items'           => $items,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['found' => false, 'error' => $e->getMessage()], 500);
        }
    }
}