<?php

namespace App\Http\Controllers\Cerezas;

use App\Exports\Cerezas\Consolidados\DescarteProcesosConsolidadosExport;
use App\Exports\Cerezas\Consolidados\PesosProcesosConsolidadoExport;
use App\Exports\Cerezas\Consolidados\ProcesosConsolidadosExport;
use App\Exports\Cerezas\Consolidados\RecepcionesBrixConsolidadoExport;
use App\Exports\Cerezas\Consolidados\RecepcionesFirmezasConsolidadosExport;
use App\Exports\Cerezas\Consolidados\RecepcionesTemperaturasConsolidadoExport;
use App\Http\Controllers\Controller;
use App\Models\Cerezas\Procesos\CerezasProceso;
use App\Models\Cerezas\Procesos\CerezasProcesoDescarte;
use App\Models\Cerezas\Procesos\CerezasProcesoMuestra;
use App\Models\Cerezas\Procesos\CerezasProcesoPesosEnvase;
use App\Models\Cerezas\Recepciones\CerezasRecepcionBrix;
use App\Models\Cerezas\Recepciones\CerezasRecepcionFirmeza;
use App\Models\Cerezas\Recepciones\CerezasRecepcionMuestra;
use App\Models\Cerezas\Recepciones\CerezasRecepcionTemperatura;
use App\Models\Especies\Calibre;
use App\Models\Especies\Color;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;



