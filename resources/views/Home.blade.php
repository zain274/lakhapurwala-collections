@extends('layouts.app')

@section('title', 'MyStore - Fashion & Style | Pakistan')

@push('styles')
<style>
/* ── ANIMATIONS ── */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(40px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes fadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
}
@keyframes slideLeft {
    from { opacity: 0; transform: translateX(-50px); }
    to   { opacity: 1; transform: translateX(0); }
}
@keyframes slideRight {
    from { opacity: 0; transform: translateX(50px); }
    to   { opacity: 1; transform: translateX(0); }
}
@keyframes scaleIn {
    from { opacity: 0; transform: scale(0.9); }
    to   { opacity: 1; transform: scale(1); }
}
@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50%       { transform: scale(1.05); }
}
@keyframes shimmer {
    0%   { background-position: -200% center; }
    100% { background-position: 200% center; }
}

.animate-fade-up   { animation: fadeUp 0.8s ease forwards; }
.animate-fade-in   { animation: fadeIn 0.8s ease forwards; }
.animate-slide-left  { animation: slideLeft 0.8s ease forwards; }
.animate-slide-right { animation: slideRight 0.8s ease forwards; }
.animate-scale-in  { animation: scaleIn 0.6s ease forwards; }

.delay-1 { animation-delay: 0.1s; opacity: 0; }
.delay-2 { animation-delay: 0.2s; opacity: 0; }
.delay-3 { animation-delay: 0.3s; opacity: 0; }
.delay-4 { animation-delay: 0.4s; opacity: 0; }
.delay-5 { animation-delay: 0.5s; opacity: 0; }
.delay-6 { animation-delay: 0.6s; opacity: 0; }

/* Scroll reveal */
.reveal {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.7s ease, transform 0.7s ease;
}
.reveal.visible {
    opacity: 1;
    transform: translateY(0);
}

/* ── HERO ── */
.hero {
    background: var(--black);
    color: var(--white);
    min-height: 92vh;
    display: grid;
    grid-template-columns: 1fr 1fr;
    overflow: hidden;
    position: relative;
}
.hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse at 20% 50%, rgba(255,255,255,0.03) 0%, transparent 70%);
    pointer-events: none;
}
.hero-content {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 80px 60px 80px 80px;
    position: relative;
    z-index: 1;
}
.hero-tag {
    font-size: 0.72rem;
    letter-spacing: 5px;
    text-transform: uppercase;
    color: #888;
    margin-bottom: 24px;
    font-weight: 500;
}
.hero-title {
    font-family: var(--font-display);
    font-size: clamp(3rem, 5vw, 5.5rem);
    font-weight: 700;
    line-height: 1.05;
    margin-bottom: 28px;
}
.hero-title em { font-style: italic; color: #ccc; }
.hero-desc {
    color: #666;
    font-size: 1rem;
    line-height: 1.8;
    margin-bottom: 44px;
    max-width: 420px;
}
.hero-actions { display: flex; gap: 16px; flex-wrap: wrap; }
.hero-stats {
    display: flex;
    gap: 40px;
    margin-top: 60px;
    padding-top: 40px;
    border-top: 1px solid #1a1a1a;
}
.hero-stat-num {
    font-family: var(--font-display);
    font-size: 2rem;
    font-weight: 700;
    color: var(--white);
}
.hero-stat-label { font-size: 0.72rem; color: #555; letter-spacing: 1.5px; text-transform: uppercase; margin-top: 4px; }

.hero-visual {
    position: relative;
    overflow: hidden;
    background: #0d0d0d;
}
.hero-img-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    grid-template-rows: 1fr 1fr;
    height: 100%;
    gap: 3px;
}
.hero-img-grid img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.8s ease;
    filter: brightness(0.8);
}
.hero-img-grid img:hover { transform: scale(1.05); filter: brightness(1); }
.hero-img-grid .main-img { grid-row: 1 / 3; }

/* ── TICKER ── */
.ticker {
    background: var(--white);
    border-top: 1px solid #f0f0f0;
    border-bottom: 1px solid #f0f0f0;
    padding: 14px 0;
    overflow: hidden;
    white-space: nowrap;
}
.ticker-inner {
    display: inline-flex;
    gap: 60px;
    animation: ticker 20s linear infinite;
}
@keyframes ticker {
    from { transform: translateX(0); }
    to   { transform: translateX(-50%); }
}
.ticker-item {
    font-size: 0.75rem;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: #888;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 20px;
}
.ticker-item::after { content: '✦'; color: #ccc; }

/* ── SECTION HEADERS ── */
.section-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 48px;
}
.section-label {
    font-size: 0.72rem;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: #888;
    margin-bottom: 10px;
    font-weight: 500;
}

