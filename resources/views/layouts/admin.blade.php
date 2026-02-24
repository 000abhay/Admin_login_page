<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f4f6f9; color: #1f2937; }
        .nav { display: flex; justify-content: space-between; align-items: center; padding: 12px 20px; background: #111827; color: #fff; }
        .nav a { color: #fff; text-decoration: none; margin-right: 16px; }
        .container { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
        .card { background: #fff; border-radius: 10px; padding: 16px; box-shadow: 0 4px 14px rgba(0,0,0,0.06); }
        .grid { display: grid; gap: 16px; }
        .grid-3 { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
        .btn { border: none; border-radius: 6px; padding: 8px 12px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-success { background: #16a34a; color: #fff; }
        .btn-warning { background: #f59e0b; color: #111827; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-secondary { background: #6b7280; color: #fff; }
        .table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        .table th, .table td { border-bottom: 1px solid #e5e7eb; padding: 10px; text-align: left; vertical-align: top; }
        .table th { background: #f9fafb; }
        .row { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .field { margin-bottom: 12px; }
        .field label { display: block; margin-bottom: 6px; font-weight: 600; }
        .field input, .field select { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; }
        .error { color: #b91c1c; font-size: 14px; margin-top: 4px; }
        .alert { padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        .badge { padding: 4px 8px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .badge-ok { background: #dcfce7; color: #166534; }
        .badge-off { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <nav class="nav">
        <div class="row">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            @if(auth()->check() && in_array(auth()->user()->role, ['super_admin', 'admin'], true))
                <a href="{{ route('users.index') }}">Users</a>
            @endif
        </div>
        <div class="row">
            <span>{{ auth()->user()->name ?? '' }} ({{ auth()->user()->role ?? '' }})</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-secondary" type="submit">Logout</button>
            </form>
        </div>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
