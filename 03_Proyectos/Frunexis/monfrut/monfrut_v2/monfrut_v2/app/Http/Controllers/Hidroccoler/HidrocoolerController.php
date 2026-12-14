<?php

namespace App\Http\Controllers\Hidroccoler;

use App\Exports\Hidrocooler\ConsolidadoRegistrosHidrocoolerExport;
use App\Exports\Hidrocooler\RegistrosHidrocoolerExport;
use App\Http\Controllers\Controller;
use App\Models\Data\Inspector;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Hidrocooler\Hidrocooler;
use App\Models\Hidrocooler\HidrocoolerDetalle;
use App\Models\Temporadas\UsoTemporada;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;






class HidrocoolerController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }




    //INDEX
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


         $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();





         $hidrocooler   = Hidrocooler::whereBetween('fecha', [$fromDate, $toDate])
            ->orderBy('id', 'Desc')
            ->paginate(10);



        return  view('Hidrocooler.Index')
            ->with('hidrocooler', $hidrocooler)
            ->with('inspectores', $inspectores);


    }





     //GUARDAR
     public function Save(Request $request)
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);

         $fechaRequest      = Carbon::parse($request->fecha);
         $fecha             = $fechaRequest->format('Y-m-d');

         $fechaRequestRevision      = Carbon::parse($request->fecha_revision);
         $fechaRevision             = $fechaRequestRevision->format('Y-m-d');


         $hidrocoolerExist = Hidrocooler::where('fecha', $fecha)->where('fecha_revision', $fechaRevision)->count();

         if($hidrocoolerExist > 0){

             return back()
                 ->with('Validacion', 'ok');

         } else {

             $hidrocooler = new Hidrocooler();
             $hidrocooler->temporada                        = $temporada->temporada;
             $hidrocooler->fecha                            = $request->fecha;
             $hidrocooler->responsable                      = $request->responsable;
             $hidrocooler->fecha_revision                   = $request->fecha_revision;
             $hidrocooler->turno                            = $request->turno;
             $hidrocooler->producto_cloro                   = $request->producto_cloro;
             $hidrocooler->producto_cloro_gasto             = $request->producto_cloro_gasto;
             $hidrocooler->producto_acido                   = $request->producto_acido;
             $hidrocooler->producto_acido_gasto             = $request->producto_acido_gasto;
             $hidrocooler->producto_fungicida               = $request->producto_fungicida;
             $hidrocooler->producto_fungicida_gasto         = $request->producto_fungicida_gasto;
             $hidrocooler->observaciones                    = $request->observaciones;
             $hidrocooler->save();


             return redirect()->route('v2.Hidrocooler.edit', $hidrocooler->id)
                 ->with('Guardar-registro', 'ok');

         }





     }





    //EDITAR
    public function Edit($id)
    {

        $hidrocooler      = Hidrocooler::find($id);
        $muestras         = HidrocoolerDetalle::orderBy('id', 'Desc')->where('registro_id', $hidrocooler->id)->paginate(15);


        $exportadoras     = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies         = Especie::orderBy('nombre')->where('estado', 'Activo')->get();




        return view('Hidrocooler.Editar')
            ->with('hidrocooler', $hidrocooler)
            ->with('muestras', $muestras)
            ->with('exportadoras', $exportadoras)
            ->with('especies', $especies);



    }





    //INFO
    public function Info($id)
    {

        $hidrocooler         = Hidrocooler::find($id);
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();

        return view('Hidrocooler.Informacion')
            ->with('hidrocooler', $hidrocooler)
            ->with('inspectores', $inspectores);

    }






    //INFO UPDATE
    public function InfoUpdate(Request $request, $id)
    {

        $hidrocooler         = Hidrocooler::find($id);


        $fechaRequest      = Carbon::parse($request->fecha);
        $fecha             = $fechaRequest->format('Y-m-d');

        $fechaRequestRevision      = Carbon::parse($request->fecha_revision);
        $fechaRevision             = $fechaRequestRevision->format('Y-m-d');


        $hidrocoolerExist = Hidrocooler::where('fecha', $fecha)->where('fecha_revision', $fechaRevision)->where('id', '!=', $hidrocooler->id)->count();

        if($hidrocoolerExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $hidrocooler->fecha                            = $request->fecha;
            $hidrocooler->responsable                      = $request->responsable;
            $hidrocooler->fecha_revision                   = $request->fecha_revision;
            $hidrocooler->turno                            = $request->turno;
            $hidrocooler->producto_cloro                   = $request->producto_cloro;
            $hidrocooler->producto_cloro_gasto             = $request->producto_cloro_gasto;
            $hidrocooler->producto_acido                   = $request->producto_acido;
            $hidrocooler->producto_acido_gasto             = $request->producto_acido_gasto;
            $hidrocooler->producto_fungicida               = $request->producto_fungicida;
            $hidrocooler->producto_fungicida_gasto         = $request->producto_fungicida_gasto;
            $hidrocooler->observaciones                    = $request->observaciones;
            $hidrocooler->save();


             //Muestra
            HidrocoolerDetalle::where('registro_id', $hidrocooler->id)
            ->update([
                "temporada"                 => $hidrocooler->temporada,
                "fecha"                     => $hidrocooler->fecha,
                "responsable"               => $hidrocooler->responsable,
                "fecha_revision"            => $hidrocooler->fecha_revision,
                "turno"                     => $hidrocooler->turno,
            ]);



            return back()
                ->with('Update-registro', 'ok');

        }

    }








    //DELETE
    public function Delete($id)
    {

        $hidrocooler      = Hidrocooler::find($id);
        $hidrocooler->delete();

        return back()
            ->with('Delete-registro', 'ok');


    }









