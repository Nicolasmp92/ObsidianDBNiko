<?php

namespace App\Mail\Peras;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Procesos extends Mailable
{
    use Queueable, SerializesModels;

    public $procesos, $fecha, $embalajes;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($procesos, $fecha, $embalajes)
    {

        $this->procesos         = $procesos;
        $this->fecha            = $fecha;
        $this->embalajes        = $embalajes;

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

        return $this
            ->subject('PROCESOS CALIDAD/N°-'.$this->procesos->proceso.'/'.$this->procesos->especie.'/'.$this->procesos->variedad.'/'.$this->procesos->productor.'/'.'CSG:'.$this->procesos->csg.'/'.$this->procesos->exportadora.'/'.$this->fecha)
            ->markdown('Emails.Peras.Procesos');

    }


}
