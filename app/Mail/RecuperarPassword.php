<?php

namespace sgt\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RecuperarPassword extends Mailable
{
    use Queueable, SerializesModels;

    public $subject = 'Reenvío de clave - Prone SI';

    public $message_mail;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($message_mail)
    {
        $this->message_mail = $message_mail;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.message-recuperapassword');
    }
}
