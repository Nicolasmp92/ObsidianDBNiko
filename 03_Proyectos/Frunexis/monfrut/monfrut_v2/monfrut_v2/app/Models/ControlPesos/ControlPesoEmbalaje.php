<?php

namespace App\Models\ControlPesos;

use Illuminate\Database\Eloquent\Model;

class ControlPesoEmbalaje extends Model
{


    protected $table = 'controles_pesos_embalajes';


    protected $fillable = [
    //INFO
    'fecha', 'turno', 'especie', 'especie_id', 'exportadora', 'exportadora_id', 'planta',

    'embalaje', 'embalaje_id', 'etiqueta', 'peso_std', 'tara_gramos', 'numero', 'control_peso_id'

    ];



    public function Pesos()
    {

        return $this->belongsTo(ControlPeso::class, 'control_peso_id');

    }


}
