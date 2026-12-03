(async () => {
    'use strict';
    const P = window.SiteUI;
    if (!P) return;
    const e = P.escape;
    const profile = P.read('profile') || {};
    const projects = P.read('projects') || [];
    const tags = values => '<div class="tags">' + (values || []).map(value => '<span class="tag">' + e(value) + '</span>').join('') + '</div>';
    const empty = (title, message) => '<div class="empty-state"><h3>' + e(title) + '</h3><p>' + e(message) + '</p></div>';
    function projectCard(project) {
        return '<article class="project-card"><a class="project-cover" href="/projects/' + e(project.slug) + '"><img src="' + e(P.image(project.cover_image)) + '" alt="' + e(project.title) + ' cover" loading="lazy"></a><h3><a href="/projects/' + e(project.slug) + '">' + e(project.title) + '</a></h3><p>' + e(project.summary) + '</p>' + tags(project.technologies) + '</article>';
    }
    function postCard(post) {
        return '<article class="post-card"><a class="post-cover" href="/blog/' + e(post.slug) + '"><img src="' + e(P.image(post.cover_image)) + '" alt="' + e(post.title) + ' cover" loading="lazy"></a><div class="post-card-footer"><time>' + e(P.date(post.published_at)) + '</time><span>' + e(post.author?.name) + '</span></div><span class="post-category">' + e(post.category?.name) + '</span><h3><a href="/blog/' + e(post.slug) + '">' + e(post.title) + '</a></h3><p>' + e(post.excerpt) + '</p><a class="read-post" href="/blog/' + e(post.slug) + '">View more</a></article>';
    }
    function failure(node, error, retry) {
        node.innerHTML = empty('Unable to load this content.', error.message) + '<button type="button" class="button secondary retry-button">Try again</button>';
        node.querySelector('.retry-button').addEventListener('click', retry);
    }
    for (const [selector, key] of Object.entries({
        '[data-profile-name]': 'full_name', '[data-profile-heading]': 'full_name',
        '[data-profile-profession]': 'profession', '[data-profile-location]': 'location',
        '[data-profile-short]': 'short_bio', '[data-profile-email]': 'email', '[data-profile-phone]': 'phone',
    })) {
        document.querySelectorAll(selector).forEach(node => {
            node.textContent = profile[key] || '';
            if (key === 'email' && node.tagName === 'A') node.href = 'mailto:' + profile.email;
        });
    }
    document.querySelectorAll('.profile-avatar,.about-portrait').forEach(node => { node.src = P.image(profile.avatar); node.alt = profile.full_name + ' — profile photo'; });
    for (const [selector, key] of [['[data-profile-github]', 'github_url'], ['[data-profile-linkedin]', 'linkedin_url']]) {
        document.querySelectorAll(selector).forEach(node => { node.href = P.safeUrl(profile[key]); node.hidden = !profile[key]; });
    }
    const about = document.getElementById('about-copy');
    if (about) about.innerHTML = '<h2>Hello, I am ' + e(profile.full_name) + '.</h2>' + String(profile.about || '').split(/\n\n+/).map(text => '<p>' + e(text) + '</p>').join('');
    const menu = document.querySelector('.menu-toggle');
    menu?.addEventListener('click', () => {
        const open = document.getElementById('main-navigation').classList.toggle('open');
        menu.setAttribute('aria-expanded', String(open));
        menu.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && document.getElementById('main-navigation')?.classList.contains('open')) {
            document.getElementById('main-navigation').classList.remove('open');
            menu.setAttribute('aria-expanded', 'false'); menu.setAttribute('aria-label', 'Open navigation'); menu.focus();
        }
    });
    const header = document.getElementById('site-header');
    const updateHeader = () => header?.classList.toggle('scrolled', window.scrollY > 40);
    window.addEventListener('scroll', updateHeader, { passive: true }); updateHeader();

    const featured = document.getElementById('featured-projects');
    if (featured) featured.innerHTML = projects.map(projectCard).join('') || empty('No featured projects yet.', 'Published featured projects will appear here.');
    const allProjects = document.getElementById('all-projects');
    if (allProjects) {
        allProjects.innerHTML = projects.map(projectCard).join('') || empty('No projects yet.', 'Published projects will appear here.');
        document.getElementById('project-count').textContent = projects.length + ' published projects';
    }
    const skills = document.getElementById('skills-list');
    if (skills) {
        const groups = Object.create(null);
        for (const skill of P.read('skills') || []) (groups[skill.category] ??= []).push(skill.name);
        skills.innerHTML = Object.entries(groups).map(([name, values]) => '<div class="skill-group"><strong>' + e(name) + '</strong><div class="skill-items">' + values.map(value => '<span class="skill-item">' + e(value) + '</span>').join('') + '</div></div>').join('') || empty('No skills yet.', '');
    }
    const experienceList = document.getElementById('experience-list');
    if (experienceList) experienceList.innerHTML = (P.read('experiences') || []).map(item => '<article class="timeline-item"><small>' + e(P.date(item.started_at, { month: 'short', year: 'numeric' })) + ' – ' + (item.is_current ? 'Present' : e(P.date(item.ended_at, { month: 'short', year: 'numeric' }))) + '</small><h3>' + e(item.position) + '</h3><span class="timeline-company">' + e(item.company) + '</span><p>' + e(item.description) + '</p></article>').join('') || empty('No experience yet.', '');
    const projectDetail = document.getElementById('project-detail');
    if (projectDetail) {
        const project = projects[0];
        if (project) projectDetail.innerHTML = '<a class="back-link" href="/projects">Back to projects</a><h1>' + e(project.title) + '</h1><p class="project-lead">' + e(project.summary) + '</p><img class="project-detail-cover" src="' + e(P.image(project.cover_image)) + '" alt="' + e(project.title) + ' cover"><div class="project-detail-layout"><div class="prose"><h2>About the project</h2>' + String(project.description || '').split(/\n\n+/).map(text => '<p>' + e(text) + '</p>').join('') + '</div><aside><dl class="project-facts"><dt>BUILT WITH</dt><dd>' + tags(project.technologies) + '</dd><dt>LINKS</dt><dd>' + (project.github_url ? '<a class="button secondary" href="' + e(P.safeUrl(project.github_url)) + '" target="_blank" rel="noopener noreferrer">Source code</a>' : '') + (project.demo_url ? '<a class="button primary" href="' + e(P.safeUrl(project.demo_url)) + '" target="_blank" rel="noopener noreferrer">Visit demo</a>' : '') + '</dd></dl></aside></div>';
    }

    const recent = document.getElementById('recent-posts');
    if (recent) {
        const loadRecent = async () => {
            recent.innerHTML = '<p class="loading-state">Loading articles…</p>';
            try {
                const result = await P.request('blog/posts?limit=3');
                recent.innerHTML = result.data.map(postCard).join('') || empty('No articles yet.', 'Published articles will appear here.');
            } catch (error) { failure(recent, error, loadRecent); }
        };
        loadRecent();
    }
    const filters = document.getElementById('blog-filters');
    if (filters) {
        const list = document.getElementById('blog-posts');
        const summary = document.getElementById('blog-summary');
        const tabs = document.getElementById('category-tabs');
        let categories = [], category = new URLSearchParams(location.search).get('category') || '', search = '', page = 1;
        let pending, requestNumber = 0;
        const renderTabs = () => {
            tabs.innerHTML = [{ slug: '', name: 'All posts' }, ...categories].map(item => '<button type="button" data-category="' + e(item.slug) + '" class="' + (item.slug === category ? 'active' : '') + '" aria-pressed="' + (item.slug === category) + '">' + e(item.name) + '</button>').join('');
        };
        const loadPosts = async () => {
            pending?.abort();
            pending = new AbortController();
            const number = ++requestNumber;
            list.innerHTML = '<p class="loading-state">Loading articles…</p>';
            try {
                const result = await P.request('blog/posts?' + P.query({ search, category, page, limit: 6 }), { signal: pending.signal });
                if (number !== requestNumber) return;
                const pagination = result.meta.pagination;
                list.innerHTML = result.data.map(postCard).join('') || empty('No posts found.', 'Try a different search or choose another category.');
                summary.textContent = pagination.total + (pagination.total === 1 ? ' post' : ' posts');
                P.pages(document.getElementById('blog-pagination'), pagination.current_page, pagination.total_pages, next => { page = next; loadPosts(); filters.scrollIntoView({ behavior: 'smooth', block: 'start' }); });
            } catch (error) {
                if (error.name !== 'AbortError' && number === requestNumber) {
                    summary.textContent = ''; document.getElementById('blog-pagination').replaceChildren();
                    failure(list, error, loadPosts);
                }
            }
        };
        const selectCategory = value => { category = value; page = 1; renderTabs(); loadPosts(); };
        try {
            const result = await P.request('blog/categories');
            categories = result.data;
            if (!categories.some(item => item.slug === category)) category = '';
            renderTabs();
            const showcase = document.getElementById('category-showcase');
            if (showcase) {
                showcase.innerHTML = categories.slice(0, 3).map((item, index) => '<a class="category-tile" href="/blog?category=' + e(item.slug) + '" data-blog-category="' + e(item.slug) + '"><img src="/assets/images/travelista/blog-home-img/cat-widget' + (index + 1) + '.jpg" alt="" loading="lazy"><span><strong>' + e(item.name) + '</strong><small>Browse articles in this category</small></span></a>').join('');
                showcase.hidden = categories.length === 0;
            }
            document.getElementById('sidebar-categories').innerHTML = categories.map(item => '<a href="/blog?category=' + e(item.slug) + '" data-blog-category="' + e(item.slug) + '"><span>' + e(item.name) + '</span><span>' + e(item.posts_count) + '</span></a>').join('') || '<p>No categories yet.</p>';
            document.querySelectorAll('[data-blog-category]').forEach(node => node.addEventListener('click', event => { event.preventDefault(); selectCategory(node.dataset.blogCategory); filters.scrollIntoView({ behavior: 'smooth', block: 'start' }); }));
            loadPosts();
        } catch (error) { failure(list, error, () => location.reload()); }
        tabs.addEventListener('click', event => { const button = event.target.closest('[data-category]'); if (button) selectCategory(button.dataset.category); });
        filters.addEventListener('submit', event => event.preventDefault());
        let timer;
        filters.elements.search.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(() => { search = filters.elements.search.value.trim(); page = 1; loadPosts(); }, 250); });
    }
    const postDetail = document.getElementById('post-detail');
    if (postDetail) {
        const loadPost = async () => {
            postDetail.innerHTML = '<p class="loading-state container">Loading article…</p>';
            try {
                const { data: post } = await P.request('blog/posts/' + encodeURIComponent(postDetail.dataset.slug));
                document.title = post.title + ' — ' + profile.full_name;
                const content = String(post.content).split(/\n\n+/).map(text => '<p>' + e(text) + '</p>').join('');
                postDetail.innerHTML = '<header class="article-header"><a class="back-link" href="/blog">Back to blog</a><p class="post-category">' + e(post.category.name) + '</p><h1>' + e(post.title) + '</h1><p class="intro-description">' + e(post.excerpt) + '</p><div class="article-meta"><span class="article-author">' + e(post.author.name) + '</span><time>' + e(P.date(post.published_at)) + '</time></div></header><div class="article-cover"><img src="' + e(P.image(post.cover_image)) + '" alt="' + e(post.title) + ' cover"></div><div class="article-body">' + content + '</div>';
            } catch (error) {
                if (error.status === 404) postDetail.innerHTML = '<div class="container">' + empty('Article not found.', 'This article is not available.') + '<a class="text-link" href="/blog">Back to blog</a></div>';
                else failure(postDetail, error, loadPost);
            }
        };
        loadPost();
    }
})();
