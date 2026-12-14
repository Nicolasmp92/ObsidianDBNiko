<?php

namespace App\Models\Sadema\CamaraMantencion;

use Illuminate\Database\Eloquent\Model;

class CamaraMantencion extends Model
{


    protected $table = 'sadema_camara_mantencion';


    protected $fillable = [

        //INFORMACION
        'codigo', 'temporada', 'fecha', 'hora_inicio', 'camara', 'operador_inicio', 'operador_termino', 'observaciones', 'estado',

    ];


    protected $dates = ['fecha'];





     //Query Scope
     public function scopeTemporadas($query, $RequestTemporadas)
     {
         if($RequestTemporadas)
         return $query->where('temporada', '=', $RequestTemporadas);
     }



     public function scopeCodigo($query, $RequestCodigo)
     {
         if($RequestCodigo)
         return $query->where('codigo', '=', $RequestCodigo);
     }



     public function scopeCamara($query, $RequestCamara)
     {
         if($RequestCamara)
         return $query->where('camara', '=', $RequestCamara);
     }









}
