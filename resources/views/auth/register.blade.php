<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register — NEXORA AI</title>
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
        <h1 style="margin:0 0 6px;font:700 22px 'Space Grotesk',sans-serif">Create account</h1>
        <p style="margin:0 0 18px;font-size:13px;color:#5B6475">Join Meghna Digital Ltd. on NEXORA AI.</p>

        @if($errors->any())
            <div style="padding:10px 12px;border-radius:10px;background:#FEF2F2;color:#B91C1C;font-size:13px;margin-bottom:14px">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register.post') }}" style="display:flex;flex-direction:column;gap:14px">
            @csrf
            <label style="display:flex;flex-direction:column;gap:5px;font-size:13px;font-weight:600">Full Name<input class="inp" type="text" name="name" value="{{ old('name') }}" required></label>
            <label style="display:flex;flex-direction:column;gap:5px;font-size:13px;font-weight:600">Email<input class="inp" type="email" name="email" value="{{ old('email') }}" required></label>
            <label style="display:flex;flex-direction:column;gap:5px;font-size:13px;font-weight:600">Password<input class="inp" type="password" name="password" required></label>
            <label style="display:flex;flex-direction:column;gap:5px;font-size:13px;font-weight:600">Confirm Password<input class="inp" type="password" name="password_confirmation" required></label>
            <button type="submit" class="btn">Create account</button>
        </form>

        <div style="margin-top:16px;text-align:center;font-size:13px;color:#5B6475">
            Already have an account? <a href="{{ route('login') }}" style="color:#4F46E5;font-weight:600;text-decoration:none">Sign in</a>
        </div>
    </div>
</body>
</html>
