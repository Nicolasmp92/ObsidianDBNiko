<?php

namespace App\Models\Dagen\Recepciones;

use Illuminate\Database\Eloquent\Model;

class DagenRecepcionImagen extends Model
{


    protected $table = 'dagen_recepciones_imagenes';

    protected $fillable = [

    //Imagenes
    'numero', 'imagenes', 'descripcion', 'recepcion_id',

    ];


     //Relaciones
     public function Recepcion()
     {
         return $this->belongsTo(DagenRecepcion::class, 'recepcion_id');
     }



}
