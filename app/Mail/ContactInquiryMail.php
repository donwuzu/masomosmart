<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactInquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $contact)
    {
    }

    public function envelope(): Envelope
    {
        $subject = $this->contact['request_type'] === 'free_trial'
            ? 'Website free trial request'
            : 'Website contact enquiry';

        return new Envelope(
            subject: $subject,
            replyTo: [new Address($this->contact['email'])],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact-inquiry');
    }

    public function attachments(): array
    {
        return [];
    }
}
