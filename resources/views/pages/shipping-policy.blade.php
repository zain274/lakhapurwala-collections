@extends('layouts.app')
@section('title', 'Shipping Policy - MyStore')

@push('styles')
<style>
    .page-hero { background: #e8f0fe; padding: 60px 40px; text-align: center; border-bottom: 2px solid #e0e8f5; }
    .page-hero h1 { font-family: var(--font-display); font-size: 2.8rem; color: var(--black); margin-bottom: 10px; }
    .page-hero p { color: #666; font-size: 0.95rem; }
    .page-body { max-width: 860px; margin: 60px auto; padding: 0 40px 80px; }
    .policy-card { background: #f0f4ff; border-left: 4px solid #1565c0; padding: 24px 28px; border-radius: 6px; margin-bottom: 24px; }
    .policy-card h3 { font-size: 1.1rem; font-weight: 700; color: #1565c0; margin-bottom: 10px; }
    .policy-card p, .policy-card ul { font-size: 0.9rem; color: #444; line-height: 1.9; }
    .policy-card ul { padding-left: 20px; }
    .highlight { background: #1565c0; color: #fff; padding: 20px 28px; border-radius: 6px; margin-bottom: 24px; text-align: center; }
    .highlight h3 { font-size: 1.3rem; margin-bottom: 6px; }
    .highlight p { font-size: 0.875rem; color: #bbdefb; }
    .cities-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 12px; }
    .city-tag { background: #fff; color: #1565c0; padding: 8px 14px; text-align: center; border-radius: 4px; font-size: 0.82rem; font-weight: 600; border: 1px solid #e0e8f5; }
</style>
@endpush

@section('content')
<div class="page-hero">
    <h1>🚚 Shipping Policy</h1>
    <p>Pakistan mein har jagah delivery karte hain</p>
</div>

<div class="page-body">

    <div class="highlight">
        <h3>🎉 FREE Shipping PKR 5,000+ ke orders pe!</h3>
        <p>PKR 5,000 se kam ke orders pe sirf PKR 200 shipping charge</p>
    </div>

    <div class="policy-card">
        <h3>📦 Dispatch Time</h3>
        <p>Aapka order confirm hone ke baad <strong>1-2 business days</strong> mein pack karke dispatch kar diya jata hai. Eid aur public holidays pe thoda delay ho sakta hai.</p>
    </div>

    <div class="policy-card">
        <h3>🗓️ Delivery Time</h3>
        <ul>
            <li><strong>Karachi:</strong> 1-2 business days</li>
            <li><strong>Lahore, Islamabad, Rawalpindi:</strong> 2-3 business days</li>
            <li><strong>Baaki Pakistan:</strong> 3-5 business days</li>
            <li><strong>Remote areas:</strong> 5-7 business days</li>
        </ul>
    </div>

    <div class="policy-card">
        <h3>🏙️ Delivery Cities</h3>
        <p>Hum pore Pakistan mein deliver karte hain:</p>
        <div class="cities-grid">
            <div class="city-tag">Karachi</div>
            <div class="city-tag">Lahore</div>
            <div class="city-tag">Islamabad</div>
            <div class="city-tag">Rawalpindi</div>
            <div class="city-tag">Faisalabad</div>
            <div class="city-tag">Multan</div>
            <div class="city-tag">Peshawar</div>
            <div class="city-tag">Quetta</div>
            <div class="city-tag">Hyderabad</div>
            <div class="city-tag">Sialkot</div>
            <div class="city-tag">Gujranwala</div>
            <div class="city-tag">Bahawalpur</div>
        </div>
    </div>

    <div class="policy-card">
        <h3>💰 Shipping Charges</h3>
        <ul>
            <li><strong>PKR 5,000 aur upar:</strong> FREE Shipping 🎉</li>
            <li><strong>PKR 5,000 se kam:</strong> PKR 200 flat charge</li>
            <li><strong>Cash on Delivery:</strong> Available nationwide</li>
        </ul>
    </div>

    <div class="policy-card">
        <h3>📞 Tracking & Support</h3>
        <p>Dispatch ke baad aapko <strong>tracking number</strong> WhatsApp pe bheja jata hai. Koi sawal ho to:<br><br>
        📱 WhatsApp: <strong>+92 300 123 4567</strong><br>
        ✉️ Email: <strong>hello@mystore.pk</strong></p>
    </div>

</div>
@endsection