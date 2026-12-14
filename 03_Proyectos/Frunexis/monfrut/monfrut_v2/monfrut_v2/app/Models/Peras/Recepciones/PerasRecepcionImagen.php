<?php

namespace App\Models\Peras\Recepciones;

use Illuminate\Database\Eloquent\Model;

class PerasRecepcionImagen extends Model
{


    protected $table = 'peras_recepciones_imagenes';

    protected $fillable = [

    //Imagenes
    'numero', 'imagenes', 'descripcion', 'recepcion_id',

    ];


     //Relaciones
     public function Recepcion()
     {
         return $this->belongsTo(PerasRecepcion::class, 'recepcion_id');
     }





}
