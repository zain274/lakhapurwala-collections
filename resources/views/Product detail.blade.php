@extends('layouts.app')

@section('title', $product->name . ' - MyStore')

@push('styles')
<style>
    .product-detail {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0;
        max-width: 1200px;
        margin: 60px auto;
        border: 1px solid var(--border);
    }
    .product-gallery { background: #f0f4ff; }
    .main-image { aspect-ratio: 3/4; overflow: hidden; }
    .main-image img { width: 100%; height: 100%; object-fit: cover; }

    .product-buy { padding: 60px 50px; }
    .breadcrumb { font-size: 0.78rem; color: var(--mid); margin-bottom: 24px; }
    .breadcrumb a { color: var(--mid); text-decoration: none; }
    .breadcrumb a:hover { color: #032d5e; }

    .product-cat { font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase; color: #1565c0; margin-bottom: 12px; }
    .product-buy h1 { font-family: var(--font-display); font-size: 2.2rem; font-weight: 700; margin-bottom: 20px; line-height: 1.2; }
    .price-row { display: flex; align-items: center; gap: 16px; margin-bottom: 28px; }
    .price-big { font-size: 2rem; font-weight: 700; color: var(--black); }
    .price-was { font-size: 1.1rem; color: var(--mid); text-decoration: line-through; }
    .price-save { background: var(--red); color: #fff; padding: 4px 10px; font-size: 0.75rem; font-weight: 700; }

    .option-label {
        font-size: 0.78rem;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        font-weight: 600;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .required-star { color: var(--red); font-size: 1rem; }
    .error-msg {
        display: none;
        color: var(--red);
        font-size: 0.78rem;
        margin-top: 6px;
        font-weight: 500;
    }
    .error-msg.show { display: block; }

    /* SIZE BUTTONS */
    .size-row { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 6px; }
    .size-btn {
        min-width: 52px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid var(--border);
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        background: none;
        font-family: var(--font-body);
        padding: 0 10px;
    }
    .size-btn:hover { border-color: #1565c0; color: #1565c0; }
    .size-btn.selected { border-color: #1565c0; background: #1565c0; color: #fff; }
    .size-btn.error-border { border-color: var(--red) !important; }

    /* COLOR BUTTONS */
    .color-row { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 6px; }
    .color-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        cursor: pointer;
        border: 3px solid transparent;
        transition: border-color 0.2s, transform 0.2s;
        position: relative;
    }
    .color-btn:hover { transform: scale(1.15); }
    .color-btn.selected { border-color: #1565c0; }
    .color-btn.selected::after {
        content: '✓';
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        color: #fff;
        font-weight: 700;
        text-shadow: 0 1px 2px rgba(0,0,0,0.5);
    }
    .color-btn.error-border { border-color: var(--red) !important; }

    /* QTY */
    .qty-row { display: flex; align-items: center; gap: 12px; margin-bottom: 28px; }
    .qty-control { display: flex; align-items: center; border: 2px solid var(--border); }
    .qty-btn { width: 40px; height: 46px; background: none; border: none; font-size: 1.2rem; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background 0.2s; }
    .qty-btn:hover { background: var(--cream); }
    .qty-input { width: 50px; height: 46px; border: none; border-left: 2px solid var(--border); border-right: 2px solid var(--border); text-align: center; font-size: 1rem; font-family: var(--font-body); outline: none; }

    .btn-add-cart {
        width: 100%;
        padding: 16px;
        background: #1565c0;
        color: #fff;
        border: none;
        font-family: var(--font-body);
        font-size: 0.9rem;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        cursor: pointer;
        transition: background 0.2s;
        margin-bottom: 20px;
    }
    .btn-add-cart:hover { background: #0d47a1; }

    .trust-badges { display: flex; gap: 20px; margin-top: 28px; padding-top: 28px; border-top: 1px solid var(--border); }
    .trust-badge { text-align: center; flex: 1; }
    .trust-badge .icon { font-size: 1.4rem; margin-bottom: 6px; }
    .trust-badge p { font-size: 0.7rem; color: var(--mid); line-height: 1.4; }

    /* TABS */
    .product-desc { padding: 0 50px 60px; border-top: 1px solid var(--border); }
    .desc-tabs { display: flex; border-bottom: 2px solid var(--border); margin-bottom: 30px; }
    .desc-tab { padding: 14px 24px; font-size: 0.82rem; letter-spacing: 1px; text-transform: uppercase; cursor: pointer; border-bottom: 2px solid transparent; margin-bottom: -2px; font-weight: 500; }
    .desc-tab.active { border-bottom-color: #1565c0; color: #1565c0; font-weight: 700; }
    .tab-content { display: none; line-height: 1.8; font-size: 0.9rem; color: var(--charcoal); }
    .tab-content.active { display: block; }

    /* RELATED */
    .related { padding: 60px 40px; background: #e8f0fe; }
    .related-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
    .product-card { background: #fff; border: 1px solid var(--border); overflow: hidden; transition: transform 0.2s; }
    .product-card:hover { transform: translateY(-4px); }
    .product-img-wrap { aspect-ratio: 3/4; overflow: hidden; }
    .product-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
    .product-card:hover .product-img-wrap img { transform: scale(1.06); }
    .product-info { padding: 14px; }
    .product-name { font-family: var(--font-display); font-size: 0.95rem; margin-bottom: 8px; }
    .product-name a { text-decoration: none; color: inherit; }
    .price-current { font-weight: 700; font-size: 0.95rem; }

    @media (max-width: 768px) {
        .product-detail { grid-template-columns: 1fr; margin: 0; }
        .product-buy { padding: 30px 24px; }
        .related-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')
<div class="container" style="padding-top:20px;padding-bottom:10px">
    <p class="breadcrumb">
        <a href="{{ route('home') }}">Home</a> /
        <a href="{{ route('products') }}">Products</a> /
        <a href="{{ route('products') }}?category={{ $product->category }}">{{ $product->category }}</a> /
        {{ $product->name }}
    </p>
</div>

<div class="product-detail container">
    <!-- IMAGE -->
    <div class="product-gallery">
        <div class="main-image">
            <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}" id="main-img">
        </div>
    </div>

    <!-- BUY PANEL -->
    <div class="product-buy">
        <p class="product-cat">{{ $product->category }}</p>
        <h1>{{ $product->name }}</h1>

        <div class="price-row">
            <span class="price-big">PKR {{ number_format($product->effective_price) }}</span>
            @if($product->on_sale)
                <span class="price-was">PKR {{ number_format($product->price) }}</span>
                <span class="price-save">Save {{ $product->discount_percent }}%</span>
            @endif
        </div>

        <form action="{{ route('cart.add') }}" method="POST" id="add-cart-form">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            {{-- SIZE SELECTION --}}
            @php
                // Women/Girls = numeric sizes, others = S M L XL XXL
                $womenCats = ['Women', 'Girls', 'Kids'];
                $isWomen = in_array($product->category, $womenCats);
                $sizes = $isWomen
                    ? ['24', '26', '28', '30', '32', '34']
                    : ($product->sizes ?? ['S','M','L','XL','XXL']);
            @endphp

            <div class="option-label">
                Select Size <span class="required-star">*</span>
            </div>
            <div class="size-row" id="size-btns">
                @foreach($sizes as $size)
                    <button type="button" class="size-btn" onclick="selectSize(this, '{{ $size }}')">{{ $size }}</button>
                @endforeach
            </div>
            <p class="error-msg" id="size-error">⚠️ Pehle size select karein!</p>
            <input type="hidden" name="size" id="selected-size" value="">

            {{-- COLOR SELECTION --}}
            <div class="option-label" style="margin-top:20px">
                Select Color <span class="required-star">*</span>
            </div>
            <div class="color-row" id="color-btns">
                <button type="button" class="color-btn" style="background:#1565c0" title="Blue"       onclick="selectColor(this, 'Blue')"></button>
                <button type="button" class="color-btn" style="background:#111111" title="Black"      onclick="selectColor(this, 'Black')"></button>
                <button type="button" class="color-btn" style="background:#90caf9;border:1px solid #ccc" title="Light Blue" onclick="selectColor(this, 'Light Blue')"></button>
            </div>
            <p class="error-msg" id="color-error">⚠️ Pehle color select karein!</p>
            <input type="hidden" name="color" id="selected-color" value="">

            {{-- QTY --}}
            <div class="option-label" style="margin-top:20px">Quantity</div>
            <div class="qty-row">
                <div class="qty-control">
                    <button type="button" class="qty-btn" onclick="changeQty(-1)">−</button>
                    <input type="number" name="quantity" id="qty" class="qty-input" value="1" min="1" max="10" readonly>
                    <button type="button" class="qty-btn" onclick="changeQty(1)">+</button>
                </div>
                <span style="font-size:0.8rem;color:var(--mid)">{{ $product->stock }} in stock</span>
            </div>

            <button type="button" onclick="validateAndSubmit()" class="btn-add-cart">
                🛒 Add to Cart
            </button>
        </form>

        <div class="trust-badges">
            <div class="trust-badge"><div class="icon">🚚</div><p>Free shipping<br>above PKR 1,000</p></div>
            <div class="trust-badge"><div class="icon">💵</div><p>Cash on<br>Delivery</p></div>
            <div class="trust-badge"><div class="icon">↩️</div><p>Easy<br>Returns</p></div>
            <div class="trust-badge"><div class="icon">🔒</div><p>Secure<br>Checkout</p></div>
        </div>
    </div>
</div>

<!-- DESCRIPTION TABS -->
<div class="container product-desc">
    <div class="desc-tabs">
        <div class="desc-tab active" onclick="showTab('desc', this)">Description</div>
        <div class="desc-tab" onclick="showTab('size', this)">Size Guide</div>
        <div class="desc-tab" onclick="showTab('care', this)">Care</div>
    </div>
    <div class="tab-content active" id="tab-desc">
        {{ $product->description ?? 'Premium quality clothing crafted with care. Comfortable fit for everyday wear.' }}
    </div>
    <div class="tab-content" id="tab-size">
        @if(in_array($product->category, ['Women','Girls','Kids']))
        <table style="border-collapse:collapse;font-size:0.85rem;width:100%">
            <tr style="background:#1565c0;color:#fff">
                <th style="padding:10px 16px;text-align:left">Size</th>
                <th style="padding:10px 16px;text-align:left">Waist (inches)</th>
                <th style="padding:10px 16px;text-align:left">Hips (inches)</th>
                <th style="padding:10px 16px;text-align:left">Length (inches)</th>
            </tr>
            <tr style="border-bottom:1px solid var(--border)"><td style="padding:10px 16px">24</td><td style="padding:10px 16px">24</td><td style="padding:10px 16px">34</td><td style="padding:10px 16px">52</td></tr>
            <tr style="background:#e8f0fe;border-bottom:1px solid var(--border)"><td style="padding:10px 16px">26</td><td style="padding:10px 16px">26</td><td style="padding:10px 16px">36</td><td style="padding:10px 16px">53</td></tr>
            <tr style="border-bottom:1px solid var(--border)"><td style="padding:10px 16px">28</td><td style="padding:10px 16px">28</td><td style="padding:10px 16px">38</td><td style="padding:10px 16px">54</td></tr>
            <tr style="background:#e8f0fe;border-bottom:1px solid var(--border)"><td style="padding:10px 16px">30</td><td style="padding:10px 16px">30</td><td style="padding:10px 16px">40</td><td style="padding:10px 16px">55</td></tr>
            <tr style="border-bottom:1px solid var(--border)"><td style="padding:10px 16px">32</td><td style="padding:10px 16px">32</td><td style="padding:10px 16px">42</td><td style="padding:10px 16px">56</td></tr>
            <tr><td style="padding:10px 16px">34</td><td style="padding:10px 16px">34</td><td style="padding:10px 16px">44</td><td style="padding:10px 16px">57</td></tr>
        </table>
        @else
        <table style="border-collapse:collapse;font-size:0.85rem;width:100%">
            <tr style="background:#1565c0;color:#fff">
                <th style="padding:10px 16px;text-align:left">Size</th>
                <th style="padding:10px 16px;text-align:left">Chest</th>
                <th style="padding:10px 16px;text-align:left">Waist</th>
                <th style="padding:10px 16px;text-align:left">Length</th>
            </tr>
            <tr><td style="padding:10px 16px">S</td><td style="padding:10px 16px">36"</td><td style="padding:10px 16px">30"</td><td style="padding:10px 16px">28"</td></tr>
            <tr style="background:#e8f0fe"><td style="padding:10px 16px">M</td><td style="padding:10px 16px">38"</td><td style="padding:10px 16px">32"</td><td style="padding:10px 16px">29"</td></tr>
            <tr><td style="padding:10px 16px">L</td><td style="padding:10px 16px">40"</td><td style="padding:10px 16px">34"</td><td style="padding:10px 16px">30"</td></tr>
            <tr style="background:#e8f0fe"><td style="padding:10px 16px">XL</td><td style="padding:10px 16px">42"</td><td style="padding:10px 16px">36"</td><td style="padding:10px 16px">31"</td></tr>
            <tr><td style="padding:10px 16px">XXL</td><td style="padding:10px 16px">44"</td><td style="padding:10px 16px">38"</td><td style="padding:10px 16px">32"</td></tr>
        </table>
        @endif
    </div>
    <div class="tab-content" id="tab-care">
        <ul style="list-style:none;font-size:0.875rem;line-height:2.2">
            <li>🌡️ Machine wash cold (30°C max)</li>
            <li>❌ Do not bleach</li>
            <li>👕 Tumble dry low heat</li>
            <li>♨️ Iron on medium setting</li>
            <li>🧹 Dry clean safe</li>
        </ul>
    </div>
</div>

<!-- RELATED -->
@if($related->count() > 0)
<section class="related">
    <div class="container">
        <h2 style="font-family:var(--font-display);font-size:2rem;margin-bottom:8px">You May Also Like</h2>
        <p style="color:#888;font-size:0.875rem;margin-bottom:30px">More from {{ $product->category }}</p>
        <div class="related-grid">
            @foreach($related as $rel)
            <div class="product-card">
                <div class="product-img-wrap">
                    <img src="{{ asset('images/products/' . $rel->image) }}" alt="{{ $rel->name }}" loading="lazy">
                </div>
                <div class="product-info">
                    <h3 class="product-name"><a href="{{ route('products.show', $rel) }}">{{ $rel->name }}</a></h3>
                    <span class="price-current">PKR {{ number_format($rel->effective_price) }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection

@push('scripts')
<script>
// Size select
function selectSize(btn, size) {
    document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('selected', 'error-border'));
    btn.classList.add('selected');
    document.getElementById('selected-size').value = size;
    document.getElementById('size-error').classList.remove('show');
}

// Color select
function selectColor(btn, color) {
    document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('selected', 'error-border'));
    btn.classList.add('selected');
    document.getElementById('selected-color').value = color;
    document.getElementById('color-error').classList.remove('show');
}

// Qty change
function changeQty(delta) {
    const input = document.getElementById('qty');
    const val   = parseInt(input.value) + delta;
    if (val >= 1 && val <= 10) input.value = val;
}

// Validate BOTH size AND color before submit
function validateAndSubmit() {
    const size  = document.getElementById('selected-size').value;
    const color = document.getElementById('selected-color').value;
    let valid   = true;

    if (!size) {
        document.getElementById('size-error').classList.add('show');
        document.querySelectorAll('.size-btn').forEach(b => b.classList.add('error-border'));
        valid = false;
    }

    if (!color) {
        document.getElementById('color-error').classList.add('show');
        document.querySelectorAll('.color-btn').forEach(b => b.classList.add('error-border'));
        valid = false;
    }

    if (valid) {
        document.getElementById('add-cart-form').submit();
    }
}

// Tab switch
function showTab(tab, el) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.desc-tab').forEach(t => t.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    el.classList.add('active');
}
</script>
@endpush