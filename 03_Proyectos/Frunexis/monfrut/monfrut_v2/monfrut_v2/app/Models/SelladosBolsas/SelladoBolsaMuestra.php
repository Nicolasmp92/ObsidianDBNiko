<?php

namespace App\Models\SelladosBolsas;

use App\Models\Especies\Especie;
use App\Models\Exportadoras\Exportadora;
use Illuminate\Database\Eloquent\Model;

class SelladoBolsaMuestra extends Model
{


    protected $table = 'sellados_bolsas_muestras';


    protected $fillable = [
    //INFO
    'fecha', 'turno', 'especie', 'especie_id', 'exportadora', 'exportadora_id', 'planta',
    'embalaje', 'embalaje_id', 'etiqueta', 'peso_std', 'tipo_transporte',

    'hora', 'numero_selladora', 'calificacion', 'observaciones', 'numero', 'sellado_id'

    ];


    protected $dates = ['fecha'];



    public function Especie()
    {

        return $this->belongsTo(Especie::class, 'especie_id');

    }


    public function Exportadora()
    {

        return $this->belongsTo(Exportadora::class, 'exportadora_id');

    }


    public function Embalaje()
    {

        return $this->belongsTo(SelladoBolsaEmbalaje::class, 'embalaje_id');

    }




    public function Sellado()
    {

        return $this->belongsTo(SelladoBolsa::class, 'sellado_id');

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
