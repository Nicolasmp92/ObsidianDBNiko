<?php

namespace App\Models\Cerezas\Procesos;

use Illuminate\Database\Eloquent\Model;

class CerezasProcesoImagen extends Model
{


    protected $table = 'cerezas_procesos_imagenes';



    protected $fillable = [

        //Datos
        'imagenes', 'descripcion', 'embalaje_id', 'proceso_id',
    ];




      //Relaciones
      public function Proceso()
      {
          return $this->belongsTo(CerezasProceso::class, 'proceso_id');
      }


      public function Embalaje()
      {
          return $this->belongsTo(CerezasProcesoEmbalaje::class, 'embalaje_id');
      }



}
