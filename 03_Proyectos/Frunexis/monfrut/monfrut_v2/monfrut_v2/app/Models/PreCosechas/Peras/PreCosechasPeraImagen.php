<?php

namespace App\Models\PreCosechas\Peras;

use Illuminate\Database\Eloquent\Model;

class PreCosechasPeraImagen extends Model
{


    protected $table = 'precosechas_peras_imagenes';

    protected $fillable = [

    //Imagenes
    'numero', 'imagenes', 'descripcion', 'precosecha_id',

    ];


     //Relaciones
     public function PreCosecha()
    {
        return $this->belongsTo(PreCosechasPera::class, 'precosecha_id');
    }




}
