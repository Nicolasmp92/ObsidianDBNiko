<?php

namespace App\Models\Despachos\Consolidados;

use Illuminate\Database\Eloquent\Model;

class NombreImagenDespacho extends Model
{
    protected $table = 'despachos_consolidados_nombre_imagenes';

    protected $fillable = ['nombre', 'estado'];

}
