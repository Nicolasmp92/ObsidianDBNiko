<?php

namespace App\Models\ControlPesos;

use App\Models\Especies\Especie;
use App\Models\Exportadoras\Exportadora;
use Illuminate\Database\Eloquent\Model;

class ControlPeso extends Model
{

    protected $table = 'controles_pesos';


    protected $fillable = ['fecha', 'turno', 'especie', 'especie_id', 'exportadora', 'exportadora_id', 'planta'];



    protected $dates = ['fecha'];


    public function Especie()
    {

        return $this->belongsTo(Especie::class, 'especie_id');

    }


    public function Exportadora()
    {

        return $this->belongsTo(Exportadora::class, 'exportadora_id');

    }








    //QUERY SCOPE
    public function scopeEspecies($query, $RequestEspecies)
    {
        if($RequestEspecies)

        return $query->where('especie_id', '=', $RequestEspecies);
    }


    public function scopeExportadoras($query, $RequestExportadoras)
    {
        if($RequestExportadoras)

        return $query->where('exportadora_id', '=', $RequestExportadoras);
    }


}
