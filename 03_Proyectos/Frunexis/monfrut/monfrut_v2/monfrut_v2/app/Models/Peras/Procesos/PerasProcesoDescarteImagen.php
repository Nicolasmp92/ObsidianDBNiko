<?php

namespace App\Models\Peras\Procesos;

use Illuminate\Database\Eloquent\Model;

class PerasProcesoDescarteImagen extends Model
{


    protected $table = 'peras_procesos_descarte_imagenes';



    protected $fillable = [

        //Datos
        'imagenes', 'descripcion', 'proceso_id',
    ];




      //Relaciones
      public function Proceso()
      {
          return $this->belongsTo(PerasProceso::class, 'proceso_id');
      }


}
