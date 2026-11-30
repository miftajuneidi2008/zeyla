<?php

namespace App\Mail;

use App\Models\Contact;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * The email an admin sends back to someone who used the contact form.
 */
class ContactReply extends Mailable
{
    public function __construct(
        public Contact $contact,
        public string $replySubject,
        public string $replyBody,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->replySubject,
            // When the visitor hits "Reply" the answer goes to the company inbox
            replyTo: [new Address(config('zeyla.email'), config('zeyla.name'))],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact-reply');
    }
}
