@extends('ship::layouts.public')
@section('content')
@include('ship::partials.banner', ['heading' => 'Contact me'])
<section class="section container">
    <div class="contact-intro"><h2>Let's start a conversation</h2><p>A project, a junior role, or a question about something I've built. I'd be happy to hear from you.</p></div>
    <div class="contact-layout">
        <aside class="contact-aside"><dl class="contact-details"><div><dt>BASED IN</dt><dd data-profile-location>Baku, Azerbaijan</dd></div><div><dt>EMAIL ADDRESS</dt><dd><a href="mailto:hello@example.com" data-profile-email>hello@example.com</a></dd></div><div><dt>PHONE</dt><dd data-profile-phone>+994 00 000 00 00</dd></div><div><dt>FIND ME ONLINE</dt><dd><a href="https://github.com" data-profile-github target="_blank" rel="noopener noreferrer">GitHub</a><a href="https://www.linkedin.com" data-profile-linkedin target="_blank" rel="noopener noreferrer">LinkedIn</a></dd></div></dl></aside>
        <form id="contact-form" class="contact-form" method="post" action="/contact" novalidate>
            @csrf
            @if(session('success'))<p class="form-feedback" role="status">{{ session('success') }}</p>@endif
            <div class="form-row"><div class="field"><label for="name">Your name</label><input id="name" name="name" autocomplete="name" required maxlength="100" value="{{ old('name') }}" placeholder="Enter your name"><span class="field-error">@error('name'){{ $message }}@enderror</span></div><div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" autocomplete="email" required maxlength="254" value="{{ old('email') }}" placeholder="Enter email address"><span class="field-error">@error('email'){{ $message }}@enderror</span></div></div>
            <div class="field"><label for="subject">Subject</label><input id="subject" name="subject" required maxlength="180" value="{{ old('subject') }}" placeholder="Enter subject"><span class="field-error">@error('subject'){{ $message }}@enderror</span></div>
            <div class="field"><label for="message">Message</label><textarea id="message" name="message" required maxlength="10000" rows="6" placeholder="Write your message">{{ old('message') }}</textarea><span class="field-error">@error('message'){{ $message }}@enderror</span></div>
            <div class="form-bottom"><button class="button primary" type="submit">Send message</button></div>
        </form>
    </div>
</section>
@endsection
