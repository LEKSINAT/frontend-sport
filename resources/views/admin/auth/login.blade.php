<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | SportZone</title>
    <style>
        :root{--ink:#f8fafc;--muted:#cbd5e1;--primary:#FF4D00;--primary-dark:#ea580c;--line:#273244;--panel:#111827}
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:grid;place-items:center;font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;background:radial-gradient(circle at 18% 14%,rgba(255,77,0,.20),transparent 28rem),radial-gradient(circle at 86% 72%,rgba(255,255,255,.08),transparent 28rem),#111827;color:var(--ink);padding:24px}
        body::before{content:"";position:fixed;inset:0;background-image:linear-gradient(rgba(255,77,0,.07) 1px,transparent 1px),linear-gradient(90deg,rgba(255,77,0,.07) 1px,transparent 1px);background-size:46px 46px;mask-image:linear-gradient(to bottom,black,transparent 86%);pointer-events:none}
        .login-shell{position:relative;width:min(1040px,96vw);display:grid;grid-template-columns:1.08fr .92fr;overflow:hidden;border:1px solid #263126;border-radius:34px;background:#070907;box-shadow:0 30px 90px rgba(0,0,0,.48)}
        .visual{position:relative;min-height:590px;padding:36px;background:linear-gradient(90deg,rgba(0,0,0,.92),rgba(0,0,0,.45)),url('/images/football-stadium-hero.svg') center/cover;color:white;overflow:hidden}
        .visual::before{content:"";position:absolute;inset:auto -20% -22% -16%;height:52%;background:linear-gradient(90deg,#6fca2c,#f5f5f5);opacity:.18;border-radius:50% 50% 0 0;transform:rotate(-4deg)}
        .visual .badge{display:inline-flex;align-items:center;gap:8px;padding:9px 12px;border-radius:999px;background:#1d3317;border:1px solid #365f22;color:#9ef35a;font-size:13px;font-weight:900;text-transform:uppercase}
        .visual h2{position:relative;margin:34px 0 12px;font-size:54px;line-height:.96;letter-spacing:-.07em;text-transform:uppercase}
        .visual p{position:relative;max-width:430px;color:rgba(255,255,255,.78);line-height:1.7}
        .card{position:relative;background:linear-gradient(180deg,#121512,#090b09);padding:44px;display:flex;flex-direction:column;justify-content:center;border-left:1px solid var(--line)}
        h1{margin:0 0 8px;font-size:40px;letter-spacing:-.06em;text-transform:uppercase}
        p{color:var(--muted);line-height:1.6}
        label{font-weight:900;color:#dfffd8}
        input{width:100%;box-sizing:border-box;padding:14px 15px;border:1px solid #303830;border-radius:16px;margin:7px 0 17px;background:#070907;color:var(--ink);outline:none;transition:border-color .18s ease,box-shadow .18s ease}
        input:focus{border-color:var(--primary);box-shadow:0 0 0 4px rgba(111,202,44,.14)}
        .remember{display:flex;align-items:center;gap:10px;margin:0 0 18px;color:#cbd5c7;font-weight:800}
        .remember input{width:auto;margin:0;accent-color:var(--primary)}
        .btn{width:100%;padding:14px;border:0;border-radius:999px;background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:white;font-weight:950;cursor:pointer;box-shadow:0 16px 34px rgba(255,77,0,.22);transition:transform .18s ease,box-shadow .18s ease}
        .btn:hover{transform:translateY(-2px);box-shadow:0 22px 42px rgba(255,77,0,.28)}
        .error{background:#3a1212;color:#fecaca;padding:12px 14px;border-radius:15px;border:1px solid #7f1d1d;margin-bottom:14px;font-weight:800}
        .hint{background:#143515;color:#a7f3a1;padding:12px 14px;border-radius:15px;border:1px solid #365f22;font-size:14px;font-weight:800}
        @media(max-width:820px){.login-shell{grid-template-columns:1fr}.visual{min-height:360px}.card{padding:30px 24px}.visual h2{font-size:40px}}
    </style>
</head>
<body>
<main class="login-shell">
    <section class="visual" aria-label="Sport store preview">
        <span class="badge">⚽ Admin match control</span>
        <h2>Run the sports shop from the touchline.</h2>
        <p>Manage sports equipment, accessories, orders, customers, and catalog updates from a stadium-inspired control room.</p>
    </section>
    <form class="card" method="post" action="{{ route('admin.login.submit') }}">
        @csrf
        <h1>Admin Login</h1>
        <p>Access the dashboard for products, categories, orders, users, and reviews.</p>
        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', 'admin@example.com') }}" autocomplete="email" required>
        <label>Password</label>
        <input type="password" name="password" value="password" autocomplete="current-password" required>
        <label class="remember">
            <input type="checkbox" name="remember" value="1">
            Keep me signed in
        </label>
        <button class="btn" type="submit">Enter Dashboard</button>
        <p class="hint">Demo admin: admin@example.com / password</p>
    </form>
</main>
</body>
</html>
