<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MailerSystem extends Mailable
{
    use Queueable, SerializesModels;

    public $title;
    public $email;
    public $name;
    public $filename;

    /**
     * Create a new message instance.
     */
    public function __construct($username, $filename, $title)
    {
        $this->name = $username;
        $this->filename = $filename;
        $this->title = $title;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Notification de votre demande d\'exportation de données!',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [
            storage_path("app/public"). "/exports/".$this->filename
        ];
    }
}
