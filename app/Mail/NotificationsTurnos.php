<?php

namespace sgt\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotificationsTurnos extends Mailable
{
    use Queueable, SerializesModels;
    public $message_mail;
    public $titulo_mail;
    public $subject;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($par_message_mail, $par_titulo_mail, $par_asunto_mail)
    {
        $this->message_mail = $par_message_mail;
        $this->titulo_mail = $par_titulo_mail;
        $this->subject = $par_asunto_mail;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.message-notificationsturno');
    }
}
