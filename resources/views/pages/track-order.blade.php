@extends('layouts.app')

@section('title', 'Track Your Order')

@section('content')
<div class="track-page">

    {{-- Hero Section --}}
    <div class="track-hero">
        <div class="track-hero-inner">
            <span class="track-label">ORDER TRACKING</span>
            <h1 class="track-title">Track Your Order</h1>
            <p class="track-subtitle">Enter your order number or email address to check your order status.</p>
        </div>
    </div>

    {{-- Search Form --}}
    <div class="track-container">
        <div class="track-card" id="searchSection">
            <form id="trackForm">
                @csrf

                <div class="form-group">
                    <label for="order_number">Order Number</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        </span>
                        <input type="text" id="order_number" name="order" placeholder="e.g. MS-6A20970EA94FE" autocomplete="off">
                    </div>
                </div>

                <div class="form-divider">
                    <span>AND</span>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </span>
                        <input type="email" id="email" name="email" placeholder="aapki@email.com" autocomplete="off">
                    </div>
                </div>

                {{-- Error Message --}}
                <div class="alert-error" id="errorMsg" style="display:none;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    <span id="errorText">Order number ya email galat hai.</span>
                </div>

                <button type="submit" class="track-btn" id="trackBtn">
                    <span id="btnText">Track Order</span>
                    <span id="btnLoader" style="display:none;">
                        <svg class="spin" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg>
                        Searching...
                    </span>
                </button>
            </form>
        </div>

        {{-- Order Result --}}
        <div class="order-result" id="orderResult" style="display:none;">

            {{-- Order Header --}}
            <div class="result-header">
                <div class="result-header-left">
                    <p class="result-label">ORDER NUMBER</p>
                    <h2 class="result-order-num" id="resOrderNum"></h2>
                </div>
                <div class="result-status-wrap">
                    <span class="status-badge" id="resStatus"></span>
                </div>
            </div>

            {{-- Order Info Grid --}}
            <div class="result-info-grid">
                <div class="info-box">
                    <p class="info-label">Customer Name</p>
                    <p class="info-value" id="resName"></p>
                </div>
                <div class="info-box">
                    <p class="info-label">Email</p>
                    <p class="info-value" id="resEmail"></p>
                </div>
                <div class="info-box">
                    <p class="info-label">Order Date</p>
                    <p class="info-value" id="resDate"></p>
                </div>
                <div class="info-box">
                    <p class="info-label">Total Amount</p>
                    <p class="info-value" id="resTotal"></p>
                </div>
            </div>

            {{-- Order Items --}}
            <div class="result-items">
                <h3 class="items-title">Order Items</h3>
                <div id="resItems"></div>
            </div>

            {{-- Track Again --}}
            <button class="track-again-btn" onclick="resetForm()">
                ← Track Another Order
            </button>
        </div>
    </div>

</div>

<style>
/* ===== PAGE ===== */
.track-page {
    min-height: 100vh;
    background: #f8f7f4;
    font-family: 'Georgia', serif;
}

/* ===== HERO ===== */
.track-hero {
    background: #1a1a1a;
    padding: 64px 24px 56px;
    text-align: center;
}
.track-hero-inner {
    max-width: 600px;
    margin: 0 auto;
}
.track-label {
    display: inline-block;
    font-size: 11px;
    letter-spacing: 0.2em;
    color: #c9a96e;
    font-family: sans-serif;
    font-weight: 600;
    margin-bottom: 16px;
}
.track-title {
    font-size: clamp(28px, 5vw, 46px);
    color: #ffffff;
    font-weight: 400;
    letter-spacing: -0.02em;
    margin: 0 0 12px;
}
.track-subtitle {
    color: #888;
    font-size: 15px;
    font-family: sans-serif;
    margin: 0;
}

/* ===== CONTAINER ===== */
.track-container {
    max-width: 560px;
    margin: -32px auto 60px;
    padding: 0 20px;
}

/* ===== CARD ===== */
.track-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 36px 32px;
    box-shadow: 0 4px 32px rgba(0,0,0,0.08), 0 1px 4px rgba(0,0,0,0.04);
}

