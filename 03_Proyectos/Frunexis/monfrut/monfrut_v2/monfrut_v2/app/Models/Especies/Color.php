<?php


namespace App\Models\Especies;

use Illuminate\Database\Eloquent\Model;


class Color extends Model
{


    protected $table = 'especies_colores';


    protected $fillable = ['nombre', 'numero_color', 'numero_orden', 'estado', 'especie_id'];



    public function Especie()
    {

        return $this->belongsTo(Especie::class, 'especie_id');
    }







}

