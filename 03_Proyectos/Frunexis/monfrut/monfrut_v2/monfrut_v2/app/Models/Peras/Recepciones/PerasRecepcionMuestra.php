<?php

namespace App\Models\Peras\Recepciones;


use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;




class PerasRecepcionMuestra extends Model
{


    protected $table = 'peras_recepciones_muestras';


    protected $fillable = [

    //Informacion
    'temporada', 'codigo', 'exportadora_id', 'exportadora', 'productor_id', 'productor', 'campo_id', 'campo', 'csg', 'especie_id', 'especie',
    'variedad_id', 'variedad_id_check', 'variedad', 'fecha_cosecha', 'fecha_recepcion', 'fecha_inspeccion', 'lote', 'guia', 'hora', 'bins', 'sdp', 'planta',

    'numero', 'frutos_muestra',

    //Calidad
    'sobre_calibre', 'sobre_calibre_porcent', 'precalibre', 'precalibre_porcent',
    'color_fondo_amarillo', 'color_fondo_amarillo_porcent', 'dano_granizo', 'dano_granizo_porcent', 'dano_helada', 'dano_helada_porcent', 'falta_color_cubrimiento',
    'falta_color_cubrimiento_porcent', 'deformes', 'deformes_porcent', 'golpe_sol', 'golpe_sol_porcent', 'litiasis', 'litiasis_porcent', 'manchas',
    'manchas_porcent', 'ramaleo', 'ramaleo_porcent', 'roce', 'roce_porcent', 'russet', 'russet_porcent',
    'extra_calidad', 'extra_calidad_porcent', 'extra_calidad_nombre', 'otros_calidad', 'otros_calidad_porcent', 'sum_calidad', 'sum_calidad_porcent',
    'nota_calidad', 'causa_calidad',

    //Condición
    'chanchito_blanco', 'chanchito_blanco_porcent', 'dano_polilla', 'dano_polilla_porcent', 'desgarro_peduncular', 'desgarro_peduncular_porcent',
    'deshidratacion', 'deshidratacion_porcent', 'escamas', 'escamas_porcent', 'grieta_crecimiento', 'grieta_crecimiento_porcent', 'herida_peduncular',
    'herida_peduncular_porcent', 'herida_abierta', 'herida_abierta_porcent', 'herida_cicatrizada', 'herida_cicatrizada_porcent', 'machucones', 'machucones_porcent',
    'partiduras', 'partiduras_porcent', 'pudriciones', 'pudriciones_porcent', 'quemadura_sol', 'quemadura_sol_porcent', 'residuos_quimicos', 'residuos_quimicos_porcent',
    'sobremadurez', 'sobremadurez_porcent', 'dano_quimico', 'dano_quimico_porcent',
    'otros_condicion', 'otros_condicion_porcent', 'extra_condicion', 'extra_condicion_porcent', 'extra_condicion_nombre',
    'sum_condicion', 'sum_condicion_porcent', 'nota_condicion', 'causa_condicion',

    //CATEGORIAS
    'categoria_1', 'categoria_1_porcent', 'categoria_2', 'categoria_2_porcent', 'categoria_golden', 'categoria_golden_porcent', 'categoria_bosc', 'categoria_bosc_porcent',
    'total_defectos_frutos', 'total_defectos_frutos_porcent', 'agregar_categoria',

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
        return $this->belongsTo(PerasRecepcion::class, 'recepcion_id');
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


       public function scopeEspecies($query, $RequestEspecies)
       {
           if($RequestEspecies)
           return $query->where('especie_id', '=', $RequestEspecies);
       }


       public function scopeVariedad($query, $RequestVariedades)
       {
           if($RequestVariedades)
           return $query->where('variedad_id', '=', $RequestVariedades);
       }



       public function scopeLotes($query, $RequestLotes)
    {
        if($RequestLotes)
        return $query->where('lote', '=', $RequestLotes);
    }


    public function scopeGuias($query, $RequestGuias)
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
