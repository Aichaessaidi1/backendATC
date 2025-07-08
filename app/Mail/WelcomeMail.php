<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WelcomeMail extends Mailable
{
    use SerializesModels;

    public $username;

    /**
     * Crée une nouvelle instance du message.
     *
     * @param string $username
     * @return void
     */
    public function __construct($username)
    {
        $this->username = $username;
    }

    /**
     * Construire le message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Bienvenue sur notre Site de News Around The Clock')
                    ->view('emails.welcome');
    }
}
