<?php

namespace App\Http\Controllers\Nueces;

use App\Exports\Nueces\Consolidados\AnalisisSemillaConsolidadosExport;
use App\Exports\Nueces\Consolidados\DescarteProcesosConsolidadosExport;
use App\Exports\Nueces\Consolidados\PesosProcesosConsolidadoExport;
use App\Exports\Nueces\Consolidados\PreEmbarquesConsolidadosExport;
use App\Exports\Nueces\Consolidados\ProcesosConsolidadosExport;
use App\Http\Controllers\Controller;
use App\Models\Data\Inspector;
use App\Models\Data\Nave;
use App\Models\Data\Planta;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Nueces\Ensacado\NuecesEnsacado;
use App\Models\Nueces\Ensacado\NuecesEnsacadoAnalisisSemilla;
use App\Models\Nueces\Ensacado\NuecesEnsacadoDescarte;
use App\Models\Nueces\Ensacado\NuecesEnsacadoMuestra;
use App\Models\Nueces\Ensacado\NuecesEnsacadoPesosEnvases;
use App\Models\Nueces\PreEmbarque\NuecesPreEmbarqueMuestra;
use App\Models\Nueces\Recepciones\NuecesRecepcionMuestra;
use App\Models\Productores\Productor;
use App\Models\Temporadas\RangosTemporada;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;




