<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hidrocooler\HidrocoolerDetalle;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;

class ApiHidrocooler extends Controller
{


    //INDEX HIDROCOOLER
    public function Index()
    {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $hidrocooler   = HidrocoolerDetalle::whereBetween('fecha', [$fromDate, $toDate])->get();



         return response()->json($hidrocooler);

    }





}