//*************************************MUESTRAS********************************** */
    public function SamplesSave(Request $request, $id)
    {

        $hidrocooler      = Hidrocooler::find($id);

        $exportadora  = Exportadora::find($request->exportadora_id);
        $especie      = Especie::find($request->especie_id);
        $variedad     = Variedad::find($request->variedad_id);



        $muestras = new HidrocoolerDetalle();
        $muestras->temporada                   = $hidrocooler->temporada;
        $muestras->fecha                       = $hidrocooler->fecha;
        $muestras->responsable                 = $hidrocooler->responsable;
        $muestras->fecha_revision              = $hidrocooler->fecha_revision;
        $muestras->turno                       = $hidrocooler->turno;

        $muestras->exportadora                 = $exportadora->nombre;
        $muestras->exportadora_id              = $exportadora->id;
        $muestras->lote                        = $request->lote;
        $muestras->especie                     = $especie->nombre;
        $muestras->especie_id                  = $especie->id;
        $muestras->variedad                    = $variedad->nombre;
        $muestras->variedad_id                 = $variedad->id;
        $muestras->hora_recepcion              = $request->hora_recepcion;
        $muestras->hora_inicio                 = $request->hora_inicio;
        $muestras->velocidad_cadena            = $request->velocidad_cadena;
        $muestras->tiempo                      = $request->tiempo;
        $muestras->temp_agua                   = $request->temp_agua;
        $muestras->temp_pulpa_entrada          = $request->temp_pulpa_entrada;
        $muestras->temp_pulpa_salida_alto      = $request->temp_pulpa_salida_alto;
        $muestras->temp_pulpa_salida_medio     = $request->temp_pulpa_salida_medio;
        $muestras->temp_pulpa_salida_bajo      = $request->temp_pulpa_salida_bajo;
        $muestras->cloro_ppm                   = $request->cloro_ppm;
        $muestras->cloro_ph                    = $request->cloro_ph;
        $muestras->cloro_mv                    = $request->cloro_mv;
        $muestras->turbidez_ntu                = $request->turbidez_ntu;
        $muestras->accion_correctiva           = Str::upper($request->accion_correctiva);
        $muestras->registro_id                 = $hidrocooler->id;
        $muestras->save();



        return back()
            ->with('Guardar-registro', 'ok');


    }





    //EDITAR MUESTRA
    public function SamplesEdit($id)
    {

        $muestras         = HidrocoolerDetalle::find($id);
        $hidrocooler      = Hidrocooler::find($muestras->registro_id);

        $exportadoras     = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies         = Especie::orderBy('nombre')->where('estado', 'Activo')->get();


        return view('Hidrocooler.EditarMuestra')
            ->with('hidrocooler', $hidrocooler)
            ->with('muestras', $muestras)
            ->with('exportadoras', $exportadoras)
            ->with('especies', $especies);

    }




    //SAMPLE UPDATE
    public function SamplesUpdate(Request $request, $id)
    {

        $muestras     = HidrocoolerDetalle::find($id);

        $exportadora  = Exportadora::find($request->exportadora_id);
        $especie      = Especie::find($request->especie_id);
        $variedad     = Variedad::find($request->variedad_id);



        $muestras->exportadora                 = $exportadora->nombre;
        $muestras->exportadora_id              = $exportadora->id;
        $muestras->lote                        = $request->lote;
        $muestras->especie                     = $especie->nombre;
        $muestras->especie_id                  = $especie->id;
        $muestras->variedad                    = $variedad->nombre;
        $muestras->variedad_id                 = $variedad->id;
        $muestras->hora_recepcion              = $request->hora_recepcion;
        $muestras->hora_inicio                 = $request->hora_inicio;
        $muestras->velocidad_cadena            = $request->velocidad_cadena;
        $muestras->tiempo                      = $request->tiempo;
        $muestras->temp_agua                   = $request->temp_agua;
        $muestras->temp_pulpa_entrada          = $request->temp_pulpa_entrada;
        $muestras->temp_pulpa_salida_alto      = $request->temp_pulpa_salida_alto;
        $muestras->temp_pulpa_salida_medio     = $request->temp_pulpa_salida_medio;
        $muestras->temp_pulpa_salida_bajo      = $request->temp_pulpa_salida_bajo;
        $muestras->cloro_ppm                   = $request->cloro_ppm;
        $muestras->cloro_ph                    = $request->cloro_ph;
        $muestras->cloro_mv                    = $request->cloro_mv;
        $muestras->turbidez_ntu                = $request->turbidez_ntu;
        $muestras->accion_correctiva           = Str::upper($request->accion_correctiva);
        $muestras->save();



        return back()
            ->with('Update-registro', 'ok');
    }





    //ELIMINAR
    public function SamplesDelete($id)
    {

        $muestras         = HidrocoolerDetalle::find($id);
        $muestras->delete();

        return back()
            ->with('Delete-registro', 'ok');

    }





    //DOWNLOAD EXCEL
    public function SamplesDownloadExcel($id)
    {

        $hidrocooler      = Hidrocooler::find($id);



        return Excel::download(new RegistrosHidrocoolerExport($hidrocooler), 'Registros Hidrocooler - QC MANAGER.xlsx');

    }





    //CONSOLIDADO
    public function Consolidado(Request $request)
    {

        $especie = Especie::find($request->especie_id);

        $exportadoras         = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $variedades           = Variedad::orderBy('nombre')->where('especie_id', $especie->id)->where('estado', 'Activo')->get();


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
        $RequestExportadoras            = $request->exportadora_id;
        $RequestLote                    = $request->lote;
        $RequestVariedades              = $request->variedad_id;


        $hidrocooler   = HidrocoolerDetalle::whereBetween('fecha', [$fromDate, $toDate])
            ->where('especie_id', $especie->id)
            ->Exportadoras($RequestExportadoras)
            ->Lote($RequestLote)
            ->Variedad($RequestVariedades)
            ->orderBy('id', 'Desc')
            ->paginate(10);




        return view('Hidrocooler.Consolidado')
            ->with('hidrocooler', $hidrocooler)
            ->with('especie', $especie)
            ->with('exportadoras', $exportadoras)
            ->with('variedades', $variedades)
            //REQUEST
            ->with('RequestExportadoras', $RequestExportadoras)
            ->with('RequestLote', $RequestLote)
            ->with('RequestVariedades', $RequestVariedades)
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate);



    }






     //CONSOLIDADO DOWNLOAD EXCEL
     public function  ConsolidadoDownloadExcel(Request $request)
     {

         $especie = Especie::find($request->especie_id);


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
         $RequestExportadoras            = $request->exportadora_id;
         $RequestLote                    = $request->lote;
         $RequestVariedades              = $request->variedad_id;
         $RequestEspecies                = $especie->id;



        $hidrocoolerCount   = HidrocoolerDetalle::whereBetween('fecha', [$fromDate, $toDate])
            ->where('especie_id', $especie->id)
            ->Exportadoras($RequestExportadoras)
            ->Lote($RequestLote)
            ->Variedad($RequestVariedades)
            ->count();



         if($hidrocoolerCount > "5000"){

             $response = [
                 'status' => 'error',
             ];

         } else {
             Excel::store(new ConsolidadoRegistrosHidrocoolerExport($fromDate, $toDate, $RequestExportadoras, $RequestLote, $RequestVariedades, $RequestEspecies), '/Descargas/Hidrocooler/Consolidado Registros de Hidrocooler - QC MANAGER.xlsx');

             $response = [
                 'status' => 'success',
                 'url' => $request->url.'Consolidado Registros de Hidrocooler - QC MANAGER.xlsx',
             ];
         }

         return response()->json($response);



     }






     //INFORME PDF
     public function InformePdf($id)
     {


        $hidrocooler      = Hidrocooler::find($id);
        $muestras         = HidrocoolerDetalle::orderBy('id', 'Desc')->where('registro_id', $hidrocooler->id)->get();
        $muestrasCount    = HidrocoolerDetalle::orderBy('id', 'Desc')->where('registro_id', $hidrocooler->id)->count();




        $pdf = PDF::loadView('Hidrocooler.PDF',
        compact(
       'hidrocooler',
       'muestras',
       'muestrasCount',
        ));

        $pdf->set_option('isRemoteEnabled', true);
        $pdf->set_option('defaultFont', 'sans-serif');
        $pdf->setPaper('LETTER', 'landscape');


        return $pdf->stream('Informe Registros de Hidrocooler.Pdf');


     }


















}
