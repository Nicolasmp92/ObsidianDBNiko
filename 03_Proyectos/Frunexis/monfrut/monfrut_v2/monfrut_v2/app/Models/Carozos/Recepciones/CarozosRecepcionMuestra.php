<?php

namespace App\Models\Carozos\Recepciones;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;




class CarozosRecepcionMuestra extends Model
{


    protected $table = 'carozos_recepciones_muestras';


    protected $fillable = [

    //Informacion
    'temporada', 'codigo', 'exportadora_id', 'exportadora', 'productor_id', 'productor', 'campo_id', 'campo', 'csg', 'especie_id', 'especie',
    'variedad_id', 'variedad', 'fecha_cosecha', 'fecha_recepcion', 'fecha_inspeccion', 'lote', 'guia', 'bins', 'sdp', 'planta',

    'numero', 'frutos_muestra',

    //Calidad
    'falta_cubrimiento', 'falta_cubrimiento_porcent', 'deformes', 'deformes_porcent', 'manchas', 'manchas_porcent', 'golpe_sol', 'golpe_sol_porcent',
    'russet', 'russet_porcent', 'precalibre', 'precalibre_porcent', 'roce', 'roce_porcent',  'fondo_verde', 'fondo_verde_porcent', 'virosis', 'virosis_porcent',
    'goma_externa', 'goma_externa_porcent', 'inking', 'inking_porcent', 'ramaleo', 'ramaleo_porcent',
    'otros_calidad', 'otros_calidad_porcent', 'sum_calidad', 'sum_calidad_porcent', 'nota_calidad',

    //Condición
    'chanchito_blanco', 'chanchito_blanco_porcent', 'dano_polilla', 'dano_polilla_porcent', 'deshidratacion', 'deshidratacion_porcent', 'escamas',
    'escamas_porcent', 'heridas', 'heridas_porcent', 'heridas_cicatrizadas', 'heridas_cicatrizadas_porcent', 'machucones', 'machucones_porcent',
    'pudricion', 'pudricion_porcent', 'residuos_productos', 'residuos_productos_porcent', 'fruta_blanda', 'fruta_blanda_porcent', 'desgarro_peduncular',
    'desgarro_peduncular_porcent', 'quemadura_sol', 'quemadura_sol_porcent', 'carozo_partido', 'carozo_partido_porcent', 'grieta_crecimiento',
    'grieta_crecimiento_porcent', 'dano_trips', 'dano_trips_porcent', 'hombros_blandos', 'hombros_blandos_porcent', 'punta_blanda', 'punta_blanda_porcent',
    'sutura_abierta', 'sutura_abierta_porcent', 'dano_mecanico', 'dano_mecanico_porcent', 'otros_condicion', 'otros_condicion_porcent',
    'descuento_extra', 'descuento_extra_porcent', 'descuento_extra_nombre',
    'sum_condicion', 'sum_condicion_porcent', 'nota_condicion',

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
        return $this->belongsTo(CarozosRecepcion::class, 'recepcion_id');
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
