<?php

namespace App\Models\Aplicadores\VerificacionAgua;

use Illuminate\Database\Eloquent\Model;

class VerificacionAguaMuestra extends Model
{



    protected $table = 'aplicadores_verificacion_aguas_muestras';



    protected $fillable = [

        //INFORMACION
        'codigo', 'temporada', 'fecha', 'exportadora_id', 'exportadora', 'productor_id', 'productor', 'campo_id', 'campo', 'csg', 'especie_id', 'especie',
        'variedad_id', 'variedad', 'verificador', 'turno',

        //MUESTRAS
        'fecha_muestra', 'punto', 'hora', 'ppm_cloro', 'temperatura', 'ppm_acido_peracetico', 'turbidez_ntu', 'ph', 'mv', 'accion_correctiva',
        'registro_id',

    ];


    protected $dates = ['fecha', 'fecha_muestra'];



    //Query Scope
    public function scopeExportadoras($query, $RequestExportadoras)
    {
        if($RequestExportadoras)
        return $query->where('exportadora_id', '=', $RequestExportadoras);
    }


    public function scopeProductores($query, $RequestProductores)
    {
        if($RequestProductores)
        return $query->where('productor_id', '=', $RequestProductores);
    }



    public function scopeCampos($query, $RequestCampos)
    {
        if($RequestCampos)
        return $query->where('campo_id', '=', $RequestCampos);
    }

    public function scopeCSG($query, $RequestCSG)
    {
        if($RequestCSG)
        return $query->where('csg', '=', $RequestCSG);
    }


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


    public function scopeCodigo($query, $RequestCodigo)
    {
        if($RequestCodigo)
        return $query->where('codigo', '=', $RequestCodigo);
    }



}
