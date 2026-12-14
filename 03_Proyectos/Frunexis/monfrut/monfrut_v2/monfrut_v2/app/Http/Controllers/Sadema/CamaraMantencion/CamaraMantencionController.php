<?php

namespace App\Http\Controllers\Sadema\CamaraMantencion;

use App\Exports\Sadema\CamaraMantencion\ConsolidadoRegistrosCamaraMantencionExport;
use App\Exports\Sadema\CamaraMantencion\RegistrosCamaraMantencionExport;
use App\Http\Controllers\Controller;
use App\Models\Data\Inspector;
use App\Models\Especies\Especie;
use App\Models\Sadema\CamaraMantencion\CamaraMantencion;
use App\Models\Sadema\CamaraMantencion\CamaraMantencionMuestra;
use App\Models\Temporadas\UsoTemporada;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;





class CamaraMantencionController extends Controller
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


        $hora                = now()->isoFormat('HH:mm');
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();

        //Request
        $RequestCamara                 = $request->camara;
        $RequestCodigo                 = $request->codigo;



        $camaras   = CamaraMantencion::whereBetween('fecha', [$fromDate, $toDate])
            ->Camara($RequestCamara)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);


        return view('Sadema.CamaraMantencion.Index')
          ->with('hora', $hora)
          ->with('inspectores', $inspectores)
          ->with('camaras', $camaras);



    }






    //GUARDAR
    public function Save(Request $request)
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $fechaFormat    = Carbon::parse($request->fecha)->format('Y-m-d');


        $camarasExist   = CamaraMantencion::whereBetween('fecha', [$fromDate, $toDate])->where('camara', $request->camara)->count();


        if($camarasExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $camaras = new CamaraMantencion();
            $camaras->temporada                = $temporada->temporada;
            $camaras->fecha                    = $request->fecha.' '.$request->hora_inicio;
            $camaras->hora_inicio              = $request->hora_inicio;
            $camaras->camara                   = $request->camara;
            $camaras->operador_inicio          = $request->operador_inicio;
            $camaras->operador_termino         = $request->operador_termino;
            $camaras->observaciones            = $request->observaciones;
            $camaras->estado                   = 'Activo';
            $camaras->save();


            $camarasFind    = CamaraMantencion::find($camaras->id);
            $camarasFind->codigo                    = Str::upper('CM-'.$camarasFind->id);
            $camarasFind->save();


            return redirect()->route('sadema.camaraMantencion.edit', $camaras->id)
                ->with('Guardar-registro', 'ok');

        }




    }







    //EDITAR
    public function Edit($id)
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $camaras       = CamaraMantencion::find($id);
        $hora          = now()->isoFormat('HH:mm');
        $especies      = Especie::orderBy('nombre')->where('estado', 'Activo')->get();


        //MUESTRAS
        $muestras      = CamaraMantencionMuestra::orderBy('id', 'Desc')->where('registro_id', $camaras->id)->get();

        //->addMinutes

        $HoraInicio          = $camaras->fecha->format('H:i:s');
        $sumaHoraInicio      = $camaras->fecha->addHours(10);
        $horaFinal           = $sumaHoraInicio->format('H:i:s');
        $horaActual          = Carbon::now()->format('H:i:s');


        //PROMEDIOS
        $avgPulpa_1     = CamaraMantencionMuestra::where('registro_id', $camaras->id)->where('temp_pulpa_1', '>', 0)->avg('temp_pulpa_1');
        $avgPulpa_2     = CamaraMantencionMuestra::where('registro_id', $camaras->id)->where('temp_pulpa_2', '>', 0)->avg('temp_pulpa_2');
        $avgAmbiente    = CamaraMantencionMuestra::where('registro_id', $camaras->id)->where('temp_ambiente', '>', 0)->avg('temp_ambiente');


        return view('Sadema.CamaraMantencion.Editar')
            ->with('camaras', $camaras)
            ->with('muestras', $muestras)
            ->with('hora', $hora)
            ->with('especies', $especies)
            ->with('HoraInicio', $HoraInicio)
            ->with('horaFinal', $horaFinal)
            ->with('horaActual', $horaActual)
            //PROMEDIOS
            ->with('avgPulpa_1', $avgPulpa_1)
            ->with('avgPulpa_2', $avgPulpa_2)
            ->with('avgAmbiente', $avgAmbiente);


    }







    //INFORMACION
    public function Info($id)
    {

        $camaras             = CamaraMantencion::find($id);
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();



        return view('Sadema.CamaraMantencion.Informacion')
            ->with('camaras', $camaras)
            ->with('inspectores', $inspectores);

    }







    //INFO UPDATE
    public function InfoUpdate(Request $request, $id)
    {

          $camaras            = CamaraMantencion::find($id);


          //Temporada
          $temporada          = UsoTemporada::find(1);
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;

          $fechaFormat    = Carbon::parse($request->fecha)->format('Y-m-d');

          $camarasExist   = CamaraMantencion::whereBetween('fecha', [$fromDate, $toDate])->where('camara', $request->camara)->where('id', '!=', $camaras->id)->count();


          if($camarasExist > 0){

              return back()
                  ->with('Validacion', 'ok');

          } else {

              $camaras->temporada                = $temporada->temporada;
              $camaras->fecha                    = $request->fecha.' '.$request->hora_inicio;
              $camaras->hora_inicio              = $request->hora_inicio;
              $camaras->camara                   = $request->camara;
              $camaras->operador_inicio          = $request->operador_inicio;
              $camaras->operador_termino         = $request->operador_termino;
              $camaras->observaciones            = $request->observaciones;
              $camaras->estado                   = $request->estado;
              $camaras->save();




               //Muestras
               CamaraMantencionMuestra::where('registro_id', $camaras->id)
               ->update([
                   "codigo"                          => $camaras->codigo,
                   "temporada"                       => $camaras->temporada,
                   "fecha"                           => $camaras->fecha,
                   "hora_inicio"                     => $camaras->hora_inicio,
                   "camara"                          => $camaras->camara,
                   "observaciones"                   => $camaras->observaciones,
                   "estado"                          => $camaras->estado,
               ]);




              return back()
                  ->with('Update-registro', 'ok');

          }


    }








    //DELETE
    public function Delete($id)
    {

        $camaras = CamaraMantencion::find($id);
        $camaras->delete();



        return back()
            ->with('Delete-registro', 'ok');

    }










    //DESCARGA EXCEL
    public function Excel(Request $request, $id)
    {

        $camaras = CamaraMantencion::find($id);


        return Excel::download(new RegistrosCamaraMantencionExport($camaras), 'Registros Control T° Cámara Mantención - QC MANAGER.xlsx');
    }











    //DESCARGA PDF
    public function  PDF($id)
    {


        $camaras = CamaraMantencion::find($id);

        //MUESTRAS
        $muestras      = CamaraMantencionMuestra::orderBy('id', 'Desc')->where('registro_id', $camaras->id)->get();
        $muestrasCount = CamaraMantencionMuestra::orderBy('id', 'Desc')->where('registro_id', $camaras->id)->count();


        $pdf = PDF::loadView('Sadema.CamaraMantencion.PDF',
        compact(
        'camaras',
        'muestras',
        'muestrasCount',
        ));

        $pdf->set_option('isRemoteEnabled', true);
        $pdf->set_option('defaultFont', 'sans-serif');
        $pdf->setPaper('LETTER', 'landscape');


        return $pdf->stream('Informe T° Cámara Mantención.Pdf');


    }









    //CONSOLIDADO
    public function Consolidado(Request $request)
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



           $especies            = Especie::orderBy('nombre')->where('estado', 'Activo')->get();



           //Request
            $RequestCamara                 = $request->camara;
            $RequestCodigo                 = $request->codigo;
            $RequestEspecie                = $request->especie_id;
            $RequestVariedad               = $request->variedad_id;



           $camaras   = CamaraMantencionMuestra::whereBetween('fecha', [$fromDate, $toDate])
               ->Camara($RequestCamara)
               ->Codigo($RequestCodigo)
               ->Especie($RequestEspecie)
               ->Variedad($RequestVariedad)
               ->orderBy('registro_id', 'Desc')
               ->orderBy('id', 'asc')
               ->paginate(20);





           return view('Sadema.CamaraMantencion.Consolidado')
            ->with('camaras', $camaras)
            ->with('especies', $especies)
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('RequestCamara', $RequestCamara)
            ->with('RequestCodigo', $RequestCodigo)
            ->with('RequestEspecie', $RequestEspecie)
            ->with('RequestVariedad', $RequestVariedad);



    }








    //CONSOLIDADO DOWNLOAD EXCEL
    public function  ExportExcel(Request $request)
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
        $RequestCamara                 = $request->camara;
        $RequestCodigo                 = $request->codigo;
        $RequestEspecie                = $request->especie_id;
        $RequestVariedad               = $request->variedad_id;


        $camarasCount   = CamaraMantencionMuestra::whereBetween('fecha', [$fromDate, $toDate])
            ->Camara($RequestCamara)
            ->Codigo($RequestCodigo)
            ->Especie($RequestEspecie)
            ->Variedad($RequestVariedad)
            ->orderBy('registro_id', 'Desc')
            ->orderBy('id', 'asc')
            ->count();



        if($camarasCount > "7000"){

            $response = [
                'status' => 'error',
            ];

        } else {

            Excel::store(new ConsolidadoRegistrosCamaraMantencionExport($fromDate, $toDate, $RequestCamara, $RequestCodigo, $RequestEspecie, $RequestVariedad), '/Descargas/Sadema/Consolidado Registros de T° en Cámara Mantención - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Registros de T° en Cámara Mantención - QC MANAGER.xlsx',
            ];
        }

        return response()->json($response);



    }







}
