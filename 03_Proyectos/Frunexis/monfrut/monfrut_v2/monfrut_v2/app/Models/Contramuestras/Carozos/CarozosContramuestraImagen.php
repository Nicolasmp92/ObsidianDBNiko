<?php

namespace App\Models\Contramuestras\Carozos;

use Illuminate\Database\Eloquent\Model;

class CarozosContramuestraImagen extends Model
{


    protected $table = 'contramuestras_carozos_imagenes';



    protected $fillable = [

        'imagenes', 'descripcion', 'contramuestra_id',

    ];


    //Relaciones
    public function Contramuestra()
    {
        return $this->belongsTo(CarozosContramuestra::class, 'contramuestra_id');
    }


}