class NuecesConsolidadosController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }




    //CONSOLIDADO RECEPCIONES
    public function RecepcionConsolidado(Request $request)
    {


        $exportadora = Exportadora::find($request->exportadora_id);
        $especie     = Especie::find($request->especie_id);


        $temporadasList  = RangosTemporada::orderBy('id', 'desc')->get();
        $productores     = Productor::orderBy('razon_social')->get();
        $variedades      = Variedad::orderBy('nombre')->where('especie_id', $especie->id)->get();


        if($request->temporada == ""){
            $temporada          = UsoTemporada::find(1);
            $temporadaName      = $temporada->temporada;
        } else{
            $temporada          = RangosTemporada::find($request->temporada);
            $temporadaName      = $temporada->temporada;
        }


         //Busqueda Fechas
         if($request->start_date == ""){
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;
          } else{
            $fromDate           = $request->start_date;
            $toDate             = $request->end_date;
          }


          //Request
          $RequestTemporadas          = $request->temporada;
          $RequestProductores         = $request->productor_id;
          $RequestCSG                 = $request->csg;
          $RequestVariedades          = $request->variedad_id;



          $recepciones = NuecesRecepcionMuestra::whereBetween('fecha_inspeccion', [$fromDate, $toDate])->where('numero', 1)
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->get();





        return view('Nueces.Consolidados.RecepcionesConsolidado')
          ->with('recepciones', $recepciones)
          ->with('exportadora', $exportadora)
          ->with('especie', $especie)
          ->with('fromDate', $fromDate)
          ->with('toDate', $toDate)
          ->with('RequestTemporadas', $RequestTemporadas)
          ->with('RequestProductores', $RequestProductores)
          ->with('RequestCSG', $RequestCSG)
          ->with('RequestVariedades', $RequestVariedades)
          ->with('temporadasList', $temporadasList)
          ->with('productores', $productores)
          ->with('variedades', $variedades);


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
        // $RequestExportadoras           = $request->exportadora_id;
        $RequestProductores            = $request->productor_id;
        $RequestCSG                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;





        $procesos   = NuecesEnsacadoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);








        return view('Nueces.Consolidados.Procesos')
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
          ->with('RequestCSG', $RequestCSG)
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
        $RequestCSG                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;



        $procesosCount   = NuecesEnsacadoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->count();





        if($procesosCount > "10000"){
            $response = [
                'status' => 'error',
            ];
        } else {
            Excel::store(new ProcesosConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestProductores, $RequestCSG, $RequestVariedades, $RequestProcesos, $RequestCodigo), '/Descargas/Nueces/Consolidado Ensacado Nueces - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Ensacado Nueces - QC MANAGER.xlsx',
            ];
        }

        return response()->json($response);


    }









    //********************************CONSOLIDADOS DESCARTES****************************************** */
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
        // $RequestExportadoras           = $request->exportadora_id;
        $RequestProductores            = $request->productor_id;
        $RequestCSG                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;





        $descartes   = NuecesEnsacadoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);








        return view('Nueces.Consolidados.DescarteProcesos')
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
          ->with('RequestCSG', $RequestCSG)
          ->with('RequestVariedades', $RequestVariedades)
          ->with('RequestProcesos', $RequestProcesos)
          ->with('RequestCodigo', $RequestCodigo);





    }







    //EXPORTAR CONSOLIDADO DESCARTES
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
        $RequestCSG                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;



        $descartesCount   = NuecesEnsacadoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->count();





        if($descartesCount > "10000"){
            $response = [
                'status' => 'error',
            ];
        } else {
            Excel::store(new DescarteProcesosConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestProductores, $RequestCSG, $RequestVariedades, $RequestProcesos, $RequestCodigo), '/Descargas/Nueces/Consolidado Descarte Ensacado Nueces - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Descarte Ensacado Nueces - QC MANAGER.xlsx',
            ];
        }

        return response()->json($response);


    }













     //********************************PESOS PROCESOS****************************************** */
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
        $RequestCSG                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;





        //Descarte Procesos
        $pesosEnvases  = NuecesEnsacadoPesosEnvases::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);






        return view('Nueces.Consolidados.PesosProcesos')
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
            ->with('RequestCSG', $RequestCSG)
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
        $RequestCSG                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;



        //Pesos Envases
        $pesosEnvasesCount  = NuecesEnsacadoPesosEnvases::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->count();





        if($pesosEnvasesCount > "10000"){
            $response = [
                'status' => 'error',
            ];
        } else {
            Excel::store(new PesosProcesosConsolidadoExport($fromDate, $toDate, $RequestExportadoras, $RequestProductores, $RequestCSG, $RequestVariedades, $RequestProcesos, $RequestCodigo), '/Descargas/Nueces/Consolidado Pesos Procesos Nueces - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Pesos Procesos Nueces - QC MANAGER.xlsx',
            ];
        }

        return response()->json($response);


    }
















    //********************************ANALISIS SEMILLA****************************************** */
    //CONSOLIDADO
    public function AnalisisSemilla(Request $request)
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
        $RequestCSG                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;





        //Data
        $analisisSemilla  = NuecesEnsacadoAnalisisSemilla::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(20);






        return view('Nueces.Consolidados.AnalisisSemilla')
            ->with('exportadora', $exportadora)
            ->with('productores', $productores)
            ->with('variedades', $variedades)
            ->with('analisisSemilla', $analisisSemilla)
            ->with('especie', $especie)
            ->with('exportadora', $exportadora)
            //REQUEST
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('RequestProductores', $RequestProductores)
            ->with('RequestCSG', $RequestCSG)
            ->with('RequestVariedades', $RequestVariedades)
            ->with('RequestProcesos', $RequestProcesos)
            ->with('RequestCodigo', $RequestCodigo);




    }







    //EXPORTAR CONSOLIDADO
    public function ExcelAnalisisSemilla(Request $request)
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
        $RequestCSG                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;



        //Pesos Envases
        $analisisSemillaCount  = NuecesEnsacadoAnalisisSemilla::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->count();





        if($analisisSemillaCount > "10000"){
            $response = [
                'status' => 'error',
            ];
        } else {
            Excel::store(new AnalisisSemillaConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestProductores, $RequestCSG, $RequestVariedades, $RequestProcesos, $RequestCodigo), '/Descargas/Nueces/Consolidado Análisis de Semillas de Nueces - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Análisis de Semillas de Nueces - QC MANAGER.xlsx',
            ];
        }

        return response()->json($response);


    }
















    //********************************PRE EMBARQUES****************************************** */
    //PRE EMBARQUES CONSOLIDADO
    public function PreEmbarques(Request $request)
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



        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especie->id)->where('estado', 'Activo')->get();
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantas             = Planta::orderBy('nombre')->where('id', 1)->where('estado', 'Activo')->get();
        $plantasCount        = Planta::count();
        $naves               = Nave::orderBy('nombre')->where('estado', 'Activo')->get();


       //Request
        $RequestExportadoras           = $exportadora->id;
        $RequestVariedades             = $request->variedad_id;
        $RequestContenedores           = $request->contenedor;
        $RequestNaves                  = $request->nave;




          $preEmbarques   = NuecesPreEmbarqueMuestra::whereBetween('fecha', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->Variedades($RequestVariedades)
            ->Contenedores($RequestContenedores)
            ->Naves($RequestNaves)
            ->orderBy('id', 'Desc')
            ->paginate(20);





        return view('Nueces.Consolidados.PreEmbarques')
            ->with('exportadora', $exportadora)
            ->with('especie', $especie)
            ->with('variedades', $variedades)
            ->with('preEmbarques', $preEmbarques)
            ->with('inspectores', $inspectores)
            ->with('plantas', $plantas)
            ->with('plantasCount', $plantasCount)
            ->with('naves', $naves)
             //REQUEST
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('RequestExportadoras', $RequestExportadoras)
            ->with('RequestVariedades', $RequestVariedades)
            ->with('RequestContenedores', $RequestContenedores)
            ->with('RequestNaves', $RequestNaves);





    }







    //EXPORTAR CONSOLIDADO PRE EMBARQUES
    public function ExcelPreEmbarques(Request $request)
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
        $RequestExportadoras           = $exportadora->id;
        $RequestVariedades             = $request->variedad_id;
        $RequestContenedores           = $request->contenedor;
        $RequestNaves                  = $request->nave;



        $preEmbarquesCount   = NuecesPreEmbarqueMuestra::whereBetween('fecha', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->Variedades($RequestVariedades)
            ->Contenedores($RequestContenedores)
            ->Naves($RequestNaves)
            ->orderBy('id', 'Desc')
            ->count();





        if($preEmbarquesCount > "10000"){
            $response = [
                'status' => 'error',
            ];
        } else {
            Excel::store(new PreEmbarquesConsolidadosExport($fromDate, $toDate, $RequestExportadoras, $RequestVariedades, $RequestContenedores, $RequestNaves), '/Descargas/Nueces/Consolidado Pre Embarques de Nueces - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Pre Embarques de Nueces - QC MANAGER.xlsx',
            ];
        }

        return response()->json($response);


    }
















}
