<?php

namespace App\Http\Controllers\Carozos;

use App\Http\Controllers\Controller;
use App\Mail\Carozos\Procesos;
use App\Mail\Carozos\Recepciones;
use App\Models\Carozos\Procesos\CarozosProceso;
use App\Models\Carozos\Procesos\CarozosProcesoEmbalaje;
use App\Models\Carozos\Recepciones\CarozosRecepcion;
use App\Models\Carozos\Recepciones\CarozosRecepcionMuestra;
use App\Models\Data\MisEmail;
use App\Models\Exportadoras\ExportadoraEmail;
use App\Models\Productores\ProductorEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;





class CarozosController extends Controller
{


        //EMAILS RECEPCIONES
        public function EmailRecepcion(Request $request, $id)
        {


            $recepciones          = CarozosRecepcion::find($id);
            $muestraFisrt         = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', 1)->first();


            $ExportadoraEmail     = ExportadoraEmail::select('email')->where('exportadora_id', $recepciones->exportadora_id)->where('estado', 'Activo')->get();
            $copiasEmail          = MisEmail::select('email')->where('estado', 'Activo')->get();
            $ProductoresEmail     = ProductorEmail::where('productor_id',  $recepciones->productor_id)->select('email')->where('estado', 'Activo')->get();
            $fecha                = $recepciones->fecha_recepcion->format('d-m-Y');


            if($muestraFisrt->exportable > 0){
                $exportable = number_format($muestraFisrt->exportable, 1);
            } else {
                $exportable = '';
            }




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


          $procesos             = CarozosProceso::find($id);
          $embalajes            = CarozosProcesoEmbalaje::where('proceso_id', $procesos->id)->get();

          $ExportadoraEmail     = ExportadoraEmail::select('email')->where('exportadora_id', $procesos->exportadora_id)->where('estado', 'Activo')->get();
          $copiasEmail          = MisEmail::select('email')->where('estado', 'Activo')->get();
          $ProductoresEmail     = ProductorEmail::where('productor_id',  $procesos->productor_id)->select('email')->where('estado', 'Activo')->get();
          $fecha                = $procesos->fecha_proceso->format('d-m-Y');




                  Mail::to($ExportadoraEmail)
                  ->cc($copiasEmail)
                  ->bcc($ProductoresEmail)
                  ->send(new Procesos(
                      $procesos,
                      $fecha,
                      $embalajes,
                  ));


          $procesos->estado                = $request->estado;
          $procesos->estado_email          = $request->estado_email;
          $procesos->save();



            return back()
                ->with('Enviar-email', 'ok');

        }





}
