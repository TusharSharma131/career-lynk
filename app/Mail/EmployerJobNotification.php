<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmployerJobNotification extends Mailable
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
            subject: 'New Job Application Received',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.employer', 
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
