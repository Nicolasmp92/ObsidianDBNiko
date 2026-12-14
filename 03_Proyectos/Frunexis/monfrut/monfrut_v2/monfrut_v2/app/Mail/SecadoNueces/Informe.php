<?php

namespace App\Mail\SecadoNueces;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Informe extends Mailable
{
    use Queueable, SerializesModels;

    public $controles, $fecha;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($controles, $fecha)
    {

        $this->controles = $controles;
        $this->fecha     = $fecha;

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

        return $this
            ->subject('CONTROL HUMEDAD SECADO NUECES/FECHA INICIO-'.$this->fecha.'/'.$this->controles->variedad.'/'.$this->controles->productor.'/'.'CSG:'.$this->controles->csg.'/'.$this->controles->exportadora.'/'.$this->fecha)
            ->markdown('Emails.SecadoNueces.Informe');

    }



}
