<?php

namespace App\Models\Exportadoras;

use App\Models\Especies\Especie;
use Illuminate\Database\Eloquent\Model;

class ExportadoraCalibreEspecie extends Model
{

    protected $table = 'exportadoras_calibres_especies';


    protected $fillable = [
        'nombre', 'serie', 'color', 'numero_orden', 'rango_min', 'rango_max', 'tipo_medicion', 'especie_id', 'exportadora_id', 'precalibre', 'estado'
    ];




    public function Especie()
    {

        return $this->belongsTo(Especie::class, 'especie_id');

    }


    public function Exportadora()
    {

        return $this->belongsTo(Exportadora::class, 'exportadora_id');

    }




}
