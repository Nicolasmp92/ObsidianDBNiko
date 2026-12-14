<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carozos\Procesos\CarozosProceso;
use App\Models\Carozos\Procesos\CarozosProcesoDescarte;
use App\Models\Carozos\Procesos\CarozosProcesoMuestra;
use App\Models\Carozos\Procesos\CarozosProcesoPesosEnvases;
use App\Models\Carozos\Recepciones\CarozosRecepcion;
use App\Models\Carozos\Recepciones\CarozosRecepcionCalibre;
use App\Models\Carozos\Recepciones\CarozosRecepcionFirmeza;
use App\Models\Carozos\Recepciones\CarozosRecepcionMuestra;
use App\Models\Carozos\Recepciones\CarozosRecepcionTemperatura;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;

class ApiCarozosController extends Controller
{


     //RECEPCION CAROZOS
     public function Index()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $recepciones   = CarozosRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

         return response()->json($recepciones);


     }





     //RECEPCION CAROZOS CALIBRES
     public function Calibres()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $calibres   = CarozosRecepcionCalibre::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

         return response()->json($calibres);


     }



     //RECEPCION CAROZOS FIRMEZAS
     public function Firmezas()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $firmezas   = CarozosRecepcionFirmeza::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

         return response()->json($firmezas);


     }




     //RECEPCION CAROZOS TEMPERATURAS
     public function Temperaturas()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $temperaturas   = CarozosRecepcionTemperatura::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

         return response()->json($temperaturas);


     }




     //RECEPCION CAROZOS MUESTRAS
     public function Muestras()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $muestras   = CarozosRecepcionMuestra::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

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


         $procesos   = CarozosProceso::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

         return response()->json($procesos);


     }




      //PROCESOS CAROZOS DESCARTE
      public function ProcesoDescarte()
      {

          //Temporada
          $temporada          = UsoTemporada::find(1);
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;


          $descarte   = CarozosProcesoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

          return response()->json($descarte);


      }




      //PROCESOS CAROZOS MUESTRAS
      public function ProcesoMuestras()
      {

          //Temporada
          $temporada          = UsoTemporada::find(1);
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;


          $muestras   = CarozosProcesoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

          return response()->json($muestras);


      }




      //PROCESOS CAROZOS PESOS
      public function ProcesoPesos()
      {

          //Temporada
          $temporada          = UsoTemporada::find(1);
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;


          $pesos   = CarozosProcesoPesosEnvases::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

          return response()->json($pesos);


      }



}
