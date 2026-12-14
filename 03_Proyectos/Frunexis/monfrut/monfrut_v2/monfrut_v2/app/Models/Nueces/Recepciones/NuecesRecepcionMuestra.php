<?php

namespace App\Models\Nueces\Recepciones;


use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;



class NuecesRecepcionMuestra extends Model
{


    protected $table = 'nueces_recepciones_muestras';

    protected $fillable = [

    //Informacion
    'temporada', 'codigo', 'exportadora_id', 'exportadora', 'productor_id', 'productor', 'campo_id', 'campo', 'csg', 'especie_id', 'especie',
    'variedad_id', 'variedad', 'fecha_inspeccion',

    //DETALLES
    'numero', 'frutos_muestras', 'peso_muestra', 'peso_muestra_calibres', 'peso_semillas', 'humedad_1', 'humedad_2',

    //ANALISIS EXTERNO
    'casco_abierto_externo', 'casco_abierto_externo_porcent', 'nuez_quebrada_externo', 'nuez_quebrada_externo_porcent', 'nuez_trizada_externo',
    'nuez_trizada_externo_porcent', 'nuez_partida_externo', 'nuez_partida_externo_porcent', 'pelon_adherido_externo', 'pelon_adherido_externo_porcent',
    'machas_leves_externo', 'machas_leves_externo_porcent', 'manchas_graves_externo', 'manchas_graves_externo_porcent', 'cascara_imperfecta_externo',
    'cascara_imperfecta_externo_porcent', 'mancha_dorada_leve_externo', 'mancha_dorada_leve_externo_porcent', 'mancha_dorada_severo_externo',
    'mancha_dorada_severo_externo_porcent', 'otros_externo', 'otros_externo_porcent', 'cascara_sana_externo', 'cascara_sana_externo_porcent',
    'unidades_ncc_kg', 'total_extrenos', 'total_extrenos_porcent', 'nota_externos', 'causa_externos',

    //ANALISIS INTERNO
    'dano_insectos_interno', 'dano_insectos_interno_porcent', 'hongo_activo_interno', 'hongo_activo_interno_porcent', 'hongo_inactivo_interno',
    'hongo_inactivo_interno_porcent', 'resecas_leves_interno', 'resecas_leves_interno_porcent', 'resecas_graves_interno', 'resecas_graves_interno_porcent',
    'manchas_leves_interno', 'manchas_leves_interno_porcent', 'manchas_graves_interno', 'manchas_graves_interno_porcent', 'vanas_interno', 'vanas_interno_porcent',
    'mancha_naranja_interno', 'mancha_naranja_interno_porcent', 'rancidez_interno', 'rancidez_interno_porcent', 'membrana_adherida_interno',
    'membrana_adherida_interno_porcent', 'otros_interno', 'otros_interno_porcent', 'semilla_sana_interno', 'semilla_sana_interno_porcent',
    'total_internos', 'total_internos_porcent', 'nota_internos', 'causa_internos',

    //CALIBRES
    'precalibre', 'precalibre_porcent', 'cal_menor_26', 'cal_menor_26_porcent', 'cal_26_28', 'cal_26_28_porcent', 'cal_28_30', 'cal_28_30_porcent',
    'cal_30_32', 'cal_30_32_porcent', 'cal_32_34', 'cal_32_34_porcent', 'cal_34_36', 'cal_34_36_porcent', 'cal_mayor_36', 'cal_mayor_36_porcent',

    //COLORES
    'extra_light', 'extra_light_porcent', 'light', 'light_porcent', 'light_ambar', 'light_ambar_porcent', 'ambar', 'ambar_porcent', 'amarillas',
    'amarillas_porcent',

    //OTROS
    'rendimiento', 'rendimiento_porcent', 'observaciones', 'tipo', 'recepcion_id',

    ];


    protected $dates = ['fecha_inspeccion'];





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

    public function Recepcion()
    {
        return $this->belongsTo(NuecesRecepcion::class, 'recepcion_id');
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

    public function scopeLoteSeco($query, $RequestLoteSeco)
    {
        if($RequestLoteSeco)
        return $query->where('lote_seco', '=', $RequestLoteSeco);
    }

    public function scopeNumeroSecador($query, $RequestNSecador)
    {
        if($RequestNSecador)
        return $query->where('numero_secador', '=', $RequestNSecador);
    }









}
