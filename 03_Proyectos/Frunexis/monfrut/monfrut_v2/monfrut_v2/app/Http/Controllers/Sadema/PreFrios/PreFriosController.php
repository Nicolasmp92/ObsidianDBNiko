<?php

namespace App\Http\Controllers\Sadema\PreFrios;

use App\Exports\Sadema\PreFrios\ConsolidadoRegistrosPreFrioExport;
use App\Exports\Sadema\PreFrios\RegistrosPreFrioExport;
use App\Http\Controllers\Controller;
use App\Models\Data\Inspector;
use App\Models\Especies\Especie;
use App\Models\Sadema\ControlPreFrio\PreFrio;
use App\Models\Sadema\ControlPreFrio\PreFrioMuestras;
use App\Models\Temporadas\UsoTemporada;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;




class PreFriosController extends Controller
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



        $especies            = Especie::orderBy('nombre')->where('estado', 'Activo')->get();
        $hora                = now()->isoFormat('HH:mm');
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();

        //Request
        $RequestPreFrio                = $request->numero_prefrio;
        $RequestCodigo                 = $request->codigo;



        $preFrios   = PreFrio::whereBetween('fecha', [$fromDate, $toDate])
            ->PreFrio($RequestPreFrio)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);


        return view('Sadema.PreFrios.Index')
          ->with('especies', $especies)
          ->with('hora', $hora)
          ->with('inspectores', $inspectores)
          ->with('preFrios', $preFrios);



    }






    //GUARDAR
    public function Save(Request $request)
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;

        $especies       = Especie::find($request->especie_id);
        $fechaFormat    = Carbon::parse($request->fecha)->format('Y-m-d');

         //Códigos
         $CodEspecie           = Str::of($especies->nombre)->substr(0, 1);


        $preFrioExist = PreFrio::whereBetween('fecha', [$fromDate, $toDate])->where('numero_prefrio', $request->numero_prefrio)->where('estado', 'Activo')->count();


        //CANT BINS/PALLET
        if($request->cant_pallets == ""){
            $cantidadPallets = 0;
        } else {
            $cantidadPallets = $request->cant_pallets;
        }

        if($request->cant_bins == ""){
            $cantidadBins = 0;
        } else {
            $cantidadBins = $request->cant_bins;
        }




        if($preFrioExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $preFrios = new PreFrio();
            $preFrios->temporada                = $temporada->temporada;
            $preFrios->fecha                    = $request->fecha;
            $preFrios->especie                  = $especies->nombre;
            $preFrios->especie_id               = $especies->id;
            $preFrios->tipo_embalaje            = Str::upper($request->tipo_embalaje);
            $preFrios->tipo_ingreso             = $request->tipo_ingreso;
            $preFrios->cant_pallets             = $cantidadPallets;
            $preFrios->cant_bins                = $cantidadBins;
            $preFrios->hora_inicio              = $request->hora_inicio;
            $preFrios->hora_inversion_1         = $request->hora_inversion_1;
            $preFrios->hora_reanudacion_1       = $request->hora_reanudacion_1;
            $preFrios->hora_termino             = $request->hora_termino;
            $preFrios->numero_prefrio           = $request->numero_prefrio;
            $preFrios->hora_inversion_2         = $request->hora_inversion_2;
            $preFrios->hora_reanudacion_2       = $request->hora_reanudacion_2;
            $preFrios->operador_inicio          = $request->operador_inicio;
            $preFrios->operador_termino         = $request->operador_termino;
            $preFrios->fecha_termino            = $request->fecha_termino;
            $preFrios->observaciones            = $request->observaciones;
            $preFrios->estado                   = 'Activo';
            $preFrios->save();


            $preFriosFind    = PreFrio::find($preFrios->id);
            $preFriosFind->codigo                    = Str::upper($CodEspecie.'PF-'.$preFriosFind->id);
            $preFriosFind->save();


            return redirect()->route('sadema.preFrios.edit', $preFrios->id)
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


        $preFrios      = PreFrio::find($id);
        $hora          = now()->isoFormat('HH:mm');


        //MUESTRAS
        $muestrasIzquierda    = PreFrioMuestras::orderBy('posicion', 'asc')->where('registro_id', $preFrios->id)->where('tipo_transito', 1)->where('orientacion', 'IZQUIERDA')->get();
        $muestrasDerecha      = PreFrioMuestras::orderBy('posicion', 'asc')->where('registro_id', $preFrios->id)->where('tipo_transito', 1)->where('orientacion', 'DERECHA')->get();

        $preFriosActivos      = PreFrio::whereBetween('fecha', [$fromDate, $toDate])->where('estado', 'Activo')->get();


        return view('Sadema.PreFrios.Editar')
            ->with('preFrios', $preFrios)
            ->with('preFriosActivos', $preFriosActivos)
            ->with('hora', $hora)
            ->with('muestrasIzquierda', $muestrasIzquierda)
            ->with('muestrasDerecha', $muestrasDerecha);

    }









    //INFORMACION
    public function Info($id)
    {

        $preFrios            = PreFrio::find($id);
        $especies            = Especie::orderBy('nombre')->where('estado', 'Activo')->get();
        $hora                = now()->isoFormat('HH:mm');
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();



        return view('Sadema.PreFrios.Informacion')
            ->with('preFrios', $preFrios)
            ->with('especies', $especies)
            ->with('hora', $hora)
            ->with('inspectores', $inspectores);

    }







    //INFO UPDATE
    public function InfoUpdate(Request $request, $id)
    {

        $preFrios            = PreFrio::find($id);


          //Temporada
          $temporada          = UsoTemporada::find(1);
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;

          $especies       = Especie::find($request->especie_id);
          $fechaFormat    = Carbon::parse($request->fecha)->format('Y-m-d');

           //Códigos
           $CodEspecie           = Str::of($especies->nombre)->substr(0, 1);


          $preFrioExist = PreFrio::whereBetween('fecha', [$fromDate, $toDate])->where('numero_prefrio', $request->numero_prefrio)->where('id', '!=', $preFrios->id)->where('estado', 'Activo')->count();


          //CANT BINS/PALLET
          if($request->cant_pallets == ""){
              $cantidadPallets = 0;
          } else {
              $cantidadPallets = $request->cant_pallets;
          }

          if($request->cant_bins == ""){
              $cantidadBins = 0;
          } else {
              $cantidadBins = $request->cant_bins;
          }



          //ESTADO AUTOMATICO
          if($request->hora_termino != "" || $request->fecha_termino != ""){
            $estado = 'Inactivo';
          } else {
            $estado = 'Activo';
          }



          if($preFrioExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $preFrios->temporada                = $temporada->temporada;
            $preFrios->fecha                    = $request->fecha;
            $preFrios->especie                  = $especies->nombre;
            $preFrios->especie_id               = $especies->id;
            $preFrios->tipo_embalaje            = Str::upper($request->tipo_embalaje);
            $preFrios->tipo_ingreso             = $request->tipo_ingreso;
            $preFrios->cant_pallets             = $cantidadPallets;
            $preFrios->cant_bins                = $cantidadBins;
            $preFrios->hora_inicio              = $request->hora_inicio;
            $preFrios->hora_inversion_1         = $request->hora_inversion_1;
            $preFrios->hora_reanudacion_1       = $request->hora_reanudacion_1;
            $preFrios->hora_termino             = $request->hora_termino;
            $preFrios->numero_prefrio           = $request->numero_prefrio;
            $preFrios->hora_inversion_2         = $request->hora_inversion_2;
            $preFrios->hora_reanudacion_2       = $request->hora_reanudacion_2;
            $preFrios->operador_inicio          = $request->operador_inicio;
            $preFrios->operador_termino         = $request->operador_termino;
            $preFrios->fecha_termino            = $request->fecha_termino;
            $preFrios->observaciones            = $request->observaciones;
            $preFrios->estado                   = $estado;
            $preFrios->save();


            $preFriosFind    = PreFrio::find($preFrios->id);
            $preFriosFind->codigo                    = Str::upper($CodEspecie.'PF-'.$preFriosFind->id);
            $preFriosFind->save();



             //Muestras
             PreFrioMuestras::where('registro_id', $preFrios->id)
             ->update([
                 "codigo"                          => $preFriosFind->codigo,
                 "temporada"                       => $preFriosFind->temporada,
                 "fecha"                           => $preFriosFind->fecha,
                 "especie"                         => $preFriosFind->especie,
                 "especie_id"                      => $preFriosFind->especie_id,
                 "tipo_embalaje"                   => $preFriosFind->tipo_embalaje,
                 "tipo_ingreso"                    => $preFriosFind->tipo_ingreso,
                 "cant_pallets"                    => $preFriosFind->cant_pallets,
                 "cant_bins"                       => $preFriosFind->cant_bins,
                 "hora_inicio"                     => $preFriosFind->hora_inicio,
                 "hora_inversion_1"                => $preFriosFind->hora_inversion_1,
                 "hora_reanudacion_1"              => $preFriosFind->hora_reanudacion_1,
                 "hora_termino"                    => $preFriosFind->hora_termino,
                 "numero_prefrio"                  => $preFriosFind->numero_prefrio,
                 "hora_inversion_2"                => $preFriosFind->hora_inversion_2,
                 "hora_reanudacion_2"              => $preFriosFind->hora_reanudacion_2,
                 "operador_inicio"                 => $preFriosFind->operador_inicio,
                 "operador_termino"                => $preFriosFind->operador_termino,
                 "fecha_termino"                   => $preFriosFind->fecha_termino,
                 "horas_activo"                    => $preFriosFind->horas_activo,
             ]);




            return back()
                ->with('Update-registro', 'ok');

        }


    }








    //DELETE
    public function Delete($id)
    {

        $preFrios = PreFrio::find($id);
        $preFrios->delete();



        return back()
            ->with('Delete-registro', 'ok');

    }










    //DESCARGA EXCEL
    public function Excel(Request $request, $id)
    {

        $preFrios = PreFrio::find($id);


        return Excel::download(new RegistrosPreFrioExport($preFrios), 'Registros Control de Pre Frío - QC MANAGER.xlsx');
    }







    //DESCARGA PDF
    public function  PDF($id)
    {


        $preFrios = PreFrio::find($id);

        //MUESTRAS
        $muestrasIzquierda            = PreFrioMuestras::orderBy('posicion', 'asc')->where('registro_id', $preFrios->id)->where('tipo_transito', 1)->where('orientacion', 'IZQUIERDA')->get();
        $muestrasIzquierdaCount       = PreFrioMuestras::orderBy('posicion', 'asc')->where('registro_id', $preFrios->id)->where('tipo_transito', 1)->where('orientacion', 'IZQUIERDA')->count();
        $muestrasDerecha              = PreFrioMuestras::orderBy('posicion', 'asc')->where('registro_id', $preFrios->id)->where('tipo_transito', 1)->where('orientacion', 'DERECHA')->get();
        $muestrasDerechaCount         = PreFrioMuestras::orderBy('posicion', 'asc')->where('registro_id', $preFrios->id)->where('tipo_transito', 1)->where('orientacion', 'DERECHA')->count();

        $muestrasTransitorias         = PreFrioMuestras::orderBy('posicion', 'asc')->orderBy('id', 'asc')->where('registro_id', $preFrios->id)->where('tipo_transito', 2)->get();
        $muestrasTransitoriasCount    = PreFrioMuestras::orderBy('posicion', 'asc')->orderBy('id', 'asc')->where('registro_id', $preFrios->id)->where('tipo_transito', 2)->count();


        $pdf = PDF::loadView('Sadema.PreFrios.PDF',
        compact(
        'preFrios',
        'muestrasIzquierda',
        'muestrasDerecha',
        'muestrasDerechaCount',
        'muestrasTransitorias',
        'muestrasIzquierdaCount',
        'muestrasTransitoriasCount',
        ));

        $pdf->set_option('isRemoteEnabled', true);
        $pdf->set_option('defaultFont', 'sans-serif');
        $pdf->setPaper('LETTER', 'landscape');


        return $pdf->stream('Informe Registros de Pre Frío.Pdf');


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
           $RequestPreFrio                = $request->numero_prefrio;
           $RequestCodigo                 = $request->codigo;
           $RequestEspecie                = $request->especie_id;



           $preFrios   = PreFrioMuestras::whereBetween('fecha', [$fromDate, $toDate])
               ->PreFrio($RequestPreFrio)
               ->Codigo($RequestCodigo)
               ->Especie($RequestEspecie)
               ->orderBy('registro_id', 'Desc')
               ->orderBy('orientacion')
               ->orderBy('posicion', 'asc')
               ->paginate(20);





           return view('Sadema.PreFrios.Consolidado')
            ->with('preFrios', $preFrios)
            ->with('especies', $especies)
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('RequestPreFrio', $RequestPreFrio)
            ->with('RequestCodigo', $RequestCodigo)
            ->with('RequestEspecie', $RequestEspecie);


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
         $RequestPreFrio                = $request->numero_prefrio;
         $RequestCodigo                 = $request->codigo;
         $RequestEspecie                = $request->especie_id;



         $preFriosCount   = PreFrioMuestras::whereBetween('fecha', [$fromDate, $toDate])
            ->PreFrio($RequestPreFrio)
            ->Codigo($RequestCodigo)
            ->Especie($RequestEspecie)
            ->orderBy('registro_id', 'Desc')
            ->count();



        if($preFriosCount > "7000"){

            $response = [
                'status' => 'error',
            ];

        } else {

            Excel::store(new ConsolidadoRegistrosPreFrioExport($fromDate, $toDate, $RequestPreFrio, $RequestCodigo, $RequestEspecie), '/Descargas/Sadema/Consolidado Registros de Pre Frio - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Registros de Pre Frio - QC MANAGER.xlsx',
            ];
        }

        return response()->json($response);



    }















}
