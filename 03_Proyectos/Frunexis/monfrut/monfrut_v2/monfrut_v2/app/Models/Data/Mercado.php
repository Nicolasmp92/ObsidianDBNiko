<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Model;

class Mercado extends Model
{

    protected $table = 'data_mercados';

    protected $fillable = ['codigo', 'tipo', 'nombre', 'estado'];


}
