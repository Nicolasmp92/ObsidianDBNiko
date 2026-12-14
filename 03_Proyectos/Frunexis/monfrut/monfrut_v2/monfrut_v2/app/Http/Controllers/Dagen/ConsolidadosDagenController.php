<?php

namespace App\Http\Controllers\Dagen;

use App\Exports\Dagen\Consolidados\DescarteProcesosConsolidadosExport;
use App\Exports\Dagen\Consolidados\PesosProcesosConsolidadoExport;
use App\Exports\Dagen\Consolidados\ProcesosConsolidadosExport;
use App\Exports\Dagen\Consolidados\RecepcionesFirmezasConsolidadosExport;
use App\Exports\Dagen\Consolidados\RecepcionesTemperaturasConsolidadoExport;
use App\Http\Controllers\Controller;
use App\Models\Dagen\Procesos\DagenProcesoDescarte;
use App\Models\Dagen\Procesos\DagenProcesoMuestra;
use App\Models\Dagen\Procesos\DagenProcesoPesoEnvases;
use App\Models\Dagen\Recepciones\DagenRecepcionCalibre;
use App\Models\Dagen\Recepciones\DagenRecepcionFirmeza;
use App\Models\Dagen\Recepciones\DagenRecepcionMuestra;
use App\Models\Dagen\Recepciones\DagenRecepcionTemperatura;
use App\Models\Especies\Calibre;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;




class ConsolidadosDagenController extends Controller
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
         $calibres       = Calibre::where('especie_id', $especie->id)->orderBy('numero_orden', 'asc')->where('estado', 'Activo')->get();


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
        $RequestLotes                   = $request->lote;
        $RequestGuias                   = $request->guia;
        $RequestProductores             = $request->productor_id;
        $RequestCSG                     = $request->csg;
        $RequestVariedades              = $request->variedad_id;
        $RequestCodigo                  = $request->codigo;


        $recepciones = DagenRecepcionMuestra::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Lotes($RequestLotes)
            ->Guias($RequestGuias)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Codigo($RequestCodigo)
            ->get();





         return view('Dagen.Consolidados.Recepciones')
            ->with('recepciones', $recepciones)
            ->with('exportadora', $exportadora)
            ->with('especie', $especie)
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('RequestLotes', $RequestLotes)
            ->with('RequestGuias', $RequestGuias)
            ->with('RequestProductores', $RequestProductores)
            ->with('RequestCSG', $RequestCSG)
            ->with('RequestVariedades', $RequestVariedades)
            ->with('RequestCodigo', $RequestCodigo)
            ->with('productores', $productores)
            ->with('variedades', $variedades)
            ->with('calibres', $calibres);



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
        $RequestLotes                   = $request->lote;
        $RequestGuias                   = $request->guia;
        $RequestProductores            = $request->productor_id;
        $RequestCSG                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestCodigo                 = $request->codigo;
        $RequestExportadoras           = $exportadora->id;


        //Recepcion Firmezas
        $recepcionesCount  = DagenRecepcionFirmeza::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', $RequestExportadoras)
            ->Lotes($RequestLotes)
            ->Guias($RequestGuias)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Codigo($RequestCodigo)
            ->count();




        if($recepcionesCount > "6000"){
            $response = [
                'status' => 'error',
            ];
        } else {
            Excel::store(new RecepcionesFirmezasConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestLotes, $RequestGuias, $RequestProductores, $RequestCSG, $RequestVariedades, $RequestCodigo), '/Descargas/Dagen/Consolidado Firmezas Recepciones Dagen - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Firmezas Recepciones Dagen - QC MANAGER.xlsx',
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
       $RequestLotes                   = $request->lote;
       $RequestGuias                   = $request->guia;
       $RequestProductores            = $request->productor_id;
       $RequestCSG                    = $request->csg;
       $RequestVariedades             = $request->variedad_id;
       $RequestCodigo                 = $request->codigo;
       $RequestExportadoras           = $exportadora->id;


        //Recepcion Temperaturas
        $recepcionesCount  = DagenRecepcionTemperatura::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', $RequestExportadoras)
            ->Lotes($RequestLotes)
            ->Guias($RequestGuias)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Codigo($RequestCodigo)
            ->count();




        if($recepcionesCount > "6000"){
            $response = [
                'status' => 'error',
            ];
        } else {
            Excel::store(new RecepcionesTemperaturasConsolidadoExport($fromDate, $toDate, $RequestExportadoras, $RequestLotes, $RequestGuias, $RequestProductores, $RequestCSG, $RequestVariedades, $RequestCodigo), '/Descargas/Dagen/Consolidado Temperaturas Recepciones Dagen - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Temperaturas Recepciones Dagen - QC MANAGER.xlsx',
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
        $procesos  = DagenProcesoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])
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






        return view('Dagen.Consolidados.Procesos')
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
            $procesosCount  = DagenProcesoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])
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
            Excel::store(new ProcesosConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestProcesos, $RequestCodigo), '/Descargas/Dagen/Consolidado Procesos Dagen - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Procesos Dagen - QC MANAGER.xlsx',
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
        $descartes  = DagenProcesoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])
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






        return view('Dagen.Consolidados.DescarteProcesos')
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
        $descartesCount  = DagenProcesoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])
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
            Excel::store(new DescarteProcesosConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestProcesos, $RequestCodigo), '/Descargas/Dagen/Consolidado Descarte Procesos Dagen - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Descarte Procesos Dagen - QC MANAGER.xlsx',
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
        $pesosEnvases  = DagenProcesoPesoEnvases::whereBetween('fecha_proceso', [$fromDate, $toDate])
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






        return view('Dagen.Consolidados.PesosProcesos')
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
        $pesosEnvasesCount  = DagenProcesoPesoEnvases::whereBetween('fecha_proceso', [$fromDate, $toDate])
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
            Excel::store(new PesosProcesosConsolidadoExport($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestProcesos, $RequestCodigo), '/Descargas/Dagen/Consolidado Pesos Procesos Dagen - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Pesos Procesos Dagen - QC MANAGER.xlsx',
            ];
        }

        return response()->json($response);


    }















}
