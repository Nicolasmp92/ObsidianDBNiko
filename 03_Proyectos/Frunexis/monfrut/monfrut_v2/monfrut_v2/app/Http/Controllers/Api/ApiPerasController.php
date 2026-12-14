<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Peras\Procesos\PerasProceso;
use App\Models\Peras\Procesos\PerasProcesoDescarte;
use App\Models\Peras\Procesos\PerasProcesoMuestra;
use App\Models\Peras\Procesos\PerasProcesoPesosEnvases;
use App\Models\Peras\Recepciones\PerasRecepcion;
use App\Models\Peras\Recepciones\PerasRecepcionCalibre;
use App\Models\Peras\Recepciones\PerasRecepcionFirmeza;
use App\Models\Peras\Recepciones\PerasRecepcionMuestra;
use App\Models\Peras\Recepciones\PerasRecepcionTemperatura;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;

class ApiPerasController extends Controller
{



     //RECEPCION CAROZOS
     public function Index()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $recepciones   = PerasRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

         return response()->json($recepciones);


     }





     //RECEPCION CAROZOS CALIBRES
     public function Calibres()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $calibres   = PerasRecepcionCalibre::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

         return response()->json($calibres);


     }



     //RECEPCION CAROZOS FIRMEZAS
     public function Firmezas()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $firmezas   = PerasRecepcionFirmeza::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

         return response()->json($firmezas);


     }




     //RECEPCION CAROZOS TEMPERATURAS
     public function Temperaturas()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $temperaturas   = PerasRecepcionTemperatura::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

         return response()->json($temperaturas);


     }




     //RECEPCION CAROZOS MUESTRAS
     public function Muestras()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $muestras   = PerasRecepcionMuestra::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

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


         $procesos   = PerasProceso::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

         return response()->json($procesos);


     }




      //PROCESOS CAROZOS DESCARTE
      public function ProcesoDescarte()
      {

          //Temporada
          $temporada          = UsoTemporada::find(1);
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;


          $descarte   = PerasProcesoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

          return response()->json($descarte);


      }




      //PROCESOS CAROZOS MUESTRAS
      public function ProcesoMuestras()
      {

          //Temporada
          $temporada          = UsoTemporada::find(1);
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;


          $muestras   = PerasProcesoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

          return response()->json($muestras);


      }




      //PROCESOS CAROZOS PESOS
      public function ProcesoPesos()
      {

          //Temporada
          $temporada          = UsoTemporada::find(1);
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;


          $pesos   = PerasProcesoPesosEnvases::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

          return response()->json($pesos);


      }










}
