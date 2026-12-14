<?php

namespace App\Models\PreCosechas\Dagen;

use Illuminate\Database\Eloquent\Model;

class PreCosechasDagenImagen extends Model
{


    protected $table = 'precosechas_dagen_imagenes';

    protected $fillable = [

    //Imagenes
    'numero', 'imagenes', 'descripcion', 'precosecha_id',

    ];


     //Relaciones
     public function PreCosecha()
    {
        return $this->belongsTo(PreCosechasDagen::class, 'precosecha_id');
    }



}
