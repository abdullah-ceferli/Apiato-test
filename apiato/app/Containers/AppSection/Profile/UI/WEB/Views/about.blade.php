@extends('ship::layouts.public')
@section('content')
@include('ship::partials.banner', ['heading' => 'About me'])
<section class="container about-layout">
    <aside><img class="about-portrait" src="/assets/images/travelista/user-img/user-info.png" alt="Example profile photo"><div class="about-details"><strong data-profile-name>Abdullah Ceferli</strong><span data-profile-profession>Junior Backend Developer</span><span data-profile-location>Baku, Azerbaijan</span><a class="button primary" href="/contact">Get in touch</a></div></aside>
    <div>
        <div class="prose" id="about-copy"><h2>Hello, I'm Abdullah.</h2><p>I'm a junior backend developer working with PHP and Laravel.</p></div>
        <div class="about-section"><p class="eyebrow">Tools of the trade</p><h2>Skills & technologies</h2><div id="skills-list"></div></div>
        <div class="about-section"><p class="eyebrow">My journey so far</p><h2>Experience</h2><div id="experience-list" class="timeline"></div></div>
    </div>
</section>
@endsection
