<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Model;

class Naviera extends Model
{
    protected $table = 'data_navieras';

    protected $fillable = ['codigo', 'tipo', 'nombre', 'estado'];

}
