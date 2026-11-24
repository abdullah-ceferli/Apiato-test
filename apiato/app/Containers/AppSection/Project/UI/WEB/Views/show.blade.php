@extends('ship::layouts.public')
@section('content')
@include('ship::partials.banner', ['heading' => 'Project details', 'isDetail' => true])
<article class="container project-detail section" id="project-detail" data-slug="{{ $slug }}"><p class="loading-state">Loading project…</p></article>
@endsection
