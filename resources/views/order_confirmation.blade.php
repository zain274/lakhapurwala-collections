@extends('layouts.app')

@section('title', 'Order Confirmation - MyStore')

@push('styles')
<style>
    .order-confirmation { max-width: 900px; margin: 60px auto; padding: 0 20px; }
    .order-confirmation h1 { font-family: var(--font-display); font-size: 2rem; margin-bottom: 8px; }
    .order-summary { background: var(--cream); border: 1px solid var(--border); padding: 26px; margin-top: 18px; }
    .order-number { display:inline-block; background:var(--black); color:var(--gold); padding:8px 18px; font-weight:700; letter-spacing:2px; }
    .items-list { margin-top:18px; border-top:1px solid var(--border); padding-top:12px; }
    .item { display:flex; gap:12px; align-items:center; padding:10px 0; border-bottom:1px solid var(--border); }
    .item img{ width:64px; height:78px; object-fit:cover; border:1px solid var(--border); }
    .totals { margin-top:16px; display:flex; flex-direction:column; gap:6px; }
    .totals .row { display:flex; justify-content:space-between; }
    .actions { margin-top:18px; display:flex; gap:12px; }
</style>
@endpush

@section('content')
<div class="order-confirmation">
    <h1>Thank you — your order is confirmed</h1>
    <p style="color:var(--mid)">We have received your order and sent a confirmation email.</p>

    <div class="order-summary">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <div>
                <p style="margin:0;color:var(--mid);font-size:0.9rem">Order Placed</p>
                <div style="margin-top:6px" class="order-number">{{ $order->order_number }}</div>
            </div>
            <div style="text-align:right">
                <p style="margin:0;font-weight:700">{{ $order->customer_name }}</p>
                <p style="margin:0;color:var(--mid)">{{ $order->customer_email }}</p>
            </div>
        </div>

        <div class="items-list">
            @foreach($order->items as $item)
            <div class="item">
                <img src="{{ asset('images/products/' . $item->product_image) }}" alt="{{ $item->product_name }}">
                <div style="flex:1">
                    <div style="font-weight:700">{{ $item->product_name }}</div>
                    <div style="color:var(--mid);font-size:0.9rem">
                        @if($item->size) Size: {{ $item->size }} @endif @if($item->color) · {{ $item->color }} @endif · Qty: {{ $item->quantity }}
                    </div>
                </div>
                <div style="font-weight:700">PKR {{ number_format($item->subtotal) }}</div>
            </div>
            @endforeach
        </div>

        <div class="totals">
            <div class="row"><span>Subtotal</span><span>PKR {{ number_format($order->subtotal) }}</span></div>
            <div class="row"><span>Shipping</span><span>{{ $order->shipping_fee == 0 ? 'FREE' : 'PKR ' . number_format($order->shipping_fee) }}</span></div>
            <div class="row" style="font-weight:700;border-top:1px solid var(--border);padding-top:8px"><span>Total Paid</span><span style="color:var(--gold)">PKR {{ number_format($order->total) }}</span></div>
        </div>

        <div class="actions">
            <a href="{{ route('home') }}" class="btn btn-black">← Back to Home</a>
            <a href="{{ route('products') }}" class="btn btn-gold">Continue Shopping</a>
        </div>
    </div>
</div>
@endsection
