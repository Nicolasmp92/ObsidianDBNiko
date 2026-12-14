<?php

namespace App\Models\Especies;

use Illuminate\Database\Eloquent\Model;

class Variedad extends Model
{
    protected $table = 'especies_variedades';


    protected $fillable = ['nombre', 'estado', 'especie_id'];


    public function Especie()
    {
        return $this->belongsTo(Especie::class, 'especie_id');
    }



}
