@extends('ship::layouts.public')
@section('content')
@include('ship::partials.banner', ['heading' => 'Blog details', 'isDetail' => true])
<article id="post-detail" data-slug="{{ $slug }}" class="article-detail"><p class="loading-state container">Loading article…</p></article>
@endsection
