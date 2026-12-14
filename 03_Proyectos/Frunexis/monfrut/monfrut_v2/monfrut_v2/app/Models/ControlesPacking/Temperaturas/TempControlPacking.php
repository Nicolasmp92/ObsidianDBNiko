<?php

namespace App\Models\ControlesPacking\Temperaturas;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;

class TempControlPacking extends Model
{

    protected $table = 'temperaturas_control_packing';


    protected $fillable = [
    'fecha', 'especie_id', 'especie', 'exportadora_id', 'exportadora', 'csg', 'campo', 'campo_id', 'productor_id', 'productor', 'variedad_id', 'variedad',
    'hora', 'lote',
    'temp_ambiente_packing', 'temp_agua_vaciado', 'temp_agua_corta_pedicelo', 'temp_agua_fungicida', 'temp_pulpa_trypack_1', 'temp_pulpa_trypack_2', 'temp_pulpa_trypack_3',
    'temp_pulpa_trypack_4', 'temp_pulpa_trypack_5', 'temp_pulpa_trypack_6'. 'temp_pulpa_sellado_1', 'temp_pulpa_sellado_2', 'temp_pulpa_sellado_3', 'temp_pulpa_sellado_4',
    'temp_pulpa_sellado_5', 'temp_ambiente_sellado', 'temp_ambiente_paletizado', 'humedad_relativa_paletizado', 'temp_pulpa_paletizado_1', 'temp_pulpa_paletizado_2',
    'observaciones', 'planta',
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
