<?php

namespace App\Models\Cerezas\Recepciones;

use Illuminate\Database\Eloquent\Model;

class CerezasRecepcionImagen extends Model
{


    protected $table = 'cerezas_recepciones_imagenes';

    protected $fillable = [

    //Imagenes
    'numero', 'imagenes', 'descripcion', 'recepcion_id',

    ];


     //Relaciones
     public function Recepcion()
     {
         return $this->belongsTo(CerezasRecepcion::class, 'recepcion_id');
     }



}
