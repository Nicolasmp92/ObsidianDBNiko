<?php

namespace App\Models\Carozos\Recepciones;

use Illuminate\Database\Eloquent\Model;

class CarozosRecepcionImagen extends Model
{


    protected $table = 'carozos_recepciones_imagenes';

    protected $fillable = [

    //Imagenes
    'numero', 'imagenes', 'descripcion', 'recepcion_id',

    ];


     //Relaciones
     public function Recepcion()
     {
         return $this->belongsTo(CarozosRecepcion::class, 'recepcion_id');
     }




}
