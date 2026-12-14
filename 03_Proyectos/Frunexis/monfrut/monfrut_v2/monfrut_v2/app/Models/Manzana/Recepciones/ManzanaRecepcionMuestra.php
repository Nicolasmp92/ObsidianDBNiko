<?php

namespace App\Models\Manzana\Recepciones;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;

class ManzanaRecepcionMuestra extends Model
{



    protected $table = 'manzana_recepciones_muestras';


    protected $fillable = [
    //Informacion
    'temporada', 'codigo', 'exportadora_id', 'exportadora_nombre', 'productor_id', 'productor_nombre', 'campo_id', 'campo', 'csg', 'especie_id', 'especie_nombre', 'variedad_id',
    'variedad_nombre', 'fecha_recepcion',
    'lote', 'guia', 'nota_segregacion', 'numero', 'frutos_muestra', 'planta_id',
    //Calidad
    'coloracion_blanca', 'coloracion_blanca_porcent', 'coloracion_rojiza', 'coloracion_rojiza_porcent', 'corcho', 'corcho_porcent', 'dano_granizo', 'dano_granizo_porcent',
    'dano_helada', 'dano_helada_porcent', 'falta_color', 'falta_color_porcent', 'deformes', 'deformes_porcent', 'golpe_sol', 'golpe_sol_porcent', 'infiltracion', 'infiltracion_porcent',
    'manchas', 'manchas_porcent', 'precalibre', 'precalibre_porcent', 'ramaleo', 'ramaleo_porcent', 'roce', 'roce_porcent', 'russet_peduncular', 'russet_peduncular_porcent',
    'russet_superficial', 'russet_superficial_porcent', 'venturia', 'venturia_porcent', 'otros_calidad', 'otros_calidad_porcent', 'sum_calidad', 'causa_calidad', 'nota_calidad',
    //Condición
    'bitter_pit', 'bitter_pit_porcent', 'chanchito_blanco', 'chanchito_blanco_porcent', 'corazon_acuoso', 'corazon_acuoso_porcent', 'corazon_mohoso', 'corazon_mohoso_porcent',
    'dano_polilla', 'dano_polilla_porcent', 'desgarro_peduncular', 'desgarro_peduncular_porcent', 'deshidratacion_fruto', 'deshidratacion_fruto_porcent', 'escaldado_superficial', 'escaldado_superficial_porcent',
    'escama_san_jose', 'escama_san_jose_porcent', 'grietas_checking', 'grietas_checking_porcent', 'grietas_cracking', 'grietas_cracking_porcent', 'grietas_flecking', 'grietas_flecking_porcent',
    'herida_peduncular', 'herida_peduncular_porcent', 'herida_abierta', 'herida_abierta_porcent', 'machucon', 'machucon_porcent', 'lenticelosis', 'lenticelosis_porcent', 'pardeamiento_interno', 'pardeamiento_interno_porcent',
    'partidura_peduncular', 'partidura_peduncular_porcent', 'pudriciones', 'pudriciones_porcent', 'pulgon_lanigero', 'pulgon_lanigero_porcent', 'quemadura_sol', 'quemadura_sol_porcent',
    'residuos_quimicos', 'residuos_quimicos_porcent', 'sobremadurez', 'sobremadurez_porcent', 'dano_tijera', 'dano_tijera_porcent', 'partidura_calicinal', 'partidura_calicinal_porcent',
    'otros_condicion', 'otros_condicion_porcent',
    'sum_condicion', 'causa_condicion', 'nota_condicion',

    //Categorias
    'choice', 'choice_porcent', 'fancy', 'fancy_porcent', 'extra_fancy', 'extra_fancy_porcent', 'premium', 'premium_porcent', 'cripps_pink',
    'cripps_pink_porcent', 'pink_lady', 'pink_lady_porcent', 'totales_categoria', 'totales_categoria_porcent', 'agregar_categoria',

    //Otros
    'observaciones', 'exportable', 'comercial', 'tipo',  'recepcion_id',
    ];



    protected $dates = ['fecha_recepcion'];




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
        return $this->belongsTo(ManzanaRecepcion::class, 'recepcion_id');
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



    public function scopeLote($query, $RequestLotes)
    {
        if($RequestLotes)
        return $query->where('lote', '=', $RequestLotes);
    }


    public function scopeGuia($query, $RequestGuias)
    {
        if($RequestGuias)
        return $query->where('guia', '=', $RequestGuias);
    }

    public function scopeCodigo($query, $RequestCodigo)
    {
        if($RequestCodigo)
        return $query->where('codigo', '=', $RequestCodigo);
    }



}
