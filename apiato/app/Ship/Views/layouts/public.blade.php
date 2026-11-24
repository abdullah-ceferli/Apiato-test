<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="api-base" content="{{ url('/v1') }}">
    <meta name="description" content="{{ $pageDescription ?? 'Abdullah Ceferli — personal projects, experience and notes on backend development.' }}">
    <title>{{ $pageTitle ?? 'Abdullah Ceferli' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/travelista-base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/travelista.css') }}">
    <script src="{{ asset('assets/js/website.js') }}" defer></script>
    <script src="{{ asset('assets/js/site.js') }}" defer></script>
</head>
<body>
<script id="website-data" type="application/json">@json($siteData ?? [])</script>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header" id="site-header">
    <div class="container topbar"><span>{{ $profile->full_name }} · Personal website</span><div><a href="https://github.com" data-profile-github target="_blank" rel="noopener noreferrer">GitHub</a><a href="https://www.linkedin.com" data-profile-linkedin target="_blank" rel="noopener noreferrer">LinkedIn</a></div></div>
    <div class="container header-inner">
        <a class="travelista-logo" href="/" aria-label="Travelista — {{ $profile->full_name }}, home"><img src="/assets/images/travelista/logo.png" alt="Travelista"><small>Personal portfolio</small></a>
        <button class="menu-toggle" type="button" aria-label="Open navigation" aria-controls="main-navigation" aria-expanded="false"><span></span><span></span><span></span></button>
        <nav id="main-navigation" aria-label="Main navigation">
            <a href="/" @class(['active' => request()->is('/')])>Home</a>
            <a href="/about" @class(['active' => request()->is('about')])>About</a>
            <a href="/projects" @class(['active' => request()->is('projects*')])>Projects</a>
            <a href="/blog" @class(['active' => request()->is('blog*')])>Blog</a>
            <a href="/contact" @class(['active' => request()->is('contact')])>Contact</a>
        </nav>
    </div>
</header>
<main id="main">@yield('content')</main>
<footer class="site-footer">
    <div class="container">
        <div class="footer-columns">
            <section><h2>About me</h2><p data-profile-short>I build practical web applications with clean code and dependable foundations.</p><a class="text-link" href="/about">Meet {{ $profile->full_name }}</a></section>
            <section><h2>Navigation</h2><nav class="footer-links" aria-label="Footer navigation"><a href="/">Home</a><a href="/about">About</a><a href="/projects">Projects</a><a href="/blog">Blog</a><a href="/contact">Contact</a><a href="/admin">Admin preview</a></nav></section>
            <section class="footer-contact"><h2>Get in touch</h2><p>Have a project or a question?<br>I'd be happy to hear from you.</p><a href="mailto:hello@example.com" data-profile-email>hello@example.com</a><a href="https://github.com" data-profile-github target="_blank" rel="noopener noreferrer">GitHub</a><a href="https://www.linkedin.com" data-profile-linkedin target="_blank" rel="noopener noreferrer">LinkedIn</a></section>
            <section><h2>From Travelista</h2><div class="footer-pictures">@for($image = 1; $image <= 8; $image++)<img src="/assets/images/travelista/footer-img/i{{ $image }}.jpg" alt="" loading="lazy">@endfor</div></section>
        </div>
        <div class="footer-bottom"><p>© {{ date('Y') }} <span data-profile-name>{{ $profile->full_name }}</span>. Travelista template by <a href="https://colorlib.com" target="_blank" rel="noopener noreferrer">Colorlib</a>.</p></div>
    </div>
</footer>
<div class="toast" id="toast" role="status" aria-live="polite" hidden></div>
</body>
</html>
