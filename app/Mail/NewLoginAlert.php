<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewLoginAlert extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $loginTime,
        public string $ipAddress,
        public string $userAgent,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New login to your Doc Tracker account',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-login-alert',
        );
    }
}
