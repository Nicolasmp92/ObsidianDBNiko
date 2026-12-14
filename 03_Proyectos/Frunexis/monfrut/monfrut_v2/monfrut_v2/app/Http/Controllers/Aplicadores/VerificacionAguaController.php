<?php

namespace App\Http\Controllers\Aplicadores;

use App\Exports\Aplicadores\VerificacionAgua\ConsolidadoRegistrosVerificacionAguaExport;
use App\Exports\Aplicadores\VerificacionAgua\RegistrosVerificacionAguaExport;
use App\Http\Controllers\Controller;
use App\Models\Aplicadores\VerificacionAgua\VerificacionAgua;
use App\Models\Aplicadores\VerificacionAgua\VerificacionAguaMuestra;
use App\Models\Data\Inspector;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Temporadas\UsoTemporada;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;





class VerificacionAguaController extends Controller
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
        $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies            = Especie::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();



        //Request
        $RequestExportadoras           = $request->exportadora_id;
        $RequestProductores            = $request->productor_id;
        $RequestCSG                    = $request->csg;
        $RequestEspecies               = $request->especie_id;
        $RequestVariedades             = $request->variedad_id;
        $RequestCodigo                 = $request->codigo;



        $verificaciones   = VerificacionAgua::whereBetween('fecha', [$fromDate, $toDate])
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Especies($RequestEspecies)
            ->Variedades($RequestVariedades)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);




        return view('Aplicadores.VerificacionAgua.Index')
          ->with('verificaciones', $verificaciones)
          ->with('inspectores', $inspectores)
          ->with('exportadoras', $exportadoras)
          ->with('productores', $productores)
          ->with('especies', $especies);



    }






    //GUARDAR
    public function Save(Request $request)
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        //FIND
        $exportadoras       = Exportadora::find($request->exportadora_id);
        // $productores        = Productor::find($request->productor_id);
        // $campos             = ProductorCampo::find($request->campo_id);
        $especies           = Especie::find($request->especie_id);
        $variedades         = Variedad::find($request->variedad_id);



        $fechaFormat        = Carbon::parse($request->fecha)->format('Y-m-d');



        $verificacionesExist = VerificacionAgua::where('fecha', $fechaFormat)
            ->where('exportadora_id', $request->nombre_maquina)
            ->where('especie_id', $especies->id)
            ->where('variedad_id', $variedades->id)
            ->where('turno', $request->turno)
            ->count();



        if($verificacionesExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $verificaciones = new VerificacionAgua();
            $verificaciones->temporada                   = $temporada->temporada;
            $verificaciones->fecha                       = $request->fecha;
            $verificaciones->exportadora_id              = $exportadoras->id;
            $verificaciones->exportadora                 = $exportadoras->nombre;
            $verificaciones->especie_id                  = $especies->id;
            $verificaciones->especie                     = $especies->nombre;
            $verificaciones->variedad_id                 = $variedades->id;
            $verificaciones->variedad                    = $variedades->nombre;
            $verificaciones->verificador                 = $request->verificador;
            $verificaciones->turno                       = $request->turno;
            $verificaciones->observaciones               = $request->observaciones;
            $verificaciones->estado                      = 'Activo';
            $verificaciones->save();


            $verificacionesFind    = VerificacionAgua::find($verificaciones->id);
            $verificacionesFind->codigo                    = Str::upper('VA-'.$verificacionesFind->id);
            $verificacionesFind->save();


            return redirect()->route('aplicadores.verificacionAgua.edit', $verificaciones->id)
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


        $verificaciones     = VerificacionAgua::find($id);
        $hora               = now()->isoFormat('HH:mm');
        // $horaSegundos       = now()->isoFormat('HH:mm');
        // dd($hora);
        $muestras           = VerificacionAguaMuestra::orderBy('id', 'Desc')->where('registro_id', $verificaciones->id)->get();

        $csgList            = ProductorCampo::orderBy('nombre')->where('exportadora_id', $verificaciones->exportadora_id)->where('estado', 'Activo')->get();

        return view('Aplicadores.VerificacionAgua.Editar')
            ->with('hora', $hora)
            ->with('verificaciones', $verificaciones)
            ->with('muestras', $muestras)
            ->with('csgList', $csgList);


    }











    //INFORMACION
    public function Info($id)
    {

        $verificaciones       = VerificacionAgua::find($id);
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies            = Especie::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();



        return view('Aplicadores.VerificacionAgua.Informacion')
            ->with('verificaciones', $verificaciones)
            ->with('inspectores', $inspectores)
            ->with('exportadoras', $exportadoras)
            ->with('productores', $productores)
            ->with('especies', $especies);

    }







    //INFO UPDATE
    public function InfoUpdate(Request $request, $id)
    {

        $verificaciones       = VerificacionAgua::find($id);


         //FIND
         $exportadoras       = Exportadora::find($request->exportadora_id);
         // $productores        = Productor::find($request->productor_id);
         // $campos             = ProductorCampo::find($request->campo_id);
         $especies           = Especie::find($request->especie_id);
         $variedades         = Variedad::find($request->variedad_id);



         $fechaFormat        = Carbon::parse($request->fecha)->format('Y-m-d');



         $verificacionesExist = VerificacionAgua::where('fecha', $fechaFormat)
             ->where('exportadora_id', $request->nombre_maquina)
             ->where('especie_id', $especies->id)
             ->where('variedad_id', $variedades->id)
             ->where('turno', $request->turno)
             ->where('id', '!=', $verificaciones->id)
             ->count();



         if($verificacionesExist > 0){

             return back()
                 ->with('Validacion', 'ok');

         } else {


             $verificaciones->fecha                       = $request->fecha;
             $verificaciones->exportadora_id              = $exportadoras->id;
             $verificaciones->exportadora                 = $exportadoras->nombre;
             $verificaciones->especie_id                  = $especies->id;
             $verificaciones->especie                     = $especies->nombre;
             $verificaciones->variedad_id                 = $variedades->id;
             $verificaciones->variedad                    = $variedades->nombre;
             $verificaciones->verificador                 = $request->verificador;
             $verificaciones->turno                       = $request->turno;
             $verificaciones->observaciones               = $request->observaciones;
             $verificaciones->estado                      = $request->estado;
             $verificaciones->save();


              //Muestra
              VerificacionAguaMuestra::where('registro_id', $verificaciones->id)
              ->update([

                "codigo"                        => $verificaciones->codigo,
                "temporada"                     => $verificaciones->temporada,
                "fecha"                         => $verificaciones->fecha,
                "exportadora_id"                => $verificaciones->exportadora_id,
                "exportadora"                   => $verificaciones->exportadora,
                // "productor_id"                  => $productores->id,
                // "productor"                     => $productores->razon_social,
                // "campo_id"                      => $campos->id,
                // "campo"                         => $campos->nombre,
                // "csg"                           => $campos->csg,
                "especie_id"                    => $verificaciones->especie_id,
                "especie"                       => $verificaciones->especie,
                "variedad_id"                   => $verificaciones->variedad_id,
                "variedad"                      => $verificaciones->variedad,
                "verificador"                   => $verificaciones->verificador,
                "turno"                         => $verificaciones->turno,
              ]);




             return back()
                 ->with('Update-registro', 'ok');

         }






    }








    //DELETE
    public function Delete($id)
    {

        $verificaciones       = VerificacionAgua::find($id);
        $verificaciones->delete();



        return back()
            ->with('Delete-registro', 'ok');

    }



















    //***************************************************MUESTRAS*********************************************************** */
    //SAVE
    public function MuestrasSave(Request $request, $id)
    {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


        $verificaciones     = VerificacionAgua::find($id);
        $campos             = ProductorCampo::find($request->campo_id);
        $productores        = Productor::find($campos->productor_id);




        $muestras = new VerificacionAguaMuestra();
        $muestras->codigo                        = $verificaciones->codigo;
        $muestras->temporada                     = $verificaciones->temporada;
        $muestras->fecha                         = $verificaciones->fecha;
        $muestras->exportadora_id                = $verificaciones->exportadora_id;
        $muestras->exportadora                   = $verificaciones->exportadora;
        $muestras->productor_id                  = $productores->id;
        $muestras->productor                     = $productores->razon_social;
        $muestras->campo_id                      = $campos->id;
        $muestras->campo                         = $campos->nombre;
        $muestras->csg                           = $campos->csg;
        $muestras->especie_id                    = $verificaciones->especie_id;
        $muestras->especie                       = $verificaciones->especie;
        $muestras->variedad_id                   = $verificaciones->variedad_id;
        $muestras->variedad                      = $verificaciones->variedad;
        $muestras->verificador                   = $verificaciones->verificador;
        $muestras->turno                         = $verificaciones->turno;


        //MUESTRA
        $muestras->fecha_muestra                = $request->fecha_muestra;
        $muestras->hora                         = $request->hora;
        $muestras->punto                        = $request->punto;
        $muestras->hora                         = $request->hora;
        $muestras->ppm_cloro                    = $request->ppm_cloro;
        $muestras->temperatura                  = $request->temperatura;
        $muestras->ppm_acido_peracetico         = $request->ppm_acido_peracetico;
        $muestras->turbidez_ntu                 = $request->turbidez_ntu;
        $muestras->ph                           = $request->ph;
        $muestras->mv                           = $request->mv;
        $muestras->accion_correctiva            = Str::upper($request->accion_correctiva);
        $muestras->registro_id                  = $verificaciones->id;
        $muestras->save();


        return back()
            ->with('Guardar-registro', 'ok');





    }





    //EDITAR
    public function MuestrasEdit($id)
    {

        $muestras           = VerificacionAguaMuestra::find($id);
        $verificaciones     = VerificacionAgua::find($muestras->registro_id);
        $csgList            = ProductorCampo::orderBy('nombre')->where('exportadora_id', $verificaciones->exportadora_id)->where('estado', 'Activo')->get();


        return view('Aplicadores.VerificacionAgua.EditarMuestra')
            ->with('muestras', $muestras)
            ->with('verificaciones', $verificaciones)
            ->with('csgList', $csgList);


    }








    //UPDATE
    public function MuestrasUpdate(Request $request, $id)
    {



        $muestras           = VerificacionAguaMuestra::find($id);
        $verificaciones     = VerificacionAgua::find($muestras->registro_id);



        $campos             = ProductorCampo::find($request->campo_id);
        $productores        = Productor::find($campos->productor_id);


        //MUESTRA
        $muestras->productor_id                  = $productores->id;
        $muestras->productor                     = $productores->razon_social;
        $muestras->campo_id                      = $campos->id;
        $muestras->campo                         = $campos->nombre;
        $muestras->csg                           = $campos->csg;

         //MUESTRA
         $muestras->fecha_muestra                = $request->fecha_muestra;
         $muestras->hora                         = $request->hora;
         $muestras->punto                        = $request->punto;
         $muestras->hora                         = $request->hora;
         $muestras->ppm_cloro                    = $request->ppm_cloro;
         $muestras->temperatura                  = $request->temperatura;
         $muestras->ppm_acido_peracetico         = $request->ppm_acido_peracetico;
         $muestras->turbidez_ntu                 = $request->turbidez_ntu;
         $muestras->ph                           = $request->ph;
         $muestras->mv                           = $request->mv;
         $muestras->accion_correctiva            = Str::upper($request->accion_correctiva);
         $muestras->save();


        return redirect()->route('aplicadores.verificacionAgua.edit', $verificaciones->id)
                ->with('Update-registro', 'ok');








    }






    //DELETE
    public function MuestrasDelete($id)
    {

        $muestras           = VerificacionAguaMuestra::find($id);
        $muestras->delete();


        return back()
            ->with('Delete-Toast', 'ok');

    }









    //DESCARGA EXCEL
    public function Excel(Request $request, $id)
    {

        $verificaciones     = VerificacionAgua::find($id);


        return Excel::download(new RegistrosVerificacionAguaExport($verificaciones), 'Registros de Verificación de Agua - QC MANAGER.xlsx');

    }











    //DESCARGA PDF
    public function  PDF($id)
    {


        $verificaciones     = VerificacionAgua::find($id);

        //MUESTRAS
        $muestras           = VerificacionAguaMuestra::orderBy('id', 'asc')->where('registro_id', $verificaciones->id)->get();
        $muestrasCount      = VerificacionAguaMuestra::orderBy('id', 'asc')->where('registro_id', $verificaciones->id)->count();


        $pdf = PDF::loadView('Aplicadores.VerificacionAgua.PDF',
        compact(
        'verificaciones',
        'muestras',
        'muestrasCount',
        ));

        $pdf->set_option('isRemoteEnabled', true);
        $pdf->set_option('defaultFont', 'sans-serif');
        $pdf->setPaper('LETTER', 'landscape');


        return $pdf->stream('Informe Registros Verificación Agua.Pdf');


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



        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies            = Especie::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();


       //Request
       $RequestExportadoras           = $request->exportadora_id;
       $RequestProductores            = $request->productor_id;
       $RequestCSG                    = $request->csg;
       $RequestEspecies               = $request->especie_id;
       $RequestVariedades             = $request->variedad_id;
       $RequestCodigo                 = $request->codigo;



        $muestras   = VerificacionAguaMuestra::whereBetween('fecha', [$fromDate, $toDate])
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Especies($RequestEspecies)
            ->Variedades($RequestVariedades)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'asc')
            ->paginate(20);





            return view('Aplicadores.VerificacionAgua.Consolidado')
            ->with('muestras', $muestras)
            ->with('inspectores', $inspectores)
            ->with('exportadoras', $exportadoras)
            ->with('productores', $productores)
            ->with('especies', $especies)
            //REQUEST
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('RequestExportadoras', $RequestExportadoras)
            ->with('RequestProductores', $RequestProductores)
            ->with('RequestCSG', $RequestCSG)
            ->with('RequestEspecies', $RequestEspecies)
            ->with('RequestVariedades', $RequestVariedades)
            ->with('RequestCodigo', $RequestCodigo);






    }








    //CONSOLIDADO DOWNLOAD EXCEL
    public function  ConsolidadoExportExcel(Request $request)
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
       $RequestExportadoras           = $request->exportadora_id;
       $RequestProductores            = $request->productor_id;
       $RequestCSG                    = $request->csg;
       $RequestEspecies               = $request->especie_id;
       $RequestVariedades             = $request->variedad_id;
       $RequestCodigo                 = $request->codigo;






       $muestrasCount   = VerificacionAguaMuestra::whereBetween('fecha', [$fromDate, $toDate])
        ->Exportadoras($RequestExportadoras)
        ->Productores($RequestProductores)
        ->CSG($RequestCSG)
        ->Especies($RequestEspecies)
        ->Variedades($RequestVariedades)
        ->Codigo($RequestCodigo)
        ->orderBy('id', 'asc')
        ->count();



        if($muestrasCount > "7000"){

            $response = [
                'status' => 'error',
            ];

        } else {

            Excel::store(new ConsolidadoRegistrosVerificacionAguaExport($fromDate, $toDate, $RequestExportadoras, $RequestProductores, $RequestCSG, $RequestEspecies, $RequestVariedades, $RequestCodigo), '/Descargas/Aplicadores/Consolidado Registros de Verificación de Agua - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Registros de Verificación de Agua - QC MANAGER.xlsx',
            ];
        }

        return response()->json($response);



    }






}
