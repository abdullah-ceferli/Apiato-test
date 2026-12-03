(async () => {
    'use strict';
    const P = window.SiteUI;
    if (!P) return;
    const e = P.escape;
    const names = { projects: ['project', 'projects'], posts: ['post', 'blog posts'], skills: ['skill', 'skills'], experiences: ['experience', 'experience'], categories: ['category', 'categories'] };
    const descriptions = { projects: 'Manage your portfolio projects.', posts: 'Manage your draft and published articles.', skills: 'Manage the skills shown on your About page.', experiences: 'Manage your work and learning experience.', categories: 'Manage the categories used by your blog posts.' };
    const status = published => '<span class="status-pill' + (published ? '' : ' draft') + '">' + (published ? 'Published' : 'Draft') + '</span>';
    const actionButton = (icon, title, action, id, extra = '') => '<button type="button" class="icon-button ' + extra + '" title="' + e(title) + '" aria-label="' + e(title) + '" data-action="' + action + '" data-id="' + e(id) + '">' + P.icon(icon) + '</button>';
    const editLink = (resource, id) => '<a class="icon-button" href="/admin/' + resource + '/' + e(id) + '/edit" aria-label="Edit ' + e(names[resource][0]) + '">' + P.icon('edit') + '</a>';
    const labelField = (name, label, value = '', type = 'text', extra = '') => '<div class="field"><label for="' + name + '">' + e(label) + '</label><input id="' + name + '" name="' + name + '" type="' + type + '" value="' + e(value) + '" ' + extra + '><span class="field-error" data-error="' + name + '"></span></div>';
    const areaField = (name, label, value = '', rows = 5, help = '') => '<div class="field"><label for="' + name + '">' + e(label) + '</label><textarea id="' + name + '" name="' + name + '" rows="' + rows + '">' + e(value) + '</textarea>' + (help ? '<small>' + e(help) + '</small>' : '') + '<span class="field-error" data-error="' + name + '"></span></div>';
    const selectField = (name, label, value, options) => '<div class="field"><label for="' + name + '">' + e(label) + '</label><select id="' + name + '" name="' + name + '">' + options.map(([id, text]) => '<option value="' + e(id) + '" ' + (String(id) === String(value) ? 'selected' : '') + '>' + e(text) + '</option>').join('') + '</select><span class="field-error" data-error="' + name + '"></span></div>';
    const checkField = (name, label, value, help = '') => '<div class="check-field"><input id="' + name + '" name="' + name + '" type="checkbox" ' + (value ? 'checked' : '') + '><div><label for="' + name + '">' + e(label) + '</label>' + (help ? '<small>' + e(help) + '</small>' : '') + '</div></div>';
    async function readImage(file) { if (!file) return null; if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) throw new Error('Choose a JPEG, PNG or WebP image.'); if (file.size > 2 * 1024 * 1024) throw new Error('The image must be smaller than 2 MB.'); return new Promise((resolve, reject) => { const reader = new FileReader(); reader.onload = () => resolve(reader.result); reader.onerror = () => reject(new Error('The image could not be read.')); reader.readAsDataURL(file); }); }

    function showError(node, error, retry, columns = 0) {
        const body = '<div class="empty-state"><h3>' + (error.status === 404 ? 'This item was not found.' : 'Unable to load this content.') + '</h3><p>' + e(error.message) + '</p><button type="button" class="button secondary retry-button">Try again</button></div>';
        node.innerHTML = columns ? '<tr><td colspan="' + columns + '">' + body + '</td></tr>' : body;
        node.querySelector('.retry-button').addEventListener('click', retry);
    }
    async function confirmDelete(label) {
        const dialog = document.getElementById('confirm-dialog');
        document.getElementById('confirm-title').textContent = 'Delete ' + label + '?';
        document.getElementById('confirm-description').textContent = 'This permanently deletes the ' + label + '.';
        dialog.returnValue = ''; dialog.showModal();
        return new Promise(resolve => dialog.addEventListener('close', () => resolve(dialog.returnValue === 'confirm'), { once: true }));
    }
    document.querySelector('.admin-menu')?.addEventListener('click', event => {
        const open = document.getElementById('admin-sidebar').classList.toggle('open');
        event.currentTarget.setAttribute('aria-expanded', String(open));
    });
    function closeSidebar() {
        document.getElementById('admin-sidebar')?.classList.remove('open');
        const button = document.querySelector('.admin-menu');
        button?.setAttribute('aria-expanded', 'false'); button?.focus();
    }
    document.querySelector('.sidebar-close')?.addEventListener('click', closeSidebar);
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && document.getElementById('admin-sidebar')?.classList.contains('open')) closeSidebar(); });

    const login = document.getElementById('admin-login-form');
    document.getElementById('toggle-password')?.addEventListener('click', event => {
        const input = document.getElementById('password'), show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        event.currentTarget.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
    if (login) {
        login.addEventListener('submit', event => {
            const errors = {};
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(login.elements.email.value)) errors.email = 'Please enter a valid email address.';
            if (!login.elements.password.value) errors.password = 'Please enter your password.';
            if (Object.keys(errors).length) { event.preventDefault(); P.errors(login, errors); return; }
            const button = login.querySelector('[type="submit"]');
            button.disabled = true; button.textContent = 'Signing in…';
        });
        return;
    }
    let statsPromise;
    const getStats = () => statsPromise ??= P.request('admin/dashboard').then(result => result.data);
    async function updateUnread() {
        statsPromise = null;
        const stats = await getStats();
        document.querySelectorAll('[data-unread-count]').forEach(node => { node.textContent = stats.unread_messages; node.hidden = stats.unread_messages === 0; });
        const count = document.getElementById('inbox-count');
        if (count) count.textContent = stats.unread_messages + ' unread';
    }
    async function allCategories() {
        const records = []; let page = 1, last = 1;
        do {
            const result = await P.request('admin/categories?limit=20&page=' + page);
            records.push(...result.data); last = result.meta.pagination.total_pages; page++;
        } while (page <= last);
        return records;
    }
    async function dashboard() {
        const node = document.getElementById('dashboard-stats');
        node.innerHTML = '<p class="loading-state">Loading statistics…</p>';
        const stats = await getStats();
        const metrics = [
            ['Total projects', stats.total_projects, 'folder', 'All your portfolio projects'],
            ['Published projects', stats.published_projects, 'globe', 'Visible on your website'],
            ['Published articles', stats.published_posts, 'file', 'Visible in your public blog'],
            ['Unread messages', stats.unread_messages, 'mail', 'Waiting in your inbox'],
        ];
        node.innerHTML = metrics.map(([label, count, icon, note]) => '<article class="stat-card"><div class="stat-top"><span>' + label + '</span><span class="stat-icon">' + P.icon(icon) + '</span></div><strong>' + count + '</strong><p>' + note + '</p></article>').join('');
        const [posts, messages] = await Promise.all([P.request('admin/posts?limit=5'), P.request('admin/messages?limit=3')]);
        document.getElementById('dashboard-posts').innerHTML = posts.data.map(post => '<tr><td class="dashboard-post-title"><a class="record-title" href="/admin/posts/' + post.id + '/edit">' + e(post.title) + '</a></td><td>' + status(post.is_published) + '</td><td class="table-date">' + e(P.date(post.created_at, { month: 'short', day: 'numeric' })) + '</td></tr>').join('') || '<tr><td colspan="3" class="empty-table">No posts yet.</td></tr>';
        document.getElementById('dashboard-messages').innerHTML = messages.data.map(message => '<a class="inbox-item" href="/admin/messages/' + message.id + '"><span class="user-avatar">' + e(message.name.split(' ').map(part => part[0]).slice(0, 2).join('')) + '</span><div><h3>' + e(message.name) + '</h3><p>' + e(message.subject) + '</p></div><small>' + e(P.date(message.created_at, { month: 'short', day: 'numeric' })) + '</small></a>').join('') || '<div class="empty-state">No messages yet.</div>';
    }
    function resourceRow(resource, item) {
        const actions = '<div class="row-actions">' + editLink(resource, item.id) + (['projects', 'posts'].includes(resource) ? actionButton('eye', item.is_published ? 'Move to draft' : 'Publish', 'publish', item.id) : '') + actionButton('trash', 'Delete ' + names[resource][0], 'delete', item.id, 'danger-text') + '</div>';
        if (resource === 'projects') return '<tr><td><div class="title-with-thumb"><img class="table-thumb" src="' + e(P.image(item.cover_image)) + '" alt=""><div><a class="record-title" href="/admin/projects/' + item.id + '/edit">' + e(item.title) + '</a><span class="record-subtitle">/' + e(item.slug) + '</span></div></div></td><td>' + status(item.is_published) + '</td><td>' + actionButton('star', item.is_featured ? 'Remove from featured' : 'Feature project', 'feature', item.id, item.is_featured ? 'featured-label' : '') + '</td><td>' + actions + '</td></tr>';
        if (resource === 'posts') return '<tr><td><a class="record-title" href="/admin/posts/' + item.id + '/edit">' + e(item.title) + '</a><span class="record-subtitle">/' + e(item.slug) + '</span></td><td>' + e(item.category.name) + '</td><td>' + status(item.is_published) + '</td><td class="table-date">' + e(P.date(item.published_at)) + '</td><td>' + actions + '</td></tr>';
        if (resource === 'skills') return '<tr><td><strong>' + e(item.name) + '</strong></td><td>' + e(item.category) + '</td><td>' + e(item.sort_order) + '</td><td>' + actions + '</td></tr>';
        if (resource === 'experiences') return '<tr><td><strong>' + e(item.position) + '</strong></td><td>' + e(item.company) + '</td><td class="table-date">' + e(P.date(item.started_at, { month: 'short', year: 'numeric' })) + ' – ' + (item.is_current ? 'Present' : e(P.date(item.ended_at, { month: 'short', year: 'numeric' }))) + '</td><td>' + actions + '</td></tr>';
        return '<tr><td><strong>' + e(item.name) + '</strong></td><td>' + e(item.slug) + '</td><td>' + e(item.posts_count) + '</td><td>' + actions + '</td></tr>';
    }
    async function resourceList(resource) {
        let search = '', filter = 'all', category = '', page = 1, items = [], pending, requestNumber = 0;
        const table = document.getElementById('resource-table'), tbody = table.querySelector('tbody');
        const headers = { projects: ['PROJECT', 'STATUS', 'FEATURED', 'ACTIONS'], posts: ['ARTICLE', 'CATEGORY', 'STATUS', 'PUBLISHED', 'ACTIONS'], skills: ['SKILL', 'CATEGORY', 'ORDER', 'ACTIONS'], experiences: ['POSITION', 'COMPANY', 'PERIOD', 'ACTIONS'], categories: ['CATEGORY', 'SLUG', 'ARTICLES', 'ACTIONS'] };
        table.querySelector('thead').innerHTML = '<tr>' + headers[resource].map(label => '<th>' + label + '</th>').join('') + '</tr>';
        document.getElementById('resource-description').textContent = descriptions[resource];
        document.getElementById('create-label').textContent = 'Add ' + names[resource][0];
        const searchInput = document.getElementById('resource-search');
        searchInput.closest('label').hidden = resource !== 'posts';
        const tabs = document.getElementById('status-tabs');
        const renderTabs = () => { tabs.innerHTML = (['projects', 'posts'].includes(resource) ? [['all', 'All'], ['published', 'Published'], ['draft', 'Drafts']] : [['all', 'All ' + names[resource][1]]]).map(([value, label]) => '<button type="button" data-status="' + value + '" class="' + (value === filter ? 'active' : '') + '">' + e(label) + '</button>').join(''); };
        const categoryFilter = document.getElementById('category-filter');
        if (resource === 'posts') {
            const categories = await allCategories();
            categoryFilter.hidden = false;
            categoryFilter.innerHTML = '<option value="">All categories</option>' + categories.map(item => '<option value="' + item.id + '">' + e(item.name) + '</option>').join('');
            categoryFilter.addEventListener('change', () => { category = categoryFilter.value; page = 1; load(); });
        }
        const load = async () => {
            pending?.abort(); pending = new AbortController(); const number = ++requestNumber;
            renderTabs();
            tbody.innerHTML = '<tr><td colspan="' + headers[resource].length + '" class="empty-table">Loading…</td></tr>';
            try {
                const result = await P.request('admin/' + resource + '?' + P.query({ search: resource === 'posts' ? search : '', status: ['projects', 'posts'].includes(resource) ? filter : '', category_id: category, page, limit: 6 }), { signal: pending.signal });
                if (number !== requestNumber) return;
                items = result.data;
                const pagination = result.meta.pagination;
                tbody.innerHTML = items.map(item => resourceRow(resource, item)).join('') || '<tr><td class="empty-table" colspan="' + headers[resource].length + '"><h3>No ' + e(names[resource][1]) + ' found.</h3><p>Add an item or change the selected filters.</p></td></tr>';
                document.getElementById('table-count').textContent = pagination.total + ' ' + names[resource][1];
                P.pages(document.getElementById('resource-pagination'), pagination.current_page, pagination.total_pages, next => { page = next; load(); });
            } catch (error) { if (error.name !== 'AbortError' && number === requestNumber) showError(tbody, error, load, headers[resource].length); }
        };
        tabs.addEventListener('click', event => { const button = event.target.closest('[data-status]'); if (button) { filter = button.dataset.status; page = 1; load(); } });
        let timer;
        searchInput.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(() => { search = searchInput.value.trim(); page = 1; load(); }, 250); });
        table.addEventListener('click', async event => {
            const button = event.target.closest('[data-action]'); if (!button || button.disabled) return;
            const item = items.find(record => String(record.id) === button.dataset.id); if (!item) return;
            button.disabled = true;
            try {
                if (button.dataset.action === 'delete') {
                    if (!await confirmDelete(names[resource][0])) return;
                    await P.request('admin/' + resource + '/' + item.id, { method: 'DELETE' });
                    P.toast('The ' + names[resource][0] + ' has been deleted.'); if (items.length === 1 && page > 1) page--;
                } else {
                    const values = button.dataset.action === 'feature' ? { is_featured: !item.is_featured } : { is_published: !item.is_published };
                    await P.save(resource, values, item.id);
                    P.toast(button.dataset.action === 'feature' ? 'Featured status updated.' : (item.is_published ? 'Moved to drafts.' : 'Published to your website.'));
                }
                await load();
            } catch (error) { P.toast(error.message, true); } finally { button.disabled = false; }
        });
        await load();
    }
    async function resourceEditor(resource, mode, id, resourcePage) {
        const categories = resource === 'posts' ? await allCategories() : [];
        let existing = null;
        if (mode === 'edit') {
            try { existing = (await P.request('admin/' + resource + '/' + id)).data; }
            catch (error) { if (error.status === 404) { resourcePage.innerHTML = '<div class="empty-state"><h2>This item was not found.</h2><a class="button secondary" href="/admin/' + resource + '">Back to ' + e(names[resource][1]) + '</a></div>'; return; } throw error; }
        }
        const record = existing || { is_published: false, is_featured: false, is_current: false, sort_order: 0, category_id: categories[0]?.id || '', technologies: [], cover_image: '' };
        const main = document.getElementById('editor-fields'), side = document.getElementById('editor-sidebar'), form = document.getElementById('resource-form');
        document.getElementById('save-resource').textContent = mode === 'create' ? 'Create ' + names[resource][0] : 'Save changes';
        document.getElementById('editor-description').textContent = resource === 'posts' ? 'A thought worth sharing starts here.' : descriptions[resource];
        if (['projects', 'posts'].includes(resource)) {
            main.innerHTML = '<h2>' + (resource === 'posts' ? 'Article content' : 'Project details') + '</h2><p class="panel-description">Clear details help people understand your work.</p>' + labelField('title', 'Title', record.title || '', 'text', 'maxlength="180" required') + labelField('slug', 'URL slug', record.slug || '', 'text', 'required') + areaField(resource === 'posts' ? 'excerpt' : 'summary', resource === 'posts' ? 'Short excerpt' : 'Short summary', record.excerpt || record.summary || '', 3, 'A short introduction used on the listing cards.') + areaField(resource === 'posts' ? 'content' : 'description', resource === 'posts' ? 'Article text' : 'Project description', record.content || record.description || '', resource === 'posts' ? 16 : 8, 'Plain text. Leave a blank line between paragraphs.') + (resource === 'projects' ? labelField('technologies', 'Technologies', (record.technologies || []).join(', '), 'text', 'placeholder="Laravel, MySQL, JavaScript"') + '<div class="form-row">' + labelField('github_url', 'GitHub URL', record.github_url || '', 'url') + labelField('demo_url', 'Demo URL', record.demo_url || '', 'url') + '</div>' : '');
            side.innerHTML = '<section class="admin-panel"><h2>Publishing</h2>' + selectField('is_published', 'Status', String(record.is_published), mode === 'create' ? [['false', 'Draft']] : [['false', 'Draft'], ['true', 'Published']]) + (resource === 'posts' ? selectField('category_id', 'Category', record.category_id, [['', 'Select a category'], ...categories.map(cat => [cat.id, cat.name])]) : labelField('sort_order', 'Display order', record.sort_order, 'number', 'min="0"') + checkField('is_featured', 'Feature on homepage', record.is_featured, 'Featured projects appear on your homepage when published.')) + '</section><section class="admin-panel"><h2>Cover image</h2><img class="cover-preview" id="cover-preview" src="' + e(P.image(record.cover_image)) + '" alt="Cover preview"><label class="button secondary full-width upload-label">Choose image<input type="file" id="cover-upload" accept="image/jpeg,image/png,image/webp" hidden></label><small class="upload-help">JPEG, PNG or WebP. Up to 2 MB.</small><p class="field-error" id="cover-error" data-error="cover_image"></p></section><section class="admin-panel side-note"><h3>' + (resource === 'posts' ? 'A useful note is enough.' : 'Show the thinking, too.') + '</h3><p>' + (resource === 'posts' ? 'Write about one clear idea. You can always come back and improve it.' : 'Explain the problem, your approach and one thing you learned.') + '</p></section>';
        } else if (resource === 'skills') { main.innerHTML = '<h2>Skill details</h2><p class="panel-description">Add a tool or technology you use.</p>' + labelField('name', 'Skill name', record.name || '', 'text', 'required maxlength="100"') + labelField('category', 'Category', record.category || '', 'text', 'required placeholder="Backend, Frontend, Database or Tools"') + labelField('sort_order', 'Display order', record.sort_order, 'number', 'min="0"'); side.innerHTML = '<section class="admin-panel side-note"><h3>Keep it specific.</h3><p>List the tools you have used in a real project or learning exercise.</p></section>'; }
        else if (resource === 'categories') { main.innerHTML = '<h2>Category details</h2><p class="panel-description">Group related articles under a clear name.</p>' + labelField('name', 'Category name', record.name || '', 'text', 'required maxlength="100"') + labelField('slug', 'URL slug', record.slug || '', 'text', 'required'); side.innerHTML = '<section class="admin-panel side-note"><h3>Keep categories simple.</h3><p>A few useful groups are easier to navigate than lots of overlapping ones.</p></section>'; }
        else { main.innerHTML = '<h2>Experience details</h2><p class="panel-description">Add a role, an internship or a period of independent work.</p>' + labelField('position', 'Position', record.position || '', 'text', 'required') + labelField('company', 'Company or organisation', record.company || '', 'text', 'required') + areaField('description', 'What you worked on', record.description || '', 6) + '<div class="form-row">' + labelField('started_at', 'Start date', record.started_at || '', 'date', 'required') + labelField('ended_at', 'End date', record.ended_at || '', 'date') + '</div>' + checkField('is_current', 'I currently work here', record.is_current) + labelField('sort_order', 'Display order', record.sort_order, 'number', 'min="0"'); side.innerHTML = '<section class="admin-panel side-note"><h3>A little context helps.</h3><p>Describe the kind of work you did and the responsibilities you had.</p></section>'; }

        let selectedImage = null, imagePending = false, submitting = false;
        document.getElementById('cover-upload')?.addEventListener('change', async event => {
            const error = document.getElementById('cover-error'); error.textContent = ''; imagePending = true;
            try {
                const file = event.target.files[0];
                const preview = await readImage(file);
                if (preview) { selectedImage = file; document.getElementById('cover-preview').src = preview; }
            } catch (problem) { error.textContent = problem.message; event.target.value = ''; }
            finally { imagePending = false; }
        });
        if (form.elements.slug) {
            let manual = Boolean(existing);
            form.elements.slug.addEventListener('input', () => { manual = true; });
            (form.elements.title || form.elements.name)?.addEventListener('input', event => { if (!manual) form.elements.slug.value = P.slug(event.target.value); });
        }
        if (form.elements.is_current) {
            const toggle = () => { form.elements.ended_at.disabled = form.elements.is_current.checked; if (form.elements.is_current.checked) form.elements.ended_at.value = ''; };
            form.elements.is_current.addEventListener('change', toggle); toggle();
        }
        form.addEventListener('submit', async event => {
            event.preventDefault(); if (submitting) return;
            if (imagePending) { P.toast('Please wait for the image preview.', true); return; }
            const values = Object.fromEntries(new FormData(form));
            if (resource === 'projects') { values.technologies = values.technologies.split(',').map(value => value.trim()).filter(Boolean); values.is_featured = form.elements.is_featured.checked; }
            if (['projects', 'posts'].includes(resource)) values.is_published = form.elements.is_published.value === 'true';
            if ('sort_order' in values) values.sort_order = Number(values.sort_order);
            if (resource === 'posts') values.category_id = Number(values.category_id);
            if (resource === 'experiences') { values.is_current = form.elements.is_current.checked; values.ended_at = values.is_current ? null : (values.ended_at || null); }
            for (const key of ['github_url', 'demo_url']) if (key in values && !values[key]) values[key] = null;
            P.errors(form);
            const button = document.getElementById('save-resource'), label = button.textContent;
            submitting = true; button.disabled = true; button.textContent = 'Saving…';
            try {
                const result = await P.save(resource, values, mode === 'edit' ? id : null, 'cover_image', selectedImage);
                if (mode === 'create') location.assign('/admin/' + resource + '/' + result.data.id + '/edit?saved=1');
                else { selectedImage = null; P.toast('Your ' + names[resource][0] + ' has been saved.'); }
            } catch (error) { if (error.status === 422) P.errors(form, error.errors); P.toast(error.message, true); }
            finally { submitting = false; button.disabled = false; button.textContent = label; }
        });
        document.getElementById('save-resource').disabled = false;
        if (new URLSearchParams(location.search).has('saved')) { P.toast('Your ' + names[resource][0] + ' has been created.'); history.replaceState(null, '', location.pathname); }
    }
    async function profileEditor(form) {
        form.querySelector('[type="submit"]').disabled = true;
        const profile = (await P.request('admin/profile')).data;
        for (const [key, value] of Object.entries(profile)) if (form.elements[key]) form.elements[key].value = value ?? '';
        document.getElementById('profile-avatar-preview').src = P.image(profile.avatar);
        let selectedImage = null, imagePending = false, submitting = false;
        document.getElementById('avatar-upload').addEventListener('change', async event => {
            const error = document.getElementById('avatar-error'); error.textContent = ''; imagePending = true;
            try { const file = event.target.files[0], preview = await readImage(file); if (preview) { selectedImage = file; document.getElementById('profile-avatar-preview').src = preview; } }
            catch (problem) { error.textContent = problem.message; event.target.value = ''; }
            finally { imagePending = false; }
        });
        form.addEventListener('submit', async event => {
            event.preventDefault(); if (submitting || imagePending) return;
            const values = Object.fromEntries(new FormData(form));
            for (const key of ['phone', 'location', 'github_url', 'linkedin_url', 'about']) if (!values[key]) values[key] = null;
            P.errors(form);
            const button = form.querySelector('[type="submit"]'), label = button.textContent;
            submitting = true; button.disabled = true; button.textContent = 'Saving…';
            try { await P.save('profile', values, null, 'avatar', selectedImage); selectedImage = null; P.toast('Your profile has been updated.'); }
            catch (error) { if (error.status === 422) P.errors(form, error.errors); P.toast(error.message, true); }
            finally { submitting = false; button.disabled = false; button.textContent = label; }
        });
        form.querySelector('[type="submit"]').disabled = false;
    }
    async function messageList(node) {
        let filter = 'all', page = 1, items = [];
        document.getElementById('message-search')?.closest('label').setAttribute('hidden', '');
        const load = async () => {
            node.innerHTML = '<tr><td colspan="4" class="empty-table">Loading messages…</td></tr>';
            try {
                const result = await P.request('admin/messages?' + P.query({ status: filter, page, limit: 10 }));
                items = result.data;
                node.innerHTML = items.map(item => '<tr><td><div class="message-sender ' + (!item.is_read ? 'unread' : '') + '"><span class="user-avatar">' + e(item.name.split(' ').map(part => part[0]).slice(0, 2).join('')) + '</span><div><strong>' + e(item.name) + '</strong><span class="record-subtitle">' + e(item.email) + '</span></div></div></td><td><a class="record-title message-subject ' + (!item.is_read ? 'unread' : '') + '" href="/admin/messages/' + item.id + '">' + e(item.subject) + '</a></td><td class="table-date">' + e(P.date(item.created_at)) + '</td><td><div class="row-actions"><a class="icon-button" href="/admin/messages/' + item.id + '" aria-label="Read message">' + P.icon('eye') + '</a>' + actionButton('trash', 'Delete message', 'delete', item.id, 'danger-text') + '</div></td></tr>').join('') || '<tr><td colspan="4" class="empty-table"><h3>No messages found.</h3></td></tr>';
                const pagination = result.meta.pagination;
                document.getElementById('message-count').textContent = pagination.total + ' messages';
                P.pages(document.getElementById('message-pagination'), pagination.current_page, pagination.total_pages, next => { page = next; load(); });
            } catch (error) { showError(node, error, load, 4); }
        };
        document.getElementById('message-tabs').addEventListener('click', event => { const button = event.target.closest('[data-filter]'); if (!button) return; filter = button.dataset.filter; page = 1; document.querySelectorAll('#message-tabs button').forEach(item => item.classList.toggle('active', item === button)); load(); });
        node.addEventListener('click', async event => {
            const button = event.target.closest('[data-action="delete"]'); if (!button || button.disabled) return;
            button.disabled = true;
            try { if (!await confirmDelete('message')) return; await P.request('admin/messages/' + button.dataset.id, { method: 'DELETE' }); if (items.length === 1 && page > 1) page--; await load(); await updateUnread(); P.toast('Message deleted.'); }
            catch (error) { P.toast(error.message, true); } finally { button.disabled = false; }
        });
        await load();
    }
    async function messageDetail(node) {
        const id = node.dataset.recordId;
        const load = async () => {
            try {
                const { data: message } = await P.request('admin/messages/' + id);
                node.innerHTML = '<article class="admin-panel message-detail-panel"><div class="message-detail-top"><div><span class="status-pill ' + (!message.is_read ? 'unread' : 'draft') + '">' + (message.is_read ? 'Read' : 'Unread') + '</span><h1>' + e(message.subject) + '</h1></div><div class="message-detail-actions"><button class="button secondary" id="toggle-read">' + P.icon('check') + 'Mark as ' + (message.is_read ? 'unread' : 'read') + '</button><button class="icon-button danger-text" id="delete-message" aria-label="Delete message">' + P.icon('trash') + '</button></div></div><div class="message-detail-sender"><span class="user-avatar">' + e(message.name.split(' ').map(part => part[0]).slice(0, 2).join('')) + '</span><div><strong>' + e(message.name) + '</strong><a href="mailto:' + e(message.email) + '">' + e(message.email) + '</a></div><time>' + e(P.date(message.created_at)) + '</time></div><div class="message-content">' + e(message.message) + '</div></article>';
                document.getElementById('toggle-read').addEventListener('click', async event => {
                    const button = event.currentTarget; button.disabled = true;
                    try { await P.save('messages', { is_read: !message.is_read }, id); await load(); await updateUnread(); P.toast('Message status updated.'); }
                    catch (error) { P.toast(error.message, true); button.disabled = false; }
                });
                document.getElementById('delete-message').addEventListener('click', async event => {
                    const button = event.currentTarget; button.disabled = true;
                    try { if (!await confirmDelete('message')) return; await P.request('admin/messages/' + id, { method: 'DELETE' }); location.assign('/admin/messages'); }
                    catch (error) { P.toast(error.message, true); } finally { button.disabled = false; }
                });
            } catch (error) { showError(node, error, load); }
        };
        await load();
    }
    try {
        await updateUnread();
        if (document.getElementById('dashboard-stats')) await dashboard();
        const resourcePage = document.getElementById('resource-page');
        if (resourcePage) {
            const { resource, mode, recordId: id } = resourcePage.dataset;
            if (mode === 'list') await resourceList(resource);
            else await resourceEditor(resource, mode, id, resourcePage);
        }
        const profileForm = document.getElementById('profile-form');
        if (profileForm) await profileEditor(profileForm);
        const messages = document.getElementById('message-list'); if (messages) await messageList(messages);
        const message = document.getElementById('message-detail'); if (message) await messageDetail(message);
    } catch (error) {
        const banner = document.createElement('section');
        banner.className = 'admin-panel editor-main';
        showError(banner, error, () => location.reload());
        document.getElementById('admin-main')?.prepend(banner);
    }
    P.paintIcons();
})();
