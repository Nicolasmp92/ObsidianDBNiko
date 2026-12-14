<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Model;

class PuertoOrigen extends Model
{

    protected $table = 'data_puertos_origenes';

    protected $fillable = ['codigo', 'tipo', 'nombre', 'estado'];


}
