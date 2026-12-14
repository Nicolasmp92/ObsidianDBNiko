<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Nueces\Ensacado\NuecesEnsacado;
use App\Models\Nueces\Ensacado\NuecesEnsacadoAnalisisSemilla;
use App\Models\Nueces\Ensacado\NuecesEnsacadoDescarte;
use App\Models\Nueces\Ensacado\NuecesEnsacadoMuestra;
use App\Models\Nueces\Ensacado\NuecesEnsacadoPesosEnvases;
use App\Models\Nueces\PreEmbarque\NuecesPreEmbarqueMuestra;
use App\Models\Nueces\Recepciones\NuecesRecepcion;
use App\Models\Nueces\Recepciones\NuecesRecepcionMuestra;
use App\Models\SecadoNueces\Control\ControlHumedad;
use App\Models\SecadoNueces\Control\ControlHumedadMuestra;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;

class ApiNuecesController extends Controller
{


     //RECEPCION CAROZOS
     public function Index()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $recepciones   = NuecesRecepcion::whereBetween('fecha_inspeccion', [$fromDate, $toDate])->get();

         return response()->json($recepciones);


     }





     //RECEPCION CAROZOS MUESTRAS
     public function Muestras()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $muestras   = NuecesRecepcionMuestra::whereBetween('fecha_inspeccion', [$fromDate, $toDate])->get();

         return response()->json($muestras);


     }





    //*************************************PROCESOS***************************************** */

     //PROCESOS
     public function ProcesoIndex()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $procesos   = NuecesEnsacado::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

         return response()->json($procesos);


     }




      //PROCESOS  DESCARTE
      public function ProcesoDescarte()
      {

          //Temporada
          $temporada          = UsoTemporada::find(1);
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;


          $descarte   = NuecesEnsacadoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

          return response()->json($descarte);


      }




      //PROCESOS  MUESTRAS
      public function ProcesoMuestras()
      {

          //Temporada
          $temporada          = UsoTemporada::find(1);
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;


          $muestras   = NuecesEnsacadoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

          return response()->json($muestras);


      }




      //PROCESOS  PESOS
      public function ProcesoPesos()
      {

          //Temporada
          $temporada          = UsoTemporada::find(1);
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;


          $pesos   = NuecesEnsacadoPesosEnvases::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

          return response()->json($pesos);


      }





      //ANALISIS SEMILLAS
      public function AnalisisSemilla()
      {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $semillas   = NuecesEnsacadoAnalisisSemilla::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

         return response()->json($semillas);


      }











    //*************************************SECADOS***************************************** */

     //PROCESOS
     public function SecadosIndex()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $procesos   = ControlHumedad::whereBetween('fecha_inicio', [$fromDate, $toDate])->get();

         return response()->json($procesos);


     }




      //PROCESOS  MUESTRAS
      public function SecadosMuestras()
      {

          //Temporada
          $temporada          = UsoTemporada::find(1);
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;


          $muestras   = ControlHumedadMuestra::whereBetween('fecha_inicio', [$fromDate, $toDate])->get();

          return response()->json($muestras);


      }








    //*************************************PRE EMBARQUES***************************************** */
     //PRE EMBARQUES
     public function PreEmbarques()
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         $preEmbarques   = NuecesPreEmbarqueMuestra::whereBetween('fecha', [$fromDate, $toDate])->get();



         return response()->json($preEmbarques);


     }














}
