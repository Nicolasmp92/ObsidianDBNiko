<?php

namespace App\Http\Controllers\Despachos;

use App\Exports\Despachos\ConsolidadoDespachosExport;
use App\Exports\Despachos\ConsolidadoEstibaExport;
use App\Http\Controllers\Controller;
use App\Models\Data\Nave;
use App\Models\Data\Recibidor;
use App\Models\Despachos\Consolidados\ConsolidadoDespacho;
use App\Models\Despachos\Consolidados\PlanoEstiba;
use App\Models\Exportadoras\Exportadora;
use App\Models\Temporadas\RangosTemporada;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;




class ConsolidadosController extends Controller
{




    public function __construct()
    {
        $this->middleware('auth');
    }







    //CONSOLIDADO DESPACHOS
    public function Despachos(Request $request)
    {




        $planta        = $request->planta;
        $especie       = $request->especie;

        $temporadasList     = RangosTemporada::orderBy('id', 'desc')->get();

        $naves              = Nave::orderBy('nombre')->where('estado', 'Activo')->get();
        $exportadoras       = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $recibidores        = Recibidor::orderBy('nombre')->where('estado', 'Activo')->get();


        if($request->temporada == ""){
            $temporada          = UsoTemporada::find(1);
            $temporadaName      = $temporada->temporada;
        } else{
            $temporada          = RangosTemporada::find($request->temporada);
            $temporadaName      = $temporada->temporada;
        }



        if($request->start_date == ""){
           $fromDate           = $temporada->fecha_inicio;
           $toDate             = $temporada->fecha_termino;
        } else {
           $fromDate           = $request->start_date;
           $toDate             = $request->end_date;
        }



          //Request
          $RequestTemporadas          = $request->temporada;
          $RequestNaves               = $request->nave;
          $RequestExportadoras        = $request->exportadora;
          $RequestRecibidores         = $request->recibidor;
          $RequestBooking             = $request->booking;
          $RequestContenedor          = $request->contenedor;





            $muestras           = ConsolidadoDespacho::whereBetween('fecha', [$fromDate, $toDate])
                ->where('planta', $planta)
                ->where('especie', $especie)
                ->Naves($RequestNaves)
                ->Exportadoras($RequestExportadoras)
                ->Recibidores($RequestRecibidores)
                ->Booking($RequestBooking)
                ->Contenedor($RequestContenedor)
                ->orderBy('id', 'Desc')
                ->paginate(15);



            return view('Despachos.ConsolidadosData.Despachos')
                ->with('muestras', $muestras)
                ->with('planta', $planta)
                ->with('especie', $especie)
                ->with('temporadasList', $temporadasList)
                ->with('fromDate', $fromDate)
                ->with('toDate', $toDate)
                //Search
                ->with('naves', $naves)
                ->with('exportadoras', $exportadoras)
                ->with('recibidores', $recibidores)
                //Request
                ->with('RequestTemporadas', $RequestTemporadas)
                ->with('RequestNaves', $RequestNaves)
                ->with('RequestExportadoras', $RequestExportadoras)
                ->with('RequestRecibidores', $RequestRecibidores)
                ->with('RequestBooking', $RequestBooking)
                ->with('RequestContenedor', $RequestContenedor);




    }








     //EXPORTAR EXCEL CONSOLIDADO DESPACHOS
    public function DespachosExportExcel(Request $request)
    {

        $planta        = $request->planta;
        $especie       = $request->especie;

        $temporadasList     = RangosTemporada::orderBy('id', 'desc')->get();


        if($request->temporada == ""){
            $temporada          = UsoTemporada::find(1);
            $temporadaName      = $temporada->temporada;
        } else{
            $temporada          = RangosTemporada::find($request->temporada);
            $temporadaName      = $temporada->temporada;
        }



        if($request->start_date == ""){
           $fromDate           = $temporada->fecha_inicio;
           $toDate             = $temporada->fecha_termino;
        } else {
           $fromDate           = $request->start_date;
           $toDate             = $request->end_date;
        }



          //Request
          $RequestTemporadas          = $request->temporada;
          $RequestNaves               = $request->nave;
          $RequestExportadoras        = $request->exportadora;
          $RequestRecibidores         = $request->recibidor;
          $RequestBooking             = $request->booking;
          $RequestContenedor          = $request->contenedor;




          $muestrasCount           = ConsolidadoDespacho::whereBetween('fecha', [$fromDate, $toDate])
                ->where('planta', $planta)
                ->where('especie', $especie)
                ->Naves($RequestNaves)
                ->Exportadoras($RequestExportadoras)
                ->Recibidores($RequestRecibidores)
                ->Booking($RequestBooking)
                ->Contenedor($RequestContenedor)
                ->count();



        if($muestrasCount > "5000"){

            $response = [
                'status' => 'error',
            ];



        } else {

            Excel::store(new ConsolidadoDespachosExport($fromDate, $toDate, $temporadaName, $RequestNaves, $RequestExportadoras, $RequestRecibidores, $RequestBooking, $RequestContenedor, $especie, $planta), '/Descargas/Despachos/Consolidado Despachos - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url'    => $request->url.'Consolidado Despachos - QC MANAGER.xlsx',
            ];
        }


        return response()->json($response);




    }








