<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WelcomeUserMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $passwordPlano;

    /**
     * @param  mixed       $user          Instancia del usuario
     * @param  string|null $passwordPlano Contraseña en texto plano (solo al crear, no al registrar)
     */
    public function __construct($user, $passwordPlano = null)
    {
        $this->user         = $user;
        $this->passwordPlano = $passwordPlano;
    }

    public function build()
    {
        return $this->subject('Bienvenido a Invenzo')
            ->view('emails.welcome');
    }
}