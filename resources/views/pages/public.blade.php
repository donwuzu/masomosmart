<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => $title])
    <meta name="description" content="{{ $description }}">
</head>
<body class="site-shell">
    @include('partials.site-header')

    <main>
        <section class="public-hero container public-hero--{{ $imageClass }}" aria-labelledby="public-page-title">
            <div class="public-hero-copy">
                <span class="eyebrow">{{ $eyebrow }}</span>
                <h1 id="public-page-title">{{ $title }}</h1>
                <p class="public-lead">{{ $description }}</p>
                <a class="button button-gold" href="{{ route('contact', ['type' => 'trial']) }}" data-contact-trigger="trial" aria-controls="contact-panel" aria-haspopup="dialog">Book a Free Trial <span aria-hidden="true">→</span></a>
            </div>
            <div class="public-hero-image public-hero-image--{{ $imageClass }}" role="img" aria-label="Learners taking part in an online lesson"></div>
        </section>

        <section class="public-intro container" aria-labelledby="public-intro-title">
            <span class="public-intro-icon" aria-hidden="true">✦</span>
            <div>
                <span class="eyebrow">{{ $sectionEyebrow }}</span>
                <h2 id="public-intro-title">{{ $tagline }}</h2>
                <p>{{ $sectionDescription }}</p>
            </div>
            <a class="text-link" href="{{ route('home') }}#learning-options">Explore learning options <span aria-hidden="true">→</span></a>
        </section>

        <section class="public-details container" aria-labelledby="public-details-title">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">{{ $sectionEyebrow }}</span>
                    <h2 id="public-details-title">{{ $sectionTitle }}</h2>
                    <p>{{ $sectionDescription }}</p>
                </div>
            </div>
            <div class="public-feature-grid">
                @foreach ($features as $feature)
                    <article class="public-feature-card">
                        <span class="public-feature-mark" aria-hidden="true">✓</span>
                        <h3>{{ $feature['title'] }}</h3>
                        <p>{{ $feature['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="public-steps-section" aria-labelledby="public-steps-title">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow">A clear path forward</span>
                        <h2 id="public-steps-title">How to get started</h2>
                    </div>
                </div>
                <ol class="steps-grid">
                    @foreach ($steps as $index => $step)
                        <li class="step">
                            <span class="step-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h3>{{ $step['title'] }}</h3>
                                <p>{{ $step['body'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        <section class="public-next container" aria-labelledby="public-next-title">
            <div>
                <span class="eyebrow">A personal start</span>
                <h2 id="public-next-title">{{ $ctaTitle }}</h2>
                <p>{{ $ctaDescription }}</p>
            </div>
            <a class="button button-navy" href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">Get started <span aria-hidden="true">→</span></a>
        </section>
    </main>

    @include('partials.site-footer')
</body>
</html>
