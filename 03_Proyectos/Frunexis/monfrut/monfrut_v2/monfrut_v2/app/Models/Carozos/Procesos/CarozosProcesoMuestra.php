<?php

namespace App\Models\Carozos\Procesos;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;



class CarozosProcesoMuestra extends Model
{


    protected $table = 'carozos_procesos_muestras';



    protected $fillable = [

        //INFORMACION
        'temporada', 'proceso', 'codigo', 'exportadora', 'exportadora_id', 'productor', 'productor_id', 'campo_id', 'campo', 'csg',  'especie', 'especie_id',
        'variedad', 'variedad_id', 'fecha_proceso', 'turno',  'planta',


        //Datos
        'lote', 'hora', 'calibre', 'numero_frutos', 'nota_apertura', 'nota_embalaje', 'embalaje', 'etiqueta', 'categoria',
        'temperatura', 'peso_neto', 'numero_salida',

        //Calidad
        'sin_plu', 'sin_plu_porcent', 'con_plu', 'con_plu_porcent',
        'fondo_verde', 'fondo_verde_porcent', 'falta_cubrimiento', 'falta_cubrimiento_porcent', 'heridas_cicatrizadas',
        'heridas_cicatrizadas_porcent', 'russet', 'russet_porcent', 'manchas_roce', 'manchas_roce_porcent', 'golpe_sol', 'golpe_sol_porcent',
        'deformes', 'deformes_porcent', 'inking', 'inking_porcent', 'virosis', 'virosis_porcent', 'bajo_calibre', 'bajo_calibre_porcent',
        'sobre_calibre', 'sobre_calibre_porcent', 'gomosis', 'gomosis_porcent', 'ramaleo', 'ramaleo_porcent',
        'otros_calidad', 'otros_calidad_porcent', 'sum_calidad', 'sum_calidad_porcent', 'nota_calidad',

        //Condición
        'carozo_partido', 'carozo_partido_porcent', 'deshidratacion', 'deshidratacion_porcent', 'desgarro_peduncular', 'desgarro_peduncular_porcent',
        'fruta_elastica', 'fruta_elastica_porcent', 'grieta_crecimiento', 'grieta_crecimiento_porcent', 'sutura_abierta', 'sutura_abierta_porcent',
        'fruta_blanda', 'fruta_blanda_porcent', 'machucones', 'machucones_porcent', 'punta_blanda', 'punta_blanda_porcent', 'heridas', 'heridas_porcent',
        'dano_insectos', 'dano_insectos_porcent', 'pudricion', 'pudricion_porcent', 'residuos_quimicos', 'residuos_quimicos_porcent',  'presencia_insectos',
        'presencia_insectos_porcent', 'dano_mecanico', 'dano_mecanico_porcent',
        'otros_condicion', 'otros_condicion_porcent', 'sum_condicion', 'sum_condicion_porcent', 'nota_condicion',


        //Indices de madurez y otros
        'observaciones', 'brix', 'psi_min', 'psi_max', 'embalaje_id', 'proceso_id',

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
         return $this->belongsTo(CarozosProceso::class, 'proceso_id');
     }


     public function Embalaje()
     {
         return $this->belongsTo(CarozosProcesoEmbalaje::class, 'embalaje_id');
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
