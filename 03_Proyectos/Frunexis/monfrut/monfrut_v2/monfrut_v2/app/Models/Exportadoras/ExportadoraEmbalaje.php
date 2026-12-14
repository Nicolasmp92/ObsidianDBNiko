<?php

namespace App\Models\Exportadoras;

use App\Models\Especies\Especie;
use Illuminate\Database\Eloquent\Model;

class ExportadoraEmbalaje extends Model
{

    protected $table = 'exportadoras_embalajes';


    protected $fillable = [
        'embalaje', 'envase', 'etiqueta', 'tipo', 'categoria', 'peso_std', 'estado', 'especie_id', 'especie', 'exportadora_id', 'exportadora',
    ];





    public function Exportadora()
    {

        return $this->belongsTo(Exportadora::class, 'exportadora_id');

    }

    public function Especie()
    {

        return $this->belongsTo(Especie::class, 'especie_id');

    }


}
