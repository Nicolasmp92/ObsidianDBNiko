<?php

namespace App\Models\Cerezas\Procesos;

use Illuminate\Database\Eloquent\Model;

class CerezasProcesoDescarteImagen extends Model
{


    protected $table = 'cerezas_procesos_descarte_imagenes';



    protected $fillable = [

        //Datos
        'imagenes', 'descripcion', 'proceso_id',
    ];




      //Relaciones
      public function Proceso()
      {
          return $this->belongsTo(CerezasProceso::class, 'proceso_id');
      }


}
