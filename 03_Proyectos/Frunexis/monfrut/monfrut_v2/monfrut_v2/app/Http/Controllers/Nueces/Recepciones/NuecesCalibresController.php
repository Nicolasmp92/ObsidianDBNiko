<?php

namespace App\Http\Controllers\Nueces\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Nueces\Recepciones\NuecesRecepcion;
use App\Models\Nueces\Recepciones\NuecesRecepcionMuestra;
use Illuminate\Http\Request;

class NuecesCalibresController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }





    //UPDATE
    public function Update(Request $request, $id)
    {

        $recepciones          = NuecesRecepcion::find($id);
        $muestras             = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero_muestra)->first();

         //CALIBRES
         $muestras->cal_mayor_36                     = $request->cal_mayor_36;
         $muestras->cal_mayor_36_porcent             = $request->cal_mayor_36_porcent;
         $muestras->cal_34_36                        = $request->cal_34_36;
         $muestras->cal_34_36_porcent                = $request->cal_34_36_porcent;
         $muestras->cal_32_34                        = $request->cal_32_34;
         $muestras->cal_32_34_porcent                = $request->cal_32_34_porcent;
         $muestras->cal_30_32                        = $request->cal_30_32;
         $muestras->cal_30_32_porcent                = $request->cal_30_32_porcent;
         $muestras->cal_28_30                        = $request->cal_28_30;
         $muestras->cal_28_30_porcent                = $request->cal_28_30_porcent;
         $muestras->cal_26_28                        = $request->cal_26_28;
         $muestras->cal_26_28_porcent                = $request->cal_26_28_porcent;
         $muestras->cal_menor_26                     = $request->cal_menor_26;
         $muestras->cal_menor_26_porcent             = $request->cal_menor_26_porcent;
         $muestras->precalibre                       = $request->precalibre;
         $muestras->precalibre_porcent               = $request->precalibre_porcent;
         $muestras->save();




          //SUMA PRECALIBRE
          $precalibreSumPorcent = $muestras->cal_menor_26_porcent+$muestras->cal_26_28_porcent+$muestras->cal_28_30_porcent;


          //SEGREGACION CASCARA
          $quebradasPartidas = $muestras->nuez_quebrada_externo_porcent+$muestras->nuez_partida_externo_porcent;

          //NOTA A
          if($quebradasPartidas >= 0 && $quebradasPartidas <= 10.0){
               $notaExternos = 'A';
          } else if($muestras->mancha_dorada_severo_externo_porcent >= 0 && $muestras->mancha_dorada_severo_externo_porcent <= 10.0){
               $notaExternos = 'A';

          } else if($precalibreSumPorcent >= 0 && $precalibreSumPorcent <= 10.0){
               $notaExternos = 'A';
           }


          //NOTA B
          if($quebradasPartidas >= 10.0001 && $quebradasPartidas <= 30.0){
               $notaExternos = 'B';
           } else if($muestras->mancha_dorada_severo_externo_porcent >= 10.0001 && $muestras->mancha_dorada_severo_externo_porcent <= 30.0){
               $notaExternos = 'B';
           }  else if($precalibreSumPorcent >= 10.0001 && $precalibreSumPorcent <= 30.0){
               $notaExternos = 'B';
           }

           //NOTA C
          if($quebradasPartidas >= 30.0001){
               $notaExternos = 'C';
           } else if($muestras->mancha_dorada_severo_externo_porcent >= 30.0001){
               $notaExternos = 'C';
           } else if($precalibreSumPorcent >= 30.0001){
               $notaExternos = 'C';
           }




            //SEGREGACION SEMILLA
            //NOTA 1
           if($muestras->semilla_sana_interno_porcent >= 85.0){
               $notaInternos = '1';
           } else if($muestras->amarillas_porcent >= 0 && $muestras->amarillas_porcent <= 4.0){
               $notaInternos = '1';
           }

           //NOTA 2
           if($muestras->semilla_sana_interno_porcent >= 70.0 && $muestras->semilla_sana_interno_porcent <= 84.999){
               $notaInternos = '2';
           } else if($muestras->amarillas_porcent >= 4.0001 && $muestras->amarillas_porcent <= 10.0){
               $notaInternos = '2';
           }

           //NOTA 3
           if($muestras->semilla_sana_interno_porcent > 0 && $muestras->semilla_sana_interno_porcent <= 69.999){
               $notaInternos = '3';
           } else if($muestras->amarillas_porcent >= 10.0001){
               $notaInternos = '3';
           }




          $muestras->nota_externos                       = $notaExternos;
          $muestras->nota_internos                       = $notaInternos;
          $muestras->save();

















        return back()
            ->with('Guardar-registro', 'ok');
    }







}
