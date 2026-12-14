<?php

namespace App\Mail\Nueces;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PreEmbarque extends Mailable
{
    use Queueable, SerializesModels;

    public $preEmbarques, $fecha, $fechaDespacho, $muestraFirst;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($preEmbarques, $fecha, $fechaDespacho, $muestraFirst)
    {

        $this->preEmbarques       = $preEmbarques;
        $this->fecha              = $fecha;
        $this->fechaDespacho      = $fechaDespacho;
        $this->muestraFirst       = $muestraFirst;

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

        return $this
            ->subject('PRE EMBARQUES/NUECES/'.$this->preEmbarques->variedad.'/'.$this->preEmbarques->exportadora.'/ N° ORDEN: '.$this->preEmbarques->orden.'/'.'N° CONTENEDOR:'.$this->preEmbarques->contenedor.'/'.'NAVE:'.$this->preEmbarques->nave.'/ FECHA DESPACHO: '.$this->fechaDespacho.'/ FECHA INSPECCION'.$this->fecha)
            ->markdown('Emails.Nueces.PreEmbarque');

    }
}
