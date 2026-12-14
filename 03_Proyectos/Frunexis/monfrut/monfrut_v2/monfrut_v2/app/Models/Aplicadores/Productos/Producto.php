<?php

namespace App\Models\Aplicadores\Productos;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{

    protected $table = 'aplicadores_productos';


    protected $fillable = [
        'nombre', 'unidad_medida', 'estado'
    ];


}