class ConsolidadosCerezasController extends Controller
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
         $calibres       = Calibre::where('especie_id', $especie->id)->where('color', 'NO APLICA')->orWhere('color', 'LIGHT')->orderBy('numero_orden', 'asc')->where('estado', 'Activo')->get();
         $colores        = Color::where('especie_id', $especie->id)->orderBy('numero_orden', 'asc')->where('estado', 'Activo')->get();


         $productores     = Productor::orderBy('razon_social')->where('exportadora_id', $exportadora->id)->get();
         $variedades      = Variedad::orderBy('nombre')->where('especie_id', $especie->id)->get();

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
        $RequestLote                   = $request->lote;
        $RequestGuia                   = $request->guia;
        $RequestProductores            = $request->productor_id;
        $RequestCsg                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestCodigo                 = $request->codigo;




        $recepciones = CerezasRecepcionMuestra::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Lote($RequestLote)
            ->Guia($RequestGuia)
            ->Productores($RequestProductores)
            ->CSG($RequestCsg)
            ->Variedad($RequestVariedades)
            ->Codigo($RequestCodigo)
            ->get();





         return view('Cerezas.Consolidados.Recepciones')
            ->with('recepciones', $recepciones)
            ->with('exportadora', $exportadora)
            ->with('especie', $especie)
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('RequestLote', $RequestLote)
            ->with('RequestGuia', $RequestGuia)
            ->with('RequestProductores', $RequestProductores)
            ->with('RequestCsg', $RequestCsg)
            ->with('RequestVariedades', $RequestVariedades)
            ->with('RequestCodigo', $RequestCodigo)
            ->with('productores', $productores)
            ->with('variedades', $variedades)
            ->with('calibres', $calibres)
            ->with('colores', $colores);



     }




    //EXPORTAR EXCEL RECEPCIONES SOLIDOS SOLUBLES
    public function RecepcionBrixExcel(Request $request)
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
        $RequestLote                   = $request->lote;
        $RequestGuia                   = $request->guia;
        $RequestProductores            = $request->productor_id;
        $RequestCsg                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestCodigo                 = $request->codigo;
        $RequestExportadoras           = $exportadora->id;


        //Recepcion Brix
        $recepcionesCount  = CerezasRecepcionBrix::whereBetween('fecha_recepcion', [$fromDate, $toDate])
        ->where('exportadora_id', $RequestExportadoras)
        ->Lote($RequestLote)
        ->Guia($RequestGuia)
        ->Productores($RequestProductores)
        ->CSG($RequestCsg)
        ->Variedad($RequestVariedades)
        ->Codigo($RequestCodigo)
        ->count();




        if($recepcionesCount > "6000"){
            $response = [
                'status' => 'error',
            ];
        } else {
            Excel::store(new RecepcionesBrixConsolidadoExport($fromDate, $toDate, $RequestExportadoras, $RequestLote, $RequestGuia, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestCodigo), '/Descargas/Cerezas/Consolidado Brix Recepciones Cerezas - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Brix Recepciones Cerezas - QC MANAGER.xlsx',
            ];
        }

        return response()->json($response);


    }



    //EXPORTAR EXCEL RECEPCIONES FIRMEZAS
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
        $RequestLote                   = $request->lote;
        $RequestGuia                   = $request->guia;
        $RequestProductores            = $request->productor_id;
        $RequestCsg                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestCodigo                 = $request->codigo;
        $RequestExportadoras           = $exportadora->id;


        //Recepcion Firmezas
        $recepcionesCount  = CerezasRecepcionFirmeza::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', $RequestExportadoras)
            ->Lote($RequestLote)
            ->Guia($RequestGuia)
            ->Productores($RequestProductores)
            ->CSG($RequestCsg)
            ->Variedad($RequestVariedades)
            ->Codigo($RequestCodigo)
            ->count();




        if($recepcionesCount > "6000"){
            $response = [
                'status' => 'error',
            ];
        } else {
            Excel::store(new RecepcionesFirmezasConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestLote, $RequestGuia, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestCodigo), '/Descargas/Cerezas/Consolidado Firmezas Recepciones Cerezas - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Firmezas Recepciones Cerezas - QC MANAGER.xlsx',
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
        $RequestLote                   = $request->lote;
        $RequestGuia                   = $request->guia;
        $RequestProductores            = $request->productor_id;
        $RequestCsg                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestCodigo                 = $request->codigo;
        $RequestExportadoras           = $exportadora->id;


        //Recepcion Temperaturas
        $recepcionesCount  = CerezasRecepcionTemperatura::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', $RequestExportadoras)
            ->Lote($RequestLote)
            ->Guia($RequestGuia)
            ->Productores($RequestProductores)
            ->CSG($RequestCsg)
            ->Variedad($RequestVariedades)
            ->Codigo($RequestCodigo)
            ->count();




        if($recepcionesCount > "6000"){
            $response = [
                'status' => 'error',
            ];
        } else {
            Excel::store(new RecepcionesTemperaturasConsolidadoExport($fromDate, $toDate, $RequestExportadoras, $RequestLote, $RequestGuia, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestCodigo), '/Descargas/Cerezas/Consolidado Temperaturas Recepciones Cerezas - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Temperaturas Recepciones Cerezas - QC MANAGER.xlsx',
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
        $procesos  = CerezasProcesoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->Csg($RequestCsg)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);






        return view('Cerezas.Consolidados.Procesos')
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



         //Procesos
         $procesosCount  = CerezasProcesoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $RequestExportadoras)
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
            Excel::store(new ProcesosConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestProcesos, $RequestCodigo), '/Descargas/Cerezas/Consolidado Procesos Cerezas - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Procesos Cerezas - QC MANAGER.xlsx',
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
        $descartes  = CerezasProcesoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->Csg($RequestCsg)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);






        return view('Cerezas.Consolidados.DescarteProcesos')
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



        //descartes
        $descartesCount  = CerezasProcesoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $RequestExportadoras)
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
            Excel::store(new DescarteProcesosConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestProcesos, $RequestCodigo), '/Descargas/Cerezas/Consolidado Descarte Procesos Cerezas - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Descarte Procesos Cerezas - QC MANAGER.xlsx',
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
        $pesosEnvases  = CerezasProcesoPesosEnvase::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->Csg($RequestCsg)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);






        return view('Cerezas.Consolidados.PesosProcesos')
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



            //descartes
            $descartesCount  = CerezasProcesoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])
                ->where('exportadora_id', $RequestExportadoras)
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
                Excel::store(new PesosProcesosConsolidadoExport($fromDate, $toDate, $RequestExportadoras, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestProcesos, $RequestCodigo), '/Descargas/Cerezas/Consolidado Pesos Procesos Cerezas - QC MANAGER.xlsx');

                $response = [
                    'status' => 'success',
                    'url' => $request->url.'Consolidado Pesos Procesos Cerezas - QC MANAGER.xlsx',
                ];
            }

            return response()->json($response);


        }












}
