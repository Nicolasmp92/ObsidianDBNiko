<?php

namespace App\Models\Especies;

use Illuminate\Database\Eloquent\Model;

class Especie extends Model
{
    protected $table = 'especies';


    protected $fillable = ['numero', 'nombre', 'estado'];



    //Query Scope
    public function scopeEspecies($query, $RequestEspecies)
    {
        if($RequestEspecies)
        return $query->where('id', '=', $RequestEspecies);
    }




}
