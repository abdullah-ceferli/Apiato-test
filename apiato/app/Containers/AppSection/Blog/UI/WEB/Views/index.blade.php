@extends('ship::layouts.public')
@section('content')
@include('ship::partials.banner', ['heading' => 'Stories, projects & things I learn.', 'description' => 'A personal notebook on building for the web.', 'bannerClass' => 'blog-banner'])
<section class="section soft-section">
    <div class="container">
        <div class="category-showcase" id="category-showcase" aria-label="Explore blog topics"><p class="loading-state">Loading categories…</p></div>
        <div class="blog-layout">
            <div class="blog-results">
                <form class="blog-controls" id="blog-filters" role="search">
                    <label class="search-field"><span class="sr-only">Search articles</span><span data-icon="search"></span><input type="search" name="search" placeholder="Search posts…" maxlength="150"></label>
                    <div class="category-tabs" id="category-tabs" aria-label="Filter articles by category"></div>
                </form>
                <div class="results-summary" id="blog-summary" role="status"></div>
                <div class="blog-posts" id="blog-posts" aria-live="polite"><p class="loading-state">Loading articles…</p></div>
                <nav class="pagination" id="blog-pagination" aria-label="Article pages"></nav>
            </div>
            <aside class="blog-sidebar">
                <section class="author-widget"><img class="profile-avatar" src="/assets/images/travelista/user-img/user-info.png" alt="Example profile photo"><h2 data-profile-name>Abdullah Ceferli</h2><span data-profile-profession>Junior Backend Developer</span><p data-profile-short>I build practical web applications with clean code and dependable foundations.</p><div class="sidebar-social"><a href="https://github.com" data-profile-github target="_blank" rel="noopener noreferrer">GitHub</a><a href="https://www.linkedin.com" data-profile-linkedin target="_blank" rel="noopener noreferrer">LinkedIn</a></div></section>
                <section><h2 class="sidebar-heading">Post categories</h2><div class="sidebar-categories" id="sidebar-categories"></div></section>
                <p class="sidebar-note">A notebook for the things I learn. Browse a topic, find a project, or <a class="text-link" href="/contact">say hello</a>.</p>
            </aside>
        </div>
    </div>
</section>
@endsection
