<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in — Travelista Control</title>
    <link rel="icon" href="/assets/images/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/assets/css/travelista-base.css"><link rel="stylesheet" href="/assets/css/travelista.css"><link rel="stylesheet" href="/assets/css/travelista-admin.css">
    <script src="/assets/js/website.js" defer></script><script src="/assets/js/admin.js" defer></script>
</head>
<body class="login-body">
<div class="login-shell">
    <aside class="login-aside">
        <a class="travelista-logo" href="/"><img src="/assets/images/travelista/logo.png" alt="Travelista"></a>
        <div><p class="eyebrow">YOUR PERSONAL WEBSITE</p><h1>Your projects.<br>Your stories.</h1><p>A place to manage the things you build and the things you learn.</p></div>
        <span class="login-aside-footer">Travelista · Personal portfolio & blog</span>
    </aside>
    <main class="login-main">
        <a class="back-link login-back" href="/">Back to website</a>
        <div class="login-card">
            @if(session('status'))<p class="form-feedback" role="status">{{ session('status') }}</p>@endif
            @if(request()->has('expired'))<p class="field-error" role="alert">Your session has expired. Please sign in again.</p>@endif
            <span class="eyebrow">TRAVELISTA CONTROL</span><h2>Welcome back</h2><p>Sign in to manage your personal website.</p>
            <form id="admin-login-form" method="post" action="/admin/login" novalidate>
                @csrf
                <div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" autocomplete="username" value="{{ old('email') }}" required><span data-error="email" class="field-error">@error('email'){{ $message }}@enderror</span></div>
                <div class="field"><label for="password">Password</label><div class="password-input"><input id="password" name="password" type="password" autocomplete="current-password" required><button type="button" id="toggle-password" aria-label="Show password"><span data-icon="eye"></span></button></div><span data-error="password" class="field-error">@error('password'){{ $message }}@enderror</span></div>
                <button class="button primary full-width" type="submit">Sign in</button>
            </form>

        </div>
        <small class="login-copyright">© {{ date('Y') }} Abdullah Ceferli</small>
    </main>
</div>
<div class="toast" id="toast" role="status" hidden></div>
</body>
</html>
