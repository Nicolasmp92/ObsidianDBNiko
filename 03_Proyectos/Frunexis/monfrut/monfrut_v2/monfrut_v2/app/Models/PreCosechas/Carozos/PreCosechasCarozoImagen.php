<?php

namespace App\Models\PreCosechas\Carozos;

use Illuminate\Database\Eloquent\Model;

class PreCosechasCarozoImagen extends Model
{

    protected $table = 'precosechas_carozos_imagenes';

    protected $fillable = [

    //Imagenes
    'numero', 'imagenes', 'descripcion', 'precosecha_id',

    ];


     //Relaciones
     public function PreCosecha()
    {
        return $this->belongsTo(PreCosechasCarozo::class, 'precosecha_id');
    }




}
