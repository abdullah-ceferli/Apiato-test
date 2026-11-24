@extends('ship::layouts.public')
@section('content')
<section class="home-hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <p class="eyebrow" data-profile-profession>Junior Backend Developer</p>
            <h1 data-profile-heading>Abdullah Ceferli</h1>
            <p data-profile-short>I build practical web applications with clean code and dependable foundations.</p>
            <div class="hero-actions"><a class="button primary" href="/projects">Explore my projects</a><a class="hero-more" href="/about">More about me</a></div>
        </div>
        <aside class="profile-panel" aria-label="Profile introduction">
            <div class="profile-panel-heading"><span>PHP</span><span>Laravel</span><span>MySQL</span></div>
            <div class="profile-panel-body">
                <img class="profile-avatar" src="/assets/images/travelista/user-img/user-info.png" alt="Example profile photo">
                <h2 data-profile-name>Abdullah Ceferli</h2><p data-profile-profession>Junior Backend Developer</p>
                <dl><div><dt>Based in</dt><dd data-profile-location>Baku, Azerbaijan</dd></div><div><dt>Email</dt><dd><a href="mailto:hello@example.com" data-profile-email>hello@example.com</a></dd></div></dl>
                <a class="button primary" href="/contact">Get in touch</a>
            </div>
        </aside>
    </div>
</section>
<section class="section container">
    <div class="section-heading"><h2>My selected projects</h2><p>A few things I've built while learning, experimenting and putting ideas into practice.</p></div>
    <div class="project-grid" id="featured-projects"><p class="loading-state">Loading projects…</p></div>
    <div class="section-heading-footer"><a class="button secondary" href="/projects">View all projects</a></div>
</section>
<section class="section soft-section">
    <div class="container about-home">
        <img class="about-home-image" src="/assets/images/travelista/home-img/about-img.jpg" alt="Florence cityscape from the original Travelista design" loading="lazy">
        <div><p class="eyebrow">A little about me</p><h2>A curious mind.<br>A practical approach.</h2><p>I'm Abdullah, a junior developer focused on PHP, Laravel and the foundations of a useful web application.</p><p>From a clear database relationship to a dependable API response, I enjoy understanding the details and making things work.</p><a class="button primary" href="/about">Discover my background</a></div>
    </div>
</section>
<section class="section container home-posts">
    <div class="section-heading"><h2>Latest from my blog</h2><p>Notes on backend development, the projects I'm working on and what I learn along the way.</p></div>
    <div class="posts-grid" id="recent-posts"><p class="loading-state">Loading articles…</p></div>
    <div class="section-heading-footer"><a class="button secondary" href="/blog">Read the blog</a></div>
</section>
@endsection
