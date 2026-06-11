<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email — MyStore</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --black: #0a0a0a;
            --white: #f9f9f7;
            --error: #c0392b;
            --success: #27ae60;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes shake {
            0%,100% { transform: translateX(0); }
            20%     { transform: translateX(-6px); }
            40%     { transform: translateX(6px); }
            60%     { transform: translateX(-4px); }
            80%     { transform: translateX(4px); }
        }

        body {
            background: var(--black);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: 'VERIFY';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-family: 'Cormorant Garamond', serif;
            font-size: 20vw;
            font-weight: 300;
            color: rgba(255,255,255,0.025);
            letter-spacing: -0.05em;
            pointer-events: none;
            white-space: nowrap;
        }

        .card {
            position: relative;
            z-index: 1;
            background: var(--white);
            border-radius: 16px;
            padding: 48px 44px;
            width: 100%;
            max-width: 420px;
            margin: 24px;
            animation: fadeInUp 0.6s ease-out both;
        }

        .brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 18px;
            font-weight: 300;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: #aaa;
            margin-bottom: 32px;
            display: block;
            text-align: center;
        }

        .icon-wrap {
            width: 56px;
            height: 56px;
            background: #f0f0ee;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 24px;
        }

        h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            font-weight: 400;
            color: var(--black);
            text-align: center;
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 13px;
            color: #999;
            text-align: center;
            line-height: 1.6;
            margin-bottom: 32px;
            font-weight: 300;
        }

        .subtitle strong {
            color: var(--black);
            font-weight: 500;
        }

        /* Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 13px;
        }
        .alert-error   { background: #fff5f5; border-left: 3px solid var(--error);   color: var(--error); }
        .alert-success { background: #f0fff4; border-left: 3px solid var(--success); color: var(--success); }

        /* OTP inputs */
        .otp-row {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 8px;
        }

        .otp-box {
            width: 52px;
            height: 60px;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            text-align: center;
            font-size: 24px;
            font-weight: 500;
            font-family: monospace;
            color: var(--black);
            background: #fff;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            caret-color: transparent;
        }
        .otp-box:focus {
            border-color: var(--black);
            box-shadow: 0 0 0 3px rgba(10,10,10,0.07);
        }
        .otp-box.filled  { border-color: var(--black); background: #f8f7f4; }
        .otp-box.invalid { border-color: var(--error); }

        /* Hidden real input */
        #otpHidden { display: none; }

        .otp-msg {
            font-size: 12px;
            text-align: center;
            min-height: 18px;
            margin-bottom: 20px;
            color: var(--error);
        }

        /* Timer */
        .timer-wrap {
            text-align: center;
            font-size: 13px;
            color: #aaa;
            margin-bottom: 24px;
            font-weight: 300;
        }
        #countdown {
            font-weight: 500;
            color: var(--black);
            font-family: monospace;
        }
        #countdown.expired { color: var(--error); }

        /* Buttons */
        .submit-btn {
            width: 100%;
            padding: 14px;
            background: var(--black);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            margin-bottom: 14px;
        }
        .submit-btn:hover    { background: #222; transform: translateY(-1px); }
        .submit-btn:active   { transform: translateY(0); }
        .submit-btn:disabled { background: #ccc; cursor: not-allowed; transform: none; }
        .submit-btn.shake    { animation: shake 0.4s ease; }

        .resend-btn {
            width: 100%;
            padding: 12px;
            background: transparent;
            color: #888;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            font-size: 12px;
            font-family: 'DM Sans', sans-serif;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            transition: border-color 0.2s, color 0.2s;
            margin-bottom: 20px;
        }
        .resend-btn:hover:not(:disabled) { border-color: var(--black); color: var(--black); }
        .resend-btn:disabled { opacity: 0.4; cursor: not-allowed; }

        .back-link {
            display: block;
            text-align: center;
            font-size: 13px;
            color: #bbb;
            text-decoration: none;
            transition: color 0.2s;
        }
        .back-link:hover { color: var(--black); }

        @media (max-width: 480px) {
            .card { padding: 36px 24px; }
            .otp-box { width: 44px; height: 52px; font-size: 20px; }
        }
    </style>
</head>
<body>
<div class="card">

    <span class="brand">MyStore</span>

    <div class="icon-wrap">✉️</div>

    <h1>Check Your Email</h1>
    <p class="subtitle">
        Hum ne aapki email pe <strong>6-digit OTP</strong> bheja hai.<br>
        Neeche enter karein verify karne ke liye.
    </p>

    @if($errors->has('otp'))
        <div class="alert alert-error">{{ $errors->first('otp') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('otp.verify.post') }}" id="otpForm">
        @csrf
        <input type="hidden" name="otp" id="otpHidden">

        <div class="otp-row" id="otpRow">
            <input class="otp-box" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]">
            <input class="otp-box" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]">
            <input class="otp-box" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]">
            <input class="otp-box" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]">
            <input class="otp-box" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]">
            <input class="otp-box" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]">
        </div>
        <div class="otp-msg" id="otpMsg"></div>

        <div class="timer-wrap">
            Code expire hoga: <span id="countdown">10:00</span>
        </div>

        <button type="submit" class="submit-btn" id="submitBtn" disabled>Verify Email</button>
    </form>

    <form method="POST" action="{{ route('otp.resend') }}">
        @csrf
        <button type="submit" class="resend-btn" id="resendBtn" disabled>Resend OTP</button>
    </form>

    <a href="{{ route('login') }}" class="back-link">← Wapas login pe jayen</a>

