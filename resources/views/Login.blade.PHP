<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — MyStore</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --black: #0a0a0a;
            --white: #f9f9f7;
            --grey: #888;
            --border: #2a2a2a;
            --error: #c0392b;
        }

        body {
            background: var(--black);
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ===== LEFT PANEL ===== */
        .left-panel {
            background: var(--black);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px;
            border-right: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: 'MYSTORE';
            position: absolute;
            bottom: -20px;
            left: -10px;
            font-family: 'Cormorant Garamond', serif;
            font-size: 160px;
            font-weight: 300;
            color: rgba(255,255,255,0.03);
            letter-spacing: -0.05em;
            line-height: 1;
            pointer-events: none;
            white-space: nowrap;
        }

        .brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            font-weight: 300;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--white);
        }

        .left-content {
            position: relative;
            z-index: 1;
        }

        .left-tagline {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(36px, 4vw, 56px);
            font-weight: 300;
            line-height: 1.15;
            color: var(--white);
            margin-bottom: 24px;
        }

        .left-tagline em {
            font-style: italic;
            color: rgba(255,255,255,0.5);
        }

        .left-desc {
            font-size: 14px;
            color: var(--grey);
            line-height: 1.7;
            max-width: 320px;
            font-weight: 300;
        }

        .left-footer {
            font-size: 12px;
            color: #444;
            letter-spacing: 0.05em;
        }

        /* ===== RIGHT PANEL ===== */
        .right-panel {
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 56px;
        }

        .form-wrap {
            width: 100%;
            max-width: 380px;
        }

        .form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 36px;
            font-weight: 400;
            color: var(--black);
            margin-bottom: 6px;
        }

        .form-subtitle {
            font-size: 13px;
            color: #888;
            margin-bottom: 40px;
            font-weight: 300;
        }

        /* Error */
        .alert-error {
            background: #fff0f0;
            border-left: 3px solid var(--error);
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 24px;
            font-size: 13px;
            color: var(--error);
        }

        /* Form fields */
        .field {
            margin-bottom: 20px;
        }

        .field label {
            display: block;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #555;
            margin-bottom: 8px;
        }

        .field input {
            width: 100%;
            padding: 14px 16px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            font-family: 'DM Sans', sans-serif;
            color: var(--black);
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        .field input:focus {
            border-color: var(--black);
            box-shadow: 0 0 0 3px rgba(10,10,10,0.08);
        }

        .field input::placeholder { color: #bbb; }

        .field-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .field-row label {
            margin-bottom: 0;
        }

        .forgot-link {
            font-size: 12px;
            color: #888;
            text-decoration: none;
            transition: color 0.2s;
        }

        .forgot-link:hover { color: var(--black); }

        /* Remember */
        .remember {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
        }

        .remember input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--black);
            cursor: pointer;
        }

        .remember label {
            font-size: 13px;
            color: #666;
            cursor: pointer;
            font-weight: 300;
        }

        /* Submit */
        .submit-btn {
            width: 100%;
            padding: 15px;
            background: var(--black);
            color: var(--white);
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            margin-bottom: 20px;
        }

        .submit-btn:hover { background: #222; }
        .submit-btn:active { transform: scale(0.99); }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #eee;
        }

        .divider span {
            font-size: 11px;
            color: #bbb;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .register-link {
            text-align: center;
            font-size: 13px;
            color: #888;
            font-weight: 300;
        }

        .register-link a {
            color: var(--black);
            text-decoration: none;
            font-weight: 500;
            border-bottom: 1px solid var(--black);
            padding-bottom: 1px;
            transition: opacity 0.2s;
        }

        .register-link a:hover { opacity: 0.6; }

        /* Mobile */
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
            <h2 class="left-tagline">Fashion <em>redefined</em><br>for the bold.</h2>
            <p class="left-desc">Welcome back. Sign in to explore curated collections, track your orders, and manage your account.</p>
        </div>
        <div class="left-footer">© {{ date('Y') }} MyStore. All rights reserved.</div>
    </div>

    {{-- RIGHT PANEL --}}
    <div class="right-panel">
        <div class="form-wrap">

            <h1 class="form-title">Sign In</h1>
            <p class="form-subtitle">Enter your credentials to continue</p>

            {{-- Errors --}}
            @if($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
                </div>

                <div class="field">
                    <div class="field-row">
                        <label for="password">Password</label>
                        @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                        @endif
                    </div>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <div class="remember">
                    <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember">Remember me</label>
                </div>

                <button type="submit" class="submit-btn">Sign In</button>

                <div class="divider"><span>or</span></div>

                <p class="register-link">
                    Don't have an account? <a href="{{ route('register') }}">Create one</a>
                </p>
            </form>

        </div>
    </div>

</body>
</html>