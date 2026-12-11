<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in — NEXORA AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#F6F7F9;font-family:Inter,system-ui,sans-serif;color:#0F172A;padding:20px;box-sizing:border-box}
        .card{width:100%;max-width:410px;background:#fff;border:1px solid #E6E8EE;border-radius:16px;padding:28px;box-sizing:border-box}
        .inp{width:100%;height:42px;padding:0 12px;border:1px solid #DDE1E8;border-radius:10px;font:400 14px Inter,sans-serif;box-sizing:border-box}
        .btn{width:100%;height:44px;border:0;border-radius:10px;background:#4F46E5;color:#fff;font:600 14px Inter,sans-serif;cursor:pointer}
    </style>
</head>
<body>
    <div class="card">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px">
            <svg width="32" height="32" viewBox="0 0 34 34"><rect width="34" height="34" rx="9" fill="#4F46E5"></rect><path d="M11 23V11l12 12V11" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"></path><circle cx="26.5" cy="7.5" r="3" fill="#38BDF8"></circle></svg>
            <div><div style="font:700 18px 'Space Grotesk',sans-serif">NEXORA AI</div><div style="font-size:12px;color:#5B6475">Meghna Digital Ltd.</div></div>
        </div>
        <h1 style="margin:0 0 6px;font:700 22px 'Space Grotesk',sans-serif">Sign in</h1>
        <p style="margin:0 0 18px;font-size:13px;color:#5B6475">Access your NEXORA AI workspace.</p>

        @if($errors->any())
            <div style="padding:10px 12px;border-radius:10px;background:#FEF2F2;color:#B91C1C;font-size:13px;margin-bottom:14px">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" style="display:flex;flex-direction:column;gap:14px">
            @csrf
            <label style="display:flex;flex-direction:column;gap:5px;font-size:13px;font-weight:600">Email<input class="inp" type="email" name="email" value="{{ old('email') }}" required autofocus></label>
            <label style="display:flex;flex-direction:column;gap:5px;font-size:13px;font-weight:600">Password<input class="inp" type="password" name="password" required></label>
            <button type="submit" class="btn">Sign in</button>
        </form>

        <div style="margin-top:16px;text-align:center;font-size:13px;color:#5B6475">
            Don’t have an account? <a href="{{ route('register') }}" style="color:#4F46E5;font-weight:600;text-decoration:none">Create account</a>
        </div>
    </div>
</body>
</html>
