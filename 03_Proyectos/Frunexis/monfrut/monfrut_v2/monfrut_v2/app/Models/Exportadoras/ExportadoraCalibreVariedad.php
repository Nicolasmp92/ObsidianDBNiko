<?php

namespace App\Models\Exportadoras;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use Illuminate\Database\Eloquent\Model;

class ExportadoraCalibreVariedad extends Model
{

    protected $table = 'exportadoras_calibres_variedades';


    protected $fillable = [
        'nombre', 'serie', 'color', 'numero_orden', 'rango_min', 'rango_max', 'tipo_medicion', 'estado', 'especie_id', 'variedad_id', 'exportadora_id', 'precalibre'
    ];




    public function Especie()
    {

        return $this->belongsTo(Especie::class, 'especie_id');

    }


    public function Variedad()
    {

        return $this->belongsTo(Variedad::class, 'variedad_id');

    }



    public function Exportadora()
    {

        return $this->belongsTo(Exportadora::class, 'exportadora_id');

    }


}
