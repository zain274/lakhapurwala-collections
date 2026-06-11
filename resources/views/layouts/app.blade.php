<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MyStore - Fashion & Style')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --black: #0a0a0a;
            --white: #ffffff;
            --cream: #f5f5f5;
            --gold: #0a0a0a;
            --gold-light: #333333;
            --charcoal: #222222;
            --mid: #888888;
            --border: #e0e0e0;
            --red: #c0392b;
            --font-display: 'Playfair Display', serif;
            --font-body: 'DM Sans', sans-serif;
        }

        body {
            font-family: var(--font-body);
            background: var(--white);
            color: var(--black);
            min-height: 100vh;
        }

        /* ── NAVBAR ── */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: var(--black);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            height: 70px;
            border-bottom: 2px solid #222;
        }
        .nav-logo {
            font-family: var(--font-display);
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--white);
            text-decoration: none;
            letter-spacing: 3px;
        }
        .nav-links {
            display: flex;
            gap: 36px;
            list-style: none;
        }
        .nav-links a {
            color: #aaa;
            text-decoration: none;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-weight: 500;
            transition: color 0.2s;
        }
        .nav-links a:hover { color: var(--white); }
        .nav-actions { display: flex; align-items: center; gap: 20px; }
        .cart-btn {
            position: relative;
            background: var(--white);
            color: var(--black);
            text-decoration: none;
            padding: 8px 20px;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
        }
        .cart-btn:hover { background: #e0e0e0; }
        .cart-count {
            background: var(--black);
            color: var(--white);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        /* ── TOAST POPUP ── */
        .toast-wrap {
            position: fixed;
            top: 88px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            pointer-events: none;
        }
        .toast {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            border-radius: 10px;
            min-width: 280px;
            max-width: 360px;
            pointer-events: all;
            box-shadow: 0 8px 32px rgba(0,0,0,0.12);
            animation: toastIn 0.4s cubic-bezier(0.34,1.56,0.64,1) both;
            font-size: 14px;
            font-weight: 500;
            font-family: var(--font-body);
        }
        .toast.hiding {
            animation: toastOut 0.3s ease forwards;
        }
        .toast-success {
            background: #0a0a0a;
            color: #ffffff;
            border-left: 4px solid #27ae60;
        }
        .toast-error {
            background: #0a0a0a;
            color: #ffffff;
            border-left: 4px solid #c0392b;
        }
        .toast-icon {
            font-size: 18px;
            flex-shrink: 0;
        }
        .toast-msg { flex: 1; line-height: 1.4; }
        .toast-close {
            background: none;
            border: none;
            color: #888;
            cursor: pointer;
            font-size: 16px;
            padding: 0;
            line-height: 1;
            transition: color 0.2s;
            flex-shrink: 0;
        }
        .toast-close:hover { color: #fff; }
        .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            border-radius: 0 0 10px 10px;
            animation: progress 4s linear forwards;
        }
        .toast-success .toast-progress { background: #27ae60; }
        .toast-error   .toast-progress { background: #c0392b; }

        @keyframes toastIn {
            from { opacity: 0; transform: translateX(60px) scale(0.9); }
            to   { opacity: 1; transform: translateX(0) scale(1); }
        }
        @keyframes toastOut {
            from { opacity: 1; transform: translateX(0); max-height: 100px; margin-bottom: 0; }
            to   { opacity: 0; transform: translateX(60px); max-height: 0; margin-bottom: -12px; }
        }
        @keyframes progress {
            from { width: 100%; }
            to   { width: 0%; }
        }

        /* ── FOOTER ── */
        footer {
            background: var(--black);
            color: #888;
            padding: 60px 40px 30px;
            margin-top: 80px;
            border-top: 3px solid #222;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }
        .footer-brand .logo {
            font-family: var(--font-display);
            font-size: 1.6rem;
            color: var(--white);
            margin-bottom: 16px;
            display: block;
            letter-spacing: 3px;
        }
        .footer-brand p { font-size: 0.875rem; line-height: 1.7; color: #666; }
        .footer-col h4 {
            color: var(--white);
            font-size: 0.8rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 16px;
        }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 10px; }
        .footer-col ul li a { color: #666; text-decoration: none; font-size: 0.875rem; transition: color 0.2s; }
        .footer-col ul li a:hover { color: var(--white); }
        .footer-bottom {
            border-top: 1px solid #222;
            padding-top: 24px;
            text-align: center;
            font-size: 0.8rem;
            color: #444;
        }

        /* ── BUTTONS ── */
        .btn {
            display: inline-block;
            padding: 13px 32px;
            font-family: var(--font-body);
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }
        .btn-gold    { background: var(--black); color: var(--white); }
        .btn-gold:hover { background: #333; }
        .btn-black   { background: var(--black); color: var(--white); }
        .btn-black:hover { background: #333; }
        .btn-outline { background: transparent; color: var(--black); border: 2px solid var(--black); }
        .btn-outline:hover { background: var(--black); color: var(--white); }
        .btn-red     { background: var(--red); color: var(--white); }
        .btn-sm      { padding: 8px 18px; font-size: 0.75rem; }

        .section-title { font-family: var(--font-display); font-size: 2.4rem; font-weight: 600; margin-bottom: 8px; }
        .section-sub   { color: var(--mid); font-size: 0.9rem; margin-bottom: 40px; letter-spacing: 1px; }
        .container     { max-width: 1280px; margin: 0 auto; padding: 0 40px; }
        .section       { padding: 80px 0; }

        @media (max-width: 768px) {
            .navbar { padding: 0 20px; }
            .nav-links { display: none; }
            .footer-grid { grid-template-columns: 1fr; }
            .container { padding: 0 20px; }
            .toast-wrap { right: 12px; left: 12px; top: 80px; }
            .toast { min-width: unset; max-width: 100%; }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="{{ route('home') }}" class="nav-logo">MyStore</a>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}#products">Shop</a></li>
        <li><a href="{{ route('home') }}#featured">Featured</a></li>
        <li><a href="{{ route('home') }}#about">About</a></li>
        <li><a href="{{ route('home') }}#contact">Contact</a></li>
    </ul>
    <div class="nav-actions">
        @if(Auth::check())
            <span style="color: #aaa; font-size: 0.85rem;">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="cart-btn" style="background: #c0392b; margin: 0;">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="cart-btn">Login</a>
        @endif
        <a href="{{ route('cart.index') }}" class="cart-btn">
            🛒 Cart
            <span class="cart-count">{{ count(session()->get('cart', [])) }}</span>
        </a>
    </div>
    
</nav>

<!-- TOAST POPUP CONTAINER -->
<div class="toast-wrap" id="toastWrap"></div>

@yield('content')

<!-- FOOTER -->
<footer id="contact">
    <div class="footer-grid">
        <div class="footer-brand">
            <span class="logo">MyStore</span>
            <p>Pakistan's finest fashion destination. Quality clothing for men, women, and kids. Delivered to your doorstep.</p>
        </div>
        <div class="footer-col">
            <h4>Shop</h4>
            <ul>
                <li><a href="{{ route('products') }}?category=Men">Men</a></li>
                <li><a href="{{ route('products') }}?category=Women">Women</a></li>
                <li><a href="{{ route('products') }}?category=Kids">Kids</a></li>
                <li><a href="{{ route('products') }}?category=Accessories">Accessories</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Help</h4>
            <ul>
                <li><a href="{{ route('size-guide') }}">Size Guide</a></li>
                <li><a href="{{ route('shipping-policy') }}">Shipping Policy</a></li>
                <li><a href="{{ route('returns') }}">Returns</a></li>
                <li><a href="{{ route('track-order') }}">Track Order</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Contact</h4>
            <ul>
                <li><a href="tel:03162432479">03162432479</a></li>
                <li><a href="mailto:asadrasheed8787@gmail.com">asadrasheed8787@gmail.com</a></li>
                <li><a href="#">Karachi, Pakistan</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© {{ date('Y') }} MyStore. All rights reserved. Made with ❤️ in Pakistan.</p>
    </div>
</footer>

<script>
function showToast(message, type) {
    const wrap = document.getElementById('toastWrap');
    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.style.position = 'relative';
    toast.style.overflow = 'hidden';
    toast.innerHTML =
        '<span class="toast-icon">' + (type === 'success' ? '✓' : '✕') + '</span>' +
        '<span class="toast-msg">' + message + '</span>' +
        '<button class="toast-close" onclick="closeToast(this.parentElement)">✕</button>' +
        '<div class="toast-progress"></div>';
    wrap.appendChild(toast);

    // Auto remove after 4s
    setTimeout(() => closeToast(toast), 4000);
}

function closeToast(toast) {
    if (!toast || toast.classList.contains('hiding')) return;
    toast.classList.add('hiding');
    setTimeout(() => toast.remove(), 300);
}

// Show Laravel session messages as toasts
@if(session('success'))
    showToast("{{ session('success') }}", 'success');
@endif
@if(session('error'))
    showToast("{{ session('error') }}", 'error');
@endif
</script>

@stack('scripts')
</body>
</html>