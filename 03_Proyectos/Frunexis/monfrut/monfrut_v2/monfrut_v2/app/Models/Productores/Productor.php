<?php

namespace App\Models\Productores;

use App\Models\Exportadoras\Exportadora;
use Illuminate\Database\Eloquent\Model;

class Productor extends Model
{

    protected $table = 'productores';


    protected $fillable = ['razon_social', 'rut', 'direccion', 'comuna', 'provincia', 'region', 'persona_contacto',

    'email_contacto', 'telefono_contacto', 'nota_segregacion', 'estado', 'exportadora_id', 'id_cliente',

    ];




    public function Exportadora()
    {

        return $this->belongsTo(Exportadora::class, 'exportadora_id');

    }










    //QUERY SCOPE
    public function scopeExportadora($query, $Requestexport)
    {
        if($Requestexport)

        return $query->where('exportadora_id', '=', $Requestexport);
    }



    public function scopeProductor($query, $Requestproductor)
    {

        if($Requestproductor)

        return $query->where('id', '=', $Requestproductor);
    }


}
