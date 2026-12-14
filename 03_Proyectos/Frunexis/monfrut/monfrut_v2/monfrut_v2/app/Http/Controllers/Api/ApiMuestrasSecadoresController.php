<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SecadoNueces\Control\ControlHumedadMuestra;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiMuestrasSecadoresController extends Controller
{



    //MUESTRAS SECADORES
    public function Index()
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $muestrasResult    = ControlHumedadMuestra::groupBy(
            'control_id', 'exportadora', 'csg', 'variedad', 'fecha_inicio', 'fecha_termino', 'tipo_secador', 'secador', 'secador_id',
            'lote_verde', 'estado', 'fecha_muestra', 'hora', 'tipo_muestra', 'humedad_arriba_cs', 'humedad_abajo_cs', 'humedad_promedio_cs',
            'humedad_semilla', 'calificacion',
            )
            ->where('estado', 'Activo')
            ->select([
                'control_id', 'exportadora', 'csg', 'variedad', 'fecha_inicio', 'fecha_termino', 'tipo_secador', 'secador', 'secador_id',
                'lote_verde', 'estado', 'fecha_muestra', 'hora', 'tipo_muestra', 'humedad_arriba_cs', 'humedad_abajo_cs', 'humedad_promedio_cs',
                'humedad_semilla', 'calificacion',
            ])
            ->orderBy('id', 'Desc')
            ->get();



        $muestras = ControlHumedadMuestra::whereBetween('fecha_inicio', [$fromDate, $toDate])->orderBy('id', 'Desc')->get();



        return response()->json($muestras);


    }




}
