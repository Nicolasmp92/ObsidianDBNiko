<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Despachos\Consolidados\ConsolidadoDespacho;
use App\Models\Despachos\Consolidados\PlanoEstiba;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;

class ApiDespachosController extends Controller
{


    //INDEX DESPACHOS
    public function Index()
    {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $despachos   = ConsolidadoDespacho::whereBetween('fecha', [$fromDate, $toDate])->get();

         return response()->json($despachos);



    }






    //INDEX ESTIBAS
    public function Estibas()
    {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $estibas   = PlanoEstiba::whereBetween('fecha', [$fromDate, $toDate])->get();

         return response()->json($estibas);



    }





}
