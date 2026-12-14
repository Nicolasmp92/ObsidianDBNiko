<?php

namespace App\Models\Despachos\Consolidados;

use Illuminate\Database\Eloquent\Model;

class ImagenesConsolidado extends Model
{

    protected $table = 'despachos_consolidados_imagenes';



    protected $fillable = [
        'imagenes', 'descripcion', 'consolidado_id'
    ];


    public function Consolidado()
    {

        return $this->belongsTo(ConsolidadoDespacho::class, 'consolidado_id');

    }



}
