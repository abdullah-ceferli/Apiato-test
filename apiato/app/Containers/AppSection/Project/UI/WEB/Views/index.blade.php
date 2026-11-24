@extends('ship::layouts.public')
@section('content')
@include('ship::partials.banner', ['heading' => 'My projects'])
<section class="section container">
    <div class="section-heading"><h2>Ideas turned into projects</h2><p>Personal work, useful experiments and a few lessons learned along the way.</p></div>
    <div class="listing-heading"><span id="project-count">Published projects</span><span>PHP · Laravel · JavaScript</span></div>
    <div class="project-grid all-projects" id="all-projects"><p class="loading-state">Loading projects…</p></div>
</section>
@endsection
