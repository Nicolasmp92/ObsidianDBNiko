<?php

namespace App\Models\Contramuestras\Cerezas;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;

class CerezasContramuestra extends Model
{
    protected $table = 'contramuestras_cerezas';


    protected $fillable = [
     'exportadora_id', 'productor_id', 'csg', 'campo_id', 'especie_id', 'variedad_id', 'embalaje', 'etiqueta', 'peso_std', 'inspector',
     'fecha_proceso', 'fecha_inspeccion', 'planta', 'temporada',

     'temperatura', 'brix', 'frutos_muestra', 'lote', 'nota_segregacion', 'peso_proceso', 'peso_inspeccion', 'apariencia_apertura', 'condicion_pedicelar', 'calibre',

      //Calidad
      'sobre_calibre', 'sobre_calibre_porcent', 'bajo_calibre', 'bajo_calibre_porcent', 'calibre_ok', 'calibre_ok_porcent', 'falta_color', 'falta_color_porcent',
      'deformes', 'deformes_porcent', 'dobles', 'dobles_porcent', 'manchas', 'manchas_porcent', 'golpe_sol', 'golpe_sol_porcent', 'russet', 'russet_porcent',
      'sutura_completa', 'sutura_completa_porcent', 'virosis', 'virosis_porcent', 'otros_calidad', 'otros_calidad_porcent', 'sum_calidad',

      //Condición
      'ausencia_pedicelo', 'ausencia_pedicelo_porcent', 'deshidratacion', 'deshidratacion_porcent', 'deshidratacion_pedicelo_leve', 'deshidratacion_pedicelo_leve_porcent',
      'deshidratacion_pedicelo_severo', 'deshidratacion_pedicelo_severo_porcent', 'blandos', 'blandos_porcent', 'heridas', 'heridas_porcent', 'cicatrizadas',
      'cicatrizadas_porcent', 'machucones', 'machucones_porcent', 'partiduras',  'partiduras_porcent', 'partidura_apical', 'partidura_apical_porcent', 'partidura_estrella',
      'partidura_estrella_porcent', 'pitting_leve', 'pitting_leve_porcent', 'pitting_severo', 'pitting_severo_porcent', 'piel_lagarto', 'piel_lagarto_porcent',
      'dano_insecto', 'dano_insecto_porcent', 'pudricion', 'pudricion_porcent', 'dano_pajaros', 'dano_pajaros_porcent',
      'residuos', 'residuos_porcent', 'sobremadurez', 'sobremadurez_porcent', 'sutura_abierta', 'sutura_abierta_porcent', 'dano_quimico', 'dano_quimico_porcent',
      'otros_condicion', 'otros_condicion_porcent', 'sum_condicion',

      'frutos_sanos_porcent', 'total_defectos', 'observaciones', 'estado',
    ];




    protected $dates = ['fecha_proceso', 'fecha_inspeccion'];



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
        return $this->belongsTo(ExportadoraEmbalaje::class, 'embalaje_id');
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





}
