<?php

namespace App\Models\SecadoNueces\Data;

use Illuminate\Database\Eloquent\Model;

class DataRango extends Model
{

    protected $table = 'secado_nueces_rangos';


    protected $fillable = [
        'tipo_secador', 'tipo_medicion', 'rango_min', 'rango_max', 'calificacion', 'color', 'estado',
    ];



}
