<?php

namespace App\Models\Manzana\Procesos;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;

class ManzanaProcesoImagen extends Model
{



    protected $table = 'manzana_procesos_imagenes';



    protected $fillable = [

        //Datos
        'imagenes', 'descripcion', 'proceso_id', 'embalaje_id',

    ];




    protected $dates = ['fecha_proceso'];




    public function Proceso()
    {
        return $this->belongsTo(ManzanaProceso::class, 'proceso_id');
    }






}
