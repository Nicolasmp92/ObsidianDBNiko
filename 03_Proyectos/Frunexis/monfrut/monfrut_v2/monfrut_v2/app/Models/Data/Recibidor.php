<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Model;

class Recibidor extends Model
{

    protected $table = 'data_recibidores';

    protected $fillable = ['codigo', 'tipo', 'nombre', 'estado'];

}
