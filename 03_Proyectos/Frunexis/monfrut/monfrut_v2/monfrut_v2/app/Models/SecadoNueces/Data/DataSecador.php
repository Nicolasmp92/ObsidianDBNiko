<?php

namespace App\Models\SecadoNueces\Data;

use Illuminate\Database\Eloquent\Model;

class DataSecador extends Model
{


    protected $table = 'secado_nueces_secadores';


    protected $fillable = [

        'nombre', 'tipo_secador', 'estado',

    ];



}
