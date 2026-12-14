<?php

namespace App\Models\Exportadoras;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use Illuminate\Database\Eloquent\Model;

class ExportadoraVariedad extends Model
{


    protected $table = 'exportadoras_variedades';


    protected $fillable = ['especie', 'especie_id', 'variedad', 'variedad_id', 'exportadora', 'exportadora_id', 'estado'];





    public function Exportadora()
    {

        return $this->belongsTo(Exportadora::class, 'exportadora_id');

    }


    public function Especie()
    {

        return $this->belongsTo(Especie::class, 'especie_id');

    }


    public function Variedad()
    {

        return $this->belongsTo(Variedad::class, 'variedad_id');

    }



    //Query Scope
    public function scopeEspecies($query, $RequestEspecies)
    {
        if($RequestEspecies)
        return $query->where('especie_id', '=', $RequestEspecies);
    }



    public function scopeVariedades($query, $RequestVariedades)
    {
        if($RequestVariedades)
        return $query->where('variedad_id', '=', $RequestVariedades);
    }




}
