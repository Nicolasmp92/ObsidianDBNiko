<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dagen\Procesos\DagenProceso;
use App\Models\Dagen\Procesos\DagenProcesoDescarte;
use App\Models\Dagen\Procesos\DagenProcesoMuestra;
use App\Models\Dagen\Procesos\DagenProcesoPesoEnvases;
use App\Models\Dagen\Recepciones\DagenRecepcion;
use App\Models\Dagen\Recepciones\DagenRecepcionCalibre;
use App\Models\Dagen\Recepciones\DagenRecepcionFirmeza;
use App\Models\Dagen\Recepciones\DagenRecepcionMuestra;
use App\Models\Dagen\Recepciones\DagenRecepcionTemperatura;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;

class ApiDagenController extends Controller
{


     //RECEPCION DAGEN
     public function Index()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $recepciones   = DagenRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

         return response()->json($recepciones);


     }




     //RECEPCION DAGEN CALIBRES
     public function Calibres()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $calibres   = DagenRecepcionCalibre::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

         return response()->json($calibres);


     }






     //RECEPCION DAGEN FIRMEZAS
     public function Firmezas()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $firmezas   = DagenRecepcionFirmeza::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

         return response()->json($firmezas);


     }






     //RECEPCION DAGEN TEMPERATURAS
     public function Temperaturas()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $temperaturas   = DagenRecepcionTemperatura::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

         return response()->json($temperaturas);


     }




     //RECEPCION DAGEN MUESTRAS
     public function Muestras()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $muestras   = DagenRecepcionMuestra::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

         return response()->json($muestras);


     }










     //*************************************PROCESOS***************************************** */

     //PROCESOS DAGEN
     public function ProcesoIndex()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $procesos   = DagenProceso::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

         return response()->json($procesos);


     }




      //PROCESOS DAGEN DESCARTE
      public function ProcesoDescarte()
      {

          //Temporada
          $temporada          = UsoTemporada::find(1);
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;


          $descarte   = DagenProcesoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

          return response()->json($descarte);


      }




      //PROCESOS DAGEN MUESTRAS
      public function ProcesoMuestras()
      {

          //Temporada
          $temporada          = UsoTemporada::find(1);
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;


          $muestras   = DagenProcesoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

          return response()->json($muestras);


      }




      //PROCESOS DAGEN PESOS
      public function ProcesoPesos()
      {

          //Temporada
          $temporada          = UsoTemporada::find(1);
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;


          $pesos   = DagenProcesoPesoEnvases::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

          return response()->json($pesos);


      }



}
