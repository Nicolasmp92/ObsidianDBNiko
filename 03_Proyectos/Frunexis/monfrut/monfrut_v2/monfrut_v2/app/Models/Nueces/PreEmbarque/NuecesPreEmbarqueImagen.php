<?php

namespace App\Models\Nueces\PreEmbarque;

use Illuminate\Database\Eloquent\Model;

class NuecesPreEmbarqueImagen extends Model
{


    protected $table = 'nueces_pre_embarques_imagenes';

    protected $fillable = [

    //Imagenes
    'imagenes', 'descripcion', 'muestra_id', 'pre_embarque_id',

    ];



}
