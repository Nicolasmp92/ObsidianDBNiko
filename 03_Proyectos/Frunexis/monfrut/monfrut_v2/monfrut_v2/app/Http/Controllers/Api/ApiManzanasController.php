<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Manzana\Procesos\ManzanaProceso;
use App\Models\Manzana\Procesos\ManzanaProcesoDescarte;
use App\Models\Manzana\Procesos\ManzanaProcesoMuestra;
use App\Models\Manzana\Procesos\ManzanaProcesoPesosEnvases;
use App\Models\Manzana\Recepciones\ManzanaRecepcion;
use App\Models\Manzana\Recepciones\ManzanaRecepcionCalibre;
use App\Models\Manzana\Recepciones\ManzanaRecepcionFirmeza;
use App\Models\Manzana\Recepciones\ManzanaRecepcionMuestra;
use App\Models\Manzana\Recepciones\ManzanaRecepcionTemperatura;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;

class ApiManzanasController extends Controller
{


    //RECEPCION CAROZOS
    public function Index()
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $recepciones   = ManzanaRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

        return response()->json($recepciones);


    }





    //RECEPCION CAROZOS CALIBRES
    public function Calibres()
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $calibres   = ManzanaRecepcionCalibre::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

        return response()->json($calibres);


    }



    //RECEPCION CAROZOS FIRMEZAS
    public function Firmezas()
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $firmezas   = ManzanaRecepcionFirmeza::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

        return response()->json($firmezas);


    }




    //RECEPCION CAROZOS TEMPERATURAS
    public function Temperaturas()
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $temperaturas   = ManzanaRecepcionTemperatura::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

        return response()->json($temperaturas);


    }




    //RECEPCION CAROZOS MUESTRAS
    public function Muestras()
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $muestras   = ManzanaRecepcionMuestra::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

        return response()->json($muestras);


    }










    //*************************************PROCESOS***************************************** */

    //PROCESOS CAROZOS
    public function ProcesoIndex()
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $procesos   = ManzanaProceso::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

        return response()->json($procesos);


    }




     //PROCESOS CAROZOS DESCARTE
     public function ProcesoDescarte()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $descarte   = ManzanaProcesoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

         return response()->json($descarte);


     }




     //PROCESOS CAROZOS MUESTRAS
     public function ProcesoMuestras()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $muestras   = ManzanaProcesoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

         return response()->json($muestras);


     }




     //PROCESOS CAROZOS PESOS
     public function ProcesoPesos()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $pesos   = ManzanaProcesoPesosEnvases::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

         return response()->json($pesos);


     }








}
