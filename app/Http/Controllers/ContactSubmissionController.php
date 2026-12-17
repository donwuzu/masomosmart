<?php

namespace App\Http\Controllers;

use App\Mail\ContactInquiryMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class ContactSubmissionController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $requestType = $request->input('request_type') === 'free_trial'
            ? 'free_trial'
            : 'general_enquiry';

        // Silently accept the honeypot so basic bots do not receive a useful signal.
        if ($request->filled('company_website')) {
            return back()
                ->with('contact_success', 'Thank you. Your message has been received.')
                ->with('contact_last_request_type', $requestType);
        }

        $validated = $request->validate([
            '_contact_form' => ['required', 'in:1'],
            'request_type' => ['required', Rule::in(['free_trial', 'general_enquiry'])],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:254'],
            'phone' => ['nullable', 'string', 'max:40'],
            'programme' => ['required', Rule::in([
                'Not sure yet',
                'Academic Support',
                'Homeschooling',
                'Skills Development',
                'Swahili',
                'German',
                'French',
                'Other question',
            ])],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        try {
            Mail::to(config('contact.email'))->send(new ContactInquiryMail($validated));
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('contact_error', 'We could not send your message right now. Please try again or email us directly.')
                ->with('contact_last_request_type', $validated['request_type']);
        }

        $successMessage = $validated['request_type'] === 'free_trial'
            ? 'Thank you. We will be in touch soon to arrange your free trial.'
            : 'Thank you. Your message has been sent to the Masomo Smart team.';

        return back()
            ->with('contact_success', $successMessage)
            ->with('contact_last_request_type', $validated['request_type']);
    }
}
