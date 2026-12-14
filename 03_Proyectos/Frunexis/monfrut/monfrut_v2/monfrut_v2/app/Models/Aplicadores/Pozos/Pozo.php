<?php

namespace App\Models\Aplicadores\Pozos;

use Illuminate\Database\Eloquent\Model;

class Pozo extends Model
{


    protected $table = 'aplicadores_pozos';


    protected $fillable = [
        'nombre', 'capacidad', 'estado'
    ];




}
