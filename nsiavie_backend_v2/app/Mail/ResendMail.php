<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResendMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        $address = 'admin@mqashgroup.com';
        $subject = 'Nouveau code de validation';
        $name = 'MQASH';

        return $this->view('emails.resendMail')
                    ->from($address, $name)
                    ->subject($subject)
                    ->with([ 'code' => $this->data]);
    }
}
