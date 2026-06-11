<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - MyStore</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; background: #f5f5f5; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-box { background: #fff; border: 1px solid #e0e0e0; padding: 50px 44px; width: 420px; border-radius: 8px; box-shadow: 0 8px 32px rgba(0,0,0,0.08); }
        .login-logo { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; letter-spacing: 3px; margin-bottom: 6px; }
        .login-sub { font-size: 0.78rem; color: #888; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 36px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 0.75rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: #444; margin-bottom: 7px; }
        .form-group input { width: 100%; padding: 12px 14px; border: 2px solid #e0e0e0; font-family: 'DM Sans', sans-serif; font-size: 0.9rem; outline: none; border-radius: 4px; transition: border-color 0.2s; }
        .form-group input:focus { border-color: #0a0a0a; }
        .error { color: #e53935; font-size: 0.78rem; margin-top: 5px; }
        .login-btn { width: 100%; padding: 14px; background: #0a0a0a; color: #fff; border: none; font-family: 'DM Sans', sans-serif; font-size: 0.875rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; cursor: pointer; border-radius: 4px; margin-top: 8px; transition: background 0.2s; }
        .login-btn:hover { background: #333; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #888; font-size: 0.8rem; text-decoration: none; }
        .back-link:hover { color: #0a0a0a; }
    </style>
</head>
<body>
<div class="login-box">
    <div class="login-logo">MyStore</div>
    <p class="login-sub">Admin Panel</p>

    @if($errors->any())
        <div style="background:#ffebee;color:#c62828;padding:12px 16px;border-radius:4px;font-size:0.85rem;margin-bottom:20px;border:1px solid #ef9a9a">
            ✗ {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@mystore.pk" required autofocus>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" class="login-btn">Login →</button>
    </form>
    <a href="{{ route('home') }}" class="back-link">← Back to Store</a>
</div>
</body>
</html>