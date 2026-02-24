<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: linear-gradient(135deg, #0f172a, #1d4ed8); min-height: 100vh; display: grid; place-items: center; }
        .box { width: min(420px, 92vw); background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 12px 28px rgba(0,0,0,.2); }
        h1 { margin: 0 0 16px; font-size: 24px; }
        .field { margin-bottom: 12px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; }
        input[type="email"], input[type="password"] { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 8px; }
        .row { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .btn { width: 100%; border: none; background: #2563eb; color: #fff; padding: 10px; border-radius: 8px; cursor: pointer; font-weight: 700; }
        .error { color: #b91c1c; font-size: 14px; margin-top: 4px; }
        .hint { margin-top: 12px; font-size: 13px; color: #4b5563; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Admin Login</h1>
        <form method="POST" action="{{ route('login.submit') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
                @error('email')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
                @error('password')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field row">
                <label><input type="checkbox" name="remember" value="1"> Remember me</label>
                <a href="#" onclick="event.preventDefault()">Forgot password?</a>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>
        <p class="hint">Default admin after seeding: <strong>admin@example.com</strong> / <strong>Admin@12345</strong></p>
    </div>
</body>
</html>
