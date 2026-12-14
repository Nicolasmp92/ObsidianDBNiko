<?php

namespace App\Models\Nueces\Recepciones;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;



class NuecesRecepcionImagen extends Model
{


    protected $table = 'nueces_recepciones_imagenes';

    protected $fillable = [

    //Imagenes
    'numero', 'imagenes', 'descripcion', 'recepcion_id',

    ];


    protected $dates = ['fecha_inspeccion'];





    public function Recepcion()
    {
        return $this->belongsTo(NuecesRecepcion::class, 'recepcion_id');
    }







}
