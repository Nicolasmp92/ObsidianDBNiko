<?php

namespace App\Models\SecadoNueces\Control;

use App\Events\Secadores\CreateSampleSecadores;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;

class ControlHumedad extends Model
{

    protected $table = 'secado_nueces_control';


    protected $fillable = [
        'codigo', 'exportadora', 'exportadora_id', 'productor', 'productor_id', 'campo_id', 'campo', 'csg', 'especie', 'especie_id', 'variedad', 'variedad_id',
        'fecha_inicio', 'hora_inicio', 'fecha_termino', 'hora_termino', 'tipo_secador', 'secador', 'secador_id', 'cuartel', 'lote_verde', 'lote_seco', 'inspector',
        'planta', 'estado', 'estado_email', 'url', 'horas_secador',
    ];

    protected $dates = ['fecha_inicio', 'fecha_termino'];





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






     //Query Scope
     public function scopeSecador($query, $RequestSecador)
     {
         if($RequestSecador)
         return $query->where('secador_id', '=', $RequestSecador);
     }


     public function scopeVariedades($query, $RequestVariedades)
     {
         if($RequestVariedades)
         return $query->where('variedad_id', '=', $RequestVariedades);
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


     public function scopeCSG($query, $RequestCSG)
     {
         if($RequestCSG)
         return $query->where('csg', '=', $RequestCSG);
     }


     public function scopeCodigo($query, $RequestCodigo)
     {
         if($RequestCodigo)
         return $query->where('codigo', '=', $RequestCodigo);
     }







}
