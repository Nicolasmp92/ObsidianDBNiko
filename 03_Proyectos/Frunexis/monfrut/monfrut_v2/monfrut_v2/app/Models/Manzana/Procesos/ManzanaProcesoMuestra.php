<?php

namespace App\Models\Manzana\Procesos;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;

class ManzanaProcesoMuestra extends Model
{



    protected $table = 'manzana_procesos_muestras';



    protected $fillable = [

        //Informacion
        'proceso', 'codigo', 'exportadora', 'exportadora_id', 'productor', 'productor_id', 'campo_id', 'campo', 'csg', 'temporada', 'especie',
        'especie_id', 'variedad', 'variedad_id', 'fecha_proceso', 'planta',

        //Datos
        'lote', 'hora', 'calibre', 'numero_frutos', 'nota_apertura', 'nota_embalaje', 'embalaje', 'etiqueta', 'categoria',
        'temperatura', 'peso_neto', 'numero_salida',

        //Calidad
        'sin_plu', 'sin_plu_porcent', 'con_plu', 'con_plu_porcent',
        'coloracion_blanca', 'coloracion_blanca_porcent', 'coloracion_rojiza', 'coloracion_rojiza_porcent', 'corcho', 'corcho_porcent', 'dano_granizo', 'dano_granizo_porcent',
        'dano_helada', 'dano_helada_porcent', 'falta_color', 'falta_color_porcent', 'deformes', 'deformes_porcent', 'golpe_sol', 'golpe_sol_porcent', 'infiltracion', 'infiltracion_porcent',
        'manchas', 'manchas_porcent', 'bajo_calibre', 'bajo_calibre_porcent', 'sobre_calibre', 'sobre_calibre_porcent', 'ramaleo', 'ramaleo_porcent', 'roce', 'roce_porcent',
        'russet_peduncular', 'russet_peduncular_porcent', 'russet_superficial', 'russet_superficial_porcent', 'venturia', 'venturia_porcent',
        'cruce_categoria', 'cruce_categoria_porcent', 'otros_calidad', 'otros_calidad_porcent', 'sum_calidad', 'sum_calidad_porcent', 'nota_calidad',


        //Condición
        'bitter_pit', 'bitter_pit_porcent', 'chanchito_blanco', 'chanchito_blanco_porcent', 'corazon_acuoso', 'corazon_acuoso_porcent', 'corazon_mohoso', 'corazon_mohoso_porcent',
        'dano_polilla', 'dano_polilla_porcent', 'desgarro_peduncular', 'desgarro_peduncular_porcent', 'deshidratacion_fruto', 'deshidratacion_fruto_porcent', 'escaldado_superficial', 'escaldado_superficial_porcent',
        'escama_san_jose', 'escama_san_jose_porcent', 'grietas_checking', 'grietas_checking_porcent', 'grietas_cracking', 'grietas_cracking_porcent', 'grietas_flecking', 'grietas_flecking_porcent',
        'herida_peduncular', 'herida_peduncular_porcent', 'herida_abierta', 'herida_abierta_porcent', 'herida_cicatrizada', 'herida_cicatrizada_porcent', 'machucon', 'machucon_porcent', 'lenticelosis', 'lenticelosis_porcent', 'pardeamiento_interno', 'pardeamiento_interno_porcent',
        'partidura_peduncular', 'partidura_peduncular_porcent', 'pudriciones', 'pudriciones_porcent', 'pulgon_lanigero', 'pulgon_lanigero_porcent', 'quemadura_sol', 'quemadura_sol_porcent',
        'residuos_quimicos', 'residuos_quimicos_porcent', 'sobremadurez', 'sobremadurez_porcent', 'dano_tijera', 'dano_tijera_porcent', 'partidura_calicinal', 'partidura_calicinal_porcent',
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


    public function Embalaje()
    {
        return $this->belongsTo(ManzanaProcesoEmbalaje::class, 'embalaje_id');
    }


    public function Proceso()
    {
        return $this->belongsTo(ManzanaProceso::class, 'proceso_id');
    }

    // public function Planta()
    // {
    //     return $this->belongsTo(Planta::class, 'planta_id');
    // }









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
