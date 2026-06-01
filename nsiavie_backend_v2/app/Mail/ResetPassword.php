<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResetPassword extends Mailable
{
    use Queueable, SerializesModels;

    public $token;

    public function __construct($token)
    {
        $this->token = $token;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $address = 'admin@mqashgroup.com';
        $subject = 'Reinitialisation du mot de passe';
        $name = 'MQASH';

        return $this->view('emails.resetPassword')
                    ->from($address)
                    ->subject($subject, $name)
                    ->with(['code' => $this->token]);
    }
}
