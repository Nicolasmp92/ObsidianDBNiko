<?php

namespace App\Models\Carozos\Procesos;

use Illuminate\Database\Eloquent\Model;

class CarozosProcesoImagen extends Model
{


    protected $table = 'carozos_procesos_imagenes';



    protected $fillable = [

        //Datos
        'imagenes', 'descripcion', 'embalaje_id', 'proceso_id',
    ];




      //Relaciones
      public function Proceso()
      {
          return $this->belongsTo(CarozosProceso::class, 'proceso_id');
      }


      public function Embalaje()
      {
          return $this->belongsTo(CarozosProcesoEmbalaje::class, 'embalaje_id');
      }



}
