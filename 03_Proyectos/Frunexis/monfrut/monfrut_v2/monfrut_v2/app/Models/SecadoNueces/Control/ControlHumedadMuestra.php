<?php

namespace App\Models\SecadoNueces\Control;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;

class ControlHumedadMuestra extends Model
{


    protected $table = 'secado_nueces_control_muestras';


    protected $fillable = [
        //INFO
        'codigo', 'exportadora', 'exportadora_id', 'productor', 'productor_id', 'campo_id', 'campo', 'csg', 'especie', 'especie_id', 'variedad', 'variedad_id',
        'fecha_inicio', 'hora_inicio', 'fecha_termino', 'hora_termino', 'tipo_secador', 'secador', 'secador_id', 'cuartel', 'lote_verde', 'lote_seco', 'planta', 'estado',
        'horas_secador',

        'fecha_muestra', 'hora', 'tipo_muestra', 'humedad_arriba_cs', 'humedad_abajo_cs', 'humedad_promedio_cs', 'humedad_semilla',
        'calificacion', 'color_calificacion', 'observaciones', 'control_id',

    ];


    protected $dates = ['fecha_inicio', 'fecha_termino', 'fecha_muestra'];



     //Relaciones
     public function Exportadora()
     {
         return $this->belongsTo(Exportadora::class, 'exportadora_id');
     }

     public function Productor()
     {
         return $this->belongsTo(Productor::class, 'productor_id');
     }


     public function Campo()
     {
         return $this->belongsTo(ProductorCampo::class, 'campo_id');
     }


     public function Especie()
     {
         return $this->belongsTo(Especie::class, 'especie_id');
     }


     public function Variedad()
     {
         return $this->belongsTo(Variedad::class, 'variedad_id');
     }


     public function Control()
     {
         return $this->belongsTo(ControlHumedad::class, 'control_id');
     }






      //Query Scope
      public function scopeSecador($query, $RequestSecador)
      {
          if($RequestSecador)
          return $query->where('secador_id', '=', $RequestSecador);
      }


      public function scopeVariedades($query, $RequestVariedades)
      {
          if($RequestVariedades)
          return $query->where('variedad_id', '=', $RequestVariedades);
      }


      public function scopeExportadoras($query, $RequestExportadoras)
      {
          if($RequestExportadoras)
          return $query->where('exportadora_id', '=', $RequestExportadoras);
      }


      public function scopeProductores($query, $RequestProductores)
      {
          if($RequestProductores)
          return $query->where('productor_id', '=', $RequestProductores);
      }


      public function scopeCSG($query, $RequestCSG)
      {
          if($RequestCSG)
          return $query->where('csg', '=', $RequestCSG);
      }


      public function scopeCodigo($query, $RequestCodigo)
      {
          if($RequestCodigo)
          return $query->where('codigo', '=', $RequestCodigo);
      }





}
