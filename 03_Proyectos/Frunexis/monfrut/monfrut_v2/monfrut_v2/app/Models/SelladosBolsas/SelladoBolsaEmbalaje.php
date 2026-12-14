<?php

namespace App\Models\SelladosBolsas;

use Illuminate\Database\Eloquent\Model;

class SelladoBolsaEmbalaje extends Model
{


    protected $table = 'sellados_bolsas_embalajes';


    protected $fillable = [
    //INFO
    'fecha', 'turno', 'especie', 'especie_id', 'exportadora', 'exportadora_id', 'planta',
    'embalaje', 'embalaje_id', 'etiqueta', 'peso_std', 'tipo_transporte',
    'numero', 'sellado_id'
    ];



    public function Sellado()
    {

        return $this->belongsTo(SelladoBolsa::class, 'sellado_id');

    }



}