/* ===== FORM ===== */
.form-group {
    margin-bottom: 20px;
}
.form-group label {
    display: block;
    font-size: 12px;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #555;
    font-family: sans-serif;
    font-weight: 600;
    margin-bottom: 8px;
}
.input-wrapper {
    position: relative;
}
.input-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #aaa;
    display: flex;
    align-items: center;
}
.input-wrapper input {
    width: 100%;
    padding: 13px 16px 13px 44px;
    border: 1.5px solid #e5e5e5;
    border-radius: 10px;
    font-size: 14px;
    font-family: sans-serif;
    color: #1a1a1a;
    background: #fafafa;
    transition: border-color 0.2s, box-shadow 0.2s;
    box-sizing: border-box;
    outline: none;
}
.input-wrapper input:focus {
    border-color: #c9a96e;
    box-shadow: 0 0 0 3px rgba(201,169,110,0.12);
    background: #fff;
}
.input-wrapper input::placeholder {
    color: #bbb;
}

.form-divider {
    text-align: center;
    margin: 4px 0 20px;
    position: relative;
}
.form-divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: #eee;
}
.form-divider span {
    position: relative;
    background: #fff;
    padding: 0 12px;
    font-size: 11px;
    letter-spacing: 0.15em;
    color: #bbb;
    font-family: sans-serif;
    font-weight: 600;
}

/* ===== ERROR ===== */
.alert-error {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #fff5f5;
    border: 1px solid #fecaca;
    border-radius: 8px;
    padding: 12px 16px;
    margin-bottom: 20px;
    color: #dc2626;
    font-size: 14px;
    font-family: sans-serif;
}

/* ===== BUTTON ===== */
.track-btn {
    width: 100%;
    padding: 15px;
    background: #1a1a1a;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-family: sans-serif;
    font-weight: 600;
    letter-spacing: 0.05em;
    cursor: pointer;
    transition: background 0.2s, transform 0.1s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.track-btn:hover {
    background: #333;
}
.track-btn:active {
    transform: scale(0.99);
}
.spin {
    animation: spin 0.8s linear infinite;
}
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* ===== RESULT ===== */
.order-result {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 32px rgba(0,0,0,0.08);
    overflow: hidden;
    animation: fadeUp 0.4s ease;
}
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to { opacity: 1; transform: translateY(0); }
}
.result-header {
    background: #1a1a1a;
    padding: 24px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}
.result-label {
    font-size: 10px;
    letter-spacing: 0.2em;
    color: #888;
    font-family: sans-serif;
    font-weight: 600;
    margin: 0 0 4px;
}
.result-order-num {
    font-size: 20px;
    color: #fff;
    font-weight: 400;
    margin: 0;
    letter-spacing: 0.02em;
}
.status-badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-family: sans-serif;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}

.result-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1px;
    background: #f0f0f0;
    border-bottom: 1px solid #f0f0f0;
}
.info-box {
    background: #fff;
    padding: 18px 24px;
}
.info-label {
    font-size: 11px;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #999;
    font-family: sans-serif;
    font-weight: 600;
    margin: 0 0 4px;
}
.info-value {
    font-size: 14px;
    color: #1a1a1a;
    font-family: sans-serif;
    margin: 0;
    font-weight: 500;
}

.result-items {
    padding: 24px 28px;
}
.items-title {
    font-size: 13px;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #555;
    font-family: sans-serif;
    font-weight: 600;
    margin: 0 0 16px;
}
.order-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #f5f5f5;
    font-family: sans-serif;
    font-size: 14px;
    color: #333;
}
.order-item:last-child {
    border-bottom: none;
}
.order-item-name {
    font-weight: 500;
}
.order-item-qty {
    color: #999;
    font-size: 13px;
    margin-left: 8px;
}
.order-item-price {
    font-weight: 600;
    color: #1a1a1a;
}

.track-again-btn {
    display: block;
    width: 100%;
    padding: 16px;
    background: #f8f7f4;
    border: none;
    border-top: 1px solid #eee;
    font-size: 13px;
    font-family: sans-serif;
    color: #666;
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
    letter-spacing: 0.03em;
}
.track-again-btn:hover {
    background: #f0efe9;
    color: #1a1a1a;
}

