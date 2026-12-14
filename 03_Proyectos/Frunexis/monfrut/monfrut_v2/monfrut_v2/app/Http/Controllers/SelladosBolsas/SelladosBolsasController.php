<?php

namespace App\Http\Controllers\SelladosBolsas;

use App\Exports\SelladosBolsas\SelladoBolsaExport;
use App\Http\Controllers\Controller;
use App\Models\Data\Planta;
use App\Models\Especies\Especie;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use App\Models\SelladosBolsas\SelladoBolsa;
use App\Models\SelladosBolsas\SelladoBolsaEmbalaje;
use App\Models\SelladosBolsas\SelladoBolsaImagen;
use App\Models\SelladosBolsas\SelladoBolsaMuestra;
use App\Models\Temporadas\UsoTemporada;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SelladosBolsasController extends Controller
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

          //Busqueda Fechas
          if($request->start_date == ""){
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;
          } else{
          $fromDate           = $request->start_date;
          $toDate             = $request->end_date;
          }



          //Request
          $RequestEspecies          = $request->especie_id;
          $RequestExportadoras      = $request->exportadora_id;



          $sellados      = SelladoBolsa::whereBetween('fecha', [$fromDate, $toDate])
            ->Especies($RequestEspecies)
            ->Exportadoras($RequestExportadoras)
            ->orderBy('id', 'Desc')
            ->paginate(10);




        $especies          = Especie::orderBy('id', 'asc')->get();
        $exportadoras      = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantas           = Planta::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantasCount      = Planta::count();
        $hora              = now()->isoFormat('HH:mm');


        return view('SelladosBolsas.Index')
          ->with('sellados', $sellados)
          ->with('especies', $especies)
          ->with('exportadoras', $exportadoras)
          ->with('plantas', $plantas)
          ->with('plantasCount', $plantasCount)
          ->with('hora', $hora);





    }






    //GUARDAR
    public function Save(Request $request)
    {

        $especie        = Especie::find($request->especie_id);
        $exportadora    = Exportadora::find($request->exportadora_id);
        $embalajeFind   = ExportadoraEmbalaje::find($request->embalaje_id);

        $selladoExist   = SelladoBolsa::where('fecha', $request->fecha)->where('turno', $request->turno)->where('especie_id', $especie->id)->where('exportadora_id', $exportadora->id)->count();

        if($selladoExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $sellados     = new SelladoBolsa();
            $sellados->fecha                  = $request->fecha;
            $sellados->turno                  = $request->turno;
            $sellados->especie                = $especie->nombre;
            $sellados->especie_id             = $especie->id;
            $sellados->exportadora            = $exportadora->nombre;
            $sellados->exportadora_id         = $exportadora->id;
            $sellados->planta                 = $request->planta;
            $sellados->save();


            //Embalajes
            $embalajes    = new SelladoBolsaEmbalaje();
            $embalajes->fecha                   = $sellados->fecha;
            $embalajes->turno                   = $sellados->turno;
            $embalajes->especie                 = $sellados->especie;
            $embalajes->especie_id              = $sellados->especie_id;
            $embalajes->exportadora             = $sellados->exportadora;
            $embalajes->exportadora_id          = $sellados->exportadora_id;
            $embalajes->planta                  = $sellados->planta;



            $embalajes->embalaje              = $embalajeFind->embalaje;
            $embalajes->embalaje_id           = $embalajeFind->id;
            $embalajes->etiqueta              = $embalajeFind->etiqueta;
            $embalajes->peso_std              = $embalajeFind->peso_std;
            $embalajes->tipo_transporte       = $request->tipo_transporte;
            $embalajes->numero                = '1';
            $embalajes->sellado_id            = $sellados->id;
            $embalajes->save();




            return redirect(url('SelladosBolsas/Embalaje', ['id' => $sellados->id, 'muestra' => $embalajes->numero]))
                ->with('Guardar-registro', 'ok');

        }


    }






    //INFO
    public function Info($id)
    {

        $sellados = SelladoBolsa::find($id);

        $especies          = Especie::orderBy('id', 'asc')->get();
        $exportadoras      = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantas           = Planta::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantasCount      = Planta::count();
        $embalajes         = SelladoBolsaEmbalaje::where('sellado_id', $sellados->id)->get();
        $embalajesData     = ExportadoraEmbalaje::orderBy('embalaje')->where('especie_id', $sellados->especie_id)->where('exportadora_id', $sellados->exportadora_id)->where('estado', 'Activo')->get();


        return view('SelladosBolsas.Informacion')
            ->with('sellados', $sellados)
            ->with('especies', $especies)
            ->with('exportadoras', $exportadoras)
            ->with('plantas', $plantas)
            ->with('plantasCount', $plantasCount)
            ->with('embalajes', $embalajes)
            ->with('embalajesData', $embalajesData);



    }





    //INFO UPDATE
    public function InfoUpdate(Request $request, $id)
    {

        $sellados       = SelladoBolsa::find($id);
        $especie        = Especie::find($request->especie_id);
        $exportadora    = Exportadora::find($request->exportadora_id);

        $fechaRequest   = Carbon::parse($request->fecha);
        $fecha = $fechaRequest->format('Y-m-d');

        $selladoExist   = SelladoBolsa::where('fecha', $fecha)->where('turno', $request->turno)->where('especie_id', $especie->id)->where('exportadora_id', $exportadora->id)->where('id', '!=', $sellados->id)->count();

        if($selladoExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $sellados->fecha                  = $request->fecha;
            $sellados->turno                  = $request->turno;
            $sellados->especie                = $especie->nombre;
            $sellados->especie_id             = $especie->id;
            $sellados->exportadora            = $exportadora->nombre;
            $sellados->exportadora_id         = $exportadora->id;
            $sellados->planta                 = $request->planta;
            $sellados->observaciones          = $request->observaciones;
            $sellados->save();



             //Embalaje
            SelladoBolsaEmbalaje::where('sellado_id', $sellados->id)
            ->update([
                "fecha"                   => $sellados->fecha,
                "turno"                   => $sellados->proceso,
                "especie"                 => $sellados->especie,
                "especie_id"              => $sellados->especie_id,
                "exportadora"             => $sellados->exportadora,
                "exportadora_id"          => $sellados->exportadora_id,
                "planta"                  => $sellados->planta,
            ]);


             //Muestra
             SelladoBolsaMuestra::where('sellado_id', $sellados->id)
             ->update([
                 "fecha"                   => $sellados->fecha,
                 "turno"                   => $sellados->proceso,
                 "especie"                 => $sellados->especie,
                 "especie_id"              => $sellados->especie_id,
                 "exportadora"             => $sellados->exportadora,
                 "exportadora_id"          => $sellados->exportadora_id,
                 "planta"                  => $sellados->planta,
             ]);




            return back()
                ->with('Guardar-registro', 'ok');

        }

    }





    //DELETE
    public function Delete($id)
    {

        $sellados        = SelladoBolsa::find($id);
        $imagenes        =  SelladoBolsaImagen::where('sellado_id', $sellados->id)->get();

        foreach ($imagenes as $delete) {
            $imagenesDelete = SelladoBolsaImagen::where('id', $delete->id)->first();

             if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }
         }

         $sellados->delete();



        return back()
            ->with('Delete-registro', 'ok');


    }
















    //*****************************EMBALAJE***************************** */
    public function EmbalajeIndex($id, $muestra)
    {

        $sellados           = SelladoBolsa::find($id);
        $embalajeSelect     = SelladoBolsaEmbalaje::where('sellado_id', $sellados->id)->where('numero', $muestra)->first();
        $embalajes          = SelladoBolsaEmbalaje::where('sellado_id', $sellados->id)->get();
        $embalajesData      = ExportadoraEmbalaje::orderBy('embalaje')->where('especie_id', $sellados->especie_id)->where('exportadora_id', $sellados->exportadora_id)->where('estado', 'Activo')->get();
        $hora               = now()->isoFormat('HH:mm');

        $imagenes           = SelladoBolsaImagen::orderBy('id', 'Asc')->where('sellado_id', $sellados->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $imagenCount        = SelladoBolsaImagen::orderBy('id', 'Asc')->where('sellado_id', $sellados->id)->where('embalaje_id', $embalajeSelect->id)->count();






        return view('SelladosBolsas.Embalaje')
            ->with('sellados', $sellados)
            ->with('embalajeSelect', $embalajeSelect)
            ->with('embalajes', $embalajes)
            ->with('embalajesData', $embalajesData)
            ->with('hora', $hora)
            ->with('imagenes', $imagenes)
            ->with('imagenCount', $imagenCount);

    }








     //GUARDAR NUEVO EMBALAJE
     public function EmbalajeSave(Request $request, $id)
     {


         $sellados      = SelladoBolsa::find($id);
         $embalaje      = ExportadoraEmbalaje::find($request->embalaje_id);



         $lastIdEmb          = SelladoBolsaEmbalaje::where('sellado_id', $sellados->id)->latest()->first();
         $embalajeExist      = SelladoBolsaEmbalaje::where('sellado_id', $sellados->id)->where('embalaje_id', $embalaje->id)->where('tipo_transporte', $request->tipo_transporte)->count();



         if($embalajeExist > 0){

             return back()
                 ->with('ValidacionEmbalaje', 'ok');

         } else{

             $embalajes = new SelladoBolsaEmbalaje();

             //Info General
            $embalajes->fecha                   = $sellados->fecha;
            $embalajes->turno                   = $sellados->turno;
            $embalajes->especie                 = $sellados->especie;
            $embalajes->especie_id              = $sellados->especie_id;
            $embalajes->exportadora             = $sellados->exportadora;
            $embalajes->exportadora_id          = $sellados->exportadora_id;
            $embalajes->planta                  = $sellados->planta;

            //Embalaje
            $embalajes->embalaje              = $embalaje->embalaje;
            $embalajes->embalaje_id           = $embalaje->id;
            $embalajes->etiqueta              = $embalaje->etiqueta;
            $embalajes->peso_std              = $embalaje->peso_std;
            $embalajes->tipo_transporte       = $request->tipo_transporte;
            $embalajes->numero                = $lastIdEmb->numero+1;
            $embalajes->sellado_id            = $sellados->id;
            $embalajes->save();




             return redirect(url('SelladosBolsas/Embalaje', ['id' => $sellados->id, $embalajes->numero]))
                 ->with('Guardar-registro', 'ok');

         }


     }








    //UPDATE EMBALAJE
    public function EmbalajeUpdate(Request $request, $id)
    {

        $embalajeUso      = SelladoBolsaEmbalaje::find($id);
        $sellados         = SelladoBolsa::find($embalajeUso->sellado_id);

        $embalaje         = ExportadoraEmbalaje::find($request->embalaje_id);

        $embalajeExist    = SelladoBolsaEmbalaje::where('sellado_id', $sellados->id)->where('embalaje_id', $embalaje->id)->where('tipo_transporte', $request->tipo_transporte)->where('id', '!=', $embalajeUso->id)->count();

        if($embalajeExist > 0){

            return back()
                 ->with('ValidacionEmbalaje', 'ok');

        } else {

             //Embalaje
            $embalajeUso->embalaje              = $embalaje->embalaje;
            $embalajeUso->embalaje_id           = $embalaje->id;
            $embalajeUso->etiqueta              = $embalaje->etiqueta;
            $embalajeUso->peso_std              = $embalaje->peso_std;
            $embalajeUso->tipo_transporte       = $request->tipo_transporte;
            $embalajeUso->sellado_id            = $sellados->id;
            $embalajeUso->save();

            //Muestra
            SelladoBolsaMuestra::where('embalaje_id', $embalajeUso->id)
            ->update([
                "embalaje"                    => $embalajeUso->embalaje,
                "embalaje_id"                 => $embalajeUso->id,
                "etiqueta"                    => $embalajeUso->etiqueta,
                "peso_std"                    => $embalajeUso->peso_std,
                "tipo_transporte"             => $embalajeUso->tipo_transporte,
            ]);


             //Imagenes
             SelladoBolsaImagen::where('embalaje_id', $embalajeUso->id)
             ->update([
                 "embalaje_id"                 => $embalajeUso->id,
             ]);



            return back()
            ->with('Update-registro', 'ok');

        }




    }







    //DELETE EMABALJE
    public function EmbalajeDelete($id)
    {

        $embalaje    = SelladoBolsaEmbalaje::find($id);


        if(SelladoBolsaEmbalaje::find($id)){

            //Eliminar Muestras
            $muestras  = SelladoBolsaMuestra::where('embalaje_id', $embalaje->id)->where('sellado_id', $embalaje->sellado_id)->get();

            foreach($muestras as $mues){
                $muestrasDelete = SelladoBolsaMuestra::find($mues->id);
                $muestrasDelete->delete();

            }

        }

        $embalaje->delete();


        return back()
            ->with('Delete-Toast', 'ok');
    }













     //*****************************CONSOLIDADOS***************************** */
     public function Consolidado(Request $request)
     {


        $exportadora = Exportadora::find($request->exportadora_id);

         //Temporada
         $temporada          = UsoTemporada::find(1);

         //Busqueda Fechas
         if($request->start_date == ""){
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;
         } else{
         $fromDate           = $request->start_date;
         $toDate             = $request->end_date;
         }



         //Request
         $RequestEspecies          = $request->especie_id;
         $RequestExportadoras      = $exportadora->id;



         $sellados      = SelladoBolsaMuestra::whereBetween('fecha', [$fromDate, $toDate])
           ->where('exportadora_id', $exportadora->id)
           ->Especies($RequestEspecies)
           ->Exportadoras($RequestExportadoras)
           ->orderBy('id', 'Desc')
           ->paginate(15);




       $especies          = Especie::orderBy('id', 'asc')->get();
       $exportadoras      = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();


        return view('SelladosBolsas.Consolidado')
            ->with('exportadora', $exportadora)
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('RequestEspecies', $RequestEspecies)
            ->with('RequestExportadoras', $RequestExportadoras)
            ->with('sellados', $sellados)
            ->with('especies', $especies)
            ->with('exportadoras', $exportadoras);



     }





    //EXPORTAR EXCEL CONSOLIDADO SELLADO DEL BOLSAS
    public function ConsolidadoExportExcel(Request $request)
    {


        $exportadora = Exportadora::find($request->exportadora_id);

        //Temporada
        $temporada          = UsoTemporada::find(1);

        //Busqueda Fechas
        if($request->start_date == ""){
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;
        } else{
            $fromDate           = $request->start_date;
            $toDate             = $request->end_date;
        }



        //Request
         $RequestEspecies          = $request->especie_id;
         $RequestExportadoras      = $exportadora->id;



         $selladosCount      = SelladoBolsaMuestra::whereBetween('fecha', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->Especies($RequestEspecies)
            ->Exportadoras($RequestExportadoras)
            ->count();



        if($selladosCount > "3000"){

            $response = [
                'status' => 'error',
            ];



        } else {

            Excel::store(new SelladoBolsaExport($fromDate, $toDate, $RequestEspecies, $exportadora), '/Descargas/SelladosBolsas/Sellados de Bolsas - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url'    => $request->url.'Sellados de Bolsas - QC MANAGER.xlsx',
            ];
        }


        return response()->json($response);




    }








    //*****************************INFORMES***************************** */
    public function PDF($id)
    {

        $fecha                 = Carbon::now();
        $sellados              = SelladoBolsa::find($id);

        $muestrasTotales                = SelladoBolsaMuestra::where('sellado_id', $sellados->id)->count();
        $muestrasTotalesObservacion     = SelladoBolsaMuestra::where('sellado_id', $sellados->id)->where('observaciones', '!=', "")->count();
        $selladosBuenosTotales          = SelladoBolsaMuestra::where('sellado_id', $sellados->id)->where('calificacion', 'BUENO')->count();
        $selladosMalosTotales           = SelladoBolsaMuestra::where('sellado_id', $sellados->id)->where('calificacion', 'MALO')->count();

        if($muestrasTotales > 0){
            $porcentBuenoTotales = $selladosBuenosTotales*100/$muestrasTotales;
            $porcentMaloTotales  = $selladosMalosTotales*100/$muestrasTotales;
        } else {
            $porcentBuenoTotales = 0;
            $porcentMaloTotales  = 0;
        }



        $embalajesSellado  = SelladoBolsaEmbalaje::where('sellado_id', $sellados->id)->get();



        $maquinasSelladores = SelladoBolsaMuestra::groupBy('numero_selladora', 'sellado_id')
            ->where('sellado_id', $sellados->id)
            ->select([
                DB::raw("COUNT(`id`) AS `total_id`"),
                'numero_selladora', 'sellado_id'])
            ->orderBy('numero_selladora', 'asc')
            ->get();

        $imagenesCount = SelladoBolsaImagen::where('sellado_id', $sellados->id)->count();
        $imagenes      = SelladoBolsaImagen::where('sellado_id', $sellados->id)->get();


        $observacionesFallas = SelladoBolsaMuestra::groupBy('observaciones', 'sellado_id')
                ->where('sellado_id', $sellados->id)
                ->where('observaciones', '!=', "")
                ->select([
                    DB::raw("COUNT(`id`) AS `total_id`"),
                    'observaciones', 'sellado_id'])
                ->orderBy('numero_selladora', 'asc')
                ->get();



        $pdf = PDF::loadView('SelladosBolsas.PDFInforme',
              compact(
             'fecha',
             'sellados',
             'porcentBuenoTotales',
             'porcentMaloTotales',
             'embalajesSellado',
             'maquinasSelladores',
             'imagenesCount',
             'imagenes',
             'observacionesFallas',
             'muestrasTotales',
             'muestrasTotalesObservacion',
              ));

              $pdf->set_option('isRemoteEnabled', true);
              $pdf->set_option('defaultFont', 'sans-serif');
             //  $pdf->setPaper('LETTER', 'landscape');


              return $pdf->stream('Informe de Sellados'.' '.$sellados->exportadora.'-'.'Fecha Inspección-'.$sellados->fecha->format('d-m-Y').'.pdf');


    }

















}
