@extends('ship::layouts.admin')
@section('content')
<section id="resource-page" data-resource="{{ $resource }}" data-mode="{{ $mode }}" data-record-id="{{ $recordId ?? '' }}">
@if($mode === 'list')
<div class="admin-page-heading"><div><p class="eyebrow">MANAGE CONTENT</p><h1>{{ $pageTitle }}</h1><p id="resource-description"></p></div><a class="button primary" href="/admin/{{ $resource }}/create"><span data-icon="plus"></span><span id="create-label">Add new</span></a></div>
<div class="admin-panel"><div class="admin-toolbar"><div class="toolbar-tabs" id="status-tabs"></div><div class="toolbar-right"><select id="category-filter" aria-label="Filter by category" hidden></select><label class="search-field compact"><span class="sr-only">Search {{ $resource }}</span><span data-icon="search"></span><input type="search" id="resource-search" placeholder="Search {{ strtolower($pageTitle) }}…"></label></div></div><div class="table-scroll"><table class="admin-table" id="resource-table"><thead></thead><tbody></tbody></table></div><div class="table-footer"><span id="table-count"></span><nav class="pagination" id="resource-pagination" aria-label="Content pages"></nav></div></div>
@else
<a class="back-link" href="/admin/{{ $resource }}">Back to {{ $resource === 'experiences' ? 'experience' : str_replace('posts','blog posts',$resource) }}</a>
<div class="admin-page-heading"><div><p class="eyebrow">CONTENT EDITOR</p><h1>{{ $pageTitle }}</h1><p id="editor-description">Make the details count.</p></div></div>
<form id="resource-form" novalidate><div class="editor-grid"><section class="admin-panel editor-main" id="editor-fields"><p class="loading-state">Loading form…</p></section><aside id="editor-sidebar"></aside></div><div class="editor-bottom"><span>Save your changes to update the website.</span><div><a class="button secondary" href="/admin/{{ $resource }}">Cancel</a><button class="button primary" type="submit" id="save-resource" disabled>Save changes</button></div></div></form>
@endif
</section>
@endsection
