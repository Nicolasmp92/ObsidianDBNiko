<?php

namespace App\Http\Controllers\Peras;

use App\Exports\Peras\Consolidados\DescarteProcesosConsolidadosExport;
use App\Exports\Peras\Consolidados\PesosProcesosConsolidadoExport;
use App\Exports\Peras\Consolidados\ProcesosConsolidadosExport;
use App\Exports\Peras\Consolidados\RecepcionFirmezasConsolidadosExport;
use App\Exports\Peras\Consolidados\RecepcionTemperaturasConsolidadosExport;
use App\Http\Controllers\Controller;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Peras\Procesos\PerasProcesoDescarte;
use App\Models\Peras\Procesos\PerasProcesoMuestra;
use App\Models\Peras\Procesos\PerasProcesoPesosEnvases;
use App\Models\Peras\Recepciones\PerasRecepcionCalibre;
use App\Models\Peras\Recepciones\PerasRecepcionFirmeza;
use App\Models\Peras\Recepciones\PerasRecepcionMuestra;
use App\Models\Peras\Recepciones\PerasRecepcionTemperatura;
use App\Models\Productores\Productor;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;




class ConsolidadosPerasController extends Controller
{




    public function __construct()
    {

        $this->middleware('auth');

    }





    //********************************CONSOLIDADOS RECEPCIONES****************************************** */

     //CONSOLIDADO RECEPCIONES
     public function Recepcion(Request $request)
     {


         $exportadora    = Exportadora::find($request->exportadora_id);
         $especie        = Especie::find($request->especie_id);



         if($request->variedad_id != NULL){
            $variedad       = Variedad::find($request->variedad_id);
         } else  {
            $variedad       = NULL;
         }




         $productores     = Productor::orderBy('razon_social')->where('exportadora_id', $exportadora->id)->get();

        //Temporada
        $temporada          = UsoTemporada::find(1);
        if($request->start_date == ""){
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;
        } else {
            $fromDate           = $request->start_date;
            $toDate             = $request->end_date;
        }


        //Request
        $RequestLotes                  = $request->lote;
        $RequestGuias                  = $request->guia;
        $RequestProductores            = $request->productor_id;
        $RequestCsg                    = $request->csg;
        $RequestCodigo                 = $request->codigo;


        if($variedad != NULL){

            $calibres = PerasRecepcionCalibre::groupBy('calibre')
                ->where('exportadora_id', $exportadora->id)
                ->where('especie_id', $especie->id)
                ->where('variedad_id', $variedad->id)
                ->where('variedad_id_check', $variedad->id)
                ->select(['calibre'])
                ->orderBy('numero_orden', 'asc')
                ->get();

            $recepciones = PerasRecepcionMuestra::whereBetween('fecha_recepcion', [$fromDate, $toDate])
                ->where('exportadora_id', $exportadora->id)
                ->where('especie_id', $especie->id)
                ->where('variedad_id', $variedad->id)
                ->Lotes($RequestLotes)
                ->Guias($RequestGuias)
                ->Productores($RequestProductores)
                ->CSG($RequestCsg)
                ->Codigo($RequestCodigo)
                ->get();

        } else {

            $calibres = PerasRecepcionCalibre::groupBy('calibre')
                ->where('exportadora_id', $exportadora->id)
                ->where('especie_id', $especie->id)
                ->where('variedad_id_check', 0)
                ->select(['calibre'])
                ->orderBy('numero_orden', 'asc')
                ->get();

            $recepciones = PerasRecepcionMuestra::whereBetween('fecha_recepcion', [$fromDate, $toDate])
                ->where('exportadora_id', $exportadora->id)
                ->where('especie_id', $especie->id)
                ->Lotes($RequestLotes)
                ->Guias($RequestGuias)
                ->Productores($RequestProductores)
                ->CSG($RequestCsg)
                ->Codigo($RequestCodigo)
                ->get();

        }






         return view('Peras.Consolidados.Recepciones')
            ->with('recepciones', $recepciones)
            ->with('exportadora', $exportadora)
            ->with('especie', $especie)
            ->with('variedad', $variedad)
            ->with('calibres', $calibres)
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('RequestLotes', $RequestLotes)
            ->with('RequestGuias', $RequestGuias)
            ->with('RequestProductores', $RequestProductores)
            ->with('RequestCsg', $RequestCsg)
            ->with('RequestCodigo', $RequestCodigo)
            ->with('productores', $productores);



     }





