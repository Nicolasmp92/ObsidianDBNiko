<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Model;

class Planta extends Model
{
    protected $table = 'data_plantas';

    protected $fillable = ['nombre', 'procesos_recepcion', 'estado'];

}
