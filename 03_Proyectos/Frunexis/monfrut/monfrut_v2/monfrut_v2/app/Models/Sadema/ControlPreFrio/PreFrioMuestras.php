<?php

namespace App\Models\Sadema\ControlPreFrio;

use App\Models\Especies\Especie;
use Illuminate\Database\Eloquent\Model;

class PreFrioMuestras extends Model
{


    protected $table = 'sadema_prefrios_muestras';


    protected $fillable = [

        //INFORMACION
        'codigo', 'temporada', 'fecha', 'especie', 'especie_id', 'tipo_embalaje', 'tipo_ingreso', 'cant_pallets', 'cant_bins', 'hora_inicio', 'hora_inversion_1',
        'hora_reanudacion_1', 'hora_termino', 'numero_prefrio', 'hora_inversion_2', 'hora_reanudacion_2', 'operador_inicio', 'operador_termino', 'fecha_termino',
        'horas_activo',

         //MUESTRAS PRE FRIO
         'tipo_transito', 'orientacion', 'posicion', 'hora_muestra', 'folio', 'temp_exterior_tunel', 'temp_interior_tunel', 'observaciones_muestra',
         'registro_id',

    ];


    protected $dates = ['fecha', 'fecha_termino'];




    //RELACIONES
    public function Especie()
    {
        return $this->belongsTo(Especie::class, 'especie_id');
    }


    public function Registro()
    {
        return $this->belongsTo(PreFrio::class, 'registro_id');
    }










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



     public function scopePreFrio($query, $RequestPreFrio)
     {
         if($RequestPreFrio)
         return $query->where('numero_prefrio', '=', $RequestPreFrio);
     }


     public function scopeEspecie($query, $RequestEspecie)
     {
         if($RequestEspecie)
         return $query->where('especie_id', '=', $RequestEspecie);
     }




}
