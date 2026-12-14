<?php

namespace App\Models\ControlPesos;

use App\Models\Especies\Especie;
use App\Models\Exportadoras\Exportadora;
use Illuminate\Database\Eloquent\Model;

class ControlPesoMuestra extends Model
{


    protected $table = 'controles_pesos_muestras';


    protected $fillable = [
    //INFO
    'fecha', 'turno', 'especie', 'especie_id', 'exportadora', 'exportadora_id', 'planta',

    'embalaje', 'embalaje_id', 'etiqueta', 'peso_std', 'tara_gramos',

    'hora', 'peso_neto_gramos', 'peso_bruto_gramos', 'peso_neto_kg', 'peso_bruto_kg', 'observaciones', 'proceso', 'numero', 'nota', 'control_peso_id'

    ];


    protected $dates = ['fecha'];



    public function Especie()
    {

        return $this->belongsTo(Especie::class, 'especie_id');

    }


    public function Exportadora()
    {

        return $this->belongsTo(Exportadora::class, 'exportadora_id');

    }


    public function Embalaje()
    {

        return $this->belongsTo(ControlPesoEmbalaje::class, 'embalaje_id');

    }




    public function Pesos()
    {

        return $this->belongsTo(ControlPeso::class, 'control_peso_id');

    }




    //QUERY SCOPE
    public function scopeEspecies($query, $RequestEspecies)
    {
        if($RequestEspecies)

        return $query->where('especie_id', '=', $RequestEspecies);
    }




    public function scopeExportadoras($query, $RequestExportadoras)
    {
        if($RequestExportadoras)

        return $query->where('exportadora_id', '=', $RequestExportadoras);
    }






}