     //EXPORTAR EXCEL RECEPCIONES FRIMEZAS
    public function RecepcionFirmezaExcel(Request $request)
    {

        $exportadora = Exportadora::find($request->exportadora_id);
        $especie     = Especie::find($request->especie_id);


        //Temporada
        $temporada          = UsoTemporada::find(1);
        if($request->start_date == ""){
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;
        } else {
            $fromDate           = $request->start_date;
            $toDate             = $request->end_date;
        }



            //Request
            $RequestLotes                  = $request->lote;
            $RequestGuias                  = $request->guia;
            $RequestProductores            = $request->productor_id;
            $RequestCsg                    = $request->csg;
            $RequestCodigo                 = $request->codigo;
            $RequestExportadoras           = $exportadora->id;
            $RequestEspecies               = $especie->id;


            //Recepcion Firmezas
            $recepcionesCount  = PerasRecepcionFirmeza::whereBetween('fecha_recepcion', [$fromDate, $toDate])
                ->where('exportadora_id', $RequestExportadoras)
                ->where('especie_id', $RequestEspecies)
                ->Lotes($RequestLotes)
                ->Guias($RequestGuias)
                ->Productores($RequestProductores)
                ->CSG($RequestCsg)
                ->Codigo($RequestCodigo)
                ->count();




            if($recepcionesCount > "6000"){
                $response = [
                    'status' => 'error',
                ];
            } else {
                Excel::store(new RecepcionFirmezasConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestLotes, $RequestGuias, $RequestProductores, $RequestCsg, $RequestCodigo), '/Descargas/Peras/Consolidado Firmezas Recepciones Peras - QC MANAGER.xlsx');

                $response = [
                    'status' => 'success',
                    'url' => $request->url.'Consolidado Firmezas Recepciones Peras - QC MANAGER.xlsx',
                ];
            }

