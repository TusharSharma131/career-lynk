<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserJobNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $job;
    public $user;

    public function __construct($job, $user)
    {
        $this->job = $job;
        $this->user = $user;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Application Submitted Successfully',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.applicant',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
