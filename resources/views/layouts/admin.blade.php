<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel') - Online Shop</title>
    <style>
        :root{--ink:#101828;--muted:#667085;--line:#e4e7ec;--primary:#2563eb;--primary-dark:#1e40af;--accent:#7c3aed;--danger:#dc2626;--paper:rgba(255,255,255,.9);--shadow:0 22px 60px rgba(15,23,42,.11)}
        *{box-sizing:border-box}
        body{margin:0;font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;background:radial-gradient(circle at top left,rgba(37,99,235,.18),transparent 34rem),radial-gradient(circle at bottom right,rgba(124,58,237,.14),transparent 30rem),#f6f8fc;color:var(--ink)}
        .shell{display:grid;grid-template-columns:280px 1fr;min-height:100vh}
        .sidebar{position:sticky;top:0;height:100vh;overflow:auto;background:linear-gradient(180deg,#172554 0%,#1d4ed8 58%,#4f46e5 100%);color:white;padding:26px 20px;box-shadow:22px 0 55px rgba(30,64,175,.16)}
        .sidebar h2{margin:0;font-size:24px;letter-spacing:-.04em}
        .sidebar h2::before{content:"";display:inline-block;width:34px;height:34px;border-radius:13px;margin-right:10px;vertical-align:-8px;background:linear-gradient(135deg,#60a5fa,#c4b5fd);box-shadow:0 12px 28px rgba(96,165,250,.35)}
        .sidebar a,.sidebar button{display:flex;align-items:center;width:100%;padding:12px 14px;margin:8px 0;color:white;text-decoration:none;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.12);border-radius:14px;text-align:left;cursor:pointer;font-weight:800;transition:transform .18s ease,background .18s ease,border-color .18s ease}
        .sidebar a:hover,.sidebar button:hover{transform:translateX(4px);background:rgba(255,255,255,.2);border-color:rgba(255,255,255,.24)}
        .content{padding:32px;min-width:0}
        .topbar{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:22px;padding:18px 20px;background:rgba(255,255,255,.72);border:1px solid rgba(255,255,255,.84);border-radius:24px;box-shadow:0 16px 40px rgba(15,23,42,.07);backdrop-filter:blur(16px)}
        .topbar h1{margin:0;font-size:34px;letter-spacing:-.055em}
        .topbar span{color:var(--muted);font-weight:800}
        .card{background:var(--paper);border:1px solid rgba(255,255,255,.9);border-radius:24px;padding:24px;box-shadow:var(--shadow);margin-bottom:22px;overflow:auto;backdrop-filter:blur(14px)}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:18px;margin-bottom:22px}
        .stat{position:relative;overflow:hidden;background:linear-gradient(135deg,#fff,#eff6ff);border:1px solid #dbeafe;border-radius:22px;padding:22px;box-shadow:0 16px 36px rgba(37,99,235,.1)}
        .stat::after{content:"";position:absolute;right:-26px;top:-26px;width:86px;height:86px;border-radius:50%;background:rgba(37,99,235,.12)}
        .stat strong{display:block;font-size:32px;line-height:1;color:var(--primary-dark);letter-spacing:-.05em;margin-bottom:8px}
        .btn{display:inline-flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:white;border:0;border-radius:999px;padding:10px 15px;text-decoration:none;cursor:pointer;font-weight:800;box-shadow:0 12px 24px rgba(37,99,235,.2);transition:transform .18s ease,box-shadow .18s ease}
        .btn:hover{transform:translateY(-2px);box-shadow:0 18px 34px rgba(37,99,235,.26)}
        .btn.danger{background:linear-gradient(135deg,#ef4444,var(--danger));box-shadow:0 12px 24px rgba(220,38,38,.18)}
        .btn.muted{background:#fff;color:#344054;border:1px solid var(--line);box-shadow:none}
        table{width:100%;border-collapse:separate;border-spacing:0;background:white;border:1px solid var(--line);border-radius:18px;overflow:hidden}
        th,td{padding:14px 16px;border-bottom:1px solid var(--line);text-align:left;vertical-align:middle}
        th{background:#f8fafc;color:#475467;font-size:12px;text-transform:uppercase;letter-spacing:.06em}
        tr:last-child td{border-bottom:0}
        tbody tr:hover{background:#f8fbff}
        input,textarea,select{width:100%;box-sizing:border-box;padding:12px 14px;border:1px solid #d0d5dd;border-radius:14px;margin-top:7px;background:white;outline:none;transition:border-color .18s ease,box-shadow .18s ease}
        input:focus,textarea:focus,select:focus{border-color:var(--primary);box-shadow:0 0 0 4px rgba(37,99,235,.13)}
        textarea{min-height:110px;resize:vertical}
        label{font-weight:800;color:#344054}
        .form-row{margin-bottom:16px}
        .alert{padding:13px 15px;border-radius:16px;margin-bottom:18px;font-weight:800}
        .success{background:#dcfce7;color:#166534;border:1px solid #bbf7d0}
        .error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
        .small{color:#bfdbfe;font-size:13px}
        nav[role="navigation"]{margin-top:18px}
        @media(max-width:860px){.shell{grid-template-columns:1fr}.sidebar{position:relative;height:auto}.content{padding:20px}.topbar{align-items:flex-start;flex-direction:column}.topbar h1{font-size:28px}}
    </style>
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <h2>Shop Admin</h2>
        <p class="small" style="color:#dbeafe">Laravel Blade Panel</p>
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
