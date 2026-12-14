<?php

namespace App\Http\Controllers\SecadoNueces\Control;

use App\Exports\SecadoNueces\MuestrasSecadoNuecesConsolidadoExport;
use App\Http\Controllers\Controller;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\SecadoNueces\Control\ControlHumedadMuestra;
use App\Models\SecadoNueces\Data\DataSecador;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;




class ConsolidadosController extends Controller
{



    public function __construct()
    {

        $this->middleware('auth');

    }





    //CONSOLIDADO INDEX
    public function Index(Request $request)
    {

          //Temporada
          $temporada          = UsoTemporada::find(1);

          if($request->start_date == ""){
             $fromDate           = $temporada->fecha_inicio;
             $toDate             = $temporada->fecha_termino;
          } else {
             $fromDate           = $request->start_date;
             $toDate             = $request->end_date;
          }




          $especies        = Especie::find(12);
          $variedades      = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
          $exportadoras    = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
          $secadores       = DataSecador::orderBy('nombre')->where('estado', 'Activo')->get();
          $productores     = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();




              //Request
              $RequestSecador                = $request->secador_id;
              $RequestVariedades             = $request->variedad_id;
              $RequestExportadoras           = $request->exportadora_id;
              $RequestProductores            = $request->productor_id;
              $RequestCSG                    = $request->csg;
              $RequestCodigo                 = $request->codigo;







            $controles   = ControlHumedadMuestra::whereBetween('fecha_inicio', [$fromDate, $toDate])
                ->Secador($RequestSecador)
                ->Variedades($RequestVariedades)
                ->Exportadoras($RequestExportadoras)
                ->Productores($RequestProductores)
                ->CSG($RequestCSG)
                ->Codigo($RequestCodigo)
                ->orderBy('id', 'Desc')
                ->paginate(20);






        return view('SecadoNueces.ControlHumedad.Consolidados')
            ->with('controles', $controles)
            ->with('especies', $especies)
            ->with('variedades', $variedades)
            ->with('exportadoras', $exportadoras)
            ->with('secadores', $secadores)
            ->with('productores', $productores)
            //REQUEST
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('RequestSecador', $RequestSecador)
            ->with('RequestVariedades', $RequestVariedades)
            ->with('RequestExportadoras', $RequestExportadoras)
            ->with('RequestProductores', $RequestProductores)
            ->with('RequestCSG', $RequestCSG)
            ->with('RequestCodigo', $RequestCodigo);


    }







    //EXPORTAR CONSOLIDADO
    public function ExportExcel(Request $request)
    {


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
          $RequestSecador                = $request->secador_id;
          $RequestVariedades             = $request->variedad_id;
          $RequestExportadoras           = $request->exportadora_id;
          $RequestProductores            = $request->productor_id;
          $RequestCSG                    = $request->csg;
          $RequestCodigo                 = $request->codigo;





            //Procesos
            $muestrasCount  = ControlHumedadMuestra::whereBetween('fecha_inicio', [$fromDate, $toDate])
                ->Secador($RequestSecador)
                ->Variedades($RequestVariedades)
                ->Exportadoras($RequestExportadoras)
                ->Productores($RequestProductores)
                ->CSG($RequestCSG)
                ->Codigo($RequestCodigo)
                ->count();







        if($muestrasCount > "10000"){
            $response = [
                'status' => 'error',
            ];
        } else {
            Excel::store(new MuestrasSecadoNuecesConsolidadoExport($fromDate, $toDate, $RequestSecador, $RequestVariedades, $RequestExportadoras, $RequestProductores, $RequestCSG, $RequestCodigo), '/Descargas/Nueces/Consolidado Muestras Secado de Nueces - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Muestras Secado de Nueces - QC MANAGER.xlsx',
            ];
        }

        return response()->json($response);


    }










}
