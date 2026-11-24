<section class="page-banner {{ $bannerClass ?? '' }}">
    <div class="container">
        @if($isDetail ?? false)<p class="banner-title">{{ $heading }}</p>@else<h1>{{ $heading }}</h1>@endif
        @if(isset($description))<p>{{ $description }}</p>@else<p><a href="/">Home</a><span class="breadcrumb-separator" aria-hidden="true">/</span>{{ $heading }}</p>@endif
    </div>
</section>
