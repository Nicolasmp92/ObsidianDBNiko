<?php

namespace App\Models\Contramuestras\Peras;

use Illuminate\Database\Eloquent\Model;

class PerasContramuestraImagen extends Model
{


    protected $table = 'contramuestras_peras_imagenes';



    protected $fillable = [

        'imagenes', 'descripcion', 'contramuestra_id',

    ];


    //Relaciones
    public function Contramuestra()
    {
        return $this->belongsTo(PerasContramuestra::class, 'contramuestra_id');
    }


}
