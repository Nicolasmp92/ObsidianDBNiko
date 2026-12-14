<?php

namespace App\Models\Exportadoras;

use App\Models\Especies\Especie;
use Illuminate\Database\Eloquent\Model;

class ExportadoraEspecie extends Model
{

    protected $table = 'exportadoras_especies';


    protected $fillable = ['especie', 'especie_id', 'exportadora', 'exportadora_id', 'estado'];





    public function Exportadora()
    {

        return $this->belongsTo(Exportadora::class, 'exportadora_id');

    }


    public function Especie()
    {

        return $this->belongsTo(Especie::class, 'especie_id');

    }




    //Query Scope
    public function scopeEspecies($query, $RequestEspecies)
    {
        if($RequestEspecies)
        return $query->where('especie_id', '=', $RequestEspecies);
    }









}
