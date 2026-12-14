<?php

namespace App\Http\Controllers\Nueces;

use App\Http\Controllers\Controller;
use App\Mail\Nueces\Ensacado;
use App\Mail\Nueces\PreEmbarque;
use App\Mail\Nueces\Recepciones;
use App\Models\Data\MisEmail;
use App\Models\Exportadoras\ExportadoraEmail;
use App\Models\Nueces\Ensacado\NuecesEnsacado;
use App\Models\Nueces\Ensacado\NuecesEnsacadoEmbalaje;
use App\Models\Nueces\PreEmbarque\NuecesPreEmbarque;
use App\Models\Nueces\PreEmbarque\NuecesPreEmbarqueMuestra;
use App\Models\Nueces\Recepciones\NuecesRecepcion;
use App\Models\Nueces\Recepciones\NuecesRecepcionMuestra;
use App\Models\Productores\ProductorEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;




class NuecesController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }




    //EMAILS RECEPCIONES
    public function EmailRecepcion(Request $request, $id)
    {


        $recepciones          = NuecesRecepcion::find($id);
        $muestraFisrt         = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', 1)->first();


        $ExportadoraEmail     = ExportadoraEmail::select('email')->where('exportadora_id', $recepciones->exportadora_id)->where('estado', 'Activo')->get();
        $copiasEmail          = MisEmail::select('email')->where('estado', 'Activo')->get();
        $ProductoresEmail     = ProductorEmail::where('productor_id',  $recepciones->productor_id)->select('email')->where('estado', 'Activo')->get();
        $fecha                = $recepciones->fecha_inspeccion->format('d-m-Y');




        Mail::to($ExportadoraEmail)
                ->cc($copiasEmail)
                ->bcc($ProductoresEmail)
                ->send(new Recepciones(
                    $recepciones,
                    $fecha,
                    $muestraFisrt,
                ));


        $recepciones->estado_email      = $request->estado_email;
        $recepciones->estado            = $request->estado;
        $recepciones->save();



        return back()
            ->with('Enviar-email', 'ok');


    }








    //EMAILS PROCESOS
    public function Emailprocesos(Request $request, $id)
    {


        $procesos             = NuecesEnsacado::find($id);
        $embalajes            = NuecesEnsacadoEmbalaje::where('proceso_id', $procesos->id)->get();

        $ExportadoraEmail     = ExportadoraEmail::select('email')->where('exportadora_id', $procesos->exportadora_id)->where('estado', 'Activo')->get();
        $copiasEmail          = MisEmail::select('email')->where('estado', 'Activo')->get();
        $ProductoresEmail     = ProductorEmail::where('productor_id',  $procesos->productor_id)->select('email')->where('estado', 'Activo')->get();
        $fecha                = $procesos->fecha_proceso->format('d-m-Y');




        Mail::to($ExportadoraEmail)
                ->cc($copiasEmail)
                ->bcc($ProductoresEmail)
                ->send(new Ensacado(
                    $procesos,
                    $fecha,
                    $embalajes,
                ));


        $procesos->estado_email      = $request->estado_email;
        $procesos->estado            = $request->estado;
        $procesos->save();



        return back()
            ->with('Enviar-email', 'ok');

    }





    //EMAILS PRE EMBARQUES
    public function EmailPreEmbarque(Request $request, $id)
    {


        $preEmbarques          = NuecesPreEmbarque::find($id);
        $muestraFirst          = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->first();

        $ExportadoraEmail     = ExportadoraEmail::select('email')->where('exportadora_id', $preEmbarques->exportadora_id)->where('estado', 'Activo')->get();
        $copiasEmail          = MisEmail::select('email')->where('estado', 'Activo')->get();
        $fecha                = $preEmbarques->fecha->format('d-m-Y');

        if($preEmbarques->fecha_despacho != ""){
            $fechaDespacho        = $preEmbarques->fecha_despacho->format('d-m-Y');
        } else {
            $fechaDespacho        = '';
        }





        Mail::to($ExportadoraEmail)
                ->cc($copiasEmail)
                ->send(new PreEmbarque(
                    $preEmbarques,
                    $fecha,
                    $fechaDespacho,
                    $muestraFirst,
                ));


        $preEmbarques->estado_email      = $request->estado_email;
        $preEmbarques->estado            = $request->estado;
        $preEmbarques->save();



        return back()
            ->with('Enviar-email', 'ok');


    }







}
