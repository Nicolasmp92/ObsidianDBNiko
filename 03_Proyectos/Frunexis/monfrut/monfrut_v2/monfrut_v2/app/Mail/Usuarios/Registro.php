<?php

namespace App\Mail\Usuarios;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Registro extends Mailable
{
    use Queueable, SerializesModels;

    public $name, $email, $password, $rol;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name, $email, $password, $rol)
    {

        $this->name          = $name;
        $this->email         = $email;
        $this->password      = $password;
        $this->rol           = $rol;

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
            ->subject('USUARIOS QC MANAGER')
            ->markdown('Emails.Usuarios.Registro');
    }
}
