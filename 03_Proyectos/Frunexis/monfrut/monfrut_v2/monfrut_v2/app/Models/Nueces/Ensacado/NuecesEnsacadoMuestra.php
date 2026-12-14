<?php

namespace App\Models\Nueces\Ensacado;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;





class NuecesEnsacadoMuestra extends Model
{


    protected $table = 'nueces_ensacados_muestras';



    protected $fillable = [

        //Informacion
        'proceso', 'codigo', 'exportadora', 'exportadora_id', 'productor', 'productor_id', 'campo_id', 'campo', 'csg', 'temporada', 'especie',
        'especie_id', 'variedad', 'variedad_id', 'fecha_proceso', 'planta',

        //Datos
        'lote', 'hora', 'calibre', 'numero_frutos', 'nota_apertura', 'nota_embalaje', 'embalaje', 'envase', 'etiqueta', 'categoria', 'numero_salida',
        'peso_neto',

        //Defectos
        'casco_abierto', 'casco_abierto_porcent', 'nuez_quebrada', 'nuez_quebrada_porcent', 'nuez_trizada', 'nuez_trizada_porcent', 'nuez_partida', 'nuez_partida_porcent',
        'mancha_leve', 'mancha_leve_porcent', 'mancha_severa', 'mancha_severa_porcent', 'pelon_adherido', 'pelon_adherido_porcent', 'cascara_imperfecta',
        'cascara_imperfecta_porcent', 'manchas_humedad', 'manchas_humedad_porcent', 'hongos', 'hongos_porcent', 'mancha_dorada_leve', 'mancha_dorada_leve_porcent',
        'mancha_dorada_severa', 'mancha_dorada_severa_porcent', 'sobre_calibre', 'sobre_calibre_porcent', 'bajo_calibre', 'bajo_calibre_porcent',
        'otros_defectos', 'otros_defectos_porcent', 'sum_defectos',


        //Indices de madurez y otros
        'observaciones', 'nota_muestra', 'proceso_id', 'embalaje_id'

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
        return $this->belongsTo(NuecesEnsacadoEmbalaje::class, 'embalaje_id');
    }


    public function Proceso()
    {
        return $this->belongsTo(NuecesEnsacado::class, 'proceso_id');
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
