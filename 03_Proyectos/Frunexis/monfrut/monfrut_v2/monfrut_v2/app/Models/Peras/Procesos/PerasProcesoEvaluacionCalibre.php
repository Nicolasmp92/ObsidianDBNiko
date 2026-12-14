<?php

namespace App\Models\Peras\Procesos;


use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;




class PerasProcesoEvaluacionCalibre extends Model
{


    protected $table = 'peras_procesos_evaluacion_calibres';



    protected $fillable = [

       //INFORMACION
       'temporada', 'proceso', 'codigo', 'exportadora', 'exportadora_id', 'productor', 'productor_id', 'campo_id', 'campo', 'csg',  'especie', 'especie_id',
       'variedad', 'variedad_id', 'fecha_proceso', 'turno',  'planta',

        //DATOS
        'hora', 'inspector', 'calibre', 'calibre_id', 'rango_min', 'rango_max', 'tipo_medicion', 'salida',

        //PESOS
        'peso_1', 'peso_2', 'peso_3', 'peso_4', 'peso_5', 'peso_6', 'peso_7', 'peso_8', 'peso_9', 'peso_10',
        'peso_11', 'peso_12', 'peso_13', 'peso_14', 'peso_15', 'peso_16', 'peso_17', 'peso_18', 'peso_19', 'peso_20',
        'peso_21', 'peso_22', 'peso_23', 'peso_24', 'peso_25', 'peso_26', 'peso_27', 'peso_28', 'peso_29', 'peso_30',


        'frutos_evaluados', 'bajo_calibre_porcent', 'sobre_calibre_porcent', 'aceptado_porcent',
        'observaciones', 'proceso_id'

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
         return $this->belongsTo(PerasProceso::class, 'proceso_id');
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
