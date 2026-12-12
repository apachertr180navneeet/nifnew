<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login – NIF Global Ghatkopar</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ filemtime(public_path('images/favicon.png')) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body class="adm-login-body">
    <div class="adm-login-card">
        <div class="adm-brand">
            <img src="{{ asset('images/nif-logo.jpg') }}" alt="NIF Global Ghatkopar">
            <h1>Admin Login</h1>
            <p>NIF Global Ghatkopar Management Portal</p>
        </div>

        @if(session('status'))
            <div class="adm-alert adm-alert-success">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="adm-alert adm-alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="adm-field">
                <label for="email">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="admin@nifghatkopar.com" required autofocus>
            </div>

            <div class="adm-field">
                <label for="password">Password</label>
                <div class="adm-input-wrap">
                    <input id="password" type="password" name="password" placeholder="Enter your password" required>
                    <button type="button" class="adm-toggle-pass" id="togglePass">Show</button>
                </div>
            </div>

            <div class="adm-row-between">
                <label class="adm-check">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit" class="adm-btn adm-btn-full">Sign In</button>
        </form>

        <a class="adm-back-link" href="{{ route('home') }}">&larr; Back to Website</a>
    </div>

    <script>
    (function () {
        var btn = document.getElementById('togglePass');
        var input = document.getElementById('password');
        if (!btn || !input) return;
        btn.addEventListener('click', function () {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Hide' : 'Show';
        });
    })();
    </script>
</body>
</html>
