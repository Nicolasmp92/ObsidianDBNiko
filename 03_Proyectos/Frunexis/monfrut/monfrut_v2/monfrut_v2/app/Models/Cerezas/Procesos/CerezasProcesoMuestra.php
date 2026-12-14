<?php

namespace App\Models\Cerezas\Procesos;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;




class CerezasProcesoMuestra extends Model
{


    protected $table = 'cerezas_procesos_muestras';



    protected $fillable = [

        //INFORMACION
        'temporada', 'proceso', 'codigo', 'exportadora', 'exportadora_id', 'productor', 'productor_id', 'campo_id', 'campo', 'csg',  'especie', 'especie_id',
        'variedad', 'variedad_id', 'fecha_proceso', 'turno',  'planta',


        //Datos
        'lote', 'hora', 'calibre', 'numero_frutos', 'nota_apertura', 'nota_embalaje', 'embalaje', 'etiqueta', 'categoria',
        'temperatura', 'peso_neto', 'numero_salida',

        //Calidad
        'manchas', 'manchas_porcent', 'dobles', 'dobles_porcent', 'cicatrizadas', 'cicatrizadas_porcent', 'russet', 'russet_porcent',
        'ausencia_pedicelo', 'ausencia_pedicelo_porcent', 'golpe_sol', 'golpe_sol_porcent', 'deformes', 'deformes_porcent',
        'sutura_completa', 'sutura_completa_porcent', 'falta_color', 'falta_color_porcent', 'precalibre', 'precalibre_porcent',
        'sobre_calibre', 'sobre_calibre_porcent',
        'otros_calidad', 'otros_calidad_porcent', 'sum_calidad', 'sum_calidad_porcent', 'nota_calidad',

        //Condición
        'deshidratacion_pedicelo', 'deshidratacion_pedicelo_porcent', 'deshidratacion_pedicelo_severa', 'deshidratacion_pedicelo_severa_porcent', 'blandos',
        'blandos_porcent', 'machucones', 'machucones_porcent', 'partiduras_longitudinal', 'partiduras_longitudinal_porcent', 'partidura_media_luna', 'partidura_media_luna_porcent',
        'partidura_apical', 'partidura_apical_porcent','pitting', 'pitting_porcent', 'deshidratacion', 'deshidratacion_porcent', 'pudriciones',
        'pudriciones_porcent','heridas', 'heridas_porcent', 'dano_pajaros', 'dano_pajaros_porcent', 'dano_insectos', 'dano_insectos_porcent',
        'residuos', 'residuos_porcent', 'presencia_insectos', 'presencia_insectos_porcent',
        'otros_condicion', 'otros_condicion_porcent', 'sum_condicion', 'sum_condicion_porcent', 'nota_condicion',

        //Indices de madurez y otros
        'observaciones', 'brix', 'embalaje_id', 'proceso_id',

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
         return $this->belongsTo(CerezasProceso::class, 'proceso_id');
     }


     public function Embalaje()
     {
         return $this->belongsTo(CerezasProcesoEmbalaje::class, 'embalaje_id');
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
