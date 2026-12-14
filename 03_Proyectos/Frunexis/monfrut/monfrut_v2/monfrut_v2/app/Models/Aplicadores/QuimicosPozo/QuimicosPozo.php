<?php

namespace App\Models\Aplicadores\QuimicosPozo;

use Illuminate\Database\Eloquent\Model;

class QuimicosPozo extends Model
{


    protected $table = 'aplicadores_quimicos_pozos';



    protected $fillable = [

         //INFORMACION
         'codigo', 'temporada', 'fecha', 'cant_agua_pozo', 'nombre_maquina', 'nombre_pozo', 'pozo_id', 'capacidad_pozo', 'aplicador', 'turno',
         'observaciones', 'estado',

    ];


    protected $dates = ['fecha'];



    //Query Scope
    public function scopeCodigo($query, $RequestCodigo)
    {
        if($RequestCodigo)
        return $query->where('codigo', '=', $RequestCodigo);
    }

    public function scopePozos($query, $RequestPozos)
    {
        if($RequestPozos)
        return $query->where('nombre_pozo', '=', $RequestPozos);
    }


     //Query Scope
     public function scopeMaquinas($query, $RequestMaquinas)
     {
         if($RequestMaquinas)
         return $query->where('nombre_maquina', '=', $RequestMaquinas);
     }






}