</div>

<script>
const boxes    = document.querySelectorAll('.otp-box');
const hidden   = document.getElementById('otpHidden');
const submitBtn = document.getElementById('submitBtn');
const resendBtn = document.getElementById('resendBtn');
const otpMsg   = document.getElementById('otpMsg');

/* ── OTP box navigation ── */
boxes.forEach((box, i) => {
    box.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(-1);
        this.classList.toggle('filled', !!this.value);
        if (this.value && i < boxes.length - 1) boxes[i + 1].focus();
        syncHidden();
    });

    box.addEventListener('keydown', function (e) {
        if (e.key === 'Backspace' && !this.value && i > 0) {
            boxes[i - 1].value = '';
            boxes[i - 1].classList.remove('filled');
            boxes[i - 1].focus();
            syncHidden();
        }
    });

    box.addEventListener('paste', function (e) {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
        [...text].slice(0, 6).forEach((ch, j) => {
            if (boxes[j]) {
                boxes[j].value = ch;
                boxes[j].classList.add('filled');
            }
        });
        syncHidden();
        const next = Math.min(text.length, 5);
        boxes[next].focus();
    });
});

function syncHidden() {
    const otp = [...boxes].map(b => b.value).join('');
    hidden.value = otp;
    submitBtn.disabled = otp.length < 6;
    if (otp.length < 6) otpMsg.textContent = '';
}

/* ── Submit shake on error ── */
@if($errors->has('otp'))
boxes.forEach(b => b.classList.add('invalid'));
submitBtn.classList.add('shake');
@endif

document.getElementById('otpForm').addEventListener('submit', function () {
    const otp = hidden.value;
    if (otp.length < 6) {
        otpMsg.textContent = 'Poora 6-digit OTP likhein.';
        submitBtn.classList.remove('shake');
        void submitBtn.offsetWidth;
        submitBtn.classList.add('shake');
        event.preventDefault();
    }
});

/* ── Countdown timer (10 min) ── */
let seconds = 10 * 60;
const countdownEl = document.getElementById('countdown');

const timer = setInterval(() => {
    seconds--;
    const m = String(Math.floor(seconds / 60)).padStart(2, '0');
    const s = String(seconds % 60).padStart(2, '0');
    countdownEl.textContent = m + ':' + s;

    if (seconds <= 60) countdownEl.style.color = '#c0392b';

    if (seconds <= 0) {
        clearInterval(timer);
        countdownEl.textContent = 'Expired';
        countdownEl.classList.add('expired');
        submitBtn.disabled = true;
        resendBtn.disabled = false;
    }
}, 1000);

/* Enable resend after 30 seconds */
setTimeout(() => { resendBtn.disabled = false; }, 30000);
</script>
</body>
</html>