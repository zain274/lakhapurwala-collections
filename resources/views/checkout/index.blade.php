@extends('layouts.app')

@section('title', 'Checkout - MyStore')

@push('styles')
<style>
    .checkout-page { max-width: 1100px; margin: 60px auto; padding: 0 40px; }
    .checkout-page h1 { font-family: var(--font-display); font-size: 2.5rem; margin-bottom: 10px; }

    /* STEPS */
    .checkout-steps { display: flex; gap: 0; margin-bottom: 50px; border: 1px solid var(--border); overflow: hidden; }
    .step { flex: 1; padding: 14px; text-align: center; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; font-weight: 600; background: var(--white); color: var(--black); }
    .step.active { background: var(--black); color: var(--white); }
    .step.done   { background: var(--black); color: var(--white); }

    .checkout-layout { display: grid; grid-template-columns: 1fr 380px; gap: 40px; align-items: start; }

    /* FORM */
    .form-section { margin-bottom: 36px; }
    .form-section-title {
        font-size: 0.75rem; letter-spacing: 3px; text-transform: uppercase;
        font-weight: 700; margin-bottom: 20px; padding-bottom: 12px;
        border-bottom: 2px solid var(--black); color: var(--black);
    }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-group { display: flex; flex-direction: column; gap: 6px; }
    .form-group label { font-size: 0.75rem; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: var(--charcoal); }
    .form-group input,
    .form-group textarea,
    .form-group select {
        padding: 12px 14px; border: 2px solid var(--border);
        font-family: var(--font-body); font-size: 0.9rem; outline: none;
        transition: border-color 0.2s; background: var(--white); color: var(--black); width: 100%;
    }
    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus { border-color: var(--black); }
    .form-group textarea { resize: vertical; min-height: 80px; }

    /* PAYMENT OPTIONS */
    .payment-options { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px; }
    .payment-option { position: relative; }
    .payment-option input[type="radio"] { position: absolute; opacity: 0; }
    .payment-option label {
        display: flex; align-items: center; gap: 12px; padding: 14px 16px;
        border: 2px solid var(--border); cursor: pointer; font-size: 0.875rem;
        transition: all 0.2s; color: var(--black); background: var(--white);
    }
    .payment-option input:checked + label {
        border-color: var(--black); background: var(--cream); color: var(--black);
    }
    .payment-icon { font-size: 1.4rem; }

    /* PAYMENT DETAIL PANELS */
    .payment-detail {
        display: none;
        border: 2px solid var(--black);
        padding: 24px;
        margin-top: 4px;
        animation: fadeInUp 0.3s ease both;
    }
    .payment-detail.active { display: block; }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(8px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .payment-detail-title {
        font-size: 0.72rem; letter-spacing: 2px; text-transform: uppercase;
        font-weight: 700; color: var(--black); margin-bottom: 16px;
    }

    /* Account info box */
    .account-info {
        background: var(--black); color: var(--white);
        padding: 18px 20px; margin-bottom: 16px; border-radius: 2px;
    }
    .account-info-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 8px 0; border-bottom: 1px solid #333; font-size: 0.875rem;
    }
    .account-info-row:last-child { border-bottom: none; }
    .account-info-label { color: #888; font-size: 0.78rem; letter-spacing: 1px; text-transform: uppercase; }
    .account-info-value { color: var(--white); font-weight: 600; }
    .copy-btn {
        background: #333; color: #fff; border: none; padding: 4px 10px;
        font-size: 0.72rem; cursor: pointer; letter-spacing: 1px;
        text-transform: uppercase; transition: background 0.2s;
    }
    .copy-btn:hover { background: #555; }

    .payment-note {
        background: #f5f5f5; border-left: 3px solid var(--black);
        padding: 12px 14px; font-size: 0.82rem; color: #555;
        line-height: 1.6; margin-bottom: 16px;
    }

    /* PLACE ORDER BUTTON */
    .place-order-btn {
        width: 100%; padding: 18px; background: var(--black); color: var(--white);
        border: 2px solid var(--black); font-family: var(--font-body); font-size: 0.95rem;
        font-weight: 700; letter-spacing: 2px; text-transform: uppercase; cursor: pointer;
        transition: all 0.2s; margin-top: 8px; display: block; text-align: center;
    }
    .place-order-btn:hover { background: var(--white); color: var(--black); }

    /* ORDER SUMMARY BOX */
    .order-summary {
        background: var(--black); color: var(--white); padding: 36px;
        position: sticky; top: 90px;
    }
    .order-summary h2 {
        font-family: var(--font-display); font-size: 1.3rem; margin-bottom: 28px;
        padding-bottom: 20px; border-bottom: 1px solid #333; color: var(--white);
    }
    .order-item { display: flex; gap: 14px; margin-bottom: 16px; align-items: center; }
    .order-item img { width: 56px; height: 70px; object-fit: cover; border: 1px solid #333; flex-shrink: 0; }
    .order-item-info { flex: 1; }
    .order-item-name { font-size: 0.875rem; font-weight: 600; margin-bottom: 3px; color: var(--white); line-height: 1.3; }
    .order-item-meta { font-size: 0.75rem; color: #888; }
    .order-item-price { font-size: 0.875rem; font-weight: 700; color: var(--white); white-space: nowrap; }
    .order-divider { border: none; border-top: 1px solid #333; margin: 20px 0; }
    .order-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.875rem; color: #aaa; }
    .order-total { display: flex; justify-content: space-between; font-size: 1.2rem; font-weight: 700; margin-top: 6px; color: var(--white); }
    .shipping-note {
        background: #1a1a1a; padding: 14px; margin-top: 20px;
        font-size: 0.78rem; color: #888; text-align: center;
    }
    .shipping-note strong { color: var(--white); }

    @media (max-width: 900px) {
        .checkout-layout { grid-template-columns: 1fr; }
        .order-summary { position: static; }
        .form-grid { grid-template-columns: 1fr; }
        .payment-options { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="checkout-page">
    <h1>Checkout</h1>
    <p style="color:var(--mid);margin-bottom:30px;font-size:0.875rem">Complete your order below</p>

    <div class="checkout-steps">
        <div class="step done">✓ Cart</div>
        <div class="step active">Shipping Info</div>
        <div class="step">Payment</div>
        <div class="step">Confirmation</div>
    </div>

    <div class="checkout-layout">
        <!-- FORM -->
        <div>
            <form action="{{ route('checkout.place-order') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Contact -->
                <div class="form-section">
                    <h3 class="form-section-title">Contact Information</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="Ali Khan" required>
                            @error('customer_name')<span style="color:var(--red);font-size:0.78rem">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input type="tel" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="+92 300 1234567" required>
                            @error('customer_phone')<span style="color:var(--red);font-size:0.78rem">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group" style="grid-column:1/-1">
                            <label>Email Address *</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email') }}" placeholder="ali@example.com" required>
                            @error('customer_email')<span style="color:var(--red);font-size:0.78rem">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <!-- Shipping -->
                <div class="form-section">
                    <h3 class="form-section-title">Shipping Address</h3>
                    <div class="form-grid">
                        <div class="form-group" style="grid-column:1/-1">
                            <label>Street Address *</label>
                            <input type="text" name="shipping_address" value="{{ old('shipping_address') }}" placeholder="House No. 12, Block A, Street 5" required>
                        </div>
                        <div class="form-group">
                            <label>City *</label>
                            <input type="text" name="shipping_city" value="{{ old('shipping_city', 'Karachi') }}" placeholder="Karachi" required>
                        </div>
                        <div class="form-group">
                            <label>Province *</label>
                            <select name="shipping_state" required>
                                <option value="">Select Province</option>
                                <option value="Sindh"       {{ old('shipping_state') == 'Sindh'       ? 'selected' : '' }}>Sindh</option>
                                <option value="Punjab"      {{ old('shipping_state') == 'Punjab'      ? 'selected' : '' }}>Punjab</option>
                                <option value="KPK"         {{ old('shipping_state') == 'KPK'         ? 'selected' : '' }}>KPK</option>
                                <option value="Balochistan" {{ old('shipping_state') == 'Balochistan' ? 'selected' : '' }}>Balochistan</option>
                                <option value="AJK"         {{ old('shipping_state') == 'AJK'         ? 'selected' : '' }}>AJK</option>
                                <option value="Gilgit"      {{ old('shipping_state') == 'Gilgit'      ? 'selected' : '' }}>Gilgit-Baltistan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Postal Code *</label>
                            <input type="text" name="shipping_zip" value="{{ old('shipping_zip') }}" placeholder="75500" required>
                        </div>
                    </div>
                </div>

                <!-- Payment -->
                <div class="form-section">
                    <h3 class="form-section-title">Payment Method</h3>

                    <div class="payment-options">
                        <div class="payment-option">
                            <input type="radio" name="payment_method" id="cod" value="cod" checked>
                            <label for="cod"><span class="payment-icon">💵</span> Cash on Delivery</label>
                        </div>
                        <div class="payment-option">
                            <input type="radio" name="payment_method" id="easypaisa" value="easypaisa">
                            <label for="easypaisa"><span class="payment-icon">📱</span> Easypaisa</label>
                        </div>
                        <div class="payment-option">
                            <input type="radio" name="payment_method" id="jazzcash" value="jazzcash">
                            <label for="jazzcash"><span class="payment-icon">📲</span> JazzCash</label>
                        </div>
                        <div class="payment-option">
                            <input type="radio" name="payment_method" id="bank_transfer" value="bank_transfer">
                            <label for="bank_transfer"><span class="payment-icon">🏦</span> Bank Transfer</label>
                        </div>
                    </div>

                    {{-- COD Panel --}}
                    <div class="payment-detail active" id="detail-cod">
                        <p class="payment-detail-title">💵 Cash on Delivery</p>
                        <div class="payment-note">
                            Delivery ke waqt courier ko cash dein. Order place hone ke baad hum aapko confirm call karenge.
                        </div>
                    </div>

                    {{-- Easypaisa Panel --}}
                    <div class="payment-detail" id="detail-easypaisa">
                        <p class="payment-detail-title">📱 Easypaisa Payment Details</p>
                        <div class="payment-note">
                            Neeche diye gaye number pe payment karein, phir Transaction ID aur screenshot bhejein.
                        </div>
                        <div class="account-info">
                            <div class="account-info-row">
                                <span class="account-info-label">Account Name</span>
                                <span class="account-info-value">MyStore Pakistan</span>
                            </div>
                            <div class="account-info-row">
                                <span class="account-info-label">Easypaisa Number</span>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span class="account-info-value" id="ep-number">0316-2432479</span>
                                    <button type="button" class="copy-btn" onclick="copyText('0316-2432479', this)">Copy</button>
                                </div>
                            </div>
                            <div class="account-info-row">
                                <span class="account-info-label">Amount</span>
                                <span class="account-info-value">PKR {{ number_format($total) }}</span>
                            </div>
                        </div>
                        <div class="form-group" style="margin-bottom:14px">
                            <label>Transaction ID *</label>
                            <input type="text" name="transaction_id" value="{{ old('transaction_id') }}" placeholder="e.g. EP123456789">
                        </div>
                        <div class="form-group">
                            <label>Payment Screenshot *</label>
                            <input type="file" name="payment_screenshot" accept="image/*">
                            <span style="font-size:0.75rem;color:var(--mid);margin-top:4px;">JPG, PNG — Max 2MB</span>
                        </div>
                    </div>

                    {{-- JazzCash Panel --}}
                    <div class="payment-detail" id="detail-jazzcash">
                        <p class="payment-detail-title">📲 JazzCash Payment Details</p>
                        <div class="payment-note">
                            Neeche diye gaye number pe payment karein, phir Transaction ID aur screenshot bhejein.
                        </div>
                        <div class="account-info">
                            <div class="account-info-row">
                                <span class="account-info-label">Account Name</span>
                                <span class="account-info-value">MyStore Pakistan</span>
                            </div>
                            <div class="account-info-row">
                                <span class="account-info-label">JazzCash Number</span>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span class="account-info-value">0316-2432479</span>
                                    <button type="button" class="copy-btn" onclick="copyText('0316-2432479', this)">Copy</button>
                                </div>
                            </div>
                            <div class="account-info-row">
                                <span class="account-info-label">Amount</span>
                                <span class="account-info-value">PKR {{ number_format($total) }}</span>
                            </div>
                        </div>
                        <div class="form-group" style="margin-bottom:14px">
                            <label>Transaction ID *</label>
                            <input type="text" name="transaction_id" value="{{ old('transaction_id') }}" placeholder="e.g. JC123456789">
                        </div>
                        <div class="form-group">
                            <label>Payment Screenshot *</label>
                            <input type="file" name="payment_screenshot" accept="image/*">
                            <span style="font-size:0.75rem;color:var(--mid);margin-top:4px;">JPG, PNG — Max 2MB</span>
                        </div>
                    </div>

                    {{-- Bank Transfer Panel --}}
                    <div class="payment-detail" id="detail-bank_transfer">
                        <p class="payment-detail-title">🏦 Bank Transfer Details</p>
                        <div class="payment-note">
                            Neeche diye gaye account mein transfer karein, phir Transaction ID aur screenshot bhejein. Transfer hone mein 1-2 din lag sakte hain.
                        </div>
                        <div class="account-info">
                            <div class="account-info-row">
                                <span class="account-info-label">Account Title</span>
                                <span class="account-info-value">MyStore Pakistan</span>
                            </div>
                            <div class="account-info-row">
                                <span class="account-info-label">Bank Name</span>
                                <span class="account-info-value">HBL — Habib Bank Limited</span>
                            </div>
                            <div class="account-info-row">
                                <span class="account-info-label">Account Number</span>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span class="account-info-value">1234-5678-9012</span>
                                    <button type="button" class="copy-btn" onclick="copyText('123456789012', this)">Copy</button>
                                </div>
                            </div>
                            <div class="account-info-row">
                                <span class="account-info-label">IBAN</span>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span class="account-info-value">PK36HABB0000001234567890</span>
                                    <button type="button" class="copy-btn" onclick="copyText('PK36HABB0000001234567890', this)">Copy</button>
                                </div>
                            </div>
                            <div class="account-info-row">
                                <span class="account-info-label">Amount</span>
                                <span class="account-info-value">PKR {{ number_format($total) }}</span>
                            </div>
                        </div>
                        <div class="form-group" style="margin-bottom:14px">
                            <label>Transaction ID / Reference No. *</label>
                            <input type="text" name="transaction_id" value="{{ old('transaction_id') }}" placeholder="e.g. TRN123456789">
                        </div>
                        <div class="form-group">
                            <label>Payment Screenshot *</label>
                            <input type="file" name="payment_screenshot" accept="image/*">
                            <span style="font-size:0.75rem;color:var(--mid);margin-top:4px;">JPG, PNG — Max 2MB</span>
                        </div>
                    </div>

                </div>

                <!-- Notes -->
                <div class="form-section">
                    <h3 class="form-section-title">Order Notes (Optional)</h3>
                    <div class="form-group">
                        <textarea name="notes" placeholder="Koi special instructions...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <button type="submit" class="place-order-btn">
                    🛡️ Place Order — PKR {{ number_format($total) }}
                </button>
                <p style="text-align:center;margin-top:12px;font-size:0.78rem;color:var(--mid)">
                    Order place karke aap hamare Terms se agree karte hain
                </p>
            </form>
        </div>

        <!-- ORDER SUMMARY -->
        <div class="order-summary">
            <h2>Your Order ({{ count($cart) }} items)</h2>

            @foreach($cart as $item)
            <div class="order-item">
                <img src="{{ asset('images/products/' . $item['image']) }}" alt="{{ $item['name'] }}">
                <div class="order-item-info">
                    <p class="order-item-name">{{ $item['name'] }}</p>
                    <p class="order-item-meta">
                        @if($item['size']) Size: {{ $item['size'] }} @endif
                        @if($item['color']) · {{ $item['color'] }} @endif
                        · Qty: {{ $item['quantity'] }}
                    </p>
                </div>
                <span class="order-item-price">PKR {{ number_format($item['price'] * $item['quantity']) }}</span>
            </div>
            @endforeach

            <hr class="order-divider">
            <div class="order-row"><span>Subtotal</span><span>PKR {{ number_format($subtotal) }}</span></div>
            <div class="order-row">
                <span>Shipping</span>
                <span>{{ $shippingFee == 0 ? '🎉 FREE' : 'PKR ' . number_format($shippingFee) }}</span>
            </div>
            <hr class="order-divider">
            <div class="order-total">
                <span>Total</span>
                <span>PKR {{ number_format($total) }}</span>
            </div>

            @if($shippingFee > 0)
            <div class="shipping-note">
                PKR {{ number_format(5000 - $subtotal) }} aur add karo — <strong>Free Shipping!</strong>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
// Payment method switch
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        // Hide all panels
        document.querySelectorAll('.payment-detail').forEach(p => p.classList.remove('active'));
        // Show selected
        const panel = document.getElementById('detail-' + this.value);
        if (panel) panel.classList.add('active');
    });
});

// Copy to clipboard
function copyText(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        const orig = btn.textContent;
        btn.textContent = 'Copied!';
        btn.style.background = '#27ae60';
        setTimeout(() => { btn.textContent = orig; btn.style.background = ''; }, 2000);
    });
}
</script>
@endpush
@endsection
