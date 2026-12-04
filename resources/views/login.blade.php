<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ \App\Models\Setting::get('shop_name', 'Textile Palace') }} POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pos.css') }}">
</head>
<body class="login-screen">
    <div class="login-card">
        <div class="login-logo">
            <svg width="48" height="42" viewBox="0 0 100 85" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M50 0C50 25 30 45 10 50C30 55 45 70 50 85C55 70 70 55 90 50C70 45 50 25 50 0Z" fill="#D4AF37"/>
                <path d="M50 20C45 35 30 50 15 52C32 58 44 68 50 78C56 68 68 58 85 52C70 50 55 35 50 20Z" fill="#F4D068"/>
                <circle cx="50" cy="50" r="6" fill="#07152B"/>
            </svg>
        </div>
        <h1>{{ strtoupper(\App\Models\Setting::get('shop_name', 'Textile Palace')) }}</h1>
        <p class="login-subtitle">Fashion for Every Occasion &bull; POS Portal</p>

        @if($errors->any())
            <div class="alert alert-danger" style="margin-bottom:16px; font-size:12.5px; padding:10px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="post" action="{{ route('login') }}" style="text-align:left;">
            @csrf
            <div class="f-group">
                <label>Email Address</label>
                <input name="email" type="email" value="{{ old('email', 'admin@textilepalace.lk') }}" required autofocus placeholder="name@textilepalace.lk">
            </div>
            <div class="f-group">
                <label>Password</label>
                <input name="password" type="password" value="admin123" required placeholder="••••••••">
            </div>
            <button class="btn btn-gold" type="submit" style="width:100%; padding:11px; margin-top:8px;">
                Sign In to System
            </button>
        </form>

        <!-- <div style="margin-top:20px; font-size:11.5px; color:#64748B; background:#F8FAFC; border:1px solid #E2E8F0; padding:10px; border-radius:8px; text-align:left;">
            <b>Demo Credentials:</b><br>
            &bull; Admin: <code>admin@textilepalace.lk</code> / <code>admin123</code><br>
            &bull; Cashier: <code>cashier@textilepalace.lk</code> / <code>cashier123</code>
        </div> -->
    </div>
</body>
</html>
