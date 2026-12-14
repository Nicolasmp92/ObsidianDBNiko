<?php

namespace App\Models\Sadema\CamaraMantencion;

use Illuminate\Database\Eloquent\Model;

class CamaraMantencionMuestra extends Model
{


    protected $table = 'sadema_camara_mantencion_muestras';


    protected $fillable = [

        //INFORMACION
        'codigo', 'temporada', 'fecha', 'camara', 'observaciones', 'estado',

        //MUESTRA
        'operador_inicio', 'operador_termino', 'hora', 'especie', 'especie_id', 'variedad', 'variedad_id', 'envase', 'fecha_embalaje',
        'folio_lote', 'deshielo', 'temp_pulpa_1', 'temp_pulpa_2', 'temp_ambiente', 'observaciones_muestra', 'registro_id',

    ];


    protected $dates = ['fecha', 'fecha_embalaje'];





     //Query Scope
     public function scopeTemporadas($query, $RequestTemporadas)
     {
         if($RequestTemporadas)
         return $query->where('temporada', '=', $RequestTemporadas);
     }



     public function scopeCodigo($query, $RequestCodigo)
     {
         if($RequestCodigo)
         return $query->where('codigo', '=', $RequestCodigo);
     }



     public function scopeCamara($query, $RequestCamara)
     {
         if($RequestCamara)
         return $query->where('camara', '=', $RequestCamara);
     }


     public function scopeEspecie($query, $RequestEspecie)
     {
         if($RequestEspecie)
         return $query->where('especie_id', '=', $RequestEspecie);
     }


     public function scopeVariedad($query, $RequestVariedad)
     {
         if($RequestVariedad)
         return $query->where('variedad_id', '=', $RequestVariedad);
     }





}
