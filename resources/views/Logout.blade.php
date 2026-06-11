<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout — MyStore</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #0a0a0a;
            color: #f9f9f7;
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: 'MYSTORE';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-family: 'Cormorant Garamond', serif;
            font-size: 22vw;
            font-weight: 300;
            color: rgba(255,255,255,0.025);
            letter-spacing: -0.05em;
            pointer-events: none;
            white-space: nowrap;
        }

        .logout-card {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 420px;
            padding: 0 24px;
            animation: fadeUp 0.5s ease;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px;
            font-weight: 300;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: #f9f9f7;
            margin-bottom: 48px;
            display: block;
        }

        .icon-wrap {
            width: 64px;
            height: 64px;
            border: 1px solid #2a2a2a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 28px;
        }

        .icon-wrap svg {
            color: #888;
        }

        h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 40px;
            font-weight: 300;
            color: #f9f9f7;
            margin-bottom: 12px;
            letter-spacing: -0.01em;
        }

        p {
            font-size: 14px;
            color: #666;
            line-height: 1.7;
            font-weight: 300;
            margin-bottom: 40px;
        }

        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn-logout {
            padding: 15px 32px;
            background: #f9f9f7;
            color: #0a0a0a;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-logout:hover { background: #e8e8e6; }
        .btn-logout:active { transform: scale(0.99); }

        .btn-cancel {
            padding: 15px 32px;
            background: transparent;
            color: #555;
            border: 1px solid #2a2a2a;
            border-radius: 6px;
            font-size: 13px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 400;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            text-decoration: none;
            display: block;
            transition: border-color 0.2s, color 0.2s;
        }

        .btn-cancel:hover {
            border-color: #555;
            color: #999;
        }

        .footer-note {
            margin-top: 40px;
            font-size: 12px;
            color: #333;
            letter-spacing: 0.05em;
        }

        @media (max-width: 480px) {
            h1 { font-size: 32px; }
        }
    </style>
</head>
<body>

    <div class="logout-card">

        <span class="brand">MyStore</span>

        <div class="icon-wrap">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16 17 21 12 16 7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>
        </div>

        <h1>Signing Out</h1>
        <p>Are you sure you want to sign out<br>from your MyStore account?</p>

        <div class="btn-group">
            <form method="GET" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout" style="width:100%;">Yes, Sign Out</button>
            </form>
            <a href="{{ url()->previous() }}" class="btn-cancel">Cancel</a>
        </div>

        <p class="footer-note">© {{ date('Y') }} MyStore</p>
    </div>

</body>
</html>