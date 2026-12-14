<?php

namespace App\Models\Contramuestras\Dagen;

use Illuminate\Database\Eloquent\Model;

class DagenContramuestraImagen extends Model
{


    protected $table = 'contramuestras_dagen_imagenes';



    protected $fillable = [

        'imagenes', 'descripcion', 'contramuestra_id',

    ];


    //Relaciones
    public function Contramuestra()
    {
        return $this->belongsTo(DagenContramuestra::class, 'contramuestra_id');
    }



}
