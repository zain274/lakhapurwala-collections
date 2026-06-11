@extends('layouts.app')

@section('title', 'Order Confirmed - MyStore')

@push('styles')
<style>
    .success-page {
        max-width: 760px;
        margin: 80px auto;
        padding: 0 40px;
        text-align: center;
    }
    .success-icon {
        width: 100px;
        height: 100px;
        background: var(--black);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 32px;
    }
    .success-icon svg {
        width: 50px;
        height: 50px;
        stroke: #ffffff;
        stroke-width: 3;
        fill: none;
    }
    .success-page h1 {
        font-family: var(--font-display);
        font-size: 2.8rem;
        margin-bottom: 12px;
    }
    .success-page p { color: var(--mid); font-size: 1rem; margin-bottom: 8px; }
    .order-number {
        display: inline-block;
        background: var(--black);
        color: var(--white);
        padding: 8px 24px;
        font-size: 0.85rem;
        letter-spacing: 3px;
        font-weight: 700;
        margin: 20px 0 40px;
    }

    .what-next {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 40px;
    }
    .next-card {
        border: 1px solid var(--border);
        padding: 24px 16px;
        text-align: center;
    }
    .next-card .icon {
        width: 48px;
        height: 48px;
        background: var(--black);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
    }
    .next-card .icon svg {
        width: 24px;
        height: 24px;
        stroke: #fff;
        fill: none;
        stroke-width: 2;
    }
    .next-card h4 { font-size: 0.875rem; font-weight: 700; margin-bottom: 6px; }
    .next-card p  { font-size: 0.78rem; color: var(--mid); line-height: 1.5; }

    .order-card {
        background: var(--cream);
        border: 1px solid var(--border);
        padding: 40px;
        text-align: left;
        margin-bottom: 30px;
    }
    .order-card-title {
        font-size: 0.72rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 2px solid var(--black);
    }
    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px 40px;
        margin-bottom: 30px;
    }
    .detail-item .label { font-size: 0.72rem; color: var(--mid); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 4px; }
    .detail-item .value { font-size: 0.9rem; font-weight: 600; }

    .order-items-list { border-top: 1px solid var(--border); padding-top: 20px; }
    .order-item { display: flex; align-items: center; gap: 16px; padding: 12px 0; border-bottom: 1px solid var(--border); }
    .order-item:last-child { border-bottom: none; }
    .order-item img { width: 60px; height: 75px; object-fit: cover; border: 1px solid var(--border); }
    .order-item-info { flex: 1; }
    .order-item-name { font-weight: 600; font-size: 0.9rem; margin-bottom: 4px; }
    .order-item-meta { font-size: 0.78rem; color: var(--mid); }
    .order-item-price { font-weight: 700; }

    .totals-box { margin-top: 20px; border-top: 2px solid var(--black); padding-top: 16px; }
    .totals-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 0.875rem; }
    .totals-row.big { font-size: 1.1rem; font-weight: 700; margin-top: 8px; border-top: 1px solid var(--border); padding-top: 12px; }

    .success-actions { display: flex; gap: 16px; justify-content: center; margin-top: 10px; }
</style>
@endpush

@section('content')
<div class="success-page">

    <!-- CHECKMARK ICON - SVG -->
    <div class="success-icon">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
    </div>

    <h1>Order Confirmed!</h1>
    <p>Shukriya, <strong>{{ $order->customer_name }}</strong>! Aapka order place ho gaya.</p>
    <p>Confirmation email bhej di gayi hai {{ $order->customer_email }} pe</p>
    <div class="order-number">{{ $order->order_number }}</div>

    <!-- WHAT'S NEXT -->
    <div class="what-next">
        <div class="next-card">
            <div class="icon">
                <!-- Email icon -->
                <svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 7 10 7 10-7"/></svg>
            </div>
            <h4>Confirmation Email</h4>
            <p>Check karein apni email order details ke liye</p>
        </div>
        <div class="next-card">
            <div class="icon">
                <!-- Box icon -->
                <svg viewBox="0 0 24 24"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.27 6.96 8.73 5.05 8.73-5.05"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
            </div>
            <h4>Packed & Shipped</h4>
            <p>1-2 business days mein dispatch</p>
        </div>
        <div class="next-card">
            <div class="icon">
                <!-- Truck icon -->
                <svg viewBox="0 0 24 24"><path d="M5 17H3a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v3"/><rect x="9" y="11" width="14" height="10" rx="2"/><circle cx="12" cy="21" r="1"/><circle cx="20" cy="21" r="1"/></svg>
            </div>
            <h4>Delivered</h4>
            <p>3-5 din mein aapke paas</p>
        </div>
    </div>

    <!-- ORDER DETAILS -->
    <div class="order-card">
        <p class="order-card-title">Order Details</p>
        <div class="detail-grid">
            <div class="detail-item">
                <p class="label">Order Number</p>
                <p class="value">{{ $order->order_number }}</p>
            </div>
            <div class="detail-item">
                <p class="label">Payment Method</p>
                <p class="value">{{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</p>
            </div>
            <div class="detail-item">
                <p class="label">Naam</p>
                <p class="value">{{ $order->customer_name }}</p>
            </div>
            <div class="detail-item">
                <p class="label">Phone</p>
                <p class="value">{{ $order->customer_phone }}</p>
            </div>
            <div class="detail-item" style="grid-column:1/-1">
                <p class="label">Delivery Address</p>
                <p class="value">{{ $order->shipping_address }}, {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
            </div>
        </div>

        <div class="order-items-list">
            <p class="order-card-title" style="margin-bottom:16px">Items Ordered</p>
            @foreach($order->items as $item)
            <div class="order-item">
                <img src="{{ asset('images/products/' . $item->product_image) }}" alt="{{ $item->product_name }}">
                <div class="order-item-info">
                    <p class="order-item-name">{{ $item->product_name }}</p>
                    <p class="order-item-meta">
                        @if($item->size) Size: {{ $item->size }} @endif
                        @if($item->color) · {{ $item->color }} @endif
                        · Qty: {{ $item->quantity }}
                    </p>
                </div>
                <span class="order-item-price">PKR {{ number_format($item->subtotal) }}</span>
            </div>
            @endforeach
        </div>

        <div class="totals-box">
            <div class="totals-row"><span>Subtotal</span><span>PKR {{ number_format($order->subtotal) }}</span></div>
            <div class="totals-row"><span>Shipping</span><span>{{ $order->shipping_fee == 0 ? 'FREE' : 'PKR ' . number_format($order->shipping_fee) }}</span></div>
            <div class="totals-row big"><span>Total</span><span>PKR {{ number_format($order->total) }}</span></div>
        </div>
    </div>

    <div class="success-actions">
        <a href="{{ route('home') }}" class="btn btn-black">← Home</a>
        <a href="{{ route('products') }}" class="btn btn-outline">Continue Shopping</a>
    </div>

</div>
@endsection