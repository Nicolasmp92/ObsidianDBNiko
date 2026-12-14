<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Model;

class Nave extends Model
{

    protected $table = 'data_naves';

    protected $fillable = ['codigo', 'tipo', 'nombre', 'estado'];

}