    //CONSOLIDADO ESTIBAS
    public function Estibas(Request $request)
    {




        $planta        = $request->planta;
        $especie       = $request->especie;

        $temporadasList     = RangosTemporada::orderBy('id', 'desc')->get();

        $naves              = Nave::orderBy('nombre')->where('estado', 'Activo')->get();
        $exportadoras       = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $recibidores        = Recibidor::orderBy('nombre')->where('estado', 'Activo')->get();


        if($request->temporada == ""){
            $temporada          = UsoTemporada::find(1);
            $temporadaName      = $temporada->temporada;
        } else{
            $temporada          = RangosTemporada::find($request->temporada);
            $temporadaName      = $temporada->temporada;
        }



        if($request->start_date == ""){
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;
        } else {
            $fromDate           = $request->start_date;
            $toDate             = $request->end_date;
        }



            //Request
            $RequestTemporadas          = $request->temporada;
            $RequestNaves               = $request->nave;
            $RequestExportadoras        = $request->exportadora;
            $RequestRecibidores         = $request->recibidor;
            $RequestBooking             = $request->booking;
            $RequestContenedor          = $request->contenedor;





            $muestras           = PlanoEstiba::whereBetween('fecha', [$fromDate, $toDate])
                ->where('planta', $planta)
                ->where('especie', $especie)
                ->Naves($RequestNaves)
                ->Exportadoras($RequestExportadoras)
                ->Recibidores($RequestRecibidores)
                ->Booking($RequestBooking)
                ->Contenedor($RequestContenedor)
                ->orderBy('id', 'Desc')
                ->paginate(15);



            return view('Despachos.ConsolidadosData.Estibas')
                ->with('muestras', $muestras)
                ->with('planta', $planta)
                ->with('especie', $especie)
                ->with('temporadasList', $temporadasList)
                ->with('fromDate', $fromDate)
                ->with('toDate', $toDate)
                //Search
                ->with('naves', $naves)
                ->with('exportadoras', $exportadoras)
                ->with('recibidores', $recibidores)
                //Request
                ->with('RequestTemporadas', $RequestTemporadas)
                ->with('RequestNaves', $RequestNaves)
                ->with('RequestExportadoras', $RequestExportadoras)
                ->with('RequestRecibidores', $RequestRecibidores)
                ->with('RequestBooking', $RequestBooking)
                ->with('RequestContenedor', $RequestContenedor);




    }








    //EXPORTAR EXCEL CONSOLIDADO ESTIBA DESPACHOS
    public function EstibasExportExcel(Request $request)
    {

        $planta        = $request->planta;
        $especie       = $request->especie;

        $temporadasList     = RangosTemporada::orderBy('id', 'desc')->get();


        if($request->temporada == ""){
            $temporada          = UsoTemporada::find(1);
            $temporadaName      = $temporada->temporada;
        } else{
            $temporada          = RangosTemporada::find($request->temporada);
            $temporadaName      = $temporada->temporada;
        }



        if($request->start_date == ""){
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;
        } else {
            $fromDate           = $request->start_date;
            $toDate             = $request->end_date;
        }



            //Request
            $RequestTemporadas          = $request->temporada;
            $RequestNaves               = $request->nave;
            $RequestExportadoras        = $request->exportadora;
            $RequestRecibidores         = $request->recibidor;
            $RequestBooking             = $request->booking;
            $RequestContenedor          = $request->contenedor;




            $muestrasCount           = PlanoEstiba::whereBetween('fecha', [$fromDate, $toDate])
                ->where('planta', $planta)
                ->where('especie', $especie)
                ->Naves($RequestNaves)
                ->Exportadoras($RequestExportadoras)
                ->Recibidores($RequestRecibidores)
                ->Booking($RequestBooking)
                ->Contenedor($RequestContenedor)
                ->count();



        if($muestrasCount > "8000"){

            $response = [
                'status' => 'error',
            ];



        } else {

            Excel::store(new ConsolidadoEstibaExport($fromDate, $toDate, $temporadaName, $RequestNaves, $RequestExportadoras, $RequestRecibidores, $RequestBooking, $RequestContenedor, $especie, $planta), '/Descargas/Despachos/Consolidado Estiba Despachos - Crispagold.xlsx');

            $response = [
                'status' => 'success',
                'url'    => $request->url.'Consolidado Estiba Despachos - QC MANAGER.xlsx',
            ];
        }


        return response()->json($response);




    }
















}
