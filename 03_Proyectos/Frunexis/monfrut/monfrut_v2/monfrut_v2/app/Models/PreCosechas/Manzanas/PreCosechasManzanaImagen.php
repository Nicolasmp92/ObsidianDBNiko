<?php

namespace App\Models\PreCosechas\Manzanas;

use Illuminate\Database\Eloquent\Model;

class PreCosechasManzanaImagen extends Model
{


    protected $table = 'precosechas_manzanas_imagenes';

    protected $fillable = [

    //Imagenes
    'numero', 'imagenes', 'descripcion', 'precosecha_id',

    ];


     //Relaciones
     public function PreCosecha()
    {
        return $this->belongsTo(PreCosechasManzana::class, 'precosecha_id');
    }



}
