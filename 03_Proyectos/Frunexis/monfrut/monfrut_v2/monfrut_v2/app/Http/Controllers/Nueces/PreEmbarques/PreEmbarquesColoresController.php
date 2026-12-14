<?php

namespace App\Http\Controllers\Nueces\PreEmbarques;

use App\Http\Controllers\Controller;
use App\Models\Nueces\PreEmbarque\NuecesPreEmbarque;
use App\Models\Nueces\PreEmbarque\NuecesPreEmbarqueMuestra;
use Illuminate\Http\Request;

class PreEmbarquesColoresController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }





    //UPDATE
    public function Update(Request $request, $id)
    {

        $preEmbarques         = NuecesPreEmbarque::find($id);
        $muestras             = NuecesPreEmbarqueMuestra::find($request->muestra_id);

         //CALIBRES
         $muestras->extra_light                     = $request->extra_light;
         $muestras->extra_light_porcent             = $request->extra_light_porcent;
         $muestras->light                           = $request->light;
         $muestras->light_porcent                   = $request->light_porcent;
         $muestras->light_ambar                     = $request->light_ambar;
         $muestras->light_ambar_porcent             = $request->light_ambar_porcent;
         $muestras->ambar                           = $request->ambar;
         $muestras->ambar_porcent                   = $request->ambar_porcent;
         $muestras->amarillas                       = $request->amarillas;
         $muestras->amarillas_porcent               = $request->amarillas_porcent;
         $muestras->save();




        //SUMA PRECALIBRE
        $precalibreSumPorcent = $muestras->cal_menor_26_porcent+$muestras->cal_26_28_porcent+$muestras->cal_28_30_porcent;


        //SEGREGACION CASCARA
        $quebradasPartidas = $muestras->nuez_quebrada_externo_porcent+$muestras->nuez_partida_externo_porcent;

          //NOTA A
          if($quebradasPartidas >= 0 && $quebradasPartidas <= 10.0){
               $notaExternos = 'A';
               $causaExternos = '';
          } else if($muestras->mancha_dorada_severo_externo_porcent >= 0 && $muestras->mancha_dorada_severo_externo_porcent <= 10.0){
               $notaExternos = 'A';
               $causaExternos = '';

          } else if($precalibreSumPorcent >= 0 && $precalibreSumPorcent <= 10.0){
               $notaExternos = 'A';
               $causaExternos = '';
           }


           //NOTA B
            if($quebradasPartidas >= 10.0001 && $quebradasPartidas <= 30.0){
                $notaExternos = 'B';
                $causaExternos = 'BROKEN - SPLIT';
            } else if($muestras->mancha_dorada_severo_externo_porcent >= 10.0001 && $muestras->mancha_dorada_severo_externo_porcent <= 30.0){
                $notaExternos  = 'B';
                $causaExternos = 'SERIUS STAIN GOLDEN';
            }  else if($precalibreSumPorcent >= 10.0001 && $precalibreSumPorcent <= 30.0){
                $notaExternos  = 'B';
                $causaExternos = 'UNDERSIZE';
            }

            //NOTA C
            if($quebradasPartidas >= 30.0001){
                $notaExternos  = 'C';
                $causaExternos = 'BROKEN - SPLIT';
            } else if($muestras->mancha_dorada_severo_externo_porcent >= 30.0001){
                $notaExternos  = 'C';
                $causaExternos = 'SERIUS STAIN GOLDEN';
            } else if($muestras->precalibreSumPorcent >= 30.0001){
                $notaExternos  = 'C';
                $causaExternos = 'UNDERSIZE';
            }




            //SEGREGACION SEMILLA
            //NOTA 1
            if($muestras->semilla_sana_interno_porcent >= 85.0){
                $notaInternos  = '1';
                $causaInternos = '';
            } else if($muestras->amarillas_porcent >= 0 && $muestras->amarillas_porcent <= 4.0){
                $notaInternos  = '1';
                $causaInternos = '';
            }

            //NOTA 2
            if($muestras->semilla_sana_interno_porcent >= 70.0 && $muestras->semilla_sana_interno_porcent <= 84.999){
                $notaInternos  = '2';
                $causaInternos = '% HEALTHY SEED';
            } else if($muestras->amarillas_porcent >= 4.0001 && $muestras->amarillas_porcent <= 10.0){
                $notaInternos  = '2';
                $causaInternos = 'YELLOW';
            }

            //NOTA 3
            if($muestras->semilla_sana_interno_porcent > 0 && $muestras->semilla_sana_interno_porcent <= 69.999){
                $notaInternos  = '3';
                $causaInternos = '% HEALTHY SEED';
            } else if($muestras->amarillas_porcent >= 10.0001){
                $notaInternos  = '3';
                $causaInternos = 'YELLOW';
            }





        //SEMILLA SANA
        $totalSemillaSanaFrutos    = $muestras->frutos_muestras-$muestras->total_internos-$muestras->light_ambar-$muestras->ambar-$muestras->amarillas;
        $totalSemillaSanaPorcent   = 100-$muestras->total_internos_porcent-$muestras->light_ambar_porcent-$muestras->ambar_porcent-$muestras->amarillas_porcent;

        $muestras->semilla_sana_interno                = $totalSemillaSanaFrutos;
        $muestras->semilla_sana_interno_porcent        = number_format($totalSemillaSanaPorcent, 2);
        $muestras->nota_externos                       = $notaExternos;
        $muestras->causa_externos                      = $causaExternos;
        $muestras->nota_internos                       = $notaInternos;
        $muestras->causa_internos                      = $causaInternos;
        $muestras->save();






        return back()
            ->with('Guardar-registro', 'ok');
    }



}
