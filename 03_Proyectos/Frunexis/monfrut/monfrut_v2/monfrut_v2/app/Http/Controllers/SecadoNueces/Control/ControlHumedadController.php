<?php

namespace App\Http\Controllers\SecadoNueces\Control;

use App\Events\Secadores\CreateSampleSecadores;
use App\Http\Controllers\Controller;
use App\Mail\SecadoNueces\Informe;
use App\Models\Data\Inspector;
use App\Models\Data\MisEmail;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraEmail;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Productores\ProductorEmail;
use App\Models\SecadoNueces\Control\ControlHumedad;
use App\Models\SecadoNueces\Control\ControlHumedadImagen;
use App\Models\SecadoNueces\Control\ControlHumedadMuestra;
use App\Models\SecadoNueces\Data\DataSecador;
use App\Models\Temporadas\UsoTemporada;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ControlHumedadController extends Controller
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




        $especies        = Especie::find(12);
        $exportadoras    = Exportadora::find(1);
        $variedades      = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
        $inspectores     = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $secadores       = DataSecador::orderBy('id', 'asc')->where('estado', 'Activo')->get();
        $productores     = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();
        $csgList         = ProductorCampo::orderBy('nombre')->where('exportadora_id', $exportadoras->id)->where('estado', 'Activo')->get();
        $hora            = now()->isoFormat('HH:mm');




          //Request
          $RequestSecador                = $request->secador_id;
          $RequestVariedades             = $request->variedad_id;
          $RequestExportadoras           = $request->exportadora_id;
          $RequestProductores            = $request->productor_id;
          $RequestCSG                    = $request->csg;
          $RequestCodigo                 = $request->codigo;








          $controles   = ControlHumedad::whereBetween('fecha_inicio', [$fromDate, $toDate])
            ->Secador($RequestSecador)
            ->Variedades($RequestVariedades)
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(15);





        return view('SecadoNueces.ControlHumedad.Index')
            ->with('controles', $controles)
            ->with('especies', $especies)
            ->with('variedades', $variedades)
            ->with('exportadoras', $exportadoras)
            ->with('inspectores', $inspectores)
            ->with('secadores', $secadores)
            ->with('productores', $productores)
            ->with('hora', $hora)
            ->with('csgList', $csgList);




    }






    //SAVE
    public function Save(Request $request)
    {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


        $especies        = Especie::find($request->especie_id);
        $variedad        = Variedad::find($request->variedad_id);
        $exportadora     = Exportadora::find($request->exportadora_id);
        $productor       = Productor::find($request->productor_id);
        $campo           = ProductorCampo::find($request->campo_id);
        $secador         = DataSecador::find($request->secador_id);

        $validateSecador  = ControlHumedad::whereBetween('fecha_inicio', [$fromDate, $toDate])->where('secador_id', $secador->id)->where('estado', 'Activo')->count();


        if($validateSecador > 0){

            return back()
                ->with('Validate', 'ok');

        } else {

            $controles = new ControlHumedad();
            $controles->exportadora             = $exportadora->nombre;
            $controles->exportadora_id          = $exportadora->id;
            $controles->productor               = $productor->razon_social;
            $controles->productor_id            = $productor->id;
            $controles->campo_id                = $campo->id;
            $controles->campo                   = $campo->nombre;
            $controles->csg                     = $campo->csg;
            $controles->especie                 = $especies->nombre;
            $controles->especie_id              = $especies->id;
            $controles->variedad                = $variedad->nombre;
            $controles->variedad_id             = $variedad->id;
            $controles->fecha_inicio            = $request->fecha_inicio.$request->hora_inicio;
            $controles->hora_inicio             = $request->hora_inicio;
            $controles->fecha_termino           = $request->fecha_termino;
            $controles->tipo_secador            = $secador->tipo_secador;
            $controles->secador                 = $secador->nombre;
            $controles->secador_id              = $secador->id;
            $controles->cuartel                 = $request->cuartel;
            $controles->lote_verde              = Str::upper($request->lote_verde);
            $controles->lote_seco               = Str::upper($request->lote_seco);
            $controles->planta                  = $request->planta;
            $controles->inspector               = $request->inspector;
            $controles->estado                  = $request->estado;
            $controles->estado_email            = '';
            $controles->save();



            $controlesFind = ControlHumedad::find($controles->id);
            $controlesFind->codigo                     = Str::upper('CHN-'.$controlesFind->id);
            $controlesFind->url                        = Str::uuid().'-'.$controlesFind->id;
            $controlesFind->save();




            return redirect()->route('secadoNueces.controlHumedad.muestras.index', $controles->id)
                ->with('Guardar-registro', 'ok');


        }




    }





    //INFORMACION
    public function Info($id)
    {

        $controles       = ControlHumedad::find($id);


        $especies        = Especie::find(12);
        $variedades      = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
        $exportadoras    = Exportadora::find($controles->exportadora_id);
        $inspectores     = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $secadores       = DataSecador::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores     = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();
        $csgList         = ProductorCampo::orderBy('nombre')->where('exportadora_id', $exportadoras->id)->where('estado', 'Activo')->get();



        return view('SecadoNueces.ControlHumedad.Informacion')
            ->with('controles', $controles)
            ->with('especies', $especies)
            ->with('variedades', $variedades)
            ->with('exportadoras', $exportadoras)
            ->with('inspectores', $inspectores)
            ->with('secadores', $secadores)
            ->with('productores', $productores)
            ->with('csgList', $csgList);

    }





    //UPDATE INFORMACION
    public function InfoUpdate(Request $request, $id)
    {


          //Temporada
          $temporada          = UsoTemporada::find(1);
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;

          $controles      = ControlHumedad::find($id);
          $especies        = Especie::find($request->especie_id);
          $variedad        = Variedad::find($request->variedad_id);
          $exportadora     = Exportadora::find($request->exportadora_id);
          $productor       = Productor::find($request->productor_id);
          $campo           = ProductorCampo::find($request->campo_id);
          $secador         = DataSecador::find($request->secador_id);

         $validateSecador  = ControlHumedad::whereBetween('fecha_inicio', [$fromDate, $toDate])->where('secador_id', $secador->id)->where('estado', 'Activo')->where('id', '!=', $controles->id)->count();


        // $controlesAll = ControlHumedad::all();
        // foreach($controlesAll as $item){
        //     if($item->fecha_termino != "" && $item->hora_termino != ""){

        //         $fechaInicioUpdate     = Carbon::parse($item->fecha_inicio);
        //         $fechaTerminoUpdate    = Carbon::parse($item->fecha_termino);

        //         $inicioUpdate  = new DateTime($fechaInicioUpdate);
        //         $terminoUpdate = new DateTime($fechaTerminoUpdate);

        //         $diferenciaUpdate = $inicioUpdate->diff($terminoUpdate);

        //         // Total minutos de diferencia
        //         $minutosUpdate = ($diferenciaUpdate->days * 24 * 60) +
        //                    ($diferenciaUpdate->h * 60) +
        //                    $diferenciaUpdate->i;

        //         // Convertimos minutos a horas con decimales
        //         $horasDecimalesUpdate = round($minutosUpdate / 60, 2);

        //         $item->horas_secador   = $horasDecimalesUpdate;
        //         $item->save();

        //           //Muestra
        //             ControlHumedadMuestra::where('control_id', $item->id)
        //             ->update([
        //                 "horas_secador"          => $horasDecimalesUpdate,
        //             ]);


        //     }

        // }



         if($request->fecha_termino != ""){

            $fechaInicio     = $request->fecha_inicio.$request->hora_inicio;
            $fechaTermino    = $request->fecha_termino.$request->hora_termino;

            $inicio  = new DateTime($fechaInicio);
            $termino = new DateTime($fechaTermino);

            $diferencia = $inicio->diff($termino);

            // Total minutos de diferencia
            $minutos = ($diferencia->days * 24 * 60) +
                       ($diferencia->h * 60) +
                       $diferencia->i;

            // Convertimos minutos a horas con decimales
            $horasDecimales = round($minutos / 60, 2);



         } else {
            $fechaTermino    = NULL;
            $horasDecimales  = null;
         }



         $controles->exportadora             = $exportadora->nombre;
         $controles->exportadora_id          = $exportadora->id;
         $controles->productor               = $productor->razon_social;
         $controles->productor_id            = $productor->id;
         $controles->campo_id                = $campo->id;
         $controles->campo                   = $campo->nombre;
         $controles->csg                     = $campo->csg;
         $controles->especie                 = $especies->nombre;
         $controles->especie_id              = $especies->id;
         $controles->variedad                = $variedad->nombre;
         $controles->variedad_id             = $variedad->id;
         $controles->fecha_inicio            = $request->fecha_inicio.$request->hora_inicio;
         $controles->hora_inicio             = $request->hora_inicio;
         $controles->fecha_termino           = $fechaTermino;
         $controles->hora_termino            = $request->hora_termino;
         $controles->tipo_secador            = $secador->tipo_secador;
         $controles->secador                 = $secador->nombre;
         $controles->secador_id              = $secador->id;
         $controles->cuartel                 = $request->cuartel;
         $controles->lote_verde              = Str::upper($request->lote_verde);
         $controles->lote_seco               = Str::upper($request->lote_seco);
         $controles->planta                  = $request->planta;
         $controles->inspector               = $request->inspector;
         $controles->estado                  = $request->estado;
         $controles->horas_secador           = $horasDecimales;
         $controles->save();



          //Muestra
         ControlHumedadMuestra::where('control_id', $controles->id)
         ->update([
             "codigo"                 => $controles->codigo,
             "exportadora"            => $controles->exportadora,
             "exportadora_id"         => $controles->exportadora_id,
             "productor"              => $controles->productor,
             "productor_id"           => $controles->productor_id,
             "campo_id"               => $controles->campo_id,
             "campo"                  => $controles->campo,
             "csg"                    => $controles->csg,
             "especie"                => $controles->especie,
             "especie_id"             => $controles->especie_id,
             "variedad"               => $controles->variedad,
             "variedad_id"            => $controles->variedad_id,
             "fecha_inicio"           => $controles->fecha_inicio,
             "hora_inicio"            => $controles->hora_inicio,
             "fecha_termino"          => $controles->fecha_termino,
             "hora_termino"           => $controles->hora_termino,
             "tipo_secador"           => $controles->tipo_secador,
             "secador"                => $controles->secador,
             "secador_id"             => $controles->secador_id,
             "cuartel"                => $controles->cuartel,
             "lote_verde"             => $controles->lote_verde,
             "lote_seco"              => $controles->lote_seco,
             "planta"                 => $controles->planta,
             "estado"                 => $controles->estado,
             "horas_secador"          => $controles->horas_secador,
         ]);





         return back()
             ->with('Update-registro', 'ok');




        //  if($validateSecador > 0){

        //     return back()
        //         ->with('Validate', 'ok');

        // } else {





        // }




    }







    //DELETE
    public function Delete($id)
    {

        $controles       = ControlHumedad::find($id);
        $imagenes        =  ControlHumedadImagen::where('control_id', $controles->id)->get();


        foreach ($imagenes as $delete) {
            $imagenesDelete = ControlHumedadImagen::where('id', $delete->id)->first();

             if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }
         }


        $controles->delete();

        return back()
            ->with('Delete-registro', 'ok');

    }












     //EMAILS PROCESOS
     public function Emails(Request $request, $id)
     {


       $controles            = ControlHumedad::find($id);

       $ExportadoraEmail     = ExportadoraEmail::select('email')->where('exportadora_id', $controles->exportadora_id)->where('estado', 'Activo')->get();
       $copiasEmail          = MisEmail::select('email')->where('estado', 'Activo')->get();
       $ProductoresEmail     = ProductorEmail::where('productor_id',  $controles->productor_id)->select('email')->where('estado', 'Activo')->get();
       $fecha                = $controles->fecha_inicio->format('d-m-Y');




               Mail::to($ExportadoraEmail)
               ->cc($copiasEmail)
               ->bcc($ProductoresEmail)
               ->send(new Informe(
                   $controles,
                   $fecha,
               ));


       $controles->estado                = $request->estado;
       $controles->estado_email          = $request->estado_email;
       $controles->save();



         return back()
             ->with('Enviar-email', 'ok');

     }










}
