<?php

namespace App\Models\Dagen\Procesos;

use Illuminate\Database\Eloquent\Model;

class DagenProcesoImagen extends Model
{


    protected $table = 'dagen_procesos_imagenes';



    protected $fillable = [

        //Datos
        'imagenes', 'descripcion', 'embalaje_id', 'proceso_id',
    ];




      //Relaciones
      public function Proceso()
      {
          return $this->belongsTo(DagenProceso::class, 'proceso_id');
      }


      public function Embalaje()
      {
          return $this->belongsTo(DagenProcesoEmbalaje::class, 'embalaje_id');
      }


}