            return response()->json($response);


    }












    //EXPORTAR EXCEL RECEPCIONES TEMPERATURAS
    public function RecepcionTemperaturasExcel(Request $request)
    {

        $exportadora = Exportadora::find($request->exportadora_id);
        $especie     = Especie::find($request->especie_id);


        //Temporada
        $temporada          = UsoTemporada::find(1);
        if($request->start_date == ""){
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;
        } else {
            $fromDate           = $request->start_date;
            $toDate             = $request->end_date;
        }



            //Request
            $RequestLotes                  = $request->lote;
            $RequestGuias                  = $request->guia;
            $RequestProductores            = $request->productor_id;
            $RequestCsg                    = $request->csg;
            $RequestCodigo                 = $request->codigo;
            $RequestExportadoras           = $exportadora->id;
            $RequestEspecies               = $especie->id;


            //Recepcion Firmezas
            $recepcionesCount  = PerasRecepcionTemperatura::whereBetween('fecha_recepcion', [$fromDate, $toDate])
                ->where('exportadora_id', $RequestExportadoras)
                ->where('especie_id', $RequestEspecies)
                ->Lotes($RequestLotes)
                ->Guias($RequestGuias)
                ->Productores($RequestProductores)
                ->CSG($RequestCsg)
                ->Codigo($RequestCodigo)
                ->count();




            if($recepcionesCount > "6000"){
                $response = [
                    'status' => 'error',
                ];
            } else {
                Excel::store(new RecepcionTemperaturasConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestLotes, $RequestGuias, $RequestProductores, $RequestCsg, $RequestCodigo), '/Descargas/Peras/Consolidado Temperaturas Recepciones Peras - QC MANAGER.xlsx');

                $response = [
                    'status' => 'success',
                    'url' => $request->url.'Consolidado Temperaturas Recepciones Peras - QC MANAGER.xlsx',
                ];
            }

            return response()->json($response);


    }














    //********************************CONSOLIDADOS PROCESOS****************************************** */
    //PROCESOS CONSOLIDADO
    public function Procesos(Request $request)
    {

        $exportadora    = Exportadora::find($request->exportadora_id);
        $especie        = Especie::find($request->especie_id);

        $productores     = Productor::orderBy('razon_social')->where('exportadora_id', $exportadora->id)->get();
        $variedades      = Variedad::orderBy('nombre')->where('especie_id', $especie->id)->where('estado', 'Activo')->get();



         //Temporada
         $temporada          = UsoTemporada::find(1);
         if($request->start_date == ""){
             $fromDate           = $temporada->fecha_inicio;
             $toDate             = $temporada->fecha_termino;
         } else {
             $fromDate           = $request->start_date;
             $toDate             = $request->end_date;
         }



        //Request
        $RequestExportadoras           = $request->exportadora_id;
        $RequestProductores            = $request->productor_id;
        $RequestCsg                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;





        //Procesos
        $procesos  = PerasProcesoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->Csg($RequestCsg)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);






        return view('Peras.Consolidados.Procesos')
          ->with('exportadora', $exportadora)
          ->with('productores', $productores)
          ->with('variedades', $variedades)
          ->with('procesos', $procesos)
          ->with('especie', $especie)
          ->with('exportadora', $exportadora)
          //REQUEST
          ->with('fromDate', $fromDate)
          ->with('toDate', $toDate)
          ->with('RequestProductores', $RequestProductores)
          ->with('RequestCsg', $RequestCsg)
          ->with('RequestVariedades', $RequestVariedades)
          ->with('RequestProcesos', $RequestProcesos)
          ->with('RequestCodigo', $RequestCodigo);




    }







    //EXPORTAR CONSOLIDADO PROCESOS
    public function ExcelProcesos(Request $request)
    {

        $exportadora    = Exportadora::find($request->exportadora_id);
        $especie        = Especie::find($request->especie_id);


        //Temporada
        $temporada          = UsoTemporada::find(1);
        if($request->start_date == ""){
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;
        } else {
            $fromDate           = $request->start_date;
            $toDate             = $request->end_date;
        }



        //Request
        $RequestExportadoras           = $request->exportadora_id;
        $RequestProductores            = $request->productor_id;
        $RequestCsg                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;
        $RequestExportadoras           = $exportadora->id;
        $RequestEspecies               = $especie->id;



            //Procesos
            $procesosCount  = PerasProcesoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])
                ->where('exportadora_id', $RequestExportadoras)
                ->where('especie_id', $RequestEspecies)
                ->Productores($RequestProductores)
                ->Csg($RequestCsg)
                ->Variedad($RequestVariedades)
                ->Proceso($RequestProcesos)
                ->Codigo($RequestCodigo)
                ->count();





        if($procesosCount > "10000"){
            $response = [
                'status' => 'error',
            ];
        } else {
            Excel::store(new ProcesosConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestProcesos, $RequestCodigo), '/Descargas/Peras/Consolidado Procesos Peras - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Procesos Peras - QC MANAGER.xlsx',
            ];
        }

        return response()->json($response);


    }














    //DESCARTES CONSOLIDADO
    public function Descartes(Request $request)
    {

        $exportadora    = Exportadora::find($request->exportadora_id);
        $especie        = Especie::find($request->especie_id);

        $productores     = Productor::orderBy('razon_social')->where('exportadora_id', $exportadora->id)->get();
        $variedades      = Variedad::orderBy('nombre')->where('especie_id', $especie->id)->where('estado', 'Activo')->get();



            //Temporada
            $temporada          = UsoTemporada::find(1);
            if($request->start_date == ""){
                $fromDate           = $temporada->fecha_inicio;
                $toDate             = $temporada->fecha_termino;
            } else {
                $fromDate           = $request->start_date;
                $toDate             = $request->end_date;
            }



        //Request
        $RequestExportadoras           = $request->exportadora_id;
        $RequestProductores            = $request->productor_id;
        $RequestCsg                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;





        //Descarte Procesos
        $descartes  = PerasProcesoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->Csg($RequestCsg)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);






        return view('Peras.Consolidados.DescarteProcesos')
            ->with('exportadora', $exportadora)
            ->with('productores', $productores)
            ->with('variedades', $variedades)
            ->with('descartes', $descartes)
            ->with('especie', $especie)
            ->with('exportadora', $exportadora)
            //REQUEST
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('RequestProductores', $RequestProductores)
            ->with('RequestCsg', $RequestCsg)
            ->with('RequestVariedades', $RequestVariedades)
            ->with('RequestProcesos', $RequestProcesos)
            ->with('RequestCodigo', $RequestCodigo);




    }







    //EXPORTAR CONSOLIDADO DESCARTES PROCESOS
    public function ExcelDescartes(Request $request)
    {

        $exportadora    = Exportadora::find($request->exportadora_id);
        $especie        = Especie::find($request->especie_id);


        //Temporada
        $temporada          = UsoTemporada::find(1);
        if($request->start_date == ""){
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;
        } else {
            $fromDate           = $request->start_date;
            $toDate             = $request->end_date;
        }



        //Request
        $RequestExportadoras           = $request->exportadora_id;
        $RequestProductores            = $request->productor_id;
        $RequestCsg                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;
        $RequestExportadoras           = $exportadora->id;
        $RequestEspecies               = $especie->id;



        //descartes
        $descartesCount  = PerasProcesoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->Csg($RequestCsg)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->count();





        if($descartesCount > "10000"){
            $response = [
                'status' => 'error',
            ];
        } else {
            Excel::store(new DescarteProcesosConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestProcesos, $RequestCodigo), '/Descargas/Peras/Consolidado Descarte Procesos Peras - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Descarte Procesos Peras - QC MANAGER.xlsx',
            ];
        }

        return response()->json($response);


    }













    //PESOS PROCESOS CONSOLIDADO
    public function PesosEnvases(Request $request)
    {

        $exportadora    = Exportadora::find($request->exportadora_id);
        $especie        = Especie::find($request->especie_id);

        $productores     = Productor::orderBy('razon_social')->where('exportadora_id', $exportadora->id)->get();
        $variedades      = Variedad::orderBy('nombre')->where('especie_id', $especie->id)->where('estado', 'Activo')->get();



         //Temporada
         $temporada          = UsoTemporada::find(1);
         if($request->start_date == ""){
             $fromDate           = $temporada->fecha_inicio;
             $toDate             = $temporada->fecha_termino;
         } else {
             $fromDate           = $request->start_date;
             $toDate             = $request->end_date;
         }



        //Request
        $RequestExportadoras           = $request->exportadora_id;
        $RequestProductores            = $request->productor_id;
        $RequestCsg                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;





        //Descarte Procesos
        $pesosEnvases  = PerasProcesoPesosEnvases::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->Csg($RequestCsg)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);






        return view('Peras.Consolidados.PesosProcesos')
            ->with('exportadora', $exportadora)
            ->with('productores', $productores)
            ->with('variedades', $variedades)
            ->with('pesosEnvases', $pesosEnvases)
            ->with('especie', $especie)
            ->with('exportadora', $exportadora)
            //REQUEST
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('RequestProductores', $RequestProductores)
            ->with('RequestCsg', $RequestCsg)
            ->with('RequestVariedades', $RequestVariedades)
            ->with('RequestProcesos', $RequestProcesos)
            ->with('RequestCodigo', $RequestCodigo);




    }







    //EXPORTAR CONSOLIDADO PESOS PROCESOS
    public function ExcelPesosEnvases(Request $request)
    {

        $exportadora    = Exportadora::find($request->exportadora_id);
        $especie        = Especie::find($request->especie_id);

        $productores     = Productor::orderBy('razon_social')->where('exportadora_id', $exportadora->id)->get();
        $variedades      = Variedad::orderBy('nombre')->where('especie_id', $especie->id)->where('estado', 'Activo')->get();



         //Temporada
         $temporada          = UsoTemporada::find(1);
         if($request->start_date == ""){
             $fromDate           = $temporada->fecha_inicio;
             $toDate             = $temporada->fecha_termino;
         } else {
             $fromDate           = $request->start_date;
             $toDate             = $request->end_date;
         }



        //Request
        $RequestExportadoras           = $request->exportadora_id;
        $RequestProductores            = $request->productor_id;
        $RequestCsg                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;
        $RequestExportadoras           = $exportadora->id;
        $RequestEspecies               = $especie->id;



        //Pesos Envases
        $pesosEnvasesCount  = PerasProcesoPesosEnvases::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->Csg($RequestCsg)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->count();





        if($pesosEnvasesCount > "10000"){
            $response = [
                'status' => 'error',
            ];
        } else {
            Excel::store(new PesosProcesosConsolidadoExport($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestProcesos, $RequestCodigo), '/Descargas/Peras/Consolidado Pesos Procesos Peras - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Pesos Procesos Peras - QC MANAGER.xlsx',
            ];
        }

        return response()->json($response);


    }







}
