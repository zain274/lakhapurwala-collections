@extends('layouts.app')
@section('title', 'Returns & Exchange - MyStore')

@push('styles')
<style>
    .page-hero { background: #e8f0fe; padding: 60px 40px; text-align: center; border-bottom: 2px solid #e0e8f5; }
    .page-hero h1 { font-family: var(--font-display); font-size: 2.8rem; color: var(--black); margin-bottom: 10px; }
    .page-hero p { color: #666; font-size: 0.95rem; }
    .page-body { max-width: 860px; margin: 60px auto; padding: 0 40px 80px; }
    .steps-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px; }
    .step-card { background: #e8f0fe; padding: 28px 20px; text-align: center; border-radius: 8px; border: 1px solid #e0e8f5; }
    .step-icon { font-size: 2.5rem; margin-bottom: 12px; }
    .step-num { background: #1565c0; color: #fff; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 700; margin: 0 auto 10px; }
    .step-card h4 { font-size: 0.95rem; font-weight: 700; margin-bottom: 8px; color: #1565c0; }
    .step-card p { font-size: 0.8rem; color: #666; line-height: 1.6; }
    .policy-card { background: #f0f4ff; border-left: 4px solid #1565c0; padding: 24px 28px; border-radius: 6px; margin-bottom: 20px; }
    .policy-card h3 { font-size: 1.05rem; font-weight: 700; color: #1565c0; margin-bottom: 10px; }
    .policy-card ul { font-size: 0.875rem; color: #444; line-height: 1.9; padding-left: 20px; }
    .policy-card p { font-size: 0.875rem; color: #444; line-height: 1.9; }
    .no-return { background: #fff3e0; border-left: 4px solid #f9a825; padding: 20px 24px; border-radius: 6px; margin-bottom: 20px; }
    .no-return h3 { color: #e65100; font-size: 1rem; margin-bottom: 10px; }
    .no-return ul { font-size: 0.875rem; color: #555; line-height: 1.9; padding-left: 20px; }
    .contact-box { background: #1565c0; color: #fff; padding: 30px; border-radius: 8px; text-align: center; margin-top: 30px; }
    .contact-box h3 { font-size: 1.2rem; margin-bottom: 10px; }
    .contact-box p { font-size: 0.875rem; color: #bbdefb; line-height: 1.8; }
</style>
@endpush

@section('content')
<div class="page-hero">
    <h1>↩️ Returns & Exchange</h1>
    <p>7 din ke andar return ya exchange karein — bilkul asaan!</p>
</div>

<div class="page-body">

    <!-- STEPS -->
    <div class="steps-grid">
        <div class="step-card">
            <div class="step-icon">📞</div>
            <div class="step-num">1</div>
            <h4>Humse Contact Karein</h4>
            <p>WhatsApp ya email pe 7 din ke andar rabta karein</p>
        </div>
        <div class="step-card">
            <div class="step-icon">📦</div>
            <div class="step-num">2</div>
            <h4>Item Pack Karein</h4>
            <p>Original packing mein band karke courier karein</p>
        </div>
        <div class="step-card">
            <div class="step-icon">✅</div>
            <div class="step-num">3</div>
            <h4>Refund ya Exchange</h4>
            <p>Item receive hone ke 3 din mein process ho jata hai</p>
        </div>
    </div>

    <div class="policy-card">
        <h3>✅ Return Conditions</h3>
        <ul>
            <li>Delivery ke <strong>7 din ke andar</strong> return request karein</li>
            <li>Item <strong>unworn aur unwashed</strong> honi chahiye</li>
            <li>Original <strong>tags lage hue</strong> hone chahiye</li>
            <li>Original packaging mein honi chahiye</li>
            <li>Receipt ya order number zaroori hai</li>
        </ul>
    </div>

    <div class="policy-card">
        <h3>🔄 Exchange Policy</h3>
        <ul>
            <li>Size ya color exchange <strong>7 din ke andar</strong> kar sakte hain</li>
            <li>Exchange ke liye shipping charges customer ki hogi</li>
            <li>Stock available hone pe exchange process hoga</li>
            <li>Ek baar exchange ke baad dobara return nahi hoga</li>
        </ul>
    </div>

    <div class="policy-card">
        <h3>💰 Refund Process</h3>
        <p>Return approve hone ke baad <strong>3-5 business days</strong> mein refund process hota hai:</p>
        <ul>
            <li><strong>Easypaisa / JazzCash:</strong> 1-2 din mein</li>
            <li><strong>Bank Transfer:</strong> 3-5 din mein</li>
            <li><strong>Cash on Delivery:</strong> Bank account mein transfer</li>
        </ul>
    </div>

    <div class="no-return">
        <h3>⚠️ Return Nahi Hoga In Items Pe:</h3>
        <ul>
            <li>Sale ya discounted items</li>
            <li>Innerwear aur undergarments</li>
            <li>Pehni hui ya dhuli hui items</li>
            <li>Tags remove ki gayi items</li>
            <li>Custom ya stitched orders</li>
        </ul>
    </div>

    <div class="contact-box">
        <h3>Return ke liye humse contact karein</h3>
        <p>
            📱 WhatsApp: <strong>+92 300 123 4567</strong><br>
            ✉️ Email: <strong>hello@mystore.pk</strong><br>
            ⏰ Monday - Saturday: 10am - 8pm
        </p>
    </div>

</div>
@endsection