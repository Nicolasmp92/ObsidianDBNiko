<?php

namespace App\Models\SecadoNueces\Control;

use Illuminate\Database\Eloquent\Model;

class ControlHumedadImagen extends Model
{


    protected $table = 'secado_nueces_control_imagenes';


    protected $fillable = [

       //Datos
       'imagenes', 'descripcion', 'control_id',

    ];




}
