<?php

namespace App\Models\Peras\Procesos;

use Illuminate\Database\Eloquent\Model;

class PerasProcesoImagen extends Model
{


    protected $table = 'peras_procesos_imagenes';



    protected $fillable = [

        //Datos
        'imagenes', 'descripcion', 'embalaje_id', 'proceso_id',
    ];




      //Relaciones
      public function Proceso()
      {
          return $this->belongsTo(PerasProceso::class, 'proceso_id');
      }


      public function Embalaje()
      {
          return $this->belongsTo(PerasProcesoEmbalaje::class, 'embalaje_id');
      }



}
