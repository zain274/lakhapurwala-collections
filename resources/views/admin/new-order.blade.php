@extends('layouts.app')

@section('title', 'Admin — Order ')

@push('styles')
<style>
    .admin-order { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
    .admin-header { display:flex; justify-content:space-between; align-items:center; gap:16px }
    .order-meta { display:flex; gap:18px; align-items:center }
    .order-number { background:var(--black); color:var(--gold); padding:8px 16px; font-weight:700 }
    .order-card { background:var(--cream); border:1px solid var(--border); padding:20px; margin-top:18px }
    .items .item { display:flex; gap:12px; padding:12px 0; border-bottom:1px solid var(--border); align-items:center }
    .item img{ width:60px; height:75px; object-fit:cover; border:1px solid var(--border) }
    .admin-actions { display:flex; gap:12px; margin-top:14px }
</style>
@endpush

@section('content')
<div class="admin-order">
    <div class="admin-header">
        <div>
            <h1>Order <small style="color:var(--mid);font-weight:600">#{{ $order->order_number }}</small></h1>
            <div class="order-meta">
                <div class="order-number">{{ $order->order_number }}</div>
                <div style="color:var(--mid)">Placed by <strong>{{ $order->customer_name }}</strong></div>
                <div style="color:var(--mid)">Total: <strong>PKR {{ number_format($order->total) }}</strong></div>
            </div>
        </div>

        <div style="text-align:right">
            <div style="color:var(--mid)">Status</div>
            <div style="font-weight:700">{{ ucfirst($order->status) }}</div>
            <div class="admin-actions">
                <form action="#" method="POST">
                    @csrf
                    <button class="btn btn-black" type="submit">Mark Processing</button>
                </form>
                <form action="#" method="POST">
                    @csrf
                    <button class="btn btn-gold" type="submit">Mark Shipped</button>
                </form>
            </div>
        </div>
    </div>

    <div class="order-card">
        <h3 style="margin-top:0">Customer & Shipping</h3>
        <p style="margin:6px 0"><strong>{{ $order->customer_name }}</strong> — {{ $order->customer_email }} — {{ $order->customer_phone }}</p>
        <p style="margin:6px 0">{{ $order->shipping_address }}, {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>

        <h3 style="margin-top:18px">Items</h3>
        <div class="items">
            @foreach($order->items as $item)
            <div class="item">
                <img src="{{ asset('images/products/' . $item->product_image) }}" alt="{{ $item->product_name }}">
                <div style="flex:1">
                    <div style="font-weight:700">{{ $item->product_name }}</div>
                    <div style="color:var(--mid);font-size:0.92rem">@if($item->size) Size: {{ $item->size }} @endif @if($item->color) · {{ $item->color }} @endif</div>
                </div>
                <div style="text-align:right">
                    <div>Qty: {{ $item->quantity }}</div>
                    <div style="font-weight:700">PKR {{ number_format($item->subtotal) }}</div>
                </div>
            </div>
            @endforeach
        </div>

        <div style="margin-top:18px;display:flex;justify-content:flex-end;gap:18px;flex-direction:column;align-items:flex-end">
            <div style="width:320px">
                <div style="display:flex;justify-content:space-between"><span style="color:var(--mid)">Subtotal</span><span>PKR {{ number_format($order->subtotal) }}</span></div>
                <div style="display:flex;justify-content:space-between"><span style="color:var(--mid)">Shipping</span><span>{{ $order->shipping_fee == 0 ? 'FREE' : 'PKR ' . number_format($order->shipping_fee) }}</span></div>
                <div style="border-top:1px solid var(--border);padding-top:8px;display:flex;justify-content:space-between;font-weight:700">Total <span style="color:var(--gold)">PKR {{ number_format($order->total) }}</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
