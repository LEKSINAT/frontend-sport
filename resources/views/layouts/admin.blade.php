<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel') - SportZone</title>
    <style>
        :root{--ink:#f8fafc;--muted:#cbd5e1;--line:#273244;--primary:#FF4D00;--primary-dark:#ea580c;--danger:#dc2626;--paper:#111827;--shadow:0 22px 60px rgba(0,0,0,.34)}
        *{box-sizing:border-box}
        body{margin:0;font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;background:radial-gradient(circle at top left,rgba(255,77,0,.18),transparent 34rem),radial-gradient(circle at bottom right,rgba(255,255,255,.07),transparent 28rem),#111827;color:var(--ink)}
        .shell{display:grid;grid-template-columns:282px 1fr;min-height:100vh}
        .sidebar{position:sticky;top:0;height:100vh;overflow:auto;background:linear-gradient(180deg,#111827 0%,#172033 58%,#0f172a 100%);color:white;padding:24px 18px;border-right:1px solid #273244;box-shadow:22px 0 55px rgba(0,0,0,.34)}
        .sidebar h2{margin:0;font-size:25px;letter-spacing:-.05em;text-transform:uppercase}
        .sidebar h2::before{content:"⚽";display:inline-grid;place-items:center;width:38px;height:38px;border-radius:14px;margin-right:10px;vertical-align:-8px;background:linear-gradient(135deg,#6fca2c,#244d16);box-shadow:0 12px 28px rgba(111,202,44,.24)}
        .sidebar a,.sidebar button{display:flex;align-items:center;width:100%;padding:12px 14px;margin:8px 0;color:#f8fafc;text-decoration:none;background:#1f2937;border:1px solid #334155;border-radius:14px;text-align:left;cursor:pointer;font-weight:850;transition:transform .18s ease,background .18s ease,border-color .18s ease,color .18s ease}
        .sidebar a:hover,.sidebar button:hover{transform:translateX(4px);background:#2b3548;border-color:#FF4D00;color:#fed7aa}
        .content{padding:32px;min-width:0}
        .topbar{position:relative;overflow:hidden;display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:22px;padding:24px;background:linear-gradient(90deg,rgba(0,0,0,.9),rgba(0,0,0,.48)),url('/images/football-stadium-hero.svg') center/cover;border:1px solid #273427;border-radius:26px;box-shadow:var(--shadow)}
        .topbar h1{margin:0;font-size:36px;letter-spacing:-.06em;text-transform:uppercase}
        .topbar span{color:#fed7aa;font-weight:850}
        .card{background:linear-gradient(180deg,#172033,#111827);border:1px solid var(--line);border-radius:24px;padding:24px;box-shadow:var(--shadow);margin-bottom:22px;overflow:auto}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:18px;margin-bottom:22px}
        .stat{position:relative;overflow:hidden;background:linear-gradient(145deg,#141914,#080a08);border:1px solid #2b382b;border-radius:22px;padding:22px;box-shadow:0 16px 36px rgba(0,0,0,.26)}
        .stat::after{content:"";position:absolute;right:-26px;top:-26px;width:92px;height:92px;border-radius:50%;background:rgba(111,202,44,.13)}
        .stat strong{display:block;font-size:32px;line-height:1;color:#fb923c;letter-spacing:-.05em;margin-bottom:8px}
        .btn{display:inline-flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:white;border:0;border-radius:999px;padding:10px 15px;text-decoration:none;cursor:pointer;font-weight:900;box-shadow:0 12px 24px rgba(255,77,0,.2);transition:transform .18s ease,box-shadow .18s ease}
        .btn:hover{transform:translateY(-2px);box-shadow:0 18px 34px rgba(255,77,0,.26)}
        .btn.danger{background:linear-gradient(135deg,#ef4444,var(--danger));color:white;box-shadow:0 12px 24px rgba(220,38,38,.18)}
        .btn.muted{background:#151815;color:#e5ffe0;border:1px solid #314031;box-shadow:none}
        table{width:100%;border-collapse:separate;border-spacing:0;background:#090b09;border:1px solid var(--line);border-radius:18px;overflow:hidden}
        th,td{padding:14px 16px;border-bottom:1px solid var(--line);text-align:left;vertical-align:middle}
        th{background:#111827;color:#fed7aa;font-size:12px;text-transform:uppercase;letter-spacing:.06em}
        tr:last-child td{border-bottom:0}
        tbody tr:hover{background:#111a10}
        input,textarea,select{width:100%;box-sizing:border-box;padding:12px 14px;border:1px solid #303830;border-radius:14px;margin-top:7px;background:#090b09;color:var(--ink);outline:none;transition:border-color .18s ease,box-shadow .18s ease}
        input:focus,textarea:focus,select:focus{border-color:var(--primary);box-shadow:0 0 0 4px rgba(255,77,0,.14)}
        textarea{min-height:110px;resize:vertical}
        label{font-weight:850;color:#dfffd8}
        .form-row{margin-bottom:16px}
        .alert{padding:13px 15px;border-radius:16px;margin-bottom:18px;font-weight:850}
        .success{background:#143515;color:#a7f3a1;border:1px solid #365f22}
        .error{background:#3a1212;color:#fecaca;border:1px solid #7f1d1d}
        .small{color:#a6b59f;font-size:13px}
        nav[role="navigation"]{margin-top:18px}
        @media(max-width:860px){.shell{grid-template-columns:1fr}.sidebar{position:relative;height:auto}.content{padding:20px}.topbar{align-items:flex-start;flex-direction:column}.topbar h1{font-size:28px}}
    </style>
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <h2>SportZone</h2>
        <p class="small">Sports commerce control room</p>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.categories.index') }}">Categories</a>
        <a href="{{ route('admin.products.index') }}">Products</a>
        <a href="{{ route('admin.orders.index') }}">Orders</a>
        <a href="{{ route('admin.users.index') }}">Users</a>
        <a href="{{ route('shop') }}">Customer Website</a>
        <form method="post" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </aside>
    <main class="content">
        <div class="topbar">
            <h1>@yield('title', 'Dashboard')</h1>
            <span>{{ auth()->user()->name ?? '' }}</span>
        </div>
        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert error">{{ $errors->first() }}</div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
