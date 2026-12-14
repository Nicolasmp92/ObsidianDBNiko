<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cerezas\Procesos\CerezasProceso;
use App\Models\Cerezas\Procesos\CerezasProcesoDescarte;
use App\Models\Cerezas\Procesos\CerezasProcesoMuestra;
use App\Models\Cerezas\Procesos\CerezasProcesoPesosEnvase;
use App\Models\Cerezas\Recepciones\CerezasRecepcion;
use App\Models\Cerezas\Recepciones\CerezasRecepcionBrix;
use App\Models\Cerezas\Recepciones\CerezasRecepcionCalibre;
use App\Models\Cerezas\Recepciones\CerezasRecepcionColor;
use App\Models\Cerezas\Recepciones\CerezasRecepcionFirmeza;
use App\Models\Cerezas\Recepciones\CerezasRecepcionMuestra;
use App\Models\Cerezas\Recepciones\CerezasRecepcionTemperatura;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;

class ApiCerezasController extends Controller
{


        //RECEPCION CEREZAS
        public function Index()
        {

            //Temporada
            $temporada          = UsoTemporada::find(1);
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;


            $recepciones   = CerezasRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

            return response()->json($recepciones);


        }




        //RECEPCION CEREZAS BRIX
        public function Brix()
        {

            //Temporada
            $temporada          = UsoTemporada::find(1);
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;


            $brix   = CerezasRecepcionBrix::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

            return response()->json($brix);


        }



        //RECEPCION CEREZAS CALIBRES
        public function Calibres()
        {

            //Temporada
            $temporada          = UsoTemporada::find(1);
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;


            $calibres   = CerezasRecepcionCalibre::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

            return response()->json($calibres);


        }



        //RECEPCION CEREZAS COLORES
        public function Colores()
        {

            //Temporada
            $temporada          = UsoTemporada::find(1);
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;


            $colores   = CerezasRecepcionColor::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

            return response()->json($colores);


        }



        //RECEPCION CEREZAS FIRMEZAS
        public function Firmezas()
        {

            //Temporada
            $temporada          = UsoTemporada::find(1);
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;


            $firmezas   = CerezasRecepcionFirmeza::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

            return response()->json($firmezas);


        }




        //RECEPCION CEREZAS TEMPERATURAS
        public function Temperaturas()
        {

            //Temporada
            $temporada          = UsoTemporada::find(1);
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;


            $temperaturas   = CerezasRecepcionTemperatura::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

            return response()->json($temperaturas);


        }




        //RECEPCION CEREZAS MUESTRAS
        public function Muestras()
        {

            //Temporada
            $temporada          = UsoTemporada::find(1);
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;


            $muestras   = CerezasRecepcionMuestra::whereBetween('fecha_recepcion', [$fromDate, $toDate])->get();

            return response()->json($muestras);


        }










        //*************************************PROCESOS***************************************** */

        //PROCESOS CEREZAS
        public function ProcesoIndex()
        {

            //Temporada
            $temporada          = UsoTemporada::find(1);
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;


            $procesos   = CerezasProceso::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

            return response()->json($procesos);


        }




         //PROCESOS CEREZAS DESCARTE
         public function ProcesoDescarte()
         {

             //Temporada
             $temporada          = UsoTemporada::find(1);
             $fromDate           = $temporada->fecha_inicio;
             $toDate             = $temporada->fecha_termino;


             $descarte   = CerezasProcesoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

             return response()->json($descarte);


         }




         //PROCESOS CEREZAS MUESTRAS
         public function ProcesoMuestras()
         {

             //Temporada
             $temporada          = UsoTemporada::find(1);
             $fromDate           = $temporada->fecha_inicio;
             $toDate             = $temporada->fecha_termino;


             $muestras   = CerezasProcesoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

             return response()->json($muestras);


         }




         //PROCESOS CEREZAS PESOS
         public function ProcesoPesos()
         {

             //Temporada
             $temporada          = UsoTemporada::find(1);
             $fromDate           = $temporada->fecha_inicio;
             $toDate             = $temporada->fecha_termino;


             $pesos   = CerezasProcesoPesosEnvase::whereBetween('fecha_proceso', [$fromDate, $toDate])->get();

             return response()->json($pesos);


         }







}
