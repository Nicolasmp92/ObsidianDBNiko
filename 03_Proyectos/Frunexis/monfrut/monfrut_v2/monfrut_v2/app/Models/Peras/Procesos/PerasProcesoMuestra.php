<?php

namespace App\Models\Peras\Procesos;



use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;




class PerasProcesoMuestra extends Model
{



    protected $table = 'peras_procesos_muestras';



    protected $fillable = [

        //INFORMACION
        'temporada', 'proceso', 'codigo', 'exportadora', 'exportadora_id', 'productor', 'productor_id', 'campo_id', 'campo', 'csg',  'especie', 'especie_id',
        'variedad', 'variedad_id', 'fecha_proceso', 'turno',  'planta',


        //Datos
        'lote', 'hora', 'calibre', 'numero_frutos', 'nota_apertura', 'nota_embalaje', 'embalaje', 'etiqueta', 'categoria',
        'temperatura', 'peso_neto', 'numero_salida',


        //Calidad
        'sin_plu', 'sin_plu_porcent', 'con_plu', 'con_plu_porcent',
        'bajo_calibre', 'bajo_calibre_porcent', 'sobre_calibre', 'sobre_calibre_porcent', 'fondo_amarillo', 'fondo_amarillo_porcent',
        'falta_cubrimiento', 'falta_cubrimiento_porcent', 'manchas', 'roce', 'roce_porcent', 'mancha_roce_porcent', 'russet', 'russet_porcent', 'coloracion_severa',
        'coloracion_severa_porcent', 'descalibre', 'descalibre_porcent', 'golpe_sol', 'golpe_sol_porcent', 'ramaleo', 'ramaleo_porcent',
        'deformes', 'deformes_porcent', 'herida_cicatrizada', 'herida_cicatrizada_porcent', 'litiasis', 'litiasis_porcent', 'cuello_curvo_severo',
        'cuello_curvo_severo_porcent', 'dano_heladas', 'dano_heladas_porcent', 'dano_granizo', 'dano_granizo_porcent', 'pedunculo_cortado', 'pedunculo_cortado_porcent',
        'sin_pedunculo', 'sin_pedunculo_porcent', 'presencia_insecto', 'presencia_insecto_porcent', 'venturia', 'venturia_porcent', 'cruce_categoria', 'cruce_categoria_porcent',
        'otros_calidad', 'otros_calidad_porcent', 'sum_calidad', 'sum_calidad_porcent', 'nota_calidad',

        //Condición
        'chanchito_blanco', 'chanchito_blanco_porcent', 'dano_polilla', 'dano_polilla_porcent', 'desgarro_peduncular', 'desgarro_peduncular_porcent', 'deshidratacion',
        'deshidratacion_porcent', 'escamas', 'escamas_porcent', 'grieta_crecimiento', 'grieta_crecimiento_porcent', 'herida_peduncular', 'herida_peduncular_porcent',
        'heridas', 'heridas_porcent', 'machucones', 'machucones_porcent', 'partiduras', 'partiduras_porcent', 'pudriciones', 'pudriciones_porcent', 'quemado_sol',
        'quemado_sol_porcent', 'residuos_quimicos', 'residuos_quimicos_porcent', 'sobremadurez', 'sobremadurez_porcent', 'frutos_blandos', 'frutos_blandos_porcent',
        'sobremadurez_interno', 'sobremadurez_interno_porcent', 'dano_mecanico', 'dano_mecanico_porcent', 'dano_quimico', 'dano_quimico_porcent',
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
         return $this->belongsTo(PerasProceso::class, 'proceso_id');
     }


     public function Embalaje()
     {
         return $this->belongsTo(PerasProcesoEmbalaje::class, 'embalaje_id');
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
