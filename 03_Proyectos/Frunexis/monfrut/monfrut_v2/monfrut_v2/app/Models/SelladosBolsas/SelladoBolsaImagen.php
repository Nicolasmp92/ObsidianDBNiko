<?php

namespace App\Models\SelladosBolsas;

use Illuminate\Database\Eloquent\Model;

class SelladoBolsaImagen extends Model
{


    protected $table = 'sellados_bolsas_imagenes';


    protected $fillable = [
        'imagenes', 'descripcion', 'embalaje_id', 'sellado_id'
    ];



    public function Sellado()
    {

        return $this->belongsTo(SelladoBolsa::class, 'sellado_id');

    }


    public function Embalaje()
    {

        return $this->belongsTo(SelladoBolsaEmbalaje::class, 'embalaje_id');

    }



}
