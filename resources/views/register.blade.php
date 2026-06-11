<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — MyStore</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --black: #0a0a0a;
            --white: #f9f9f7;
            --grey: #888;
            --border-dark: #2a2a2a;
            --border-light: #e0e0e0;
            --error: #c0392b;
            --success: #27ae60;
        }

        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(40px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%       { transform: translateX(-6px); }
            40%       { transform: translateX(6px); }
            60%       { transform: translateX(-4px); }
            80%       { transform: translateX(4px); }
        }

        body {
            background: var(--black);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* LEFT */
        .left-panel {
            background: var(--black);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px;
            border-right: 1px solid var(--border-dark);
            position: relative;
            overflow: hidden;
            animation: slideInLeft 0.7s ease-out both;
        }
        .left-panel::before {
            content: 'MYSTORE';
            position: absolute;
            bottom: -20px;
            left: -10px;
            font-family: 'Cormorant Garamond', serif;
            font-size: 140px;
            font-weight: 300;
            color: rgba(255,255,255,0.04);
            letter-spacing: -0.05em;
            line-height: 1;
            pointer-events: none;
            white-space: nowrap;
        }
        .brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px;
            font-weight: 300;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--white);
            animation: fadeInUp 0.6s ease-out 0.1s both;
        }
        .left-content {
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.7s ease-out 0.3s both;
        }
        .left-tagline {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(34px, 3.5vw, 52px);
            font-weight: 300;
            line-height: 1.2;
            color: var(--white);
            margin-bottom: 20px;
        }
        .left-tagline em {
            font-style: italic;
            color: rgba(255,255,255,0.45);
        }
        .left-desc {
            font-size: 14px;
            color: var(--grey);
            line-height: 1.75;
            max-width: 300px;
            font-weight: 300;
        }
        .left-footer {
            font-size: 12px;
            color: #3a3a3a;
            letter-spacing: 0.05em;
            animation: fadeInUp 0.6s ease-out 0.5s both;
        }

        /* RIGHT */
        .right-panel {
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 56px;
            animation: slideInRight 0.7s ease-out both;
        }
        .form-wrap {
            width: 100%;
            max-width: 380px;
        }
        .form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 38px;
            font-weight: 400;
            color: var(--black);
            margin-bottom: 6px;
            animation: fadeInUp 0.6s ease-out 0.2s both;
        }
        .form-subtitle {
            font-size: 13px;
            color: #999;
            margin-bottom: 32px;
            font-weight: 300;
            animation: fadeInUp 0.6s ease-out 0.25s both;
        }

        /* Laravel errors */
        .alert-error {
            background: #fff5f5;
            border-left: 3px solid var(--error);
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 13px;
            color: var(--error);
        }

        /* Fields */
        .field {
            margin-bottom: 16px;
            opacity: 0;
            animation: fadeInUp 0.6s ease-out forwards;
        }
        .field:nth-of-type(1) { animation-delay: 0.3s; }
        .field:nth-of-type(2) { animation-delay: 0.38s; }
        .field:nth-of-type(3) { animation-delay: 0.46s; }
        .field:nth-of-type(4) { animation-delay: 0.54s; }

        .field label {
            display: block;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #666;
            margin-bottom: 7px;
            transition: color 0.2s;
        }
        .field:focus-within label { color: var(--black); }

        .input-wrap {
            position: relative;
        }
        .field input {
            width: 100%;
            padding: 13px 40px 13px 16px;
            background: #fff;
            border: 1.5px solid var(--border-light);
            border-radius: 8px;
            font-size: 14px;
            font-family: 'DM Sans', sans-serif;
            color: var(--black);
            transition: border-color 0.25s, box-shadow 0.25s;
            outline: none;
        }
        .field input:focus {
            border-color: var(--black);
            box-shadow: 0 0 0 3px rgba(10,10,10,0.07);
        }
        .field input.is-valid   { border-color: var(--success); }
        .field input.is-invalid { border-color: var(--error); }
        .field input::placeholder { color: #c0c0c0; }

        /* Status icon inside input */
        .field-icon {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.2s;
        }
        .field-icon.show { opacity: 1; }

        /* Field message */
        .field-msg {
            font-size: 11.5px;
            margin-top: 5px;
            min-height: 16px;
            transition: color 0.2s;
            font-family: 'DM Sans', sans-serif;
        }
        .field-msg.error   { color: var(--error); }
        .field-msg.success { color: var(--success); }

        /* Password strength bar */
        .strength-bar {
            display: flex;
            gap: 4px;
            margin-top: 7px;
        }
        .strength-bar span {
            flex: 1;
            height: 3px;
            border-radius: 2px;
            background: #e8e8e8;
            transition: background 0.3s;
        }
        .strength-label {
            font-size: 11px;
            margin-top: 4px;
            color: #aaa;
            font-family: 'DM Sans', sans-serif;
            transition: color 0.3s;
        }

        /* Submit */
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
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            margin-top: 8px;
            margin-bottom: 20px;
            opacity: 0;
            animation: fadeInUp 0.6s ease-out 0.65s forwards;
        }
        .submit-btn:hover {
            background: #222;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }
        .submit-btn:active { transform: translateY(0); box-shadow: none; }
        .submit-btn.shake { animation: shake 0.4s ease; }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            opacity: 0;
            animation: fadeInUp 0.6s ease-out 0.7s forwards;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e8e8e8;
        }
        .divider span {
            font-size: 11px;
            color: #c0c0c0;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }
        .login-link {
            text-align: center;
            font-size: 13px;
            color: #999;
            font-weight: 300;
            opacity: 0;
            animation: fadeInUp 0.6s ease-out 0.75s forwards;
        }
        .login-link a {
            color: var(--black);
            text-decoration: none;
            font-weight: 500;
            border-bottom: 1px solid var(--black);
            padding-bottom: 1px;
            transition: opacity 0.2s;
        }
        .login-link a:hover { opacity: 0.5; }

        @media (max-width: 768px) {
            body { grid-template-columns: 1fr; }
            .left-panel { display: none; }
            .right-panel { padding: 40px 24px; }
        }
    </style>
</head>
<body>

    {{-- LEFT PANEL --}}
    <div class="left-panel">
        <div class="brand">MyStore</div>
        <div class="left-content">
            <h2 class="left-tagline">Join our <em>community</em><br>of fashion lovers.</h2>
            <p class="left-desc">Create an account to shop exclusive collections, track orders, and enjoy personalized recommendations.</p>
        </div>
        <div class="left-footer">© {{ date('Y') }} MyStore. All rights reserved.</div>
    </div>

    {{-- RIGHT PANEL --}}
    <div class="right-panel">
        <div class="form-wrap">

            <h1 class="form-title">Create Account</h1>
            <p class="form-subtitle">Join MyStore and start shopping</p>

            @if($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif
            @if(session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" id="registerForm" novalidate>
                @csrf

                {{-- Full Name --}}
                <div class="field">
                    <label for="name">Full Name</label>
                    <div class="input-wrap">
                        <input type="text" id="name" name="name"
                               value="{{ old('name') }}"
                               placeholder="Aapka naam"
                               autocomplete="name">
                        <span class="field-icon" id="nameIcon"></span>
                    </div>
                    <div class="field-msg" id="nameMsg"></div>
                </div>

                {{-- Email --}}
                <div class="field">
                    <label for="email">Email Address</label>
                    <div class="input-wrap">
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}"
                               placeholder="you@example.com"
                               autocomplete="email">
                        <span class="field-icon" id="emailIcon"></span>
                    </div>
                    <div class="field-msg" id="emailMsg"></div>
                </div>

                {{-- Password --}}
                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="new-password">
                        <span class="field-icon" id="passIcon"></span>
                    </div>
                    <div class="strength-bar">
                        <span id="s1"></span><span id="s2"></span><span id="s3"></span><span id="s4"></span>
                    </div>
                    <div class="strength-label" id="strengthLabel"></div>
                    <div class="field-msg" id="passMsg"></div>
                </div>

                {{-- Confirm Password --}}
                <div class="field">
                    <label for="password_confirmation">Confirm Password</label>
                    <div class="input-wrap">
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" autocomplete="new-password">
                        <span class="field-icon" id="confirmIcon"></span>
                    </div>
                    <div class="field-msg" id="confirmMsg"></div>
                </div>

                <button type="submit" class="submit-btn" id="submitBtn">Create Account</button>

                <div class="divider"><span>or</span></div>

                <p class="login-link">
                    Already have an account? <a href="{{ route('login') }}">Sign in</a>
                </p>
            </form>
        </div>
    </div>

<script>
const $ = id => document.getElementById(id);

/* ── helpers ── */
function setField(inputId, iconId, msgId, valid, msg) {
    const input = $(inputId), icon = $(iconId), msgEl = $(msgId);
    input.classList.toggle('is-valid',   valid === true);
    input.classList.toggle('is-invalid', valid === false);
    icon.textContent = valid === true ? '✓' : valid === false ? '✕' : '';
    icon.className   = 'field-icon' + (valid !== null ? ' show' : '');
    icon.style.color = valid === true ? '#27ae60' : '#c0392b';
    msgEl.textContent = msg || '';
    msgEl.className   = 'field-msg' + (valid === true ? ' success' : valid === false ? ' error' : '');
}

function isValidEmail(v) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
}

function passwordStrength(p) {
    let score = 0;
    if (p.length >= 8)            score++;
    if (/[A-Z]/.test(p))         score++;
    if (/[0-9]/.test(p))         score++;
    if (/[^A-Za-z0-9]/.test(p))  score++;
    return score;
}

function updateStrengthBar(score) {
    const colors = ['', '#e74c3c', '#e67e22', '#f1c40f', '#27ae60'];
    const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
    for (let i = 1; i <= 4; i++) {
        $('s' + i).style.background = i <= score ? colors[score] : '#e8e8e8';
    }
    const lbl = $('strengthLabel');
    lbl.textContent = score ? labels[score] : '';
    lbl.style.color = colors[score] || '#aaa';
}

/* ── Name ── */
$('name').addEventListener('input', function() {
    const v = this.value.trim();
    if (!v)              setField('name','nameIcon','nameMsg', false, 'Naam zaroor likhein.');
    else if (v.length < 3) setField('name','nameIcon','nameMsg', false, 'Naam kam az kam 3 characters ka hona chahiye.');
    else                 setField('name','nameIcon','nameMsg', true,  'Theek hai!');
});

/* ── Email ── */
$('email').addEventListener('input', function() {
    const v = this.value.trim();
    if (!v)                setField('email','emailIcon','emailMsg', false, 'Email zaroor likhein.');
    else if (!isValidEmail(v)) setField('email','emailIcon','emailMsg', false, 'Sahi email likhein. Jaise: you@example.com');
    else                   setField('email','emailIcon','emailMsg', true,  'Valid email!');
});

/* ── Password ── */
$('password').addEventListener('input', function() {
    const v = this.value;
    const score = passwordStrength(v);
    updateStrengthBar(v ? score : 0);

    if (!v)           { setField('password','passIcon','passMsg', null, ''); return; }
    if (v.length < 8) { setField('password','passIcon','passMsg', false, 'Password kam az kam 8 characters ka hona chahiye.'); return; }
    if (score < 2)    { setField('password','passIcon','passMsg', false, 'Password thoda mazboot banayein.'); return; }
    setField('password','passIcon','passMsg', true, 'Password acha hai!');

    // re-check confirm
    const c = $('password_confirmation').value;
    if (c) checkConfirm(v, c);
});

/* ── Confirm Password ── */
function checkConfirm(pass, confirm) {
    if (!confirm) { setField('password_confirmation','confirmIcon','confirmMsg', null, ''); return; }
    if (confirm === pass) setField('password_confirmation','confirmIcon','confirmMsg', true,  'Passwords match kar rahe hain!');
    else                  setField('password_confirmation','confirmIcon','confirmMsg', false, 'Passwords match nahi kar rahe.');
}

$('password_confirmation').addEventListener('input', function() {
    checkConfirm($('password').value, this.value);
});

/* ── Submit ── */
$('registerForm').addEventListener('submit', function(e) {
    let valid = true;

    const name  = $('name').value.trim();
    const email = $('email').value.trim();
    const pass  = $('password').value;
    const conf  = $('password_confirmation').value;

    if (!name || name.length < 3) {
        setField('name','nameIcon','nameMsg', false, 'Sahi naam likhein (kam az kam 3 characters).');
        valid = false;
    }
    if (!email || !isValidEmail(email)) {
        setField('email','emailIcon','emailMsg', false, 'Sahi email likhein.');
        valid = false;
    }
    if (!pass || pass.length < 8) {
        setField('password','passIcon','passMsg', false, 'Password kam az kam 8 characters ka hona chahiye.');
        valid = false;
    }
    if (!conf || conf !== pass) {
        setField('password_confirmation','confirmIcon','confirmMsg', false, 'Passwords match nahi kar rahe.');
        valid = false;
    }

    if (!valid) {
        e.preventDefault();
        const btn = $('submitBtn');
        btn.classList.remove('shake');
        void btn.offsetWidth;
        btn.classList.add('shake');
    }
});
</script>

</body>
</html>