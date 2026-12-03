(() => {
    'use strict';
    const bootstrapNode = document.getElementById('website-data');
    const state = bootstrapNode ? JSON.parse(bootstrapNode.textContent) : {};
    const escape = value => String(value ?? '').replace(/[&<>"']/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[character]));
    function safeUrl(value, fallback = '#') {
        if (!value) return fallback;
        if (/^data:image\/(png|jpeg|webp);base64,/.test(value)) return value;
        try {
            const url = new URL(value, window.location.origin);
            return ['http:', 'https:'].includes(url.protocol) ? url.href : fallback;
        } catch { return fallback; }
    }
    const image = value => safeUrl(value, '/assets/images/travelista/blog-home-img/feature-img2.jpg');
    const iconPaths = { "grid": "<rect x=\"3\" y=\"3\" width=\"7\" height=\"7\" rx=\"1\"/><rect x=\"14\" y=\"3\" width=\"7\" height=\"7\" rx=\"1\"/><rect x=\"3\" y=\"14\" width=\"7\" height=\"7\" rx=\"1\"/><rect x=\"14\" y=\"14\" width=\"7\" height=\"7\" rx=\"1\"/>", "user": "<circle cx=\"12\" cy=\"8\" r=\"4\"/><path d=\"M4 21v-2a8 8 0 0 1 16 0v2\"/>", "folder": "<path d=\"M3 7V5a2 2 0 0 1 2-2h5l2 3h7a2 2 0 0 1 2 2v11H3Z\"/>", "code": "<path d=\"m8 7-5 5 5 5m8-10 5 5-5 5M14 4l-4 16\"/>", "briefcase": "<rect x=\"3\" y=\"7\" width=\"18\" height=\"14\" rx=\"2\"/><path d=\"M8 7V3h8v4M3 12a22 22 0 0 0 18 0M10 12h4\"/>", "file": "<path d=\"M14 2H5v20h14V7Zm0 0v5h5M8 12h8M8 16h8\"/>", "tag": "<path d=\"M3 3h8l10 10-8 8L3 11Z\"/><circle cx=\"7\" cy=\"7\" r=\"1\"/>", "mail": "<rect x=\"2.5\" y=\"5\" width=\"19\" height=\"14\" rx=\"2\"/><path d=\"m3 6 9 7 9-7\"/>", "globe": "<circle cx=\"12\" cy=\"12\" r=\"9\"/><ellipse cx=\"12\" cy=\"12\" rx=\"4\" ry=\"9\"/><path d=\"M3 12h18\"/>", "logout": "<path d=\"M10 3H4v18h6m4-14 5 5-5 5M9 12h10\"/>", "menu": "<path d=\"M4 6h16M4 12h16M4 18h16\"/>", "plus": "<path d=\"M12 5v14M5 12h14\"/>", "search": "<circle cx=\"10.5\" cy=\"10.5\" r=\"6.5\"/><path d=\"m16 16 4 4\"/>", "edit": "<path d=\"m16 3 5 5-12 12-6 1 1-6ZM14 5l5 5\"/>", "trash": "<path d=\"M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7\"/>", "eye": "<path d=\"M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z\"/><circle cx=\"12\" cy=\"12\" r=\"3\"/>", "check": "<path d=\"m5 12 4 4 10-10\"/>", "star": "<path d=\"m12 3 3 6 7 1-5 5 1 7-6-3-6 3 1-7-5-5 7-1Z\"/>" };
    const icon = name => '<svg viewBox="0 0 24 24" aria-hidden="true">' + (iconPaths[name] || iconPaths.file) + '</svg>';
    function paintIcons(root = document) { root.querySelectorAll('[data-icon]').forEach(node => { node.innerHTML = icon(node.dataset.icon); }); }

    function date(value, options) {
        if (!value) return 'Not published';
        return new Intl.DateTimeFormat('en', options || { month: 'short', day: 'numeric', year: 'numeric' }).format(new Date(value));
    }
    let toastTimer;
    function toast(message, error = false) {
        const node = document.getElementById('toast');
        if (!node) return;
        clearTimeout(toastTimer);
        node.textContent = message;
        node.className = 'toast' + (error ? ' error' : '');
        node.hidden = false;
        toastTimer = setTimeout(() => { node.hidden = true; }, 4500);
    }
    function errors(form, values = {}) {
        form.querySelectorAll('[data-error]').forEach(node => {
            const message = values[node.dataset.error] || '';
            node.textContent = Array.isArray(message) ? message.join(' ') : message;
        });
        form.querySelectorAll('[aria-invalid]').forEach(node => node.removeAttribute('aria-invalid'));
        for (const key of Object.keys(values)) form.elements[key]?.setAttribute('aria-invalid', 'true');
        form.querySelector('[aria-invalid="true"]')?.focus();
    }
    function pages(node, page, total, callback) {
        node.replaceChildren();
        if (total < 2) return;
        const add = (label, target, disabled, active = false) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = label;
            button.disabled = disabled;
            if (active) { button.className = 'active'; button.setAttribute('aria-current', 'page'); }
            button.addEventListener('click', () => callback(target));
            node.append(button);
        };
        add('Previous', page - 1, page <= 1);
        for (let number = 1; number <= total; number++) add(String(number), number, false, number === page);
        add('Next', page + 1, page >= total);
    }
    class ApiError extends Error {
        constructor(message, status, details = {}) { super(message); this.status = status; this.errors = details; }
    }
    const apiBase = document.querySelector('meta[name="api-base"]')?.content || '/v1';
    async function request(path, options = {}) {
        const { body, ...other } = options;
        const headers = new Headers(other.headers || {});
        headers.set('Accept', 'application/json');
        const token = document.querySelector('meta[name="api-token"]')?.content;
        if (token) headers.set('Authorization', 'Bearer ' + token);
        let payload = body;
        if (body && !(body instanceof FormData)) {
            headers.set('Content-Type', 'application/json');
            payload = JSON.stringify(body);
        }
        let response;
        try {
            response = await fetch(apiBase + '/' + path.replace(/^\//, ''), { ...other, headers, body: payload, credentials: 'same-origin' });
        } catch (error) {
            if (error.name === 'AbortError') throw error;
            throw new ApiError('The request could not be sent. Check your connection and try again.', 0);
        }
        const result = response.status === 204 ? null : await response.json().catch(() => ({}));
        if (!response.ok) {
            if (response.status === 401 && document.body.classList.contains('admin-body')) window.location.assign('/admin/login?expired=1');
            throw new ApiError(result?.message || 'The request failed. Please try again.', response.status, result?.errors || {});
        }
        return result;
    }
    function formBody(values, fileKey, file) {
        if (!file) return values;
        const body = new FormData();
        for (const [key, value] of Object.entries(values)) {
            if (Array.isArray(value)) value.forEach(item => body.append(key + '[]', item));
            else if (value === null) body.append(key, '');
            else body.append(key, typeof value === 'boolean' ? (value ? '1' : '0') : String(value));
        }
        body.append(fileKey, file);
        return body;
    }
    async function save(resource, values, id = null, fileKey = null, file = null) {
        const path = 'admin/' + resource + (id === null ? '' : '/' + id);
        let body = formBody(values, fileKey, file);
        let method = id === null && resource !== 'profile' ? 'POST' : 'PATCH';
        if (body instanceof FormData && method === 'PATCH') { body.append('_method', 'PATCH'); method = 'POST'; }
        return request(path, { method, body });
    }
    const slug = value => String(value).toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    window.SiteUI = {
        escape, safeUrl, image, icon, paintIcons, date, toast, errors, pages, request, save, slug,
        read: key => state[key],
        set: (key, value) => { state[key] = value; },
        query: values => new URLSearchParams(Object.entries(values).filter(([, value]) => value !== '' && value !== null && value !== undefined)).toString(),
    };
    paintIcons();
})();
