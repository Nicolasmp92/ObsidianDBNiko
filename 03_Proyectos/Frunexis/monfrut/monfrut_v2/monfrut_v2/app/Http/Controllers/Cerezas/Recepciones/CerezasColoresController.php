<?php

namespace App\Http\Controllers\Cerezas\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Cerezas\Recepciones\CerezasRecepcion;
use App\Models\Cerezas\Recepciones\CerezasRecepcionBrix;
use App\Models\Cerezas\Recepciones\CerezasRecepcionCalibre;
use App\Models\Cerezas\Recepciones\CerezasRecepcionColor;
use App\Models\Cerezas\Recepciones\CerezasRecepcionFirmeza;
use App\Models\Cerezas\Recepciones\CerezasRecepcionMuestra;
use App\Models\Especies\Color;
use Illuminate\Http\Request;

class CerezasColoresController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }






    //GUARDAR
    public function Save(Request $request, $id)
    {


        $recepciones        = CerezasRecepcion::find($id);
        $numero             = $request->numero_muestra;
        $muestraFisrt       = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $numero)->first();
        $muestra            = $request->numero_muestra;
        $colorFind          = Color::find($request->color_id);
        $sumaPesos          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $numero)->sum('peso_frutos');
        $sumaPesosFinal     = $sumaPesos+$request->peso_frutos;


        $colorExist    = CerezasRecepcionColor::where('color_id', $colorFind->id)->where('recepcion_id', $recepciones->id)->where('numero', $numero)->count();

        if($colorExist > 0){

            return response()->json([
                'status'=> 300,
            ]);

        } else if($sumaPesosFinal > $muestraFisrt->peso_muestra){

            return response()->json([
                'status'=> 320,
            ]);

        } else {

            $colores = new CerezasRecepcionColor();

            $colores->temporada                 = $recepciones->temporada;
            $colores->codigo                    = $recepciones->codigo;
            $colores->exportadora_id            = $recepciones->exportadora_id;
            $colores->exportadora               = $recepciones->exportadora;
            $colores->productor_id              = $recepciones->productor_id;
            $colores->productor                 = $recepciones->productor;
            $colores->campo_id                  = $recepciones->campo_id;
            $colores->campo                     = $recepciones->campo;
            $colores->csg                       = $recepciones->csg;
            $colores->especie_id                = $recepciones->especie_id;
            $colores->especie                   = $recepciones->especie;
            $colores->variedad_id               = $recepciones->variedad_id;
            $colores->variedad                  = $recepciones->variedad;
            $colores->fecha_cosecha             = $recepciones->fecha_cosecha;
            $colores->fecha_recepcion           = $recepciones->fecha_recepcion;
            $colores->fecha_inspeccion          = $recepciones->fecha_inspeccion;
            $colores->lote                      = $recepciones->lote;
            $colores->guia                      = $recepciones->guia;
            $colores->bins                      = $recepciones->bins;
            $colores->totes                     = $recepciones->totes;
            $colores->sdp                       = $recepciones->sdp;
            $colores->planta                    = $recepciones->planta;
            $colores->segregacion               = $recepciones->segregacion;

            //CALIBRE
            $colores->numero                    = $numero;
            $colores->color                     = $colorFind->nombre;
            $colores->color_id                  = $colorFind->id;
            $colores->numero_orden              = $colorFind->numero_orden;
            $colores->numero_color              = $colorFind->numero_color;
            $colores->peso_frutos               = $request->peso_frutos;
            $colores->porcentaje                = $request->porcentaje;
            $colores->recepcion_id              = $recepciones->id;
            $colores->save();


            if($colorFind->nombre == 'FALTA DE COLOR'){

                $exportable             = $muestraFisrt->exportable-$request->peso_frutos;
                $exportablePorcent      = $muestraFisrt->exportable_porcent-$request->porcentaje;
                $sumCalidad             = $muestraFisrt->sum_calidad+$request->peso_frutos;
                $sumCalidadPorcent      = $muestraFisrt->sum_calidad_porcent+$request->porcentaje;
                $comercial              = $muestraFisrt->comercial+$request->peso_frutos;
                $comercialPorcent       = $muestraFisrt->comercial_porcent+$request->porcentaje;

                $muestraFisrt->exportable               = $exportable;
                $muestraFisrt->exportable_porcent       = $exportablePorcent;
                $muestraFisrt->comercial                = $comercial;
                $muestraFisrt->comercial_porcent        = $comercialPorcent;
                $muestraFisrt->sum_calidad              = $sumCalidad;
                $muestraFisrt->sum_calidad_porcent      = $sumCalidadPorcent;
                $muestraFisrt->save();


                $muestraFisrt->falta_color               = $request->peso_frutos;
                $muestraFisrt->falta_color_porcent       = $request->porcentaje;
                $muestraFisrt->save();

            }








            //Lista de variedades
            $Bing          =  1;
            $Kordia        =  2;
            $Regina        =  3;
            $Skeena        =  4;
            $Lapins        =  5;
            $Santina       =  6;
            $Stella        =  7;
            $Rainier       =  8;
            $SweetHeart    =  9;
            $Schneider     =  10;
            $RoyalDawn     =  11;
            $Frisco        =  12;
            $Van           =  13;
            $Silvia        =  14;
            $Brooks        =  15;
            $SweetAriana   =  17;
            $PacificRed    =  110;




            //NOTAS DE SEGREGACION
            if($recepciones->segregacion == 'SI'){

                  //****************BING******************//
                if($recepciones->variedad_id == $Bing){

                    //parametros
                    $firmezaVar_Bing        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('firmeza', '>', 0)->avg('firmeza');
                    $cuntFirmVar_Bing       = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('firmeza', '>', 0)->count();
                    $calibreVar_Bing        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_Bing   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_Bing           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_Bing      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_Bing    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_Bing          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_Bing   = $CaobaOscuroVar_Bing+$NegroVar_Bing;



                    //Nota - 1 PLUS
                    if($firmezaVar_Bing >= 72.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($calibreVar_Bing >= 60.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_Bing >= 18.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($PorcentColorVar_Bing >= 0.0 && $PorcentColorVar_Bing <= 50.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }

                    //Nota - 1
                    if($firmezaVar_Bing >= 70.0 && $firmezaVar_Bing <= 71.9){
                        $notaSegregacion = '1';

                    } else if($calibreVar_Bing >= 55.0 && $calibreVar_Bing <= 59.9){
                        $notaSegregacion = '1';

                    } else if($BrixVar_Bing >= 17.0 && $BrixVar_Bing <= 17.9){
                        $notaSegregacion = '1';

                    } else if($PorcentColorVar_Bing >= 50.1 && $PorcentColorVar_Bing <= 60.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }

                    //Nota - 2
                    if($firmezaVar_Bing >= 68.0 && $firmezaVar_Bing <= 69.9){
                        $notaSegregacion = '2';

                    } else if($calibreVar_Bing >= 45.0 && $calibreVar_Bing <= 54.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_Bing >= 15.0 && $BrixVar_Bing <= 16.9){
                        $notaSegregacion = '2';

                    } else if($PorcentColorVar_Bing >= 60.1 && $PorcentColorVar_Bing <= 85.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }

                    //Nota - 3
                    if($firmezaVar_Bing >= 65.0 && $firmezaVar_Bing <= 67.9){
                        $notaSegregacion = '3';

                    } else if($countcalibreVar_Bing > 0 && $calibreVar_Bing >= 0.0 && $calibreVar_Bing <= 44.9){
                        $notaSegregacion = '3';

                    } else if($BrixVar_Bing >= 14.0 && $BrixVar_Bing <= 14.9){
                        $notaSegregacion = '3';

                    } else if($PorcentColorVar_Bing >= 85.01 && $PorcentColorVar_Bing <= 90.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';
                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }


                    //Nota - 4
                    if($cuntFirmVar_Bing > 0 && $firmezaVar_Bing >= 0.0 && $firmezaVar_Bing <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_Bing > 0 && $BrixVar_Bing >= 0.0 && $BrixVar_Bing <= 13.9){
                        $notaSegregacion = '4';

                    } else if($PorcentColorVar_Bing >= 90.01 && $PorcentColorVar_Bing <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';

                    }


                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();

                }



                //****************KORDIA******************//
                if($recepciones->variedad_id == $Kordia){

                    //parametros
                    $firmezaVar_Kordia        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('firmeza', '>', 0)->avg('firmeza');
                    $countFirmVar_Kordia      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('firmeza', '>', 0)->count();
                    $calibreVar_Kordia        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_Kordia   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_Kordia           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_Kordia      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_Kordia    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_Kordia          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_Kordia   = $CaobaOscuroVar_Kordia+$NegroVar_Kordia;



                    //Nota - 1 PLUS
                    if($firmezaVar_Kordia >= 75.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($calibreVar_Kordia >= 60.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_Kordia >= 18.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($PorcentColorVar_Kordia >= 0.0 && $PorcentColorVar_Kordia <= 60.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }

                    //Nota - 1
                    if($firmezaVar_Kordia >= 71.0 && $firmezaVar_Kordia <= 74.9){
                        $notaSegregacion = '1';

                    } else if($calibreVar_Kordia >= 55.0 && $calibreVar_Kordia <= 59.9){
                        $notaSegregacion = '1';

                    } else if($BrixVar_Kordia >= 15.5 && $BrixVar_Kordia <= 17.9){
                        $notaSegregacion = '1';

                    } else if($PorcentColorVar_Kordia >= 60.1 && $PorcentColorVar_Kordia <= 70.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }

                    //Nota - 2
                    if($firmezaVar_Kordia >= 68.0 && $firmezaVar_Kordia <= 70.9){
                        $notaSegregacion = '2';

                    } else if($calibreVar_Kordia >= 45.0 && $calibreVar_Kordia <= 54.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_Kordia >= 15.0 && $BrixVar_Kordia <= 15.4){
                        $notaSegregacion = '2';

                    } else if($PorcentColorVar_Kordia >= 70.01 && $PorcentColorVar_Kordia <= 80.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }


                    //Nota - 3
                    if($firmezaVar_Kordia >= 65.0 && $firmezaVar_Kordia <= 67.9){
                        $notaSegregacion = '3';

                    } else if($countcalibreVar_Kordia > 0 && $calibreVar_Kordia >= 0.0 && $calibreVar_Kordia <= 44.9){
                        $notaSegregacion = '3';

                    } else if($BrixVar_Kordia >= 14.0 && $BrixVar_Kordia <= 14.9){
                        $notaSegregacion = '3';

                    } else if($PorcentColorVar_Kordia >= 80.01 && $PorcentColorVar_Kordia <= 90.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }


                    //Nota - 4
                    if($countFirmVar_Kordia > 0 && $firmezaVar_Kordia >= 0.0 && $firmezaVar_Kordia <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_Kordia > 0 && $BrixVar_Kordia >= 0.0 && $BrixVar_Kordia <= 13.9){
                        $notaSegregacion = '4';

                    } else if($PorcentColorVar_Kordia >= 90.01 && $PorcentColorVar_Kordia <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';

                    }

                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();


                }



                //****************REGINA******************//
                if($recepciones->variedad_id == $Regina){

                    //parametros
                    $firmezaVar_Regina        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('firmeza', '>', 0)->avg('firmeza');
                    $countFirmVar_Regina      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('firmeza', '>', 0)->count();
                    $calibreVar_Regina        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_Regina   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_Regina           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_Regina      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_Regina    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_Regina          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_Regina   = $CaobaOscuroVar_Regina+$NegroVar_Regina;



                    //Nota - 1 PLUS
                    if($firmezaVar_Regina >= 75.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($calibreVar_Regina >= 60.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_Regina >= 18.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($PorcentColorVar_Regina >= 0.0 && $PorcentColorVar_Regina <= 60.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }


                    //Nota - 1
                    if($firmezaVar_Regina >= 72.0 && $firmezaVar_Regina <= 74.9){
                        $notaSegregacion = '1';

                    } else if($calibreVar_Regina >= 55.0 && $calibreVar_Regina <= 59.9){
                        $notaSegregacion = '1';

                    } else if($BrixVar_Regina >= 16.0 && $BrixVar_Regina <= 17.9){
                        $notaSegregacion = '1';

                    } else if($PorcentColorVar_Regina >= 60.1 && $PorcentColorVar_Regina <= 70.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }


                    //Nota - 2
                    if($firmezaVar_Regina >= 68.0 && $firmezaVar_Regina <= 71.9){
                        $notaSegregacion = '2';

                    } else if($calibreVar_Regina >= 45.0 && $calibreVar_Regina <= 54.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_Regina >= 15.5 && $BrixVar_Regina <= 15.9){
                        $notaSegregacion = '2';

                    } else if($PorcentColorVar_Regina >= 70.01 && $PorcentColorVar_Regina <= 80.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }

                    //Nota - 3
                    if($firmezaVar_Regina >= 65.0 && $firmezaVar_Regina <= 67.9){
                        $notaSegregacion = '3';

                    } else if($countcalibreVar_Regina > 0 && $calibreVar_Regina >= 0.0 && $calibreVar_Regina <= 44.9){
                        $notaSegregacion = '3';

                    } else if($BrixVar_Regina >= 15.0 && $BrixVar_Regina <= 15.4){
                        $notaSegregacion = '3';

                    } else if($PorcentColorVar_Regina >= 80.01 && $PorcentColorVar_Regina <= 90.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }


                    //Nota - 4
                    if($countFirmVar_Regina > 0 && $firmezaVar_Regina >= 0.0 && $firmezaVar_Regina <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_Regina > 0 && $BrixVar_Regina >= 0.0 && $BrixVar_Regina <= 14.9){
                        $notaSegregacion = '4';

                    } else if($PorcentColorVar_Regina >= 90.01 && $PorcentColorVar_Regina <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';

                    }



                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();



                }



                //****************SKEENA******************//
                if($recepciones->variedad_id == $Skeena){

                    //parametros
                    $firmezaVar_Skeena        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('firmeza', '>', 0)->avg('firmeza');
                    $countFirmVar_Skeena      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('firmeza', '>', 0)->count();
                    $calibreVar_Skeena        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_Skeena   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_Skeena           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_Skeena      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_Skeena    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_Skeena          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_Skeena   = $CaobaOscuroVar_Skeena+$NegroVar_Skeena;



                    //Nota - 1 PLUS
                    if($firmezaVar_Skeena >= 75.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($calibreVar_Skeena >= 60.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_Skeena >= 18.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($PorcentColorVar_Skeena >= 0.0 && $PorcentColorVar_Skeena <= 30.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }

                    //Nota - 1
                    if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }


                    //Nota - 2
                    if($firmezaVar_Skeena >= 68.0 && $firmezaVar_Skeena <= 74.9){
                        $notaSegregacion = '2';

                    } else if($countcalibreVar_Skeena > 0 && $calibreVar_Skeena >= 0.0 && $calibreVar_Skeena <= 59.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_Skeena >= 15.0 && $BrixVar_Skeena <= 17.9){
                        $notaSegregacion = '2';

                    } else if($PorcentColorVar_Skeena >= 30.01 && $PorcentColorVar_Skeena <= 65.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }

                    //Nota - 3
                    if($firmezaVar_Skeena >= 65.0 && $firmezaVar_Skeena <= 67.9){
                        $notaSegregacion = '3';

                    } else if($BrixVar_Skeena >= 14.0 && $BrixVar_Skeena <= 14.9){
                        $notaSegregacion = '3';

                    } else if($PorcentColorVar_Skeena >= 65.01 && $PorcentColorVar_Skeena <= 85.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }

                    //Nota - 4
                    if($countFirmVar_Skeena > 0 && $firmezaVar_Skeena >= 0.0 && $firmezaVar_Skeena <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_Skeena > 0 && $BrixVar_Skeena >= 0.0 && $BrixVar_Skeena <= 13.9){
                        $notaSegregacion = '4';

                    } else if($PorcentColorVar_Skeena >= 85.01 && $PorcentColorVar_Skeena <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';

                    }


                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();


                }




                //****************LAPINS******************//
                if($recepciones->variedad_id == $Lapins){

                    //parametros
                    $firmezaVar_Lapins        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('firmeza', '>', 0)->avg('firmeza');
                    $countFirmVar_Lapins      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('firmeza', '>', 0)->count();
                    $calibreVar_Lapins        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_Lapins   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_Lapins           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_Lapins      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_Lapins    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_Lapins          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_Lapins   = $CaobaOscuroVar_Lapins+$NegroVar_Lapins;



                    //Nota - 1 PLUS
                    if($firmezaVar_Lapins >= 72.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($calibreVar_Lapins >= 50.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_Lapins >= 18.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($PorcentColorVar_Lapins >= 0.0 && $PorcentColorVar_Lapins <= 38.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }

                    //Nota - 1
                    if($firmezaVar_Lapins >= 70.0 && $firmezaVar_Lapins <= 71.9){
                        $notaSegregacion = '1';

                    } else if($calibreVar_Lapins >= 45.0 && $calibreVar_Lapins <= 49.9){
                        $notaSegregacion = '1';

                    } else if($BrixVar_Lapins >= 17.0 && $BrixVar_Lapins <= 17.9){
                        $notaSegregacion = '1';

                    } else if($PorcentColorVar_Lapins >= 38.01 && $PorcentColorVar_Lapins <= 40.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }


                    //Nota - 2
                    if($firmezaVar_Lapins >= 68.0 && $firmezaVar_Lapins <= 69.9){
                        $notaSegregacion = '2';

                    } else if($countcalibreVar_Lapins > 0 && $calibreVar_Lapins >= 0.0 && $calibreVar_Lapins <= 44.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_Lapins >= 15.0 && $BrixVar_Lapins <= 16.9){
                        $notaSegregacion = '2';

                    } else if($PorcentColorVar_Lapins >= 40.01 && $PorcentColorVar_Lapins <= 65.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }


                    //Nota - 3
                    if($firmezaVar_Lapins >= 65.0 && $firmezaVar_Lapins <= 67.9){

                        $notaSegregacion = '3';

                    } else if($BrixVar_Lapins >= 14.0 && $BrixVar_Lapins <= 14.9){
                        $notaSegregacion = '3';

                    } else if($PorcentColorVar_Lapins >= 65.01 && $PorcentColorVar_Lapins <= 85.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }



                    //Nota - 4
                    if($countFirmVar_Lapins > 0 && $firmezaVar_Lapins >= 0.0 && $firmezaVar_Lapins <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_Lapins > 0 && $BrixVar_Lapins >= 0.0 && $BrixVar_Lapins <= 13.9){
                        $notaSegregacion = '4';

                    } else if($PorcentColorVar_Lapins >= 85.01 && $PorcentColorVar_Lapins <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';

                    }



                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();



                }




                //****************SANTINA******************//

                if($recepciones->variedad_id == $Santina){

                    //parametros
                    $firmezaVar_Santina        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('firmeza', '>', 0)->avg('firmeza');
                    $countFirmVar_Santina      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('firmeza', '>', 0)->count();
                    $calibreVar_Santina        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_Santina   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_Santina           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_Santina      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_Santina    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_Santina          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_Santina   = $CaobaOscuroVar_Santina+$NegroVar_Santina;



                    //Nota - 1 PLUS
                    if($firmezaVar_Santina >= 75.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_Santina >= 17.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($PorcentColorVar_Santina >= 0.0 && $PorcentColorVar_Santina <= 38.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }


                    //Nota - 1
                    if($firmezaVar_Santina >= 70.0 && $firmezaVar_Santina <= 74.9){
                        $notaSegregacion = '1';

                    } else if($BrixVar_Santina >= 16.0 && $BrixVar_Santina <= 16.9){
                        $notaSegregacion = '1';

                    } else if($PorcentColorVar_Santina >= 38.01 && $PorcentColorVar_Santina <= 40.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }


                    //Nota - 2
                    if($firmezaVar_Santina >= 68.0 && $firmezaVar_Santina <= 69.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_Santina >= 15.0 && $BrixVar_Santina <= 15.9){
                        $notaSegregacion = '2';

                    } else if($PorcentColorVar_Santina >= 40.01 && $PorcentColorVar_Santina <= 65.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }



                    //Nota - 3
                    if($firmezaVar_Santina >= 65.0 && $firmezaVar_Santina <= 67.9){
                        $notaSegregacion = '3';

                    } else if($BrixVar_Santina >= 14.0 && $BrixVar_Santina <= 14.9){
                        $notaSegregacion = '3';

                    } else if($PorcentColorVar_Santina >= 65.01 && $PorcentColorVar_Santina <= 85.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }



                    //Nota - 4
                    if($countFirmVar_Santina > 0 && $firmezaVar_Santina >= 0.0 && $firmezaVar_Santina <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_Santina > 0 && $BrixVar_Santina >= 0.0 && $BrixVar_Santina <= 13.9){
                        $notaSegregacion = '4';

                    } else if($PorcentColorVar_Santina >= 85.01 && $PorcentColorVar_Santina <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';

                    }



                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();



                }




                //****************STELLA******************//

                if($recepciones->variedad_id == $Stella){

                    //parametros
                    $firmezaVar_Stella        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('firmeza', '>', 0)->avg('firmeza');
                    $countFirmVar_Stella      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('firmeza', '>', 0)->count();
                    $calibreVar_Stella        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_Stella   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_Stella           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_Stella      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_Stella    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_Stella          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_Stella   = $CaobaOscuroVar_Stella+$NegroVar_Stella;



                    //Nota - 1 PLUS
                    if($firmezaVar_Stella >= 75.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($calibreVar_Stella >= 60.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_Stella >= 18.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($PorcentColorVar_Stella >= 0.0 && $PorcentColorVar_Stella <= 30.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }



                    //Nota - 1
                    if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }


                    //Nota - 2
                    if($firmezaVar_Stella >= 68.0 && $firmezaVar_Stella <= 74.9){
                        $notaSegregacion = '2';

                    } else if($countcalibreVar_Stella > 0 && $calibreVar_Stella >= 0.0 && $calibreVar_Stella <= 59.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_Stella >= 15.0 && $BrixVar_Stella <= 17.9){
                        $notaSegregacion = '2';

                    } else if($PorcentColorVar_Stella >= 30.01 && $PorcentColorVar_Stella <= 65.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }



                    //Nota - 3
                    if($firmezaVar_Stella >= 65.0 && $firmezaVar_Stella <= 67.9){
                        $notaSegregacion = '3';

                    } else if($BrixVar_Stella >= 14.0 && $BrixVar_Stella <= 14.9){
                        $notaSegregacion = '3';

                    } else if($PorcentColorVar_Stella >= 65.01 && $PorcentColorVar_Stella <= 85.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }


                    //Nota - 4
                    if($countFirmVar_Stella > 0 && $firmezaVar_Stella >= 0.0 && $firmezaVar_Stella <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_Stella > 0 && $BrixVar_Stella >= 0.0 && $BrixVar_Stella <= 13.9){
                        $notaSegregacion = '4';

                    } else if($PorcentColorVar_Stella >= 85.01 && $PorcentColorVar_Stella <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';

                    }



                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();



                }





                //****************RAINIER******************//

                if($recepciones->variedad_id == $Rainier){

                    //parametros
                    $firmezaVar_Rainier        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('firmeza', '>', 0)->avg('firmeza');
                    $countFirmVar_Rainier      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('firmeza', '>', 0)->count();
                    $calibreVar_Rainier        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_Rainier   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_Rainier           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_Rainier      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_Rainier    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_Rainier          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_Rainier   = $CaobaOscuroVar_Rainier+$NegroVar_Rainier;


                    //Nota - 1 PLUS
                    if($firmezaVar_Rainier >= 75.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($calibreVar_Rainier >= 60.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_Rainier >= 18.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }



                    //Nota - 1
                    if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }


                    //Nota - 2
                    if($firmezaVar_Rainier >= 68.0 && $firmezaVar_Rainier <= 74.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_Rainier >= 15.0 && $BrixVar_Rainier <= 17.9){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }


                    //Nota - 3
                    if($firmezaVar_Rainier >= 65.0 && $firmezaVar_Rainier <= 67.9){
                        $notaSegregacion = '3';

                    } else if($BrixVar_Rainier >= 14.0 && $BrixVar_Rainier <= 14.9){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }


                    //Nota - 4

                    if($countFirmVar_Rainier > 0 && $firmezaVar_Rainier >= 0.0 && $firmezaVar_Rainier <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_Rainier > 0 && $BrixVar_Rainier >= 0.0 && $BrixVar_Rainier <= 13.9){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';

                    }


                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();



                }





                //****************SWEETHEART******************//

                if($recepciones->variedad_id == $SweetHeart){

                    //parametros
                    $firmezaVar_SweetHeart        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('firmeza', '>', 0)->avg('firmeza');
                    $countFirmVar_SweetHeart      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('firmeza', '>', 0)->count();
                    $calibreVar_SweetHeart        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_SweetHeart   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_SweetHeart           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_SweetHeart      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_SweetHeart    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_SweetHeart          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_SweetHeart   = $CaobaOscuroVar_SweetHeart+$NegroVar_SweetHeart;



                    //Nota - 1 PLUS
                    if($firmezaVar_SweetHeart >= 75.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($calibreVar_SweetHeart >= 60.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_SweetHeart >= 18.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($PorcentColorVar_SweetHeart >= 0.0 && $PorcentColorVar_SweetHeart <= 30.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }



                    //Nota - 1
                    if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }



                    //Nota - 2
                    if($firmezaVar_SweetHeart >= 68.0 && $firmezaVar_SweetHeart <= 74.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_SweetHeart >= 15.0 && $BrixVar_SweetHeart <= 17.9){
                        $notaSegregacion = '2';

                    } else if($PorcentColorVar_SweetHeart >= 30.01 && $PorcentColorVar_SweetHeart <= 65.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }



                    //Nota - 3
                    if($firmezaVar_SweetHeart >= 65.0 && $firmezaVar_SweetHeart <= 67.9){
                        $notaSegregacion = '3';

                    } else if($BrixVar_SweetHeart >= 14.0 && $BrixVar_SweetHeart <= 14.9){
                        $notaSegregacion = '3';

                    } else if($PorcentColorVar_SweetHeart >= 65.01 && $PorcentColorVar_SweetHeart <= 85.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }



                    //Nota - 4
                    if($countFirmVar_SweetHeart > 0 && $firmezaVar_SweetHeart >= 0.0 && $firmezaVar_SweetHeart <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_SweetHeart > 0 && $BrixVar_SweetHeart >= 0.0 && $BrixVar_SweetHeart <= 13.9){
                        $notaSegregacion = '4';

                    } else if($PorcentColorVar_SweetHeart >= 85.01 && $PorcentColorVar_SweetHeart <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';

                    }



                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();



                }





                //****************SCHNEIDER******************//

                if($recepciones->variedad_id == $Schneider){

                    //parametros
                    $firmezaVar_Schneider        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('firmeza', '>', 0)->avg('firmeza');
                    $countFirmVar_Schneider      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('firmeza', '>', 0)->count();
                    $calibreVar_Schneider        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_Schneider   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_Schneider           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_Schneider      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_Schneider    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_Schneider          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_Schneider   = $CaobaOscuroVar_Schneider+$NegroVar_Schneider;



                    //Nota - 1 PLUS
                    if($firmezaVar_Schneider >= 75.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($calibreVar_Schneider >= 60.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_Schneider >= 18.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($PorcentColorVar_Schneider >= 0.0 && $PorcentColorVar_Schneider <= 30.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }



                    //Nota - 1
                    if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }



                    //Nota - 2
                    if($firmezaVar_Schneider >= 68.0 && $firmezaVar_Schneider <= 74.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_Schneider >= 15.5 && $BrixVar_Schneider <= 17.9){
                        $notaSegregacion = '2';

                    } else if($PorcentColorVar_Schneider >= 30.01 && $PorcentColorVar_Schneider <= 65.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }


                    //Nota - 3
                    if($firmezaVar_Schneider >= 65.0 && $firmezaVar_Schneider <= 67.9){
                        $notaSegregacion = '3';

                    } else if($BrixVar_Schneider >= 14.0 && $BrixVar_Schneider <= 14.9){
                        $notaSegregacion = '3';

                    } else if($PorcentColorVar_Schneider >= 65.01 && $PorcentColorVar_Schneider <= 85.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }



                    //Nota - 4
                    if($countFirmVar_Schneider > 0 && $firmezaVar_Schneider >= 0.0 && $firmezaVar_Schneider <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_Schneider > 0 && $BrixVar_Schneider >= 0.0 && $BrixVar_Schneider <= 13.9){
                        $notaSegregacion = '4';

                    } else if($PorcentColorVar_Schneider >= 85.01 && $PorcentColorVar_Schneider <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';

                    }



                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();



                }





                //****************ROYAL DAWN******************//
                if($recepciones->variedad_id == $RoyalDawn){

                    //parametros
                    $firmezaVar_RoyalDawn        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('firmeza', '>', 0)->avg('firmeza');
                    $countFirmVar_RoyalDawn      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('firmeza', '>', 0)->count();
                    $calibreVar_RoyalDawn        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_RoyalDawn   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_RoyalDawn           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_RoyalDawn      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_RoyalDawn    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_RoyalDawn          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_RoyalDawn   = $CaobaOscuroVar_RoyalDawn+$NegroVar_RoyalDawn;



                    //Nota - 1 PLUS
                    if($firmezaVar_RoyalDawn >= 75.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($calibreVar_RoyalDawn >= 60.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_RoyalDawn >= 18.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($PorcentColorVar_RoyalDawn >= 0.0 && $PorcentColorVar_RoyalDawn <= 30.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }



                    //Nota - 1
                    if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';
                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }



                    //Nota - 2
                    if($firmezaVar_RoyalDawn >= 68.0 && $firmezaVar_RoyalDawn <= 74.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_RoyalDawn >= 15.5 && $BrixVar_RoyalDawn <= 17.9){
                        $notaSegregacion = '2';

                    } else if($PorcentColorVar_RoyalDawn >= 30.01 && $PorcentColorVar_RoyalDawn <= 65.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }



                    //Nota - 3
                    if($firmezaVar_RoyalDawn >= 65.0 && $firmezaVar_RoyalDawn <= 67.9){
                        $notaSegregacion = '3';

                    } else if($BrixVar_RoyalDawn >= 14.0 && $BrixVar_RoyalDawn <= 15.9){
                        $notaSegregacion = '3';

                    } else if($PorcentColorVar_RoyalDawn >= 65.01 && $PorcentColorVar_RoyalDawn <= 85.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }



                    //Nota - 4
                    if($countFirmVar_RoyalDawn > 0 && $firmezaVar_RoyalDawn >= 0.0 && $firmezaVar_RoyalDawn <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_RoyalDawn > 0 && $BrixVar_RoyalDawn >= 0.0 && $BrixVar_RoyalDawn <= 13.9){
                        $notaSegregacion = '4';

                    } else if($PorcentColorVar_RoyalDawn >= 85.01 && $PorcentColorVar_RoyalDawn <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';

                    }



                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();



                }





                //****************FRISCO******************//
                if($recepciones->variedad_id == $Frisco){

                    //parametros
                    $firmezaVar_Frisco        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('firmeza', '>', 0)->avg('firmeza');
                    $countFirmVar_Frisco      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('firmeza', '>', 0)->count();
                    $calibreVar_Frisco        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_Frisco   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_Frisco           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_Frisco      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_Frisco    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_Frisco          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_Frisco   = $CaobaOscuroVar_Frisco+$NegroVar_Frisco;



                    //Nota - 1 PLUS
                    if($firmezaVar_Frisco >= 75.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($calibreVar_Frisco >= 60.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_Frisco >= 18.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($PorcentColorVar_Frisco >= 0.0 && $PorcentColorVar_Frisco <= 30.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }



                    //Nota - 1
                    if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }


                    //Nota - 2
                    if($firmezaVar_Frisco >= 68.0 && $firmezaVar_Frisco <= 74.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_Frisco >= 15.0 && $BrixVar_Frisco <= 17.9){
                        $notaSegregacion = '2';

                    } else if($PorcentColorVar_Frisco >= 30.01 && $PorcentColorVar_Frisco <= 64.9){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }



                    //Nota - 3
                    if($firmezaVar_Frisco >= 65.0 && $firmezaVar_Frisco <= 67.9){
                        $notaSegregacion = '3';

                    } else if($BrixVar_Frisco >= 14.0 && $BrixVar_Frisco <= 14.9){
                        $notaSegregacion = '3';

                    } else if($PorcentColorVar_Frisco >= 65.0 && $PorcentColorVar_Frisco <= 85.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }



                    //Nota - 4
                    if($countFirmVar_Frisco > 0 && $firmezaVar_Frisco >= 0.0 && $firmezaVar_Frisco <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_Frisco > 0 && $BrixVar_Frisco >= 0.0 && $BrixVar_Frisco <= 13.9){
                        $notaSegregacion = '4';

                    } else if($PorcentColorVar_Frisco >= 85.01 && $PorcentColorVar_Frisco <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';

                    }



                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();



                }





                //****************VAN******************//
                if($recepciones->variedad_id == $Van){

                    //parametros
                    $firmezaVar_Van        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('firmeza', '>', 0)->avg('firmeza');
                    $countFirmVar_Van      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('firmeza', '>', 0)->count();
                    $calibreVar_Van        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_Van   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_Van           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_Van      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_Van    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_Van          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_Van   = $CaobaOscuroVar_Van+$NegroVar_Van;



                    //Nota - 1 PLUS
                    if($firmezaVar_Van >= 75.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($calibreVar_Van >= 55.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_Van >= 18.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($PorcentColorVar_Van >= 0.0 && $PorcentColorVar_Van <= 40.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }



                    //Nota - 1
                    if($PorcentColorVar_Van >= 40.1 && $PorcentColorVar_Van <= 50.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }



                    //Nota  2
                    if($firmezaVar_Van >= 68.0 && $firmezaVar_Van <= 74.9){
                        $notaSegregacion = '2';

                    } else if($calibreVar_Van >= 40.0 && $calibreVar_Van <= 54.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_Van >= 16.0 && $BrixVar_Van <= 17.9){
                        $notaSegregacion = '2';

                    } else if($PorcentColorVar_Van >= 50.01 && $PorcentColorVar_Van <= 60.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }



                    //Nota - 3
                    if($firmezaVar_Van >= 65.0 && $firmezaVar_Van <= 67.9){
                        $notaSegregacion = '3';

                    } else if($BrixVar_Van >= 15.0 && $BrixVar_Van <= 15.9){
                        $notaSegregacion = '3';

                    } else if($PorcentColorVar_Van >= 60.01 && $PorcentColorVar_Van <= 70.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }



                    //Nota - 4
                    if($countFirmVar_Van > 0 && $firmezaVar_Van >= 0.0 && $firmezaVar_Van <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_Van > 0 && $BrixVar_Van >= 0.0 && $BrixVar_Van <= 14.9){
                        $notaSegregacion = '4';

                    } else if($PorcentColorVar_Van >= 70.01 && $PorcentColorVar_Van <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';

                    }



                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();



                }





                //****************SILVIA******************//
                if($recepciones->variedad_id == $Silvia){

                    //parametros
                    $firmezaVar_Silvia        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('firmeza', '>', 0)->avg('firmeza');
                    $countFirmVar_Silvia      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('firmeza', '>', 0)->count();
                    $calibreVar_Silvia        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_Silvia   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_Silvia           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_Silvia      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_Silvia    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_Silvia          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_Silvia   = $CaobaOscuroVar_Silvia+$NegroVar_Silvia;



                    //Nota - 1 PLUS
                    if($firmezaVar_Silvia >= 75.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($calibreVar_Silvia >= 45.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_Silvia >= 18.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($PorcentColorVar_Silvia >= 0.0 && $PorcentColorVar_Silvia <= 40.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }


                    //Nota - 1
                    if($firmezaVar_Silvia >= 72.0 && $firmezaVar_Silvia <= 74.9){
                        $notaSegregacion = '1';

                    } else if($BrixVar_Silvia >= 17.0 && $BrixVar_Silvia <= 17.9){
                        $notaSegregacion = '1';

                    } else if($PorcentColorVar_Silvia >= 40.1 && $PorcentColorVar_Silvia <= 60.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }



                    //Nota - 2
                    if($firmezaVar_Silvia >= 68.0 && $firmezaVar_Silvia <= 71.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_Silvia >= 16.0 && $BrixVar_Silvia <= 16.9){
                        $notaSegregacion = '2';

                    } else if($PorcentColorVar_Silvia >= 60.01 && $PorcentColorVar_Silvia <= 70.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }



                    //Nota - 3
                    if($firmezaVar_Silvia >= 65.0 && $firmezaVar_Silvia <= 67.9){
                        $notaSegregacion = '3';

                    } else if($BrixVar_Silvia >= 15.0 && $BrixVar_Silvia <= 15.9){
                        $notaSegregacion = '3';

                    } else if($PorcentColorVar_Silvia >= 70.01 && $PorcentColorVar_Silvia <= 80.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }



                    //Nota - 4
                    if($countFirmVar_Silvia > 0 && $firmezaVar_Silvia >= 0.0 && $firmezaVar_Silvia <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_Silvia > 0 && $BrixVar_Silvia >= 0.0 && $BrixVar_Silvia <= 14.9){
                        $notaSegregacion = '4';

                    } else if($PorcentColorVar_Silvia >= 80.01 && $PorcentColorVar_Silvia <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';

                    }



                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();



                }





                //****************BROOKS******************//
                if($recepciones->variedad_id == $Brooks){

                    //parametros
                    $firmezaVar_Brooks        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('firmeza', '>', 0)->avg('firmeza');
                    $countFirmVar_Brooks      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('firmeza', '>', 0)->count();
                    $calibreVar_Brooks        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_Brooks   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_Brooks           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_Brooks      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_Brooks    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_Brooks          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_Brooks   = $CaobaOscuroVar_Brooks+$NegroVar_Brooks;



                    //Nota - 1 PLUS
                    if($firmezaVar_Brooks >= 75.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($calibreVar_Brooks >= 45.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_Brooks >= 18.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($PorcentColorVar_Brooks >= 0.0 && $PorcentColorVar_Brooks <= 40.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }



                    //Nota - 1
                    if($firmezaVar_Brooks >= 72.0 && $firmezaVar_Brooks <= 74.9){
                        $notaSegregacion = '1';

                    } else if($BrixVar_Brooks >= 17.0 && $BrixVar_Brooks <= 17.9){
                        $notaSegregacion = '1';

                    } else if($PorcentColorVar_Brooks >= 40.01 && $PorcentColorVar_Brooks <= 60.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }



                    //Nota - 2
                    if($firmezaVar_Brooks >= 68.0 && $firmezaVar_Brooks <= 71.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_Brooks >= 16.0 && $BrixVar_Brooks <= 16.9){
                        $notaSegregacion = '2';

                    } else if($PorcentColorVar_Brooks >= 60.01 && $PorcentColorVar_Brooks <= 70.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }



                    //Nota - 3
                    if($firmezaVar_Brooks >= 65.0 && $firmezaVar_Brooks <= 67.9){
                        $notaSegregacion = '3';

                    } else if($BrixVar_Brooks >= 15.0 && $BrixVar_Brooks <= 15.9){
                        $notaSegregacion = '3';

                    } else if($PorcentColorVar_Brooks >= 70.01 && $PorcentColorVar_Brooks <= 80.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }



                    //Nota - 4
                    if($countFirmVar_Brooks > 0 && $firmezaVar_Brooks >= 0.0 && $firmezaVar_Brooks <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_Brooks > 0 && $BrixVar_Brooks >= 0.0 && $BrixVar_Brooks <= 14.9){
                        $notaSegregacion = '4';

                    } else if($PorcentColorVar_Brooks >= 80.01 && $PorcentColorVar_Brooks <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';


                    }



                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();



                }



                //****************SWEET ARIANA******************//
                if($recepciones->variedad_id == $SweetAriana){

                    //parametros
                    $firmezaVar_SweetAriana        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('firmeza', '>', 0)->avg('firmeza');
                    $countFirmVar_SweetAriana      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('firmeza', '>', 0)->count();
                    $calibreVar_SweetAriana        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_SweetAriana   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_SweetAriana           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_SweetAriana      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_SweetAriana    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_SweetAriana          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_SweetAriana   = $CaobaOscuroVar_SweetAriana+$NegroVar_SweetAriana;



                    //Nota - 1 PLUS
                    if($firmezaVar_SweetAriana >= 75.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($calibreVar_SweetAriana >= 60.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_SweetAriana >= 18.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($PorcentColorVar_SweetAriana >= 0.0 && $PorcentColorVar_SweetAriana <= 30.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }



                    //Nota - 1
                    if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';
                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }



                    //Nota - 2
                    if($firmezaVar_SweetAriana >= 68.0 && $firmezaVar_SweetAriana <= 74.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_SweetAriana >= 15.5 && $BrixVar_SweetAriana <= 17.9){
                        $notaSegregacion = '2';

                    } else if($PorcentColorVar_SweetAriana >= 30.01 && $PorcentColorVar_SweetAriana <= 65.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }



                    //Nota - 3
                    if($firmezaVar_SweetAriana >= 65.0 && $firmezaVar_SweetAriana <= 67.9){
                        $notaSegregacion = '3';

                    } else if($BrixVar_SweetAriana >= 14.0 && $BrixVar_SweetAriana <= 15.9){
                        $notaSegregacion = '3';

                    } else if($PorcentColorVar_SweetAriana >= 65.01 && $PorcentColorVar_SweetAriana <= 85.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }



                    //Nota - 4
                    if($countFirmVar_SweetAriana > 0 && $firmezaVar_SweetAriana >= 0.0 && $firmezaVar_SweetAriana <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_SweetAriana > 0 && $BrixVar_SweetAriana >= 0.0 && $BrixVar_SweetAriana <= 13.9){
                        $notaSegregacion = '4';

                    } else if($PorcentColorVar_SweetAriana >= 85.01 && $PorcentColorVar_SweetAriana <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';

                    }



                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();



                }



                //****************PACIFIC RED******************//
                if($recepciones->variedad_id == $PacificRed){

                    //parametros
                    $firmezaVar_PacificRed        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('firmeza', '>', 0)->avg('firmeza');
                    $countFirmVar_PacificRed      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('firmeza', '>', 0)->count();
                    $calibreVar_PacificRed        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                    $countcalibreVar_PacificRed   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('rango_min', '>=', '26.0')->count();
                    $BrixVar_PacificRed           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('brix', '>', 0)->avg('brix');
                    $countBrixVar_PacificRed      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('brix', '>', 0)->count();
                    $CaobaOscuroVar_PacificRed    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $NegroVar_PacificRed          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('color', 'NEGRO')->sum('porcentaje');
                    $PorcentColorVar_PacificRed   = $CaobaOscuroVar_PacificRed+$NegroVar_PacificRed;



                    //Nota - 1 PLUS
                    if($firmezaVar_PacificRed >= 75.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($calibreVar_PacificRed >= 60.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($BrixVar_PacificRed >= 18.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($PorcentColorVar_PacificRed >= 0.0 && $PorcentColorVar_PacificRed <= 30.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                        $notaSegregacion = '1 PLUS';

                    } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                        $notaSegregacion = '1 PLUS';

                    }



                    //Nota - 1
                    if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                        $notaSegregacion = '1';

                    } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                        $notaSegregacion = '1';
                    } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                        $notaSegregacion = '1';

                    }



                    //Nota - 2
                    if($firmezaVar_PacificRed >= 68.0 && $firmezaVar_PacificRed <= 74.9){
                        $notaSegregacion = '2';

                    } else if($BrixVar_PacificRed >= 15.5 && $BrixVar_PacificRed <= 17.9){
                        $notaSegregacion = '2';

                    } else if($PorcentColorVar_PacificRed >= 30.01 && $PorcentColorVar_PacificRed <= 65.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                        $notaSegregacion = '2';

                    } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                        $notaSegregacion = '2';

                    }



                    //Nota - 3
                    if($firmezaVar_PacificRed >= 65.0 && $firmezaVar_PacificRed <= 67.9){
                        $notaSegregacion = '3';

                    } else if($BrixVar_PacificRed >= 14.0 && $BrixVar_PacificRed <= 15.9){
                        $notaSegregacion = '3';

                    } else if($PorcentColorVar_PacificRed >= 65.01 && $PorcentColorVar_PacificRed <= 85.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                        $notaSegregacion = '3';

                    } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                        $notaSegregacion = '3';

                    }



                    //Nota - 4
                    if($countFirmVar_PacificRed > 0 && $firmezaVar_PacificRed >= 0.0 && $firmezaVar_PacificRed <= 64.9){
                        $notaSegregacion = '4';

                    } else if($countBrixVar_PacificRed > 0 && $BrixVar_PacificRed >= 0.0 && $BrixVar_PacificRed <= 13.9){
                        $notaSegregacion = '4';

                    } else if($PorcentColorVar_PacificRed >= 85.01 && $PorcentColorVar_PacificRed <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                        $notaSegregacion = '4';

                    } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                        $notaSegregacion = '4';

                    }



                    //Guardar Nota en Muestra
                    $muestraFisrt->nota_segregacion   = $notaSegregacion;
                    $muestraFisrt->save();



                }




            } else {

                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = 'NO APLICA';
                $muestraFisrt->save();

            }






            return response()->json([
                'status'=> 200,
            ]);


        }


    }








    //SHOW
    public function Show($id, $muestra)
    {



        $recepciones        = CerezasRecepcion::find($id);
        $muestraFisrt       = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $numero             = $muestraFisrt->numero;


        $coloresMuestra    = CerezasRecepcionColor::orderBy('porcentaje', 'Desc')->where('recepcion_id', $recepciones->id)->where('numero', $numero)->get();
        $coloresCount      = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $numero)->count();

        //RESULTADOS MUESTRA CALIBRES
        $PesoMuestra            = $muestraFisrt->peso_muestra;
        $PesoMuestraEvaluada    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $numero)->sum('peso_frutos');
        $PorcentEval            = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $numero)->sum('porcentaje');
        $PorcentEvaluado        = number_format($PorcentEval);


        //dataColores
        $dataColores      = [];

        foreach($coloresMuestra as $calRes){

        if($muestraFisrt->peso_muestra > 0){
            $porcentaje = $calRes->peso_frutos*100/$muestraFisrt->peso_muestra;
        } else {
            $porcentaje = 0;
        }


                $dataColores['CalLabel'][]        = $calRes->color;
                $dataColores['CalPorcent'][]      = $porcentaje;

        }

        $dataColores['dataColores'] = json_encode($dataColores);

        $notaSegregacion      = $muestraFisrt->nota_segregacion;
        $estimadoExportacion  = $muestraFisrt->exportable_porcent;
        $FaltaColor           = $muestraFisrt->falta_color;
        $FaltaColorPorcent    = $muestraFisrt->falta_color_porcent;
        $SumaCalidadPorcent   = $muestraFisrt->sum_calidad_porcent;
        $ExportablePorcent    = $muestraFisrt->exportable_porcent;
        $ComercialPorcent     = $muestraFisrt->comercial_porcent;





            return response()->json([
                'recepciones'          => $recepciones,
                'numero'               => $numero,
                'coloresMuestra'       => $coloresMuestra,
                'coloresCount'         => $coloresCount,
                'dataColores'          => $dataColores,
                'PesoMuestra'          => $PesoMuestra,
                'PesoMuestraEvaluada'  => $PesoMuestraEvaluada,
                'PorcentEvaluado'      => $PorcentEvaluado,
                'notaSegregacion'      => $notaSegregacion,
                'estimadoExportacion'  => $estimadoExportacion,
                'FaltaColor'           => $FaltaColor,
                'FaltaColorPorcent'    => $FaltaColorPorcent,
                'SumaCalidadPorcent'   => $SumaCalidadPorcent,
                'ExportablePorcent'    => $ExportablePorcent,
                'ComercialPorcent'     => $ComercialPorcent,

            ]);




    }








    //DELETE
    public function Delete($id, $recep, $muestra)
    {

        $colores            = CerezasRecepcionColor::find($id);
        $colores->delete();

        $recepciones        = CerezasRecepcion::find($recep);
        $muestraFisrt       = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestra            = $muestraFisrt->numero;


        if($colores->color == 'FALTA DE COLOR'){

            $exportable             = $muestraFisrt->exportable+$muestraFisrt->falta_color;
            $exportablePorcent      = $muestraFisrt->exportable_porcent+$muestraFisrt->falta_color_porcent;
            $sumCalidad             = $muestraFisrt->sum_calidad-$muestraFisrt->falta_color;
            $sumCalidadPorcent      = $muestraFisrt->sum_calidad_porcent-$muestraFisrt->falta_color_porcent;
            $comercial              = $muestraFisrt->comercial-$muestraFisrt->falta_color;
            $comercialPorcent       = $muestraFisrt->comercial_porcent-$muestraFisrt->falta_color_porcent;

            $muestraFisrt->exportable               = $exportable;
            $muestraFisrt->exportable_porcent       = $exportablePorcent;
            $muestraFisrt->comercial                = $comercial;
            $muestraFisrt->comercial_porcent        = $comercialPorcent;
            $muestraFisrt->sum_calidad              = $sumCalidad;
            $muestraFisrt->sum_calidad_porcent      = $sumCalidadPorcent;
            $muestraFisrt->save();


            $muestraFisrt->falta_color               = NULL;
            $muestraFisrt->falta_color_porcent       = 0.00;
            $muestraFisrt->save();

        }






        //Lista de variedades
        $Bing          =  1;
        $Kordia        =  2;
        $Regina        =  3;
        $Skeena        =  4;
        $Lapins        =  5;
        $Santina       =  6;
        $Stella        =  7;
        $Rainier       =  8;
        $SweetHeart    =  9;
        $Schneider     =  10;
        $RoyalDawn     =  11;
        $Frisco        =  12;
        $Van           =  13;
        $Silvia        =  14;
        $Brooks        =  15;
        $SweetAriana   =  17;
        $PacificRed    =  110;




        //NOTAS DE SEGREGACION
        if($recepciones->segregacion == 'SI'){

            //****************BING******************//
            if($recepciones->variedad_id == $Bing){

                //parametros
                $firmezaVar_Bing        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('firmeza', '>', 0)->avg('firmeza');
                $cuntFirmVar_Bing       = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('firmeza', '>', 0)->count();
                $calibreVar_Bing        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Bing   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Bing           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Bing      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Bing    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Bing          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Bing   = $CaobaOscuroVar_Bing+$NegroVar_Bing;



                //Nota - 1 PLUS
                if($firmezaVar_Bing >= 72.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Bing >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Bing >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Bing >= 0.0 && $PorcentColorVar_Bing <= 50.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }

                //Nota - 1
                if($firmezaVar_Bing >= 70.0 && $firmezaVar_Bing <= 71.9){
                    $notaSegregacion = '1';

                } else if($calibreVar_Bing >= 55.0 && $calibreVar_Bing <= 59.9){
                    $notaSegregacion = '1';

                } else if($BrixVar_Bing >= 17.0 && $BrixVar_Bing <= 17.9){
                    $notaSegregacion = '1';

                } else if($PorcentColorVar_Bing >= 50.1 && $PorcentColorVar_Bing <= 60.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }

                //Nota - 2
                if($firmezaVar_Bing >= 68.0 && $firmezaVar_Bing <= 69.9){
                    $notaSegregacion = '2';

                } else if($calibreVar_Bing >= 45.0 && $calibreVar_Bing <= 54.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Bing >= 15.0 && $BrixVar_Bing <= 16.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Bing >= 60.1 && $PorcentColorVar_Bing <= 85.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }

                //Nota - 3
                if($firmezaVar_Bing >= 65.0 && $firmezaVar_Bing <= 67.9){
                    $notaSegregacion = '3';

                } else if($countcalibreVar_Bing > 0 && $calibreVar_Bing >= 0.0 && $calibreVar_Bing <= 44.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Bing >= 14.0 && $BrixVar_Bing <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Bing >= 85.01 && $PorcentColorVar_Bing <= 90.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';
                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }


                //Nota - 4
                if($cuntFirmVar_Bing > 0 && $firmezaVar_Bing >= 0.0 && $firmezaVar_Bing <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Bing > 0 && $BrixVar_Bing >= 0.0 && $BrixVar_Bing <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Bing >= 90.01 && $PorcentColorVar_Bing <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }


                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();

            }



            //****************KORDIA******************//
            if($recepciones->variedad_id == $Kordia){

                //parametros
                $firmezaVar_Kordia        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Kordia      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('firmeza', '>', 0)->count();
                $calibreVar_Kordia        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Kordia   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Kordia           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Kordia      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Kordia    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Kordia          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Kordia   = $CaobaOscuroVar_Kordia+$NegroVar_Kordia;



                //Nota - 1 PLUS
                if($firmezaVar_Kordia >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Kordia >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Kordia >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Kordia >= 0.0 && $PorcentColorVar_Kordia <= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }

                //Nota - 1
                if($firmezaVar_Kordia >= 71.0 && $firmezaVar_Kordia <= 74.9){
                    $notaSegregacion = '1';

                } else if($calibreVar_Kordia >= 55.0 && $calibreVar_Kordia <= 59.9){
                    $notaSegregacion = '1';

                } else if($BrixVar_Kordia >= 15.5 && $BrixVar_Kordia <= 17.9){
                    $notaSegregacion = '1';

                } else if($PorcentColorVar_Kordia >= 60.1 && $PorcentColorVar_Kordia <= 70.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }

                //Nota - 2
                if($firmezaVar_Kordia >= 68.0 && $firmezaVar_Kordia <= 70.9){
                    $notaSegregacion = '2';

                } else if($calibreVar_Kordia >= 45.0 && $calibreVar_Kordia <= 54.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Kordia >= 15.0 && $BrixVar_Kordia <= 15.4){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Kordia >= 70.01 && $PorcentColorVar_Kordia <= 80.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }


                //Nota - 3
                if($firmezaVar_Kordia >= 65.0 && $firmezaVar_Kordia <= 67.9){
                    $notaSegregacion = '3';

                } else if($countcalibreVar_Kordia > 0 && $calibreVar_Kordia >= 0.0 && $calibreVar_Kordia <= 44.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Kordia >= 14.0 && $BrixVar_Kordia <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Kordia >= 80.01 && $PorcentColorVar_Kordia <= 90.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }


                //Nota - 4
                if($countFirmVar_Kordia > 0 && $firmezaVar_Kordia >= 0.0 && $firmezaVar_Kordia <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Kordia > 0 && $BrixVar_Kordia >= 0.0 && $BrixVar_Kordia <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Kordia >= 90.01 && $PorcentColorVar_Kordia <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }

                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();


            }



            //****************REGINA******************//
            if($recepciones->variedad_id == $Regina){

                //parametros
                $firmezaVar_Regina        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Regina      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('firmeza', '>', 0)->count();
                $calibreVar_Regina        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Regina   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Regina           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Regina      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Regina    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Regina          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Regina   = $CaobaOscuroVar_Regina+$NegroVar_Regina;



                //Nota - 1 PLUS
                if($firmezaVar_Regina >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Regina >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Regina >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Regina >= 0.0 && $PorcentColorVar_Regina <= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }


                //Nota - 1
                if($firmezaVar_Regina >= 72.0 && $firmezaVar_Regina <= 74.9){
                    $notaSegregacion = '1';

                } else if($calibreVar_Regina >= 55.0 && $calibreVar_Regina <= 59.9){
                    $notaSegregacion = '1';

                } else if($BrixVar_Regina >= 16.0 && $BrixVar_Regina <= 17.9){
                    $notaSegregacion = '1';

                } else if($PorcentColorVar_Regina >= 60.1 && $PorcentColorVar_Regina <= 70.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }


                //Nota - 2
                if($firmezaVar_Regina >= 68.0 && $firmezaVar_Regina <= 71.9){
                    $notaSegregacion = '2';

                } else if($calibreVar_Regina >= 45.0 && $calibreVar_Regina <= 54.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Regina >= 15.5 && $BrixVar_Regina <= 15.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Regina >= 70.01 && $PorcentColorVar_Regina <= 80.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }

                //Nota - 3
                if($firmezaVar_Regina >= 65.0 && $firmezaVar_Regina <= 67.9){
                    $notaSegregacion = '3';

                } else if($countcalibreVar_Regina > 0 && $calibreVar_Regina >= 0.0 && $calibreVar_Regina <= 44.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Regina >= 15.0 && $BrixVar_Regina <= 15.4){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Regina >= 80.01 && $PorcentColorVar_Regina <= 90.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }


                //Nota - 4
                if($countFirmVar_Regina > 0 && $firmezaVar_Regina >= 0.0 && $firmezaVar_Regina <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Regina > 0 && $BrixVar_Regina >= 0.0 && $BrixVar_Regina <= 14.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Regina >= 90.01 && $PorcentColorVar_Regina <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }



            //****************SKEENA******************//
            if($recepciones->variedad_id == $Skeena){

                //parametros
                $firmezaVar_Skeena        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Skeena      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('firmeza', '>', 0)->count();
                $calibreVar_Skeena        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Skeena   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Skeena           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Skeena      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Skeena    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Skeena          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Skeena   = $CaobaOscuroVar_Skeena+$NegroVar_Skeena;



                //Nota - 1 PLUS
                if($firmezaVar_Skeena >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Skeena >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Skeena >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Skeena >= 0.0 && $PorcentColorVar_Skeena <= 30.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }

                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }


                //Nota - 2
                if($firmezaVar_Skeena >= 68.0 && $firmezaVar_Skeena <= 74.9){
                    $notaSegregacion = '2';

                } else if($countcalibreVar_Skeena > 0 && $calibreVar_Skeena >= 0.0 && $calibreVar_Skeena <= 59.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Skeena >= 15.0 && $BrixVar_Skeena <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Skeena >= 30.01 && $PorcentColorVar_Skeena <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }

                //Nota - 3
                if($firmezaVar_Skeena >= 65.0 && $firmezaVar_Skeena <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Skeena >= 14.0 && $BrixVar_Skeena <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Skeena >= 65.01 && $PorcentColorVar_Skeena <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }

                //Nota - 4
                if($countFirmVar_Skeena > 0 && $firmezaVar_Skeena >= 0.0 && $firmezaVar_Skeena <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Skeena > 0 && $BrixVar_Skeena >= 0.0 && $BrixVar_Skeena <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Skeena >= 85.01 && $PorcentColorVar_Skeena <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }


                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();


            }




            //****************LAPINS******************//
            if($recepciones->variedad_id == $Lapins){

                //parametros
                $firmezaVar_Lapins        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Lapins      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('firmeza', '>', 0)->count();
                $calibreVar_Lapins        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Lapins   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Lapins           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Lapins      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Lapins    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Lapins          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Lapins   = $CaobaOscuroVar_Lapins+$NegroVar_Lapins;



                //Nota - 1 PLUS
                if($firmezaVar_Lapins >= 72.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Lapins >= 50.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Lapins >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Lapins >= 0.0 && $PorcentColorVar_Lapins <= 38.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }

                //Nota - 1
                if($firmezaVar_Lapins >= 70.0 && $firmezaVar_Lapins <= 71.9){
                    $notaSegregacion = '1';

                } else if($calibreVar_Lapins >= 45.0 && $calibreVar_Lapins <= 49.9){
                    $notaSegregacion = '1';

                } else if($BrixVar_Lapins >= 17.0 && $BrixVar_Lapins <= 17.9){
                    $notaSegregacion = '1';

                } else if($PorcentColorVar_Lapins >= 38.01 && $PorcentColorVar_Lapins <= 40.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }


                //Nota - 2
                if($firmezaVar_Lapins >= 68.0 && $firmezaVar_Lapins <= 69.9){
                    $notaSegregacion = '2';

                } else if($countcalibreVar_Lapins > 0 && $calibreVar_Lapins >= 0.0 && $calibreVar_Lapins <= 44.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Lapins >= 15.0 && $BrixVar_Lapins <= 16.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Lapins >= 40.01 && $PorcentColorVar_Lapins <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }


                //Nota - 3
                if($firmezaVar_Lapins >= 65.0 && $firmezaVar_Lapins <= 67.9){

                    $notaSegregacion = '3';

                } else if($BrixVar_Lapins >= 14.0 && $BrixVar_Lapins <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Lapins >= 65.01 && $PorcentColorVar_Lapins <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_Lapins > 0 && $firmezaVar_Lapins >= 0.0 && $firmezaVar_Lapins <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Lapins > 0 && $BrixVar_Lapins >= 0.0 && $BrixVar_Lapins <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Lapins >= 85.01 && $PorcentColorVar_Lapins <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }




            //****************SANTINA******************//

            if($recepciones->variedad_id == $Santina){

                //parametros
                $firmezaVar_Santina        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Santina      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('firmeza', '>', 0)->count();
                $calibreVar_Santina        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Santina   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Santina           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Santina      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Santina    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Santina          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Santina   = $CaobaOscuroVar_Santina+$NegroVar_Santina;



                //Nota - 1 PLUS
                if($firmezaVar_Santina >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Santina >= 17.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Santina >= 0.0 && $PorcentColorVar_Santina <= 38.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }


                //Nota - 1
                if($firmezaVar_Santina >= 70.0 && $firmezaVar_Santina <= 74.9){
                    $notaSegregacion = '1';

                } else if($BrixVar_Santina >= 16.0 && $BrixVar_Santina <= 16.9){
                    $notaSegregacion = '1';

                } else if($PorcentColorVar_Santina >= 38.01 && $PorcentColorVar_Santina <= 40.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }


                //Nota - 2
                if($firmezaVar_Santina >= 68.0 && $firmezaVar_Santina <= 69.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Santina >= 15.0 && $BrixVar_Santina <= 15.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Santina >= 40.01 && $PorcentColorVar_Santina <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_Santina >= 65.0 && $firmezaVar_Santina <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Santina >= 14.0 && $BrixVar_Santina <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Santina >= 65.01 && $PorcentColorVar_Santina <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_Santina > 0 && $firmezaVar_Santina >= 0.0 && $firmezaVar_Santina <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Santina > 0 && $BrixVar_Santina >= 0.0 && $BrixVar_Santina <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Santina >= 85.01 && $PorcentColorVar_Santina <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }




            //****************STELLA******************//

            if($recepciones->variedad_id == $Stella){

                //parametros
                $firmezaVar_Stella        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Stella      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('firmeza', '>', 0)->count();
                $calibreVar_Stella        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Stella   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Stella           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Stella      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Stella    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Stella          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Stella   = $CaobaOscuroVar_Stella+$NegroVar_Stella;



                //Nota - 1 PLUS
                if($firmezaVar_Stella >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Stella >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Stella >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Stella >= 0.0 && $PorcentColorVar_Stella <= 30.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }


                //Nota - 2
                if($firmezaVar_Stella >= 68.0 && $firmezaVar_Stella <= 74.9){
                    $notaSegregacion = '2';

                } else if($countcalibreVar_Stella > 0 && $calibreVar_Stella >= 0.0 && $calibreVar_Stella <= 59.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Stella >= 15.0 && $BrixVar_Stella <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Stella >= 30.01 && $PorcentColorVar_Stella <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_Stella >= 65.0 && $firmezaVar_Stella <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Stella >= 14.0 && $BrixVar_Stella <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Stella >= 65.01 && $PorcentColorVar_Stella <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }


                //Nota - 4
                if($countFirmVar_Stella > 0 && $firmezaVar_Stella >= 0.0 && $firmezaVar_Stella <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Stella > 0 && $BrixVar_Stella >= 0.0 && $BrixVar_Stella <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Stella >= 85.01 && $PorcentColorVar_Stella <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }





            //****************RAINIER******************//

            if($recepciones->variedad_id == $Rainier){

                //parametros
                $firmezaVar_Rainier        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Rainier      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('firmeza', '>', 0)->count();
                $calibreVar_Rainier        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Rainier   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Rainier           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Rainier      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Rainier    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Rainier          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Rainier   = $CaobaOscuroVar_Rainier+$NegroVar_Rainier;


                //Nota - 1 PLUS
                if($firmezaVar_Rainier >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Rainier >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Rainier >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }


                //Nota - 2
                if($firmezaVar_Rainier >= 68.0 && $firmezaVar_Rainier <= 74.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Rainier >= 15.0 && $BrixVar_Rainier <= 17.9){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }


                //Nota - 3
                if($firmezaVar_Rainier >= 65.0 && $firmezaVar_Rainier <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Rainier >= 14.0 && $BrixVar_Rainier <= 14.9){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }


                //Nota - 4

                if($countFirmVar_Rainier > 0 && $firmezaVar_Rainier >= 0.0 && $firmezaVar_Rainier <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Rainier > 0 && $BrixVar_Rainier >= 0.0 && $BrixVar_Rainier <= 13.9){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }


                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }





            //****************SWEETHEART******************//

            if($recepciones->variedad_id == $SweetHeart){

                //parametros
                $firmezaVar_SweetHeart        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_SweetHeart      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('firmeza', '>', 0)->count();
                $calibreVar_SweetHeart        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_SweetHeart   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_SweetHeart           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_SweetHeart      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_SweetHeart    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_SweetHeart          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_SweetHeart   = $CaobaOscuroVar_SweetHeart+$NegroVar_SweetHeart;



                //Nota - 1 PLUS
                if($firmezaVar_SweetHeart >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_SweetHeart >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_SweetHeart >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_SweetHeart >= 0.0 && $PorcentColorVar_SweetHeart <= 30.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }



                //Nota - 2
                if($firmezaVar_SweetHeart >= 68.0 && $firmezaVar_SweetHeart <= 74.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_SweetHeart >= 15.0 && $BrixVar_SweetHeart <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_SweetHeart >= 30.01 && $PorcentColorVar_SweetHeart <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_SweetHeart >= 65.0 && $firmezaVar_SweetHeart <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_SweetHeart >= 14.0 && $BrixVar_SweetHeart <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_SweetHeart >= 65.01 && $PorcentColorVar_SweetHeart <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_SweetHeart > 0 && $firmezaVar_SweetHeart >= 0.0 && $firmezaVar_SweetHeart <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_SweetHeart > 0 && $BrixVar_SweetHeart >= 0.0 && $BrixVar_SweetHeart <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_SweetHeart >= 85.01 && $PorcentColorVar_SweetHeart <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }





            //****************SCHNEIDER******************//

            if($recepciones->variedad_id == $Schneider){

                //parametros
                $firmezaVar_Schneider        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Schneider      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('firmeza', '>', 0)->count();
                $calibreVar_Schneider        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Schneider   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Schneider           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Schneider      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Schneider    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Schneider          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Schneider   = $CaobaOscuroVar_Schneider+$NegroVar_Schneider;



                //Nota - 1 PLUS
                if($firmezaVar_Schneider >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Schneider >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Schneider >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Schneider >= 0.0 && $PorcentColorVar_Schneider <= 30.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }



                //Nota - 2
                if($firmezaVar_Schneider >= 68.0 && $firmezaVar_Schneider <= 74.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Schneider >= 15.5 && $BrixVar_Schneider <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Schneider >= 30.01 && $PorcentColorVar_Schneider <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }


                //Nota - 3
                if($firmezaVar_Schneider >= 65.0 && $firmezaVar_Schneider <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Schneider >= 14.0 && $BrixVar_Schneider <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Schneider >= 65.01 && $PorcentColorVar_Schneider <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_Schneider > 0 && $firmezaVar_Schneider >= 0.0 && $firmezaVar_Schneider <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Schneider > 0 && $BrixVar_Schneider >= 0.0 && $BrixVar_Schneider <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Schneider >= 85.01 && $PorcentColorVar_Schneider <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }





            //****************ROYAL DAWN******************//
            if($recepciones->variedad_id == $RoyalDawn){

                //parametros
                $firmezaVar_RoyalDawn        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_RoyalDawn      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('firmeza', '>', 0)->count();
                $calibreVar_RoyalDawn        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_RoyalDawn   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_RoyalDawn           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_RoyalDawn      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_RoyalDawn    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_RoyalDawn          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_RoyalDawn   = $CaobaOscuroVar_RoyalDawn+$NegroVar_RoyalDawn;



                //Nota - 1 PLUS
                if($firmezaVar_RoyalDawn >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_RoyalDawn >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_RoyalDawn >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_RoyalDawn >= 0.0 && $PorcentColorVar_RoyalDawn <= 30.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';
                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }



                //Nota - 2
                if($firmezaVar_RoyalDawn >= 68.0 && $firmezaVar_RoyalDawn <= 74.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_RoyalDawn >= 15.5 && $BrixVar_RoyalDawn <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_RoyalDawn >= 30.01 && $PorcentColorVar_RoyalDawn <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_RoyalDawn >= 65.0 && $firmezaVar_RoyalDawn <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_RoyalDawn >= 14.0 && $BrixVar_RoyalDawn <= 15.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_RoyalDawn >= 65.01 && $PorcentColorVar_RoyalDawn <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_RoyalDawn > 0 && $firmezaVar_RoyalDawn >= 0.0 && $firmezaVar_RoyalDawn <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_RoyalDawn > 0 && $BrixVar_RoyalDawn >= 0.0 && $BrixVar_RoyalDawn <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_RoyalDawn >= 85.01 && $PorcentColorVar_RoyalDawn <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }





            //****************FRISCO******************//
            if($recepciones->variedad_id == $Frisco){

                //parametros
                $firmezaVar_Frisco        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Frisco      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('firmeza', '>', 0)->count();
                $calibreVar_Frisco        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Frisco   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Frisco           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Frisco      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Frisco    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Frisco          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Frisco   = $CaobaOscuroVar_Frisco+$NegroVar_Frisco;



                //Nota - 1 PLUS
                if($firmezaVar_Frisco >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Frisco >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Frisco >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Frisco >= 0.0 && $PorcentColorVar_Frisco <= 30.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }


                //Nota - 2
                if($firmezaVar_Frisco >= 68.0 && $firmezaVar_Frisco <= 74.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Frisco >= 15.0 && $BrixVar_Frisco <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Frisco >= 30.01 && $PorcentColorVar_Frisco <= 64.9){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_Frisco >= 65.0 && $firmezaVar_Frisco <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Frisco >= 14.0 && $BrixVar_Frisco <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Frisco >= 65.0 && $PorcentColorVar_Frisco <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_Frisco > 0 && $firmezaVar_Frisco >= 0.0 && $firmezaVar_Frisco <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Frisco > 0 && $BrixVar_Frisco >= 0.0 && $BrixVar_Frisco <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Frisco >= 85.01 && $PorcentColorVar_Frisco <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }





            //****************VAN******************//
            if($recepciones->variedad_id == $Van){

                //parametros
                $firmezaVar_Van        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Van      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('firmeza', '>', 0)->count();
                $calibreVar_Van        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Van   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Van           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Van      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Van    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Van          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Van   = $CaobaOscuroVar_Van+$NegroVar_Van;



                //Nota - 1 PLUS
                if($firmezaVar_Van >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Van >= 55.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Van >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Van >= 0.0 && $PorcentColorVar_Van <= 40.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($PorcentColorVar_Van >= 40.1 && $PorcentColorVar_Van <= 50.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }



                //Nota  2
                if($firmezaVar_Van >= 68.0 && $firmezaVar_Van <= 74.9){
                    $notaSegregacion = '2';

                } else if($calibreVar_Van >= 40.0 && $calibreVar_Van <= 54.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Van >= 16.0 && $BrixVar_Van <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Van >= 50.01 && $PorcentColorVar_Van <= 60.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_Van >= 65.0 && $firmezaVar_Van <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Van >= 15.0 && $BrixVar_Van <= 15.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Van >= 60.01 && $PorcentColorVar_Van <= 70.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_Van > 0 && $firmezaVar_Van >= 0.0 && $firmezaVar_Van <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Van > 0 && $BrixVar_Van >= 0.0 && $BrixVar_Van <= 14.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Van >= 70.01 && $PorcentColorVar_Van <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }





            //****************SILVIA******************//
            if($recepciones->variedad_id == $Silvia){

                //parametros
                $firmezaVar_Silvia        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Silvia      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('firmeza', '>', 0)->count();
                $calibreVar_Silvia        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Silvia   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Silvia           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Silvia      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Silvia    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Silvia          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Silvia   = $CaobaOscuroVar_Silvia+$NegroVar_Silvia;



                //Nota - 1 PLUS
                if($firmezaVar_Silvia >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Silvia >= 45.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Silvia >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Silvia >= 0.0 && $PorcentColorVar_Silvia <= 40.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }


                //Nota - 1
                if($firmezaVar_Silvia >= 72.0 && $firmezaVar_Silvia <= 74.9){
                    $notaSegregacion = '1';

                } else if($BrixVar_Silvia >= 17.0 && $BrixVar_Silvia <= 17.9){
                    $notaSegregacion = '1';

                } else if($PorcentColorVar_Silvia >= 40.1 && $PorcentColorVar_Silvia <= 60.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }



                //Nota - 2
                if($firmezaVar_Silvia >= 68.0 && $firmezaVar_Silvia <= 71.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Silvia >= 16.0 && $BrixVar_Silvia <= 16.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Silvia >= 60.01 && $PorcentColorVar_Silvia <= 70.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_Silvia >= 65.0 && $firmezaVar_Silvia <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Silvia >= 15.0 && $BrixVar_Silvia <= 15.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Silvia >= 70.01 && $PorcentColorVar_Silvia <= 80.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_Silvia > 0 && $firmezaVar_Silvia >= 0.0 && $firmezaVar_Silvia <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Silvia > 0 && $BrixVar_Silvia >= 0.0 && $BrixVar_Silvia <= 14.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Silvia >= 80.01 && $PorcentColorVar_Silvia <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }





            //****************BROOKS******************//
            if($recepciones->variedad_id == $Brooks){

                //parametros
                $firmezaVar_Brooks        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Brooks      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('firmeza', '>', 0)->count();
                $calibreVar_Brooks        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Brooks   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Brooks           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Brooks      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Brooks    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Brooks          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Brooks   = $CaobaOscuroVar_Brooks+$NegroVar_Brooks;



                //Nota - 1 PLUS
                if($firmezaVar_Brooks >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Brooks >= 45.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Brooks >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Brooks >= 0.0 && $PorcentColorVar_Brooks <= 40.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($firmezaVar_Brooks >= 72.0 && $firmezaVar_Brooks <= 74.9){
                    $notaSegregacion = '1';

                } else if($BrixVar_Brooks >= 17.0 && $BrixVar_Brooks <= 17.9){
                    $notaSegregacion = '1';

                } else if($PorcentColorVar_Brooks >= 40.01 && $PorcentColorVar_Brooks <= 60.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }



                //Nota - 2
                if($firmezaVar_Brooks >= 68.0 && $firmezaVar_Brooks <= 71.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Brooks >= 16.0 && $BrixVar_Brooks <= 16.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Brooks >= 60.01 && $PorcentColorVar_Brooks <= 70.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_Brooks >= 65.0 && $firmezaVar_Brooks <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Brooks >= 15.0 && $BrixVar_Brooks <= 15.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Brooks >= 70.01 && $PorcentColorVar_Brooks <= 80.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_Brooks > 0 && $firmezaVar_Brooks >= 0.0 && $firmezaVar_Brooks <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Brooks > 0 && $BrixVar_Brooks >= 0.0 && $BrixVar_Brooks <= 14.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Brooks >= 80.01 && $PorcentColorVar_Brooks <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';


                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }



            //****************SWEET ARIANA******************//
            if($recepciones->variedad_id == $SweetAriana){

                //parametros
                $firmezaVar_SweetAriana        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_SweetAriana      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('firmeza', '>', 0)->count();
                $calibreVar_SweetAriana        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_SweetAriana   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_SweetAriana           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_SweetAriana      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_SweetAriana    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_SweetAriana          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_SweetAriana   = $CaobaOscuroVar_SweetAriana+$NegroVar_SweetAriana;



                //Nota - 1 PLUS
                if($firmezaVar_SweetAriana >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_SweetAriana >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_SweetAriana >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_SweetAriana >= 0.0 && $PorcentColorVar_SweetAriana <= 30.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';
                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }



                //Nota - 2
                if($firmezaVar_SweetAriana >= 68.0 && $firmezaVar_SweetAriana <= 74.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_SweetAriana >= 15.5 && $BrixVar_SweetAriana <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_SweetAriana >= 30.01 && $PorcentColorVar_SweetAriana <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_SweetAriana >= 65.0 && $firmezaVar_SweetAriana <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_SweetAriana >= 14.0 && $BrixVar_SweetAriana <= 15.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_SweetAriana >= 65.01 && $PorcentColorVar_SweetAriana <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_SweetAriana > 0 && $firmezaVar_SweetAriana >= 0.0 && $firmezaVar_SweetAriana <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_SweetAriana > 0 && $BrixVar_SweetAriana >= 0.0 && $BrixVar_SweetAriana <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_SweetAriana >= 85.01 && $PorcentColorVar_SweetAriana <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }



            //****************PACIFIC RED******************//
            if($recepciones->variedad_id == $PacificRed){

                //parametros
                $firmezaVar_PacificRed        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_PacificRed      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('firmeza', '>', 0)->count();
                $calibreVar_PacificRed        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_PacificRed   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_PacificRed           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_PacificRed      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_PacificRed    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_PacificRed          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_PacificRed   = $CaobaOscuroVar_PacificRed+$NegroVar_PacificRed;



                //Nota - 1 PLUS
                if($firmezaVar_PacificRed >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_PacificRed >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_PacificRed >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_PacificRed >= 0.0 && $PorcentColorVar_PacificRed <= 30.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';
                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }



                //Nota - 2
                if($firmezaVar_PacificRed >= 68.0 && $firmezaVar_PacificRed <= 74.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_PacificRed >= 15.5 && $BrixVar_PacificRed <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_PacificRed >= 30.01 && $PorcentColorVar_PacificRed <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_PacificRed >= 65.0 && $firmezaVar_PacificRed <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_PacificRed >= 14.0 && $BrixVar_PacificRed <= 15.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_PacificRed >= 65.01 && $PorcentColorVar_PacificRed <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_PacificRed > 0 && $firmezaVar_PacificRed >= 0.0 && $firmezaVar_PacificRed <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_PacificRed > 0 && $BrixVar_PacificRed >= 0.0 && $BrixVar_PacificRed <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_PacificRed >= 85.01 && $PorcentColorVar_PacificRed <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }




        } else {

            //Guardar Nota en Muestra
            $muestraFisrt->nota_segregacion   = 'NO APLICA';
            $muestraFisrt->save();

        }


        return response()->json([
            'status'=> 200,
        ]);

    }




}
