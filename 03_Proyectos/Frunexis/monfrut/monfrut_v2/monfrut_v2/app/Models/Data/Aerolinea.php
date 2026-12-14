<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Model;

class Aerolinea extends Model
{

    protected $table = 'data_aerolineas';

    protected $fillable = ['codigo', 'tipo', 'nombre', 'estado'];


}
