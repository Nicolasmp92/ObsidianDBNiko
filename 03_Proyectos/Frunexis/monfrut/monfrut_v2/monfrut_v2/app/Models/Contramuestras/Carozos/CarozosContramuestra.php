<?php

namespace App\Models\Contramuestras\Carozos;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;

class CarozosContramuestra extends Model
{


    protected $table = 'contramuestras_carozos';


    protected $fillable = [

     'exportadora_id', 'exportadora_nombre', 'productor_id', 'productor_nombre', 'csg', 'campo_id', 'especie_id', 'especie_nombre', 'variedad_id', 'variedad_nombre',
     'embalaje', 'etiqueta', 'peso_std', 'inspector', 'fecha_proceso', 'fecha_inspeccion', 'planta', 'temporada',

     'temperatura', 'brix', 'frutos_muestra', 'lote', 'nota_segregacion', 'peso_proceso', 'peso_inspeccion', 'apariencia_apertura', 'plu_numero', 'calibre',
     'psi_1', 'psi_2',  'psi_3', 'psi_4',  'psi_5', 'psi_6', 'psi_7', 'psi_8', 'psi_9', 'psi_10', 'psi_11', 'psi_12',
     'brix_1', 'brix_2', 'brix_3', 'brix_4',  'brix_5',  'brix_6',


      //Calidad
      'sin_plu', 'sin_plu_porcent', 'con_plu', 'con_plu_porcent', 'sobre_calibre', 'sobre_calibre_porcent', 'bajo_calibre', 'bajo_calibre_porcent', 'calibre_ok', 'calibre_ok_porcent',
      'fondo_verde', 'fondo_verde_porcent', 'falta_cubrimiento', 'falta_cubrimiento_porcent', 'heridas_cicatrizadas',
      'heridas_cicatrizadas_porcent', 'russet', 'russet_porcent', 'manchas_roce', 'manchas_roce_porcent', 'golpe_sol', 'golpe_sol_porcent',
      'deformes', 'deformes_porcent', 'inking', 'inking_porcent', 'virosis', 'virosis_porcent',
      'otros_calidad', 'otros_calidad_porcent', 'sum_calidad',

      //Condición
      'carozo_partido', 'carozo_partido_porcent', 'deshidratacion', 'deshidratacion_porcent', 'desgarro_peduncular', 'desgarro_peduncular_porcent',
      'fruta_elastica', 'fruta_elastica_porcent', 'grieta_crecimiento', 'grieta_crecimiento_porcent', 'sutura_abierta', 'sutura_abierta_porcent',
      'fruta_blanda', 'fruta_blanda_porcent', 'machucones', 'machucones_porcent', 'punta_blanda', 'punta_blanda_porcent', 'heridas', 'heridas_porcent',
      'dano_insectos', 'dano_insectos_porcent', 'pudricion', 'pudricion_porcent', 'residuos_quimicos', 'residuos_quimicos_porcent',  'presencia_insectos',
      'presencia_insectos_porcent', 'otros_condicion', 'otros_condicion_porcent', 'sum_condicion',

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
