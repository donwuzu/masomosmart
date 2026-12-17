@php
    $contactRequestType = old('request_type', session('contact_last_request_type', 'general_enquiry'));
    if (! in_array($contactRequestType, ['free_trial', 'general_enquiry'], true)) {
        $contactRequestType = 'general_enquiry';
    }
    $contactShouldOpen = session()->has('contact_success') || session()->has('contact_error') || old('_contact_form');
@endphp

<div class="contact-backdrop" data-contact-backdrop hidden></div>
<aside
    class="contact-panel"
    id="contact-panel"
    data-contact-panel
    data-contact-auto-open="{{ $contactShouldOpen ? 'true' : 'false' }}"
    role="dialog"
    aria-modal="true"
    aria-labelledby="contact-panel-title"
    aria-hidden="true"
    tabindex="-1"
    hidden
>
    <div class="contact-panel-header">
        <div>
            <span class="eyebrow">Masomo Smart Online School</span>
            <h2 id="contact-panel-title" data-contact-title>{{ $contactRequestType === 'free_trial' ? 'Request a Free Trial' : 'Contact Us' }}</h2>
            <p data-contact-intro>{{ $contactRequestType === 'free_trial' ? 'Tell us about your learner and the support you are looking for. We will follow up to arrange a free session.' : 'Send us your question and our team will be in touch.' }}</p>
        </div>
        <button class="contact-panel-close" type="button" data-contact-close aria-label="Close contact form"><span aria-hidden="true">×</span></button>
    </div>

    @if (session('contact_success'))
        <p class="contact-form-success" role="status" tabindex="-1">{{ session('contact_success') }}</p>
    @elseif (session('contact_error'))
        <p class="contact-form-error" role="alert">{{ session('contact_error') }} <a href="{{ config('contact.email_url') }}">Email us directly.</a></p>
    @endif

    <form class="contact-form" method="POST" action="{{ route('contact.submit') }}" data-contact-form>
        @csrf
        <input type="hidden" name="_contact_form" value="1">
        <input type="hidden" name="request_type" value="{{ $contactRequestType }}" data-contact-request-type>

        <div class="contact-honeypot" aria-hidden="true">
            <label for="contact-company-website">Company website</label>
            <input id="contact-company-website" type="text" name="company_website" tabindex="-1" autocomplete="off">
        </div>

        <div class="contact-field">
            <label for="contact-name">Your name <span aria-hidden="true">*</span></label>
            <input id="contact-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required maxlength="100" data-contact-autofocus @if ($errors->has('name')) aria-invalid="true" @endif aria-describedby="contact-name-error">
            <span class="contact-error" id="contact-name-error">@error('name'){{ $message }}@enderror</span>
        </div>

        <div class="contact-field">
            <label for="contact-email">Email address <span aria-hidden="true">*</span></label>
            <input id="contact-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required maxlength="254" @if ($errors->has('email')) aria-invalid="true" @endif aria-describedby="contact-email-error">
            <span class="contact-error" id="contact-email-error">@error('email'){{ $message }}@enderror</span>
        </div>

        <div class="contact-field">
            <label for="contact-phone">Phone or WhatsApp <span class="contact-optional">Optional</span></label>
            <input id="contact-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" maxlength="40" @if ($errors->has('phone')) aria-invalid="true" @endif aria-describedby="contact-phone-error">
            <span class="contact-error" id="contact-phone-error">@error('phone'){{ $message }}@enderror</span>
        </div>

        <div class="contact-field">
            <label for="contact-programme">What would you like help with? <span aria-hidden="true">*</span></label>
            <select id="contact-programme" name="programme" required @if ($errors->has('programme')) aria-invalid="true" @endif aria-describedby="contact-programme-error">
                <option value="">Choose a programme</option>
                @foreach (['Not sure yet', 'Academic Support', 'Homeschooling', 'Skills Development', 'Swahili', 'German', 'French', 'Other question'] as $programme)
                    <option value="{{ $programme }}" @selected(old('programme') === $programme)>{{ $programme }}</option>
                @endforeach
            </select>
            <span class="contact-error" id="contact-programme-error">@error('programme'){{ $message }}@enderror</span>
        </div>

        <div class="contact-field">
            <label for="contact-message">How can we help? <span aria-hidden="true">*</span></label>
            <textarea id="contact-message" name="message" rows="4" required minlength="10" maxlength="3000" @if ($errors->has('message')) aria-invalid="true" @endif aria-describedby="contact-message-error">{{ old('message') }}</textarea>
            <span class="contact-error" id="contact-message-error">@error('message'){{ $message }}@enderror</span>
        </div>

        <button class="button button-gold contact-submit" type="submit" data-contact-submit>Send Message</button>
        <p class="contact-privacy-note">We will only use your details to respond to your enquiry.</p>
    </form>
</aside>
