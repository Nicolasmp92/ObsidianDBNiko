<?php

namespace App\Models\Dagen\Procesos;

use Illuminate\Database\Eloquent\Model;

class DagenProcesoDescarteImagen extends Model
{

    protected $table = 'dagen_procesos_descarte_imagenes';



    protected $fillable = [

        //Datos
        'imagenes', 'descripcion', 'proceso_id',
    ];




      //Relaciones
      public function Proceso()
      {
          return $this->belongsTo(DagenProceso::class, 'proceso_id');
      }


}