/* ── PRODUCTS SECTION ── */
.products-section {
    padding: 100px 0;
    background: var(--white);
}
.products-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 28px;
}
.product-card {
    background: var(--white);
    overflow: hidden;
    position: relative;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}
.product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.12);
}
.product-img-wrap {
    position: relative;
    overflow: hidden;
    aspect-ratio: 3/4;
    background: #f5f5f5;
}
.product-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}
.product-card:hover .product-img-wrap img { transform: scale(1.08); }
.product-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s;
}
.product-card:hover .product-overlay { opacity: 1; }
.badge {
    position: absolute;
    top: 14px;
    left: 14px;
    padding: 5px 12px;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    z-index: 2;
}
.badge-sale { background: var(--black); color: var(--white); }
.badge-new  { background: var(--white); color: var(--black); }
.product-info { padding: 18px 4px; }
.product-cat { font-size: 0.68rem; color: #999; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 6px; }
.product-name { font-family: var(--font-display); font-size: 1rem; font-weight: 600; margin-bottom: 10px; line-height: 1.3; }
.product-name a { text-decoration: none; color: inherit; }
.product-price { display: flex; align-items: center; gap: 10px; }
.price-current { font-size: 0.95rem; font-weight: 700; }
.price-original { font-size: 0.82rem; color: #bbb; text-decoration: line-through; }

/* ── FEATURED SECTION ── */
.featured-section {
    padding: 100px 0;
    background: #0a0a0a;
    color: var(--white);
}
.featured-section .section-label { color: #444; }
.featured-section .section-title { color: var(--white); }
.featured-grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr 1fr;
    gap: 4px;
}
.featured-item {
    position: relative;
    overflow: hidden;
    cursor: pointer;
}
.featured-item img {
    width: 100%;
    height: 420px;
    object-fit: cover;
    display: block;
    filter: brightness(0.6);
    transition: transform 0.7s ease, filter 0.4s ease;
}
.featured-item.large img { height: 846px; }
.featured-item:hover img { transform: scale(1.06); filter: brightness(0.4); }
.featured-label {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 30px 28px;
    background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 100%);
    transform: translateY(10px);
    transition: transform 0.3s ease;
}
.featured-item:hover .featured-label { transform: translateY(0); }
.featured-label .f-cat { font-size: 0.68rem; color: #999; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 6px; }
.featured-label .f-name { font-family: var(--font-display); font-size: 1.3rem; color: var(--white); margin-bottom: 10px; }
.featured-label .f-price { font-size: 0.9rem; color: #ccc; font-weight: 600; }
.featured-label .f-btn {
    display: inline-block;
    margin-top: 14px;
    padding: 8px 20px;
    background: var(--white);
    color: var(--black);
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    text-decoration: none;
    opacity: 0;
    transform: translateY(10px);
    transition: opacity 0.3s ease, transform 0.3s ease;
}
.featured-item:hover .f-btn { opacity: 1; transform: translateY(0); }

/* ── MARQUEE BAND ── */
.marquee-band {
    background: var(--white);
    border-top: 1px solid #f0f0f0;
    border-bottom: 1px solid #f0f0f0;
    padding: 20px 0;
    overflow: hidden;
}
.marquee-inner {
    display: inline-flex;
    gap: 0;
    animation: ticker 30s linear infinite;
}
.marquee-item {
    font-family: var(--font-display);
    font-size: 1.8rem;
    font-weight: 700;
    color: #f0f0f0;
    padding: 0 40px;
    white-space: nowrap;
    letter-spacing: 2px;
}
.marquee-item span { color: var(--black); }

/* ── ABOUT SECTION ── */
.about-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    min-height: 560px;
}
.about-img { position: relative; overflow: hidden; }
.about-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.8s ease;
}
.about-img:hover img { transform: scale(1.03); }
.about-content {
    background: #f8f8f8;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 80px;
}
.about-content .section-label { color: #888; }
.about-content p { color: #555; line-height: 1.9; margin-bottom: 18px; font-size: 0.95rem; }
.about-features { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin: 28px 0; }
.about-feature {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}
.about-feature .icon {
    width: 36px;
    height: 36px;
    background: var(--black);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.about-feature .icon svg { width: 16px; height: 16px; stroke: #fff; fill: none; stroke-width: 2; }
.about-feature h4 { font-size: 0.82rem; font-weight: 700; margin-bottom: 3px; }
.about-feature p  { font-size: 0.78rem; color: #888; margin: 0; line-height: 1.5; }

/* ── CONTACT SECTION ── */
.contact-section {
    padding: 100px 0;
    background: var(--black);
    color: var(--white);
}
.contact-section .section-label { color: #444; }
.contact-section .section-title { color: var(--white); }
.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    margin-top: 60px;
}
.contact-info { }
.contact-item {
    display: flex;
    gap: 20px;
    margin-bottom: 36px;
    padding-bottom: 36px;
    border-bottom: 1px solid #1a1a1a;
}
.contact-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
.contact-icon {
    width: 48px;
    height: 48px;
    background: #111;
    border: 1px solid #222;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: background 0.2s;
}
.contact-icon:hover { background: var(--white); }
.contact-icon svg { width: 20px; height: 20px; stroke: #888; fill: none; stroke-width: 2; }
.contact-item h4 { font-size: 0.72rem; color: #555; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 6px; }
.contact-item p  { font-size: 0.95rem; color: #ccc; font-weight: 500; }
.contact-item a  { color: #ccc; text-decoration: none; transition: color 0.2s; }
.contact-item a:hover { color: var(--white); }

/* CONTACT FORM */
.contact-form { }
.contact-form h3 { font-family: var(--font-display); font-size: 1.8rem; margin-bottom: 28px; }
.cf-group { margin-bottom: 18px; }
.cf-group label { display: block; font-size: 0.72rem; letter-spacing: 2px; text-transform: uppercase; color: #555; margin-bottom: 8px; font-weight: 600; }
.cf-group input,
.cf-group textarea {
    width: 100%;
    padding: 14px 16px;
    background: #111;
    border: 1px solid #222;
    color: var(--white);
    font-family: var(--font-body);
    font-size: 0.9rem;
    outline: none;
    transition: border-color 0.2s;
    resize: none;
}
.cf-group input:focus,
.cf-group textarea:focus { border-color: #555; }
.cf-group input::placeholder,
.cf-group textarea::placeholder { color: #444; }
.cf-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.cf-submit {
    width: 100%;
    padding: 16px;
    background: var(--white);
    color: var(--black);
    border: none;
    font-family: var(--font-body);
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.2s, transform 0.2s;
    margin-top: 8px;
}
.cf-submit:hover { background: #e0e0e0; transform: translateY(-1px); }
.cf-success { display:none; background:#1a1a1a; border:1px solid #333; padding:16px; text-align:center; color:#888; font-size:0.875rem; margin-top:12px; }
.cf-success.show { display:block; }

@media (max-width: 1024px) {
    .hero { grid-template-columns: 1fr; min-height: auto; }
    .hero-visual { height: 400px; }
    .products-grid { grid-template-columns: repeat(2, 1fr); }
    .featured-grid { grid-template-columns: 1fr 1fr; }
    .about-section { grid-template-columns: 1fr; }
    .contact-grid { grid-template-columns: 1fr; gap: 40px; }
}
</style>
@endpush

@section('content')

<!-- ── HERO ── -->
<section class="hero">
    <div class="hero-content">
        <p class="hero-tag animate-fade-in delay-1">✦ New Collection 2025</p>
        <h1 class="hero-title animate-slide-left delay-2">
            Wear Your<br><em>Story</em><br>Beautifully
        </h1>
        <p class="hero-desc animate-fade-up delay-3">
            Curated fashion for every occasion. From everyday elegance to festive grandeur — MyStore brings quality clothing that speaks volumes.
        </p>
        <div class="hero-actions animate-fade-up delay-4">
            <a href="#products" class="btn btn-gold">Shop Now</a>
            <a href="#featured" class="btn btn-outline" style="color:var(--white);border-color:#333">Featured</a>
        </div>
        <div class="hero-stats animate-fade-up delay-5">
            <div>
                <div class="hero-stat-num">105+</div>
                <div class="hero-stat-label">Products</div>
            </div>
            <div>
                <div class="hero-stat-num">4</div>
                <div class="hero-stat-label">Categories</div>
            </div>
            <div>
                <div class="hero-stat-num">COD</div>
                <div class="hero-stat-label">Available</div>
            </div>
        </div>
    </div>
    <div class="hero-visual animate-fade-in delay-2">
        <div class="hero-img-grid">
            @foreach($newArrivals->take(4) as $p)
                <img src="{{ asset('images/products/' . $p->image) }}" alt="{{ $p->name }}" class="{{ $loop->first ? 'main-img' : '' }}">
            @endforeach
        </div>
    </div>
</section>

<!-- TICKER -->
<div class="ticker">
    <div class="ticker-inner">
        @foreach(['Free Shipping Above PKR 5000', 'Cash on Delivery', 'Men Collection', 'Women Collection', 'Kids Collection', 'Easy Returns', 'Free Shipping Above PKR 5000', 'Cash on Delivery', 'Men Collection', 'Women Collection', 'Kids Collection', 'Easy Returns'] as $t)
            <span class="ticker-item">{{ $t }}</span>
        @endforeach
    </div>
</div>

<!-- ── PRODUCTS SECTION ── -->
<section class="products-section" id="products">
    <div class="container">
        <div class="section-header reveal">
            <div>
                <p class="section-label">Our Collection</p>
                <h2 class="section-title">New Arrivals</h2>
            </div>
            <a href="{{ route('products') }}" class="btn btn-outline btn-sm">View All →</a>
        </div>

        <!-- CATEGORY PILLS -->
        <div style="display:flex;gap:10px;margin-bottom:40px;flex-wrap:wrap" class="reveal">
            <a href="{{ route('products') }}" class="btn btn-black btn-sm">All</a>
            @foreach($categories as $cat)
                <a href="{{ route('products') }}?category={{ $cat }}" class="btn btn-outline btn-sm">{{ $cat }}</a>
            @endforeach
        </div>

        <div class="products-grid">
            @foreach($newArrivals as $product)
            <div class="product-card reveal">
                <div class="product-img-wrap">
                    @if($product->on_sale)
                        <span class="badge badge-sale">Sale</span>
                    @else
                        <span class="badge badge-new">New</span>
                    @endif
                    <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
                    <div class="product-overlay">
                        <a href="{{ route('products.show', $product) }}" class="btn btn-gold btn-sm">Quick View</a>
                    </div>
                </div>
                <div class="product-info">
                    <p class="product-cat">{{ $product->category }}</p>
                    <h3 class="product-name">
                        <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                    </h3>
                    <div class="product-price">
                        <span class="price-current">PKR {{ number_format($product->effective_price) }}</span>
                        @if($product->on_sale)
                            <span class="price-original">PKR {{ number_format($product->price) }}</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div style="text-align:center;margin-top:50px" class="reveal">
            <a href="{{ route('products') }}" class="btn btn-black">Browse Full Catalogue →</a>
        </div>
    </div>
</section>

<!-- MARQUEE -->
<div class="marquee-band">
    <div class="marquee-inner">
        @foreach(['MyStore', 'Fashion', 'Style', 'Quality', 'Pakistan', 'MyStore', 'Fashion', 'Style', 'Quality', 'Pakistan', 'MyStore', 'Fashion', 'Style', 'Quality', 'Pakistan', 'MyStore', 'Fashion', 'Style', 'Quality', 'Pakistan'] as $w)
            <div class="marquee-item">{{ $w }} <span>✦</span></div>
        @endforeach
    </div>
</div>

<!-- ── FEATURED SECTION ── -->
<section class="featured-section" id="featured">
    <div class="container">
        <div class="section-header reveal">
            <div>
                <p class="section-label">Hand Picked</p>
                <h2 class="section-title">Featured Picks</h2>
            </div>
            <a href="{{ route('featured') }}" class="btn btn-outline btn-sm" style="color:#fff;border-color:#333">View All →</a>
        </div>
        <div class="featured-grid">
            @foreach($featured->take(3) as $i => $product)
            <div class="featured-item {{ $i === 0 ? 'large' : '' }} reveal">
                <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
                <div class="featured-label">
                    <p class="f-cat">{{ $product->category }}</p>
                    <p class="f-name">{{ $product->name }}</p>
                    <p class="f-price">PKR {{ number_format($product->effective_price) }}</p>
                    <a href="{{ route('products.show', $product) }}" class="f-btn">Shop Now</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ── ABOUT SECTION ── -->
<section class="about-section" id="about">
    <div class="about-img reveal">
        @if($newArrivals->count() > 0)
            <img src="{{ asset('images/products/' . $newArrivals->first()->image) }}" alt="About MyStore">
        @endif
    </div>
    <div class="about-content">
        <p class="section-label reveal">Our Story</p>
        <h2 class="section-title reveal">Quality You Can Feel</h2>
        <p class="reveal">MyStore was born from a simple belief — every Pakistani deserves to look and feel their best without compromise on quality or price.</p>
        <p class="reveal">From premium everyday wear to stunning festive collections, we source and curate the finest fabrics and designs.</p>

        <div class="about-features">
            <div class="about-feature reveal">
                <div class="icon">
                    <svg viewBox="0 0 24 24"><path d="M5 17H3a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v3"/><rect x="9" y="11" width="14" height="10" rx="2"/><circle cx="12" cy="21" r="1"/><circle cx="20" cy="21" r="1"/></svg>
                </div>
                <div>
                    <h4>Free Delivery</h4>
                    <p>PKR 5,000+ pe free</p>
                </div>
            </div>
            <div class="about-feature reveal">
                <div class="icon">
                    <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <div>
                    <h4>Premium Quality</h4>
                    <p>Best fabrics only</p>
                </div>
            </div>
            <div class="about-feature reveal">
                <div class="icon">
                    <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                </div>
                <div>
                    <h4>Cash on Delivery</h4>
                    <p>Nationwide COD</p>
                </div>
            </div>
            <div class="about-feature reveal">
                <div class="icon">
                    <svg viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.17"/></svg>
                </div>
                <div>
                    <h4>Easy Returns</h4>
                    <p>7 din return policy</p>
                </div>
            </div>
        </div>

        <a href="{{ route('products') }}" class="btn btn-black reveal" style="margin-top:10px;align-self:flex-start">Shop Now →</a>
    </div>
</section>

<!-- ── CONTACT SECTION ── -->
<section class="contact-section" id="contact">
    <div class="container">
        <div class="reveal">
            <p class="section-label">Get In Touch</p>
            <h2 class="section-title">Contact Us</h2>
        </div>

        <div class="contact-grid">
            <!-- INFO -->
            <div class="contact-info">
                <div class="contact-item reveal">
                    <div class="contact-icon">
                        <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.58 3.44 2 2 0 0 1 3.54 1.25h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.77a16 16 0 0 0 6 6l1.59-1.59a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </div>
                    <div>
                        <h4>Phone / WhatsApp</h4>
                        <p><a href="tel:+923001234567">+92 300 123 4567</a></p>
                    </div>
                </div>
                <div class="contact-item reveal">
                    <div class="contact-icon">
                        <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div>
                        <h4>Email</h4>
                        <p><a href="mailto:hello@mystore.pk">hello@mystore.pk</a></p>
                    </div>
                </div>
                <div class="contact-item reveal">
                    <div class="contact-icon">
                        <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div>
                        <h4>Location</h4>
                        <p>Karachi, Pakistan</p>
                    </div>
                </div>
                <div class="contact-item reveal">
                    <div class="contact-icon">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div>
                        <h4>Hours</h4>
                        <p>Mon–Sat: 10am – 8pm</p>
                    </div>
                </div>
            </div>

            <!-- FORM -->
            <div class="contact-form reveal">
                <h3>Send a Message</h3>
                <div class="cf-grid">
                    <div class="cf-group">
                        <label>Your Name</label>
                        <input type="text" id="cf-name" placeholder="Ali Khan">
                    </div>
                    <div class="cf-group">
                        <label>Email</label>
                        <input type="email" id="cf-email" placeholder="ali@email.com">
                    </div>
                </div>
                <div class="cf-group">
                    <label>Subject</label>
                    <input type="text" id="cf-subject" placeholder="Order inquiry, return, etc.">
                </div>
                <div class="cf-group">
                    <label>Message</label>
                    <textarea id="cf-message" rows="5" placeholder="Apna message likhein..."></textarea>
                </div>
                <button class="cf-submit" onclick="sendMessage()">Send Message →</button>
                <div class="cf-success" id="cf-success">
                    ✓ Message bhej diya gaya! Hum jald rabta karenge.
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
// ── SCROLL REVEAL ──
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

// ── SMOOTH SCROLL ──
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// ── CONTACT FORM ──
function sendMessage() {
    const name    = document.getElementById('cf-name').value.trim();
    const email   = document.getElementById('cf-email').value.trim();
    const message = document.getElementById('cf-message').value.trim();

    if (!name || !email || !message) {
        alert('Sab fields bharein!');
        return;
    }

    const btn = document.querySelector('.cf-submit');
    btn.textContent = 'Sending...';
    btn.disabled = true;

    setTimeout(() => {
        document.getElementById('cf-success').classList.add('show');
        btn.textContent = '✓ Sent!';
        document.getElementById('cf-name').value    = '';
        document.getElementById('cf-email').value   = '';
        document.getElementById('cf-subject').value = '';
        document.getElementById('cf-message').value = '';
    }, 1200);
}
</script>
@endpush