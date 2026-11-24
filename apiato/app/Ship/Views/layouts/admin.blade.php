<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="api-base" content="{{ url('/v1') }}">
    <meta name="api-token" content="{{ session('oauth.access_token') }}">
    <title>{{ $pageTitle ?? 'Dashboard' }} — Travelista Control</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/travelista-base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/travelista.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/travelista-control-source.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/travelista-admin.css') }}">
    <script src="{{ asset('assets/js/website.js') }}" defer></script><script src="{{ asset('assets/js/admin.js') }}" defer></script>
</head>
<body class="admin-body">
<a class="skip-link" href="#admin-main">Skip to content</a>
<header class="admin-header">
    <div class="admin-header-title"><button class="admin-menu" type="button" aria-label="Toggle sidebar" aria-controls="admin-sidebar" aria-expanded="false"><span data-icon="menu"></span></button><a class="control-brand" href="/admin"><span class="brand-mark">T</span><span>Travelista <small>CONTROL</small></span></a></div>
    <div class="admin-header-right"><a href="/" target="_blank" rel="noopener">View website</a><div class="header-user"><span class="user-avatar small">AE</span><span>{{ auth('web')->user()->name }}</span></div></div>
</header>
<aside class="admin-sidebar" id="admin-sidebar">
    <button class="sidebar-close" type="button" aria-label="Close sidebar">&times;</button>
    <span class="sidebar-caption">PERSONAL WEBSITE</span>
    <nav aria-label="Admin navigation">
        @foreach([['/admin','Overview','grid'],['/admin/profile','Profile','user'],['/admin/projects','Projects','folder'],['/admin/skills','Skills','code'],['/admin/experiences','Experience','briefcase'],['/admin/posts','Blog posts','file'],['/admin/categories','Categories','tag'],['/admin/messages','Messages','mail']] as [$href,$label,$icon])
            <a href="{{ $href }}" @class(['admin-nav-link','active' => $href === '/admin' ? request()->is('admin') : request()->is(ltrim($href,'/').'*')])><span data-icon="{{ $icon }}" aria-hidden="true"></span>{{ $label }}@if($icon === 'mail')<span class="unread-count" data-unread-count></span>@endif</a>
        @endforeach
    </nav>
    <div class="sidebar-bottom"><a href="/" target="_blank" rel="noopener" class="admin-nav-link"><span data-icon="globe"></span>View website</a><div class="sidebar-user"><span class="user-avatar">AE</span><div><strong>{{ auth('web')->user()->name }}</strong><small>Site administrator</small></div><form method="post" action="{{ route('logout') }}">@csrf<button class="icon-button" type="submit" aria-label="Sign out"><span data-icon="logout"></span></button></form></div></div>
</aside>
<div class="admin-workspace">
    <main id="admin-main" class="admin-main">@yield('content')</main>
    <footer class="admin-footer"><span>Travelista Control · {{ auth('web')->user()->name }}</span><span>Personal website administration</span></footer>
</div>
<div class="toast" id="toast" role="status" aria-live="polite" hidden></div>
<dialog id="confirm-dialog"><form method="dialog"><div class="dialog-icon" data-icon="trash"></div><h2 id="confirm-title">Delete this item?</h2><p id="confirm-description">This action removes the item from the preview.</p><div class="dialog-actions"><button class="button secondary" value="cancel">Cancel</button><button class="button danger" id="confirm-delete" value="confirm">Delete item</button></div></form></dialog>
</body>
</html>
