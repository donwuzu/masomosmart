<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => $title])
    <meta name="description" content="{{ $description }}">
</head>
<body class="site-shell">
    @include('partials.site-header')
    <main>
        <section class="public-hero container">
            <div class="public-hero-copy">
                <span class="eyebrow">{{ $eyebrow }}</span>
                <h1>{{ $title }}</h1>
                <p class="public-lead">{{ $description }}</p>
                <a class="button button-gold" href="{{ route('register') }}">Book a Free Trial <span aria-hidden="true">→</span></a>
            </div>
            <div class="public-hero-image" role="img" aria-label="A learner taking part in an online lesson"></div>
        </section>
        <section class="public-intro container">
            <div class="public-intro-icon" aria-hidden="true">✦</div>
            <div><span class="eyebrow">Your goals, your pace</span><h2>{{ $tagline }}</h2><p>Choose a learning path and we’ll help you find the right programme and tutor for your goals.</p></div>
            <a class="text-link" href="{{ route('home') }}#learning-options">Explore learning options <span aria-hidden="true">→</span></a>
        </section>
        <section class="public-next container"><div><span class="eyebrow">A personal start</span><h2>Let’s find the right next step for you.</h2><p>Tell us what you’re working towards and our team will help you get started.</p></div><a class="button button-navy" href="{{ route('register') }}">Get started <span aria-hidden="true">→</span></a></section>
    </main>
    @include('partials.site-footer')
</body>
</html>
