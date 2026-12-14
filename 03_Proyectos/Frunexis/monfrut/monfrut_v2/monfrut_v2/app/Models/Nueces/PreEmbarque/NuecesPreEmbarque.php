<?php

namespace App\Models\Nueces\PreEmbarque;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use Illuminate\Database\Eloquent\Model;

class NuecesPreEmbarque extends Model
{

     protected $table = 'nueces_pre_embarques';

     protected $fillable = [

        //INFO
        'codigo', 'fecha', 'exportadora', 'exportadora_id', 'orden', 'especie', 'especie_id', 'variedad', 'variedad_id', 'contenedor', 'fecha_despacho',
        'nave', 'planta', 'responsable', 'verificacion', 'estado', 'estado_email', 'url',

     ];


     protected $dates = ['fecha', 'fecha_despacho'];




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



    //Query Scope
    public function scopeExportadoras($query, $RequestExportadoras)
    {
        if($RequestExportadoras)
        return $query->where('exportadora_id', '=', $RequestExportadoras);
    }


    public function scopeVariedades($query, $RequestVariedades)
    {
        if($RequestVariedades)
        return $query->where('variedad_id', '=', $RequestVariedades);
    }



    public function scopeContenedores($query, $RequestContenedores)
    {
        if($RequestContenedores)
        return $query->where('contenedor', '=', $RequestContenedores);
    }



    public function scopeNaves($query, $RequestNaves)
    {
        if($RequestNaves)
        return $query->where('nave', '=', $RequestNaves);
    }






}
