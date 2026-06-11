@extends('layouts.app')

@section('title', 'Shopping Cart - MyStore')

@push('styles')
<style>
    .cart-page { max-width: 1100px; margin: 60px auto; padding: 0 40px; }
    .cart-page h1 { font-family: var(--font-display); font-size: 2.5rem; margin-bottom: 40px; }

    .cart-layout { display: grid; grid-template-columns: 1fr 360px; gap: 40px; align-items: start; }

    .cart-table { width: 100%; border-collapse: collapse; }
    .cart-table thead th {
        padding: 12px 16px;
        text-align: left;
        font-size: 0.72rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 600;
        border-bottom: 2px solid var(--black);
        color: var(--mid);
    }
    .cart-table tbody tr { border-bottom: 1px solid var(--border); }
    .cart-table tbody tr:hover { background: var(--cream); }
    .cart-table td { padding: 20px 16px; vertical-align: middle; }

    .cart-product { display: flex; align-items: center; gap: 16px; }
    .cart-product img { width: 80px; height: 100px; object-fit: cover; border: 1px solid var(--border); }
    .cart-product-info .name { font-family: var(--font-display); font-size: 1rem; font-weight: 600; margin-bottom: 4px; }
    .cart-product-info .meta { font-size: 0.78rem; color: var(--mid); }

    .qty-mini { display: flex; align-items: center; border: 1px solid var(--border); width: fit-content; }
    .qty-mini button { width: 32px; height: 36px; background: none; border: none; font-size: 1rem; cursor: pointer; transition: background 0.2s; }
    .qty-mini button:hover { background: var(--cream); }
    .qty-mini span { width: 40px; text-align: center; font-size: 0.9rem; font-weight: 600; }

    .remove-form button { background: none; border: none; color: var(--mid); font-size: 0.75rem; cursor: pointer; text-transform: uppercase; letter-spacing: 1px; transition: color 0.2s; }
    .remove-form button:hover { color: var(--red); }

    .cart-empty {
        text-align: center;
        padding: 100px 40px;
        background: var(--cream);
        border: 1px solid var(--border);
    }
    .cart-empty .icon { font-size: 4rem; margin-bottom: 20px; }
    .cart-empty h2 { font-family: var(--font-display); font-size: 1.8rem; margin-bottom: 12px; }
    .cart-empty p { color: var(--mid); margin-bottom: 28px; }

    /* SUMMARY */
    .cart-summary {
        background: var(--black);
        color: var(--white);
        padding: 36px;
        position: sticky;
        top: 90px;
    }
    .cart-summary h2 {
        font-family: var(--font-display);
        font-size: 1.3rem;
        margin-bottom: 28px;
        padding-bottom: 20px;
        border-bottom: 1px solid #333;
    }
    .summary-row { display: flex; justify-content: space-between; margin-bottom: 14px; font-size: 0.875rem; }
    .summary-row .label { color: #888; }
    .summary-divider { border: none; border-top: 1px solid #333; margin: 20px 0; }
    .summary-total { display: flex; justify-content: space-between; font-size: 1.2rem; font-weight: 700; margin-bottom: 28px; }
    .summary-total .amount { color: var(--gold); }

    .checkout-btn {
    display: block;
    width: 100%;
    padding: 16px;
    background: #ffffff;        /* WHITE background */
    color: #000000;             /* BLACK text */
    text-align: center;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    border: 2px solid #ffffff;
    cursor: pointer;
    transition: all 0.2s;
    margin-bottom: 14px;
}
.checkout-btn:hover {
    background: #000000;        /* BLACK on hover */
    color: #ffffff;             /* WHITE text on hover */
}
    .checkout-btn:hover { background: var(--gold-light); }

    .continue-btn {
        display: block;
        text-align: center;
        color: #666;
        text-decoration: none;
        font-size: 0.8rem;
        letter-spacing: 1px;
        transition: color 0.2s;
    }
    .continue-btn:hover { color: var(--white); }

    .shipping-note {
        background: #1a1a1a;
        padding: 14px;
        margin-top: 20px;
        font-size: 0.78rem;
        color: #888;
        text-align: center;
    }
    .shipping-note strong { color: var(--gold); }

    @media (max-width: 900px) {
        .cart-layout { grid-template-columns: 1fr; }
        .cart-summary { position: static; }
    }
</style>
@endpush

@section('content')
<div class="cart-page">
    <h1>Shopping Cart</h1>

    @if(empty($cart))
    <div class="cart-empty">
        <div class="icon">🛒</div>
        <h2>Your cart is empty</h2>
        <p>Looks like you haven't added anything yet.</p>
        <a href="{{ route('products') }}" class="btn btn-gold">Start Shopping</a>
    </div>
    @else
    <div class="cart-layout">
        <!-- ITEMS -->
        <div>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $key => $item)
                    <tr>
                        <td>
                            <div class="cart-product">
                                <img src="{{ asset('images/products/' . $item['image']) }}" alt="{{ $item['name'] }}">
                                <div class="cart-product-info">
                                    <p class="name">{{ $item['name'] }}</p>
                                    <p class="meta">
                                        @if($item['size']) Size: {{ $item['size'] }} @endif
                                        @if($item['color']) · Color: {{ $item['color'] }} @endif
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td>PKR {{ number_format($item['price']) }}</td>
                        <td>
                            <div class="qty-mini">
                                <form action="{{ route('cart.update') }}" method="POST" style="display:contents">
                                    @csrf
                                    <input type="hidden" name="key" value="{{ $key }}">
                                    <input type="hidden" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}">
                                    <button type="submit">−</button>
                                </form>
                                <span>{{ $item['quantity'] }}</span>
                                <form action="{{ route('cart.update') }}" method="POST" style="display:contents">
                                    @csrf
                                    <input type="hidden" name="key" value="{{ $key }}">
                                    <input type="hidden" name="quantity" value="{{ min(10, $item['quantity'] + 1) }}">
                                    <button type="submit">+</button>
                                </form>
                            </div>
                        </td>
                        <td><strong>PKR {{ number_format($item['price'] * $item['quantity']) }}</strong></td>
                        <td>
                            <form action="{{ route('cart.remove') }}" method="POST" class="remove-form">
                                @csrf
                                <input type="hidden" name="key" value="{{ $key }}">
                                <button type="submit">✕ Remove</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:20px;padding-top:20px">
                <a href="{{ route('products') }}" class="btn btn-outline btn-sm">← Continue Shopping</a>
                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm" style="background:none;border:1px solid var(--border);color:var(--mid);cursor:pointer">Clear Cart</button>
                </form>
            </div>
        </div>

        <!-- SUMMARY -->
        <div class="cart-summary">
            <h2>Order Summary</h2>

            <div class="summary-row">
                <span class="label">Subtotal ({{ count($cart) }} items)</span>
                <span>PKR {{ number_format($total) }}</span>
            </div>
            <div class="summary-row">
                <span class="label">Shipping</span>
                <span>{{ $total >= 3000 ? 'FREE' : 'PKR 200' }}</span>
            </div>
            <hr class="summary-divider">
            <div class="summary-total">
                <span>Total</span>
                <span class="amount">PKR {{ number_format($total >= 3000 ? $total : $total + 200) }}</span>
            </div>

            <a href="{{ route('checkout.index') }}" class="checkout-btn">Proceed to Checkout</a>
            <a href="{{ route('products') }}" class="continue-btn">← Continue Shopping</a>

            <div class="shipping-note">
                <strong>🚚 Free shipping</strong> on orders above PKR 3,000
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
