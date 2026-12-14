<?php

namespace App\Models\Hidrocooler;


use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use Illuminate\Database\Eloquent\Model;




class HidrocoolerDetalle extends Model
{


    protected $table = 'hidrocooler_detalles';


    protected $fillable = [
        'temporada', 'fecha', 'responsable', 'fecha_revision', 'turno',

        'exportadora', 'exportadora_id', 'lote', 'especie', 'especie_id', 'variedad', 'variedad_id', 'hora_recepcion', 'hora_inicio', 'velocidad_cadena',
        'tiempo', 'temp_agua', 'temp_pulpa_entrada', 'temp_pulpa_salida_alto', 'temp_pulpa_salida_medio', 'temp_pulpa_salida_bajo', 'cloro_ppm',
        'cloro_ph', 'cloro_mv', 'turbidez_ntu', 'accion_correctiva',
        'registro_id',

    ];


    protected $dates = ['fecha', 'fecha_revision'];



    //Relaciones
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


    public function Registro()
    {
        return $this->belongsTo(Hidrocooler::class, 'registro_id');
    }




    //Query Scope
    public function scopeTemporadas($query, $RequestTemporadas)
    {
        if($RequestTemporadas)
        return $query->where('temporada', '=', $RequestTemporadas);
    }


    public function scopeExportadoras($query, $RequestExportadoras)
    {
        if($RequestExportadoras)
        return $query->where('exportadora_id', '=', $RequestExportadoras);
    }


    public function scopeVariedad($query, $RequestVariedades)
    {
        if($RequestVariedades)
        return $query->where('variedad_id', '=', $RequestVariedades);
    }


    public function scopeLote($query, $RequestLote)
    {
        if($RequestLote)
        return $query->where('lote', '=', $RequestLote);
    }





}
