<?php

namespace App\Models\Aplicadores\Productos;

use Illuminate\Database\Eloquent\Model;

class ProductoEspecie extends Model
{


    protected $table = 'aplicadores_productos_especies';


    protected $fillable = [
        'nombre', 'unidad_medida', 'rango_min', 'rango_max', 'especie', 'especie_id', 'producto_id', 'estado'
    ];




}
