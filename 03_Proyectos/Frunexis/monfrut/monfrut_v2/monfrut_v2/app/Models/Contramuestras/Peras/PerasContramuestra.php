<?php

namespace App\Models\Contramuestras\Peras;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;

class PerasContramuestra extends Model
{


    protected $table = 'contramuestras_peras';


    protected $fillable = [

        'exportadora_id', 'exportadora_nombre', 'productor_id', 'productor_nombre', 'csg', 'campo_id', 'especie_id', 'especie_nombre', 'variedad_id', 'variedad_nombre',
        'embalaje', 'etiqueta', 'peso_std', 'inspector', 'fecha_proceso', 'fecha_inspeccion', 'planta', 'temporada',

         //Datos
        'temperatura', 'frutos_muestra', 'lote', 'peso_proceso', 'peso_inspeccion', 'apariencia_apertura', 'plu_numero', 'calibre', 'categoria',
        'psi_1', 'psi_2',  'psi_3', 'psi_4',  'psi_5', 'psi_6', 'psi_7', 'psi_8', 'psi_9', 'psi_10', 'psi_11', 'psi_12',
        'brix_1', 'brix_2', 'brix_3', 'brix_4',  'brix_5',  'brix_6',


         //Calidad
        'sin_plu', 'sin_plu_porcent', 'con_plu', 'con_plu_porcent', 'sobre_calibre', 'sobre_calibre_porcent', 'bajo_calibre', 'bajo_calibre_porcent', 'calibre_ok', 'calibre_ok_porcent',
        'fondo_amarillo', 'fondo_amarillo_porcent', 'dano_granizo', 'dano_granizo_porcent', 'dano_helada', 'dano_helada_porcent', 'falta_cubrimiento',
        'falta_cubrimiento_porcent', 'deformes', 'deformes_porcent', 'golpe_sol', 'golpe_sol_porcent', 'litiasis', 'litiasis_porcent', 'manchas',
        'manchas_porcent', 'ramaleo', 'ramaleo_porcent', 'roce', 'roce_porcent', 'russet', 'russet_porcent',
        'otros_calidad', 'otros_calidad_porcent', 'sum_calidad',

        //Condición
        'chanchito_blanco', 'chanchito_blanco_porcent', 'dano_polilla', 'dano_polilla_porcent', 'desgarro_peduncular', 'desgarro_peduncular_porcent',
        'deshidratacion', 'deshidratacion_porcent', 'escamas', 'escamas_porcent', 'grieta_crecimiento', 'grieta_crecimiento_porcent',
        'herida_peduncular', 'herida_peduncular_porcent', 'heridas', 'heridas_porcent', 'herida_cicatrizada', 'herida_cicatrizada_porcent',
        'machucones', 'machucones_porcent', 'partiduras', 'partiduras_porcent', 'pudriciones', 'pudriciones_porcent', 'quemado_sol',
        'quemado_sol_porcent', 'quemado_sol_porcent', 'residuos_quimicos_porcent', 'sobremadurez', 'sobremadurez_porcent',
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
