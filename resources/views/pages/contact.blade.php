<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head', ['title' => request()->query('type') === 'trial' ? 'Request a Free Trial' : 'Contact Us'])
    <meta name="description" content="Contact Masomo Smart Online School or request a free trial for online learning support.">
</head>
<body class="site-shell">
    @include('partials.site-header')

    @php($isTrialRequest = request()->query('type') === 'trial')

    <main class="contact-page container">
        <section class="contact-page-card" aria-labelledby="contact-page-title">
            <div class="contact-page-heading">
                <span class="eyebrow">Masomo Smart Online School</span>
                <h1 id="contact-page-title">{{ $isTrialRequest ? 'Request a Free Trial' : 'Contact Us' }}</h1>
                <p>{{ $isTrialRequest ? 'Tell us about your learner and the support you are looking for. We will follow up to arrange a free session.' : 'Send us your question and our team will be in touch.' }}</p>
            </div>

            @if (session('contact_success'))
                <p class="contact-form-success" role="status">{{ session('contact_success') }}</p>
            @endif
            @if (session('contact_error'))
                <p class="contact-form-error" role="alert">{{ session('contact_error') }} <a href="{{ config('contact.email_url') }}">Email us directly.</a></p>
            @endif

            <form class="contact-form contact-page-form" method="POST" action="{{ route('contact.submit') }}">
                @csrf
                <input type="hidden" name="_contact_form" value="1">
                <input type="hidden" name="request_type" value="{{ $isTrialRequest ? 'free_trial' : 'general_enquiry' }}">

                <div class="contact-honeypot" aria-hidden="true">
                    <label for="fallback-contact-website">Company website</label>
                    <input id="fallback-contact-website" type="text" name="company_website" tabindex="-1" autocomplete="off">
                </div>

                <div class="contact-field">
                    <label for="fallback-contact-name">Your name <span aria-hidden="true">*</span></label>
                    <input id="fallback-contact-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required maxlength="100" @if ($errors->has('name')) aria-invalid="true" @endif aria-describedby="fallback-contact-name-error">
                    <span class="contact-error" id="fallback-contact-name-error">@error('name'){{ $message }}@enderror</span>
                </div>

                <div class="contact-field">
                    <label for="fallback-contact-email">Email address <span aria-hidden="true">*</span></label>
                    <input id="fallback-contact-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required maxlength="254" @if ($errors->has('email')) aria-invalid="true" @endif aria-describedby="fallback-contact-email-error">
                    <span class="contact-error" id="fallback-contact-email-error">@error('email'){{ $message }}@enderror</span>
                </div>

                <div class="contact-field">
                    <label for="fallback-contact-phone">Phone or WhatsApp <span class="contact-optional">Optional</span></label>
                    <input id="fallback-contact-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" maxlength="40" @if ($errors->has('phone')) aria-invalid="true" @endif aria-describedby="fallback-contact-phone-error">
                    <span class="contact-error" id="fallback-contact-phone-error">@error('phone'){{ $message }}@enderror</span>
                </div>

                <div class="contact-field">
                    <label for="fallback-contact-programme">What would you like help with? <span aria-hidden="true">*</span></label>
                    <select id="fallback-contact-programme" name="programme" required @if ($errors->has('programme')) aria-invalid="true" @endif aria-describedby="fallback-contact-programme-error">
                        <option value="">Choose a programme</option>
                        @foreach (['Not sure yet', 'Academic Support', 'Homeschooling', 'Skills Development', 'Swahili', 'German', 'French', 'Other question'] as $programme)
                            <option value="{{ $programme }}" @selected(old('programme') === $programme)>{{ $programme }}</option>
                        @endforeach
                    </select>
                    <span class="contact-error" id="fallback-contact-programme-error">@error('programme'){{ $message }}@enderror</span>
                </div>

                <div class="contact-field">
                    <label for="fallback-contact-message">How can we help? <span aria-hidden="true">*</span></label>
                    <textarea id="fallback-contact-message" name="message" rows="4" required minlength="10" maxlength="3000" @if ($errors->has('message')) aria-invalid="true" @endif aria-describedby="fallback-contact-message-error">{{ old('message') }}</textarea>
                    <span class="contact-error" id="fallback-contact-message-error">@error('message'){{ $message }}@enderror</span>
                </div>

                <button class="button button-gold contact-submit" type="submit">{{ $isTrialRequest ? 'Request Free Trial' : 'Send Message' }}</button>
                <p class="contact-privacy-note">We will only use your details to respond to your enquiry.</p>
            </form>
        </section>
    </main>

    @include('partials.site-footer')
</body>
</html>
