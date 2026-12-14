<?php

namespace App\Models\Carozos\Procesos;

use Illuminate\Database\Eloquent\Model;

class CarozosProcesoDescarteImagen extends Model
{


    protected $table = 'carozos_procesos_descarte_imagenes';



    protected $fillable = [

        //Datos
        'imagenes', 'descripcion', 'proceso_id',
    ];




      //Relaciones
      public function Proceso()
      {
          return $this->belongsTo(CarozosProceso::class, 'proceso_id');
      }


}
