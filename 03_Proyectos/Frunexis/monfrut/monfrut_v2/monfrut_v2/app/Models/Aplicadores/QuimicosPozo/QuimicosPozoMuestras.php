<?php

namespace App\Models\Aplicadores\QuimicosPozo;

use Illuminate\Database\Eloquent\Model;

class QuimicosPozoMuestras extends Model
{


    protected $table = 'aplicadores_quimicos_pozos_muestras';



    protected $fillable = [

         //INFORMACION
         'codigo', 'temporada', 'fecha', 'cant_agua_pozo', 'nombre_maquina', 'nombre_pozo', 'pozo_id', 'capacidad_pozo', 'aplicador', 'turno',


         //MUESTRAS
        'fecha_muestra', 'hora', 'exportadora_id', 'exportadora', 'productor_id', 'productor', 'campo_id', 'campo', 'csg', 'especie_id', 'especie',
        'variedad_id', 'variedad', 'producto', 'producto_id', 'producto_especie_id', 'unidad_medida', 'rango_min', 'rango_max', 'dosis_aplicada', 'calificacion',
        'accion_correctiva', 'registro_id',

    ];



    protected $dates = ['fecha', 'fecha_muestra'];





     //Query Scope
     public function scopePozos($query, $RequestPozos)
     {
         if($RequestPozos)
         return $query->where('pozo_id', '=', $RequestPozos);
     }


    //Query Scope
    public function scopeMaquinas($query, $RequestMaquinas)
    {
        if($RequestMaquinas)
        return $query->where('nombre_maquina', '=', $RequestMaquinas);
    }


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


     public function scoEspecies($query, $RequestEspecies)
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



     public function scopeProducto($query, $RequestProducto)
     {
         if($RequestProducto)
         return $query->where('producto_id', '=', $RequestProducto);
     }












}
