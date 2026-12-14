<?php

namespace App\Models\Contramuestras\Cerezas;

use Illuminate\Database\Eloquent\Model;

class CerezasContramuestraImagen extends Model
{


    protected $table = 'contramuestras_cerezas_imagenes';



    protected $fillable = [

        'imagenes', 'descripcion', 'contramuestra_id',

    ];


    //Relaciones
    public function Contramuestra()
    {
        return $this->belongsTo(CerezasContramuestra::class, 'contramuestra_id');
    }



}
