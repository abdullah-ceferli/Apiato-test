@extends('ship::layouts.admin')
@section('content')
<section class="admin-page-heading"><div><p class="eyebrow">YOUR WORKSPACE</p><h1>Good to see you, Abdullah.</h1><p>Here's what's happening with your website.</p></div><a class="button primary" href="/admin/posts/create"><span data-icon="plus"></span>Write a post</a></section>
<section class="stats-grid" id="dashboard-stats" aria-label="Website statistics"></section>
<div class="dashboard-grid"><section class="admin-panel"><div class="panel-heading"><div><h2>Recent blog posts</h2><p>Your latest drafts and published articles.</p></div><a href="/admin/posts" class="text-link">View all</a></div><div class="table-scroll"><table class="admin-table"><thead><tr><th>ARTICLE</th><th>STATUS</th><th>DATE</th></tr></thead><tbody id="dashboard-posts"></tbody></table></div></section><section class="admin-panel"><div class="panel-heading"><div><h2>Inbox</h2><p>Recent messages from your contact form.</p></div><a href="/admin/messages" class="text-link">View all</a></div><div id="dashboard-messages"></div></section></div>
<section class="admin-panel quick-actions"><div><h2>Keep your website up to date.</h2><p>A small update can make a good first impression.</p></div><a href="/admin/profile" class="button secondary">Edit your profile</a><a href="/admin/projects/create" class="button secondary">Add a project</a></section>
@endsection
