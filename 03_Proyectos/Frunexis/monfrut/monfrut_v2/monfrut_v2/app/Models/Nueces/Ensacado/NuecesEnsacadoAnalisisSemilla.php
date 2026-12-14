<?php

namespace App\Models\Nueces\Ensacado;

use App\Models\Data\Planta;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;

class NuecesEnsacadoAnalisisSemilla extends Model
{


    protected $table = 'nueces_ensacados_analisis_semilla';



    protected $fillable = [

       //Informacion
       'proceso', 'codigo', 'exportadora', 'exportadora_id', 'productor', 'productor_id', 'campo_id', 'campo', 'csg', 'temporada', 'especie',
       'especie_id', 'variedad', 'variedad_id', 'fecha_proceso', 'planta',

        //Datos
        'lote', 'hora', 'peso_muestra', 'numero_frutos', 'embalaje', 'numero_salida', 'calibre', 'llenado', 'llenado_porcent',

        //ANALISIS
        'peso_cascara', 'peso_cascara_porcent', 'peso_semilla', 'peso_semilla_porcent', 'peso_merma', 'peso_merma_porcent', 'peso_total', 'peso_total_porcent',


        //CALIBRES
        'cal_mayor_36', 'cal_mayor_36_porcent', 'cal_34_36', 'cal_34_36_porcent', 'cal_32_34', 'cal_32_34_porcent', 'cal_30_32', 'cal_30_32_porcent',
        'cal_28_30', 'cal_28_30_porcent', 'cal_26_28', 'cal_26_28_porcent', 'cal_menor_26', 'cal_menor_26_porcent', 'precalibre', 'precalibre_porcent',
        'total_calibres', 'total_calibres_porcent',


        //ANALISIS DEFECTOS
        'dano_insectos', 'dano_insectos_porcent', 'hongo_activo', 'hongo_activo_porcent', 'hongo_inactivo', 'hongo_inactivo_porcent', 'resecas_leves', 'resecas_leves_porcent',
        'resecas_graves', 'resecas_graves_porcent', 'vanas', 'vanas_porcent', 'manchas_leves_semilla', 'manchas_leves_semilla_porcent', 'manchas_graves', 'manchas_graves_porcent',
        'mancha_naranja', 'mancha_naranja_porcent', 'rancidez', 'rancidez_porcent', 'membrana_adherida', 'membrana_adherida_porcent', 'total_defectos', 'total_defectos_porcent',
        'semilla_sana', 'semilla_sana_porcent', 'calificacion', 'causal_calificacion',

        //COLORES
        'extra_light', 'extra_light_porcent', 'light', 'light_porcent', 'light_ambar', 'light_ambar_porcent', 'ambar', 'ambar_porcent', 'amarillas', 'amarillas_porcent',

        //TOTALES
        'total_colores', 'total_colores_porcent',

        //Indices de madurez y otros
        'observaciones', 'proceso_id', 'embalaje_id'

    ];




    protected $dates = ['fecha_proceso'];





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


     public function Proceso()
     {
         return $this->belongsTo(NuecesEnsacado::class, 'proceso_id');
     }


     public function Embalaje()
    {
        return $this->belongsTo(NuecesEnsacadoEmbalaje::class, 'embalaje_id');
    }








     //Query Scope
     public function scopeTemporadas($query, $RequestTemporadas)
     {
         if($RequestTemporadas)
         return $query->where('temporada', '=', $RequestTemporadas);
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



     public function scopeCampos($query, $RequestCampos)
     {
         if($RequestCampos)
         return $query->where('campo_id', '=', $RequestCampos);
     }

     public function scopeCSG($query, $RequestCSG)
     {
         if($RequestCSG)
         return $query->where('csg', '=', $RequestCSG);
     }



     public function scopeVariedad($query, $RequestVariedades)
     {
         if($RequestVariedades)
         return $query->where('variedad_id', '=', $RequestVariedades);
     }



     public function scopeProceso($query, $RequestProcesos)
     {
         if($RequestProcesos)
         return $query->where('proceso', '=', $RequestProcesos);
     }




     public function scopeCodigo($query, $RequestPCodigo)
     {
         if($RequestPCodigo)
         return $query->where('codigo', '=', $RequestPCodigo);
     }



}
