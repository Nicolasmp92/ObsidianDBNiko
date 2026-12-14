<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contramuestras\Carozos\CarozosContramuestra;
use App\Models\Contramuestras\Cerezas\CerezasContramuestra;
use App\Models\Contramuestras\Dagen\DagenContramuestra;
use App\Models\Contramuestras\Manzanas\ManzanasContramuestra;
use App\Models\Contramuestras\Peras\PerasContramuestra;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;

class ApiContramuestrasController extends Controller
{


    //CONTRAMUESTRAS CEREZAS
    public function Cerezas()
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $cerezasContra   = CerezasContramuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

        return response()->json($cerezasContra);


    }



    //CONTRAMUESTRAS CAROZOS
    public function Carozos()
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $cerezasContra   = CarozosContramuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

        return response()->json($cerezasContra);


    }



    //CONTRAMUESTRAS DAGEN
    public function Dagen()
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $cerezasContra   = DagenContramuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

        return response()->json($cerezasContra);


    }






    //CONTRAMUESTRAS MANZANAS
    public function Manzanas()
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $cerezasContra   = ManzanasContramuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

        return response()->json($cerezasContra);


    }




    //CONTRAMUESTRAS PERAS
    public function Peras()
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $cerezasContra   = PerasContramuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

        return response()->json($cerezasContra);


    }








}
