<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => 'Learn '.$language['name']])
    <meta name="description" content="{{ $language['description'] }}">
</head>
<body class="site-shell swahili-page">
    @include('partials.site-header')

    <main>
        <section class="swahili-hero container" aria-labelledby="swahili-title">
            <div class="swahili-hero-copy">
                <span class="eyebrow eyebrow-light">{{ $language['eyebrow'] }}</span>
                <h1 id="swahili-title">Swahili,<br>For Beginners</h1>
                <p>{{ $language['description'] }}</p>
                <a class="button button-gold" href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">Book a Free Trial <span aria-hidden="true">→</span></a>
            </div>
            <div class="swahili-hero-photo" role="img" aria-label="A Swahili tutor welcoming a learner"></div>
        </section>

        <section class="swahili-section container" aria-labelledby="swahili-skills-title">
            <div class="section-heading swahili-section-heading">
                <div><h2 id="swahili-skills-title">What you’ll learn</h2></div>
            </div>
            <div class="swahili-learning-grid">
                @foreach ($language['skills'] as $skill)
                    <article class="swahili-learning-card">
                        <span class="swahili-learning-icon swahili-icon--{{ $skill['icon'] }}" aria-hidden="true">
                            @switch($skill['icon'])
                                @case('conversation')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 11.5a7.5 7.5 0 0 1-8 7.5 9 9 0 0 1-3.4-.7L4 20l1.3-3.4A7.2 7.2 0 0 1 4 12c0-4.2 3.6-7.5 8-7.5s8 2.8 8 7Z"/><path d="M8 12h.01M12 12h.01M16 12h.01"/></svg>
                                    @break
                                @case('reading')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 6.5C9.4 4.7 6.3 4 3 4v14c3.3 0 6.4.7 9 2.5 2.6-1.8 5.7-2.5 9-2.5V4c-3.3 0-6.4.7-9 2.5Z"/><path d="M12 7v13.5M6 8h2m-2 3h2m8-3h2m-2 3h2"/></svg>
                                    @break
                                @case('writing')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m4 16.5-.8 4.3 4.3-.8L20 7.5 16.5 4 4 16.5Z"/><path d="m14.8 5.7 3.5 3.5M4 21h16"/></svg>
                                    @break
                                @case('listening')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 13v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="12" width="4" height="7" rx="2"/><rect x="17" y="12" width="4" height="7" rx="2"/><path d="M17 20a5 5 0 0 1-5 2h-1"/></svg>
                                    @break
                                @case('expressions')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12Z"/><circle cx="12" cy="9" r="2.3"/><path d="M9 16h6"/></svg>
                                    @break
                                @default
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5Z"/><path d="M4 17a2.5 2.5 0 0 1 2.5-2.5H20M8 7h8m-8 3h6"/></svg>
                            @endswitch
                        </span>
                        <h3>{{ $skill['title'] }}</h3>
                        <p>{{ $skill['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="swahili-support container" aria-labelledby="swahili-tutor-title">
            <article class="swahili-tutor-panel">
                <h2 id="swahili-tutor-title">Learn with a native tutor</h2>
                <div class="swahili-tutor-profile">
                    <img src="{{ $language['tutor']['image'] }}" alt="{{ $language['tutor']['name'] }}" loading="lazy">
                    <div>
                        <h3>{{ $language['tutor']['name'] }}</h3>
                        <p class="swahili-tutor-rating"><span aria-label="5 out of 5 stars">★★★★★</span> {{ $language['tutor']['rating'] }}</p>
                        <p>{{ $language['tutor']['role'] }}</p>
                        <p>{{ $language['tutor']['location'] }}</p>
                    </div>
                </div>
                <ul class="swahili-tutor-points">
                    @foreach ($language['tutor']['highlights'] as $highlight)
                        <li>{{ $highlight }}</li>
                    @endforeach
                </ul>
                <a class="text-link" href="{{ route('tutors') }}">View profile <span aria-hidden="true">→</span></a>
            </article>

            <article class="swahili-why-panel" aria-labelledby="swahili-why-title">
                <h2 id="swahili-why-title">Why choose Masomo?</h2>
                <ul>
                    @foreach ($language['reasons'] as $reason)
                        <li>
                            <span class="swahili-reason-icon" aria-hidden="true">
                                @switch($reason['icon'])
                                    @case('tutors')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1m1-13a3 3 0 0 1 0 6m2 2a5 5 0 0 1 3 4.6V20"/></svg>
                                        @break
                                    @case('lessons')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M8 22h8m-4-4v4M8 9h8m-8 4h5"/></svg>
                                        @break
                                    @case('schedule')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                        @break
                                    @default
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h17M8 15l4-4 3 2 5-6"/><path d="M16 7h4v4"/></svg>
                                @endswitch
                            </span>
                            <span>{{ $reason['text'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </article>
        </section>

        <section class="swahili-stories container" aria-labelledby="swahili-stories-title">
            <div class="section-heading swahili-section-heading">
                <div><h2 id="swahili-stories-title">Real stories. Real progress.</h2><p>What our learners say.</p></div>
            </div>
            <div class="swahili-story-grid">
                @foreach ($language['stories'] as $story)
                    <article class="swahili-story-card">
                        <span class="swahili-story-quote" aria-hidden="true">“</span>
                        <blockquote>{{ $story['quote'] }}</blockquote>
                        <div class="swahili-story-person">
                            <img src="{{ $story['image'] }}" alt="" loading="lazy">
                            <span><strong>{{ $story['name'] }}</strong><small>{{ $story['location'] }}</small></span>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="swahili-pricing-section" aria-labelledby="swahili-pricing-title">
            <div class="container">
                <div class="section-heading swahili-section-heading">
                    <div><h2 id="swahili-pricing-title">Simple, flexible pricing</h2><p>Choose a plan that works for you. All plans include a free trial.</p></div>
                </div>
                <div class="swahili-pricing-grid">
                    @foreach ($language['plans'] as $plan)
                        <article class="swahili-plan-card {{ $plan['featured'] ? 'is-featured' : '' }}">
                            @if ($plan['featured'])
                                <span class="swahili-plan-badge">Most Popular</span>
                            @endif
                            <h3>{{ $plan['name'] }}</h3>
                            <p class="swahili-plan-price"><strong>{{ $plan['price'] }}</strong><span>{{ $plan['unit'] }}</span></p>
                            <ul>
                                @foreach ($plan['features'] as $feature)
                                    <li>{{ $feature }}</li>
                                @endforeach
                            </ul>
                            <a class="button {{ $plan['featured'] ? 'button-gold' : 'button-navy' }}" href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">Book Free Trial</a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="swahili-book-promo container" aria-labelledby="swahili-book-title">
            <div class="swahili-book-cover">
                <img src="https://m.media-amazon.com/images/I/71ZnzAH7SWL._SY425_.jpg" alt="Cover of Swahili for Beginners: Speak, Read &amp; Write With Ease by Peris Kahura" loading="lazy">
            </div>
            <div class="swahili-book-copy">
                <span class="eyebrow">Keep learning between lessons</span>
                <h2 id="swahili-book-title">Swahili for Beginners: Speak, Read &amp; Write With Ease</h2>
                <p class="swahili-book-author">By Peris Kahura</p>
                <p>Build confidence with useful vocabulary, clear grammar, practical dialogues and cultural insights for everyday Swahili.</p>
                <a class="button button-gold" href="https://a.co/d/0frwrHBd" target="_blank" rel="noopener noreferrer">Buy the book on Amazon <span aria-hidden="true">↗</span></a>
            </div>
        </section>

        <!-- <section class="swahili-final-cta container" aria-labelledby="swahili-final-title">
            <div class="swahili-final-copy">
                <h2 id="swahili-final-title">Ready to start speaking Swahili?</h2>
                <a class="button button-gold" href="{{ config('contact.whatsapp_url') }}" target="_blank" rel="noopener noreferrer">Book a Free Trial <span aria-hidden="true">→</span></a>
            </div>
        </section> -->
    </main>

    @include('partials.site-footer')
</body>
</html>