/* Status Colors */
.status-pending    { background: #fef3c7; color: #92400e; }
.status-processing { background: #dbeafe; color: #1e40af; }
.status-shipped    { background: #d1fae5; color: #065f46; }
.status-delivered  { background: #dcfce7; color: #14532d; }
.status-cancelled  { background: #fee2e2; color: #991b1b; }

@media (max-width: 480px) {
    .track-card { padding: 24px 20px; }
    .result-info-grid { grid-template-columns: 1fr; }
    .result-header { flex-direction: column; align-items: flex-start; }
}
</style>

<script>
document.getElementById('trackForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const order  = document.getElementById('order_number').value.trim();
    const email  = document.getElementById('email').value.trim();
    const errDiv = document.getElementById('errorMsg');
    const errTxt = document.getElementById('errorText');

    // Hide previous errors
    errDiv.style.display = 'none';

    if (!order && !email) {
        errTxt.textContent = 'Order number ya email zaroor enter karein.';
        errDiv.style.display = 'flex';
        return;
    }

    // Show loader
    document.getElementById('btnText').style.display   = 'none';
    document.getElementById('btnLoader').style.display = 'flex';
    document.getElementById('trackBtn').disabled       = true;

    try {
        const params = new URLSearchParams();
        if (order) params.append('order', order);
        if (email) params.append('email', email);
        params.append('_token', document.querySelector('input[name=_token]').value);

        const res  = await fetch('{{ route("track-order.api") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: params.toString()
        });
        const data = await res.json();

        if (!data.found) {
            errTxt.textContent = 'Order number ya email galat hai. Check karke dobara try karein.';
            errDiv.style.display = 'flex';
            return;
        }

        showResult(data.order);

    } catch (err) {
        errTxt.textContent = 'Kuch masla aa gaya. Dobara try karein.';
        errDiv.style.display = 'flex';
    } finally {
        document.getElementById('btnText').style.display   = 'inline';
        document.getElementById('btnLoader').style.display = 'none';
        document.getElementById('trackBtn').disabled       = false;
    }
});

function showResult(order) {
    document.getElementById('searchSection').style.display = 'none';

    document.getElementById('resOrderNum').textContent = order.order_number ?? '—';
    document.getElementById('resName').textContent     = order.customer_name ?? '—';
    document.getElementById('resEmail').textContent    = order.customer_email ?? '—';
    document.getElementById('resDate').textContent     = order.created_at ? new Date(order.created_at).toLocaleDateString('en-GB', {day:'numeric', month:'short', year:'numeric'}) : '—';
    document.getElementById('resTotal').textContent    = order.total_amount ? 'Rs. ' + Number(order.total_amount).toLocaleString() : '—';

    // Status badge
    const statusEl  = document.getElementById('resStatus');
    const status    = (order.status ?? 'pending').toLowerCase();
    statusEl.textContent  = order.status ?? 'Pending';
    statusEl.className    = 'status-badge status-' + status;

    // Items
    const itemsEl = document.getElementById('resItems');
    if (order.items && order.items.length > 0) {
        itemsEl.innerHTML = order.items.map(item => `
            <div class="order-item">
                <div>
                    <span class="order-item-name">${item.product_name ?? item.name ?? 'Item'}</span>
                    <span class="order-item-qty">x${item.quantity ?? 1}</span>
                </div>
                <span class="order-item-price">Rs. ${Number(item.price ?? 0).toLocaleString()}</span>
            </div>
        `).join('');
    } else {
        itemsEl.innerHTML = '<p style="color:#aaa;font-family:sans-serif;font-size:14px;">No items found.</p>';
    }

    document.getElementById('orderResult').style.display = 'block';
    window.scrollTo({ top: document.getElementById('orderResult').offsetTop - 20, behavior: 'smooth' });
}

function resetForm() {
    document.getElementById('orderResult').style.display  = 'none';
    document.getElementById('searchSection').style.display = 'block';
    document.getElementById('order_number').value = '';
    document.getElementById('email').value = '';
    document.getElementById('errorMsg').style.display = 'none';
}
</script>
@endsection