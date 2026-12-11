<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Learn '.$language['name']])
    <meta name="description" content="{{ $language['description'] }}">
</head>
<body class="site-shell language-page language-page-{{ $language['key'] }}">
    @include('partials.site-header')

    <main>
        <section class="language-hero container" aria-labelledby="language-title">
            <div class="language-hero-copy">
                <span class="eyebrow eyebrow-light">{{ $language['eyebrow'] }}</span>
                <h1 id="language-title">{{ $language['title'] }}</h1>
                <p>{{ $language['description'] }}</p>
                <a class="button button-gold" href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">Book a Free Trial <span aria-hidden="true">→</span></a>
                <p class="language-level-note">Lessons shaped around your level, interests and goals.</p>
            </div>
            <div class="language-hero-photo" role="img" aria-label="A learner practising a new language online"></div>
        </section>

        <section class="language-overview container" aria-labelledby="language-overview-title">
            <div class="language-overview-copy">
                <span class="eyebrow">A good place to begin</span>
                <h2 id="language-overview-title">{{ $language['introTitle'] }}</h2>
                <p>{{ $language['introText'] }}</p>
            </div>
            <aside class="language-phrase-card" aria-label="A useful {{ $language['name'] }} phrase">
                <span class="eyebrow">Try a phrase</span>
                <p class="language-phrase">{{ $language['phrase']['text'] }}</p>
                <p class="language-pronunciation">{{ $language['phrase']['pronunciation'] }}</p>
                <p class="language-translation">“{{ $language['phrase']['translation'] }}”</p>
                <p class="language-phrase-note">{{ $language['phrase']['note'] }}</p>
            </aside>
        </section>

        <section class="language-skills-section" aria-labelledby="language-skills-title">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow">Build useful skills</span>
                        <h2 id="language-skills-title">What you’ll learn</h2>
                        <p>Lessons balance clear explanations with practical time to use the language.</p>
                    </div>
                </div>
                <div class="language-skill-grid">
                    @foreach ($language['skills'] as $skill)
                        <article class="language-skill-card">
                            <span class="language-skill-icon" aria-hidden="true">{{ $loop->iteration }}</span>
                            <h3>{{ $skill['title'] }}</h3>
                            <p>{{ $skill['body'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="language-method-section container" aria-labelledby="language-method-title">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">Simple, steady progress</span>
                    <h2 id="language-method-title">How your lessons work</h2>
                </div>
            </div>
            <ol class="steps-grid">
                @foreach ($language['steps'] as $index => $step)
                    <li class="step">
                        <span class="step-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['body'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        <section class="language-cta container" aria-labelledby="language-cta-title">
            <div>
                <span class="eyebrow eyebrow-light">Your next conversation starts here</span>
                <h2 id="language-cta-title">{{ $language['ctaTitle'] }}</h2>
                <p>{{ $language['ctaDescription'] }}</p>
            </div>
            <a class="button button-gold" href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">Book a Free Trial <span aria-hidden="true">→</span></a>
        </section>
    </main>

    @include('partials.site-footer')
</body>
</html>
