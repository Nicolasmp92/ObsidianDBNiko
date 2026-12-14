<?php

namespace App\Models\Especies;

use Illuminate\Database\Eloquent\Model;

class Calibre extends Model
{
    protected $table = 'especies_calibres';


    protected $fillable = ['nombre', 'serie', 'color', 'numero_orden', 'rango_min', 'rango_max', 'tipo_medicion', 'estado', 'especie_id'];


    public function Especie()
    {
        return $this->belongsTo(Especie::class, 'especie_id');
    }


}
