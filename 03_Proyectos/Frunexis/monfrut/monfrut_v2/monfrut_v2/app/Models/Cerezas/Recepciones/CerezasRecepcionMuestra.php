<?php

namespace App\Models\Cerezas\Recepciones;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;



class CerezasRecepcionMuestra extends Model
{


    protected $table = 'cerezas_recepciones_muestras';


    protected $fillable = [
    //Informacion
    'temporada', 'codigo', 'exportadora_id', 'exportadora', 'productor_id', 'productor', 'campo_id', 'campo', 'csg', 'especie_id', 'especie',
    'variedad_id', 'variedad', 'fecha_cosecha', 'fecha_recepcion', 'fecha_inspeccion', 'lote', 'guia', 'bins', 'totes', 'sdp', 'planta', 'segregacion',

    //DATOS
    'numero', 'peso_muestra',

    //Calidad
    'falta_color', 'falta_color_porcent', 'deformes', 'deformes_porcent', 'frutos_dobles', 'frutos_dobles_porcent', 'golpe_sol', 'golpe_sol_porcent',
    'manchas', 'manchas_porcent', 'pre_calibre', 'pre_calibre_porcent', 'russet', 'russet_porcent', 'sutura_completa', 'sutura_completa_porcent',
    'otros_calidad', 'otros_calidad_porcent', 'sum_calidad', 'sum_calidad_porcent', 'nota_calidad',

    //Condición
    'ausencia_pedicelo', 'ausencia_pedicelo_porcent', 'chanchito_blanco', 'chanchito_blanco_porcent', 'dano_insecto', 'dano_insecto_porcent',
    'dano_pajaro', 'dano_pajaro_porcent', 'dano_polilla', 'dano_polilla_porcent', 'dano_tijereta', 'dano_tijereta_porcent', 'dano_trips',
    'dano_trips_porcent', 'dano_drosophila', 'dano_drosophila_porcent', 'deshidratacion', 'deshidratacion_porcent', 'deshidratacion_pedicelo',
    'deshidratacion_pedicelo_porcent', 'escama', 'escama_porcent', 'blandos', 'blandos_porcent', 'heridas', 'heridas_porcent', 'herida_cicatrizada',
    'herida_cicatrizada_porcent', 'machucon', 'machucon_porcent', 'partiduras', 'partiduras_porcent', 'piel_lagarto', 'piel_lagarto_porcent',
    'pitting', 'pitting_porcent', 'pudricion', 'pudricion_porcent', 'residuos', 'residuos_porcent', 'otros_condicion', 'otros_condicion_porcent',
    'descuento_extra', 'descuento_extra_porcent', 'descuento_extra_nombre', 'sum_condicion', 'sum_condicion_porcent', 'nota_condicion',

    'observaciones', 'exportable', 'exportable_porcent', 'comercial', 'comercial_porcent', 'tipo', 'recepcion_id',

    ];



    protected $dates = ['fecha_cosecha', 'fecha_recepcion', 'fecha_inspeccion'];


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
        return $this->belongsTo(CerezasRecepcion::class, 'recepcion_id');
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



    public function scopeLote($query, $RequestLote)
    {
        if($RequestLote)
        return $query->where('lote', '=', $RequestLote);
    }


    public function scopeGuia($query, $RequestGuia)
    {
        if($RequestGuia)
        return $query->where('guia', '=', $RequestGuia);
    }

    public function scopeCodigo($query, $RequestCodigo)
    {
        if($RequestCodigo)
        return $query->where('codigo', '=', $RequestCodigo);
    }

    public function scopeSegregacion($query, $RequestSegregacion)
    {
        if($RequestSegregacion)
        return $query->where('segregacion', '=', $RequestSegregacion);
    }







}
