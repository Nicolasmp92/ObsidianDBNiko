<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Model;

class PaisDestino extends Model
{

    protected $table = 'data_pais_destinos';

    protected $fillable = ['codigo', 'tipo', 'nombre', 'estado'];

}
