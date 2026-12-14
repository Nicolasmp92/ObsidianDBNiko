<?php

namespace App\Http\Controllers\Manzana;

use App\Exports\Manzanas\Consolidados\DescarteProcesosConsolidadosExport;
use App\Exports\Manzanas\Consolidados\ProcesosConsolidadosExport;
use App\Exports\Manzanas\Consolidados\RecepcionFirmezasConsolidadoExport;
use App\Exports\Manzanas\Consolidados\RecepcionTemperaturasConsolidadosExport;
use App\Exports\Manzanas\Recepciones\ManzanasExportFirmezas;
use App\Http\Controllers\Controller;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraEmail;
use App\Models\Manzana\Procesos\ManzanaProceso;
use App\Models\Manzana\Procesos\ManzanaProcesoDescarte;
use App\Models\Manzana\Procesos\ManzanaProcesoMuestra;
use App\Models\Manzana\Recepciones\ManzanaRecepcion;
use App\Models\Manzana\Recepciones\ManzanaRecepcionCalibre;
use App\Models\Manzana\Recepciones\ManzanaRecepcionFirmeza;
use App\Models\Manzana\Recepciones\ManzanaRecepcionMuestra;
use App\Models\Manzana\Recepciones\ManzanaRecepcionTemperatura;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorEmail;
use App\Models\Temporadas\RangosTemporada;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;




class ConsolidadosManzanaController extends Controller
{





    public function __construct()
    {

        $this->middleware('auth');

    }







    //CONSOLIDADO RECEPCIONES
    public function Recepcion(Request $request)
    {


        $exportadora    = Exportadora::find($request->exportadora_id);
        $especie        = Especie::find($request->especie_id);
        $variedad       = Variedad::find($request->variedad_id);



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
         $RequestLote                   = $request->lote;
         $RequestGuia                   = $request->guia;
         $RequestProductores            = $request->productor_id;
         $RequestCSG                    = $request->csg;
         $RequestCodigo                 = $request->codigo;





         $calibres = ManzanaRecepcionCalibre::groupBy('calibre')
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->where('variedad_id', $variedad->id)
            ->select(['calibre'])
            ->orderBy('numero_orden', 'asc')
            ->get();



        $recepciones = ManzanaRecepcionMuestra::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->where('variedad_id', $variedad->id)
            ->Lote($RequestLote)
            ->Guia($RequestGuia)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Codigo($RequestCodigo)
            ->get();





        return view('Manzana.Consolidados.Recepciones')
          ->with('calibres', $calibres)
          ->with('recepciones', $recepciones)
          ->with('exportadora', $exportadora)
          ->with('especie', $especie)
          ->with('variedad', $variedad)
          ->with('fromDate', $fromDate)
          ->with('toDate', $toDate)
          ->with('RequestProductores', $RequestProductores)
          ->with('RequestCSG', $RequestCSG)
          ->with('productores', $productores)
          ->with('RequestLote', $RequestLote)
          ->with('RequestGuia', $RequestGuia)
          ->with('RequestCodigo', $RequestCodigo);



    }









    //EXPORTAR EXCEL RECEPCIONES FRIMEZAS
    public function RecepcionFirmezaExcel(Request $request)
    {

            $exportadora    = Exportadora::find($request->exportadora_id);
            $especie        = Especie::find($request->especie_id);
            $variedad       = Variedad::find($request->variedad_id);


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
            $RequestCSG                    = $request->csg;
            $RequestCodigo                 = $request->codigo;
            $RequestExportadoras           = $exportadora->id;
            $RequestEspecies               = $especie->id;
            $RequestVariedades             = $variedad->id;




             //Recepcion Firmezas
             $recepcionesCount  = ManzanaRecepcionFirmeza::whereBetween('fecha_recepcion', [$fromDate, $toDate])
                 ->where('exportadora_id', $RequestExportadoras)
                 ->where('especie_id', $RequestEspecies)
                 ->where('variedad_id', $RequestVariedades)
                 ->Lote($RequestLote)
                 ->Guia($RequestGuia)
                 ->Productores($RequestProductores)
                 ->CSG($RequestCSG)
                 ->Codigo($RequestCodigo)
                 ->count();






             if($recepcionesCount > "6000"){
                 $response = [
                     'status' => 'error',
                 ];
             } else {
                 Excel::store(new RecepcionFirmezasConsolidadoExport($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestVariedades, $RequestLote, $RequestGuia, $RequestProductores, $RequestCSG, $RequestCodigo), '/Descargas/Manzanas/Consolidado Firmezas Recepciones Manzanas - QC MANAGER.xlsx');

                 $response = [
                     'status' => 'success',
                     'url' => $request->url.'Consolidado Firmezas Recepciones Manzanas - QC MANAGER.xlsx',
                 ];
             }

             return response()->json($response);


    }






    //EXPORTAR EXCEL RECEPCIONES TEMPERATURAS
    public function RecepcionTemperaturasExcel(Request $request)
    {

        $exportadora    = Exportadora::find($request->exportadora_id);
        $especie        = Especie::find($request->especie_id);
        $variedad       = Variedad::find($request->variedad_id);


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
        $RequestCSG                    = $request->csg;
        $RequestCodigo                 = $request->codigo;
        $RequestExportadoras           = $exportadora->id;
        $RequestEspecies               = $especie->id;
        $RequestVariedades             = $variedad->id;



        //Data
        $recepcionesCount  = ManzanaRecepcionTemperatura::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', $RequestExportadoras)
            ->where('especie_id', $RequestEspecies)
            ->where('variedad_id', $RequestVariedades)
            ->Lote($RequestLote)
            ->Guia($RequestGuia)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Codigo($RequestCodigo)
            ->count();




            if($recepcionesCount > "6000"){
                $response = [
                    'status' => 'error',
                ];
            } else {
                Excel::store(new RecepcionTemperaturasConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestVariedades, $RequestLote, $RequestGuia, $RequestProductores, $RequestCSG, $RequestCodigo), '/Descargas/Manzanas/Consolidado Temperaturas Recepciones Manzanas - QC MANAGER.xlsx');

                $response = [
                    'status' => 'success',
                    'url' => $request->url.'Consolidado Temperaturas Recepciones Manzanas - QC MANAGER.xlsx',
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
        $procesos  = ManzanaProcesoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])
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






        return view('Manzana.Consolidados.Procesos')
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
            $procesosCount  = ManzanaProcesoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])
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
            Excel::store(new ProcesosConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestProcesos, $RequestCodigo), '/Descargas/Manzanas/Consolidado Procesos Manzanas - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Procesos Manzanas - QC MANAGER.xlsx',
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
        $descartes  = ManzanaProcesoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])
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






        return view('Manzana.Consolidados.DescarteProcesos')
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
        $descartesCount  = ManzanaProcesoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])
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
            Excel::store(new DescarteProcesosConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestProcesos, $RequestCodigo), '/Descargas/Manzanas/Consolidado Descarte Procesos Manzanas - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Descarte Procesos Manzanas - QC MANAGER.xlsx',
            ];
        }

        return response()->json($response);


    }






















}
