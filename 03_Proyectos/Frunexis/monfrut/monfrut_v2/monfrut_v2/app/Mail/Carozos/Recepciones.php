<?php

namespace App\Mail\Carozos;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Recepciones extends Mailable
{
    use Queueable, SerializesModels;

    public $recepciones, $fecha, $muestraFisrt;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($recepciones, $fecha, $muestraFisrt)
    {

        $this->recepciones      = $recepciones;
        $this->fecha            = $fecha;
        $this->muestraFisrt     = $muestraFisrt;

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
            ->subject('RECEPCIONES/CAROZOS/LOTE-'.$this->recepciones->lote.'/'.$this->recepciones->especie.'/'.$this->recepciones->variedad.'/'.$this->recepciones->productor.'/'.$this->recepciones->exportadora.'/'.$this->recepciones->planta.'/'.$this->fecha)
            ->markdown('Emails.Carozos.Recepciones');

    }
}
