<?php

namespace App\Models\Contramuestras\Manzanas;

use Illuminate\Database\Eloquent\Model;

class ManzanasContramuestraImagen extends Model
{


    protected $table = 'contramuestras_manzanas_imagenes';



    protected $fillable = [

        'imagenes', 'descripcion', 'contramuestra_id',

    ];


    //Relaciones
    public function Contramuestra()
    {
        return $this->belongsTo(ManzanasContramuestra::class, 'contramuestra_id');
    }



}
