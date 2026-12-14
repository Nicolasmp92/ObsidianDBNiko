<?php

namespace App\Models\Manzana\Procesos;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;

class ManzanaProceso extends Model
{



    protected $table = 'manzana_procesos';


    protected $fillable = [

        'temporada', 'proceso', 'codigo', 'exportadora', 'exportadora_id', 'productor', 'productor_id', 'campo_id', 'campo', 'csg',  'especie', 'especie_id',
        'variedad', 'variedad_id', 'fecha_proceso', 'inspector', 'turno',  'planta', 'estado', 'estado_email', 'observaciones',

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
