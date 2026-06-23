<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <style>
        :root{--ink:#101828;--muted:#667085;--primary:#2563eb;--accent:#7c3aed;--line:#e4e7ec}
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:grid;place-items:center;font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;background:radial-gradient(circle at 18% 12%,rgba(96,165,250,.36),transparent 30rem),radial-gradient(circle at 88% 82%,rgba(196,181,253,.36),transparent 28rem),linear-gradient(135deg,#172554,#1d4ed8 54%,#6d28d9);color:var(--ink);padding:24px}
        body::before{content:"";position:fixed;inset:0;background-image:linear-gradient(rgba(255,255,255,.12) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.12) 1px,transparent 1px);background-size:44px 44px;pointer-events:none}
        .card{position:relative;width:min(440px,94vw);background:rgba(255,255,255,.9);border:1px solid rgba(255,255,255,.82);border-radius:30px;padding:34px;box-shadow:0 30px 80px rgba(15,23,42,.32);backdrop-filter:blur(18px)}
        .card::before{content:"";display:block;width:54px;height:54px;border-radius:20px;margin-bottom:18px;background:linear-gradient(135deg,#60a5fa,#c4b5fd);box-shadow:0 18px 36px rgba(37,99,235,.28)}
        h1{margin:0 0 8px;font-size:36px;letter-spacing:-.06em}
        p{color:var(--muted);line-height:1.6}
        label{font-weight:800;color:#344054}
        input{width:100%;box-sizing:border-box;padding:13px 14px;border:1px solid #d0d5dd;border-radius:15px;margin:7px 0 17px;background:white;outline:none;transition:border-color .18s ease,box-shadow .18s ease}
        input:focus{border-color:var(--primary);box-shadow:0 0 0 4px rgba(37,99,235,.14)}
        .btn{width:100%;padding:13px;border:0;border-radius:999px;background:linear-gradient(135deg,var(--primary),var(--accent));color:white;font-weight:900;cursor:pointer;box-shadow:0 16px 34px rgba(37,99,235,.28);transition:transform .18s ease,box-shadow .18s ease}
        .btn:hover{transform:translateY(-2px);box-shadow:0 22px 42px rgba(37,99,235,.34)}
        .error{background:#fee2e2;color:#991b1b;padding:12px 14px;border-radius:15px;border:1px solid #fecaca;margin-bottom:14px;font-weight:800}
        .hint{background:#eff6ff;color:#1d4ed8;padding:12px 14px;border-radius:15px;border:1px solid #bfdbfe;font-size:14px;font-weight:800}
    </style>
</head>
<body>
<form class="card" method="post" action="{{ route('admin.login.submit') }}">
    @csrf
    <h1>Admin Login</h1>
    <p>Manage categories, products, orders, and users.</p>
    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif
    <label>Email</label>
    <input type="email" name="email" value="{{ old('email', 'admin@example.com') }}" required>
    <label>Password</label>
    <input type="password" name="password" value="password" required>
    <button class="btn" type="submit">Login</button>
    <p class="hint">Demo admin: admin@example.com / password</p>
</form>
</body>
</html>
