<?php

namespace App\Models\ControlesPacking\Temperaturas;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;

class TempHidrocooler extends Model
{
    protected $table = 'temperaturas_hidrocoolers';


    protected $fillable = [

    'fecha', 'exportadora_id', 'exportadora', 'productor_id', 'productor', 'csg', 'campo', 'campo_id', 'lote', 'especie_id', 'especie', 'variedad_id', 'variedad',
    'hora_recepcion', 'hora_hidrocooler', 'temperatura_agua', 'pulpa_ingreso_1','pulpa_ingreso_2', 'pulpa_ingreso_3', 'pulpa_salida_1', 'pulpa_salida_2',
    'pulpa_salida_3', 'tiempo_hidro', 'velocidad_cadena', 'observaciones', 'planta',

    ];


    protected $dates = ['fecha'];



    public function Especie()
    {

        return $this->belongsTo(Especie::class, 'especie_id');

    }


    public function Variedad()
    {

        return $this->belongsTo(Variedad::class, 'variedad_id');

    }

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




    //Query Scope
    public function scopeEspecies($query, $RequestEspecies)
    {
        if($RequestEspecies)
        return $query->where('especie_id', '=', $RequestEspecies);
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






}
