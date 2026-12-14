<?php

namespace App\Http\Controllers\Peras\Recepciones;

use App\Exports\Peras\Recepciones\FirmezasRecepcionInformeExport;
use App\Http\Controllers\Controller;
use App\Models\Peras\Recepciones\PerasRecepcion;
use App\Models\Peras\Recepciones\PerasRecepcionCalibre;
use App\Models\Peras\Recepciones\PerasRecepcionFirmeza;
use App\Models\Peras\Recepciones\PerasRecepcionImagen;
use App\Models\Peras\Recepciones\PerasRecepcionMuestra;
use App\Models\Peras\Recepciones\PerasRecepcionTemperatura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;




class PerasInformeRecepcionController extends Controller
{




    //INFORME WEB
    public function Informe($url, $muestra)
    {



        $recepciones         = PerasRecepcion::where('url', $url)->first();
        $muestraFisrt        = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestras            = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
        $imagenes            = PerasRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $imagenesCount       = PerasRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();



        $calibresCount         = PerasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('peso_fruto', '>', 0)->count();


        //dataCalibres
        $dataCalibres      = [];
        $calibresResult    = PerasRecepcionCalibre::groupBy('calibre', 'numero_orden')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestra)
            ->where('calibre', '!=', null)
            ->select([
                DB::raw("COUNT(`calibre`) AS `numero_calibres`"),
                'calibre', 'numero_orden'
            ])
            ->orderBy('numero_orden')
            ->get();



        foreach($calibresResult as $calRes){


            $calibresCountFind       = PerasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', $calRes->calibre)->count();

            if($calibresCount > 0){
                $porcentCalibre   = $calibresCountFind*100/$calibresCount;
            } else {
                $porcentCalibre   = 0;
            }

            $dataCalibres['labelCal'][]     = $calRes->calibre;
            $dataCalibres['dataCal'][]      = $porcentCalibre;

        }

        $dataCalibres['dataCalibres'] = json_encode($dataCalibres);




        //FIRMEZAS
        $firmezasCount         = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->count();
        $firmezasGet           = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->get();
        $colorCubrimiento      = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('color_cubrimiento', '>', 0)->avg('color_cubrimiento');
        $colorFondo            = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('color_fondo', '>', 0)->avg('color_fondo');
        $firmezaMin            = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('firmeza_min', '>', 0)->avg('firmeza_min');
        $firmezaMax            = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('firmeza_max', '>', 0)->avg('firmeza_max');
        $firmezaAvg            = collect([$firmezaMin, $firmezaMax])->avg();


        $BrixAvg               = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('brix', '>', 0)->avg('brix');
        $maxBrix               = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('brix', '>', 0)->max('brix');
        $minBrix               = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('brix', '>', 0)->min('brix');




        //Temperaturas
        //Muestras Firmezas
        $TemperaturasSampleCount     = PerasRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $TemperaturasIncompletos     = PerasRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('temperatura', NULL)->count();
        $muestrasTemperaturas        = PerasRecepcionTemperatura::groupBy('recepcion_id')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestraFisrt->numero)
            ->where('temperatura', '>', 0)
            ->select([
                DB::raw("AVG(`temperatura`) AS `avg_temperatura`"),
                DB::raw("MIN(`temperatura`) AS `min_temperatura`"),
                DB::raw("MAX(`temperatura`) AS `max_temperatura`"),
                'recepcion_id'
            ])
            ->get();





        //NOTA FINAL REPORTE
        //Muestras Calidad
        $SobreCalibre                   = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sobre_calibre_porcent');
        $PreCalibre                     = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('precalibre_porcent');
        $colorFondoAmarillo             = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('color_fondo_amarillo_porcent');
        $DanoGranizo                    = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_granizo_porcent');
        $DanoHelada                     = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_helada_porcent');
        $FaltaColorCubrimiento          = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('falta_color_cubrimiento_porcent');
        $Deformes                       = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deformes_porcent');
        $GolpeSol                       = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('golpe_sol_porcent');
        $Litiasis                       = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('litiasis_porcent');
        $Manchas                        = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('manchas_porcent');
        $Ramaleo                        = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('ramaleo_porcent');
        $Roce                           = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('roce_porcent');
        $Russet                         = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('russet_porcent');
        $ExtrasCalidad                  = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('extra_calidad_porcent');
        $OtrosCalidad                   = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_calidad_porcent');
        $SumCalidad                     = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sum_calidad');




        //Muestras Condición
        $ChanchitoBlanco               = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('chanchito_blanco_porcent');
        $DanoPolilla                   = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_polilla_porcent');
        $DesgarroPeduncular            = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('desgarro_peduncular_porcent');
        $Deshidratacion                = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deshidratacion_porcent');
        $Escamas                       = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('escamas_porcent');
        $GrietaCrecimiento             = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('grieta_crecimiento_porcent');
        $HeridaPeduncular              = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('herida_peduncular_porcent');
        $HeridaAbierta                 = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('herida_abierta_porcent');
        $HeridaCicatrizada             = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('herida_cicatrizada_porcent');
        $Machucones                    = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('machucones_porcent');
        $Partiduras                    = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('partiduras_porcent');
        $Pudriciones                   = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('pudriciones_porcent');
        $QuemaduraSol                  = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('quemadura_sol_porcent');
        $ResiduosQuimicos              = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('residuos_quimicos_porcent');
        $Sobremadurez                  = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sobremadurez_porcent');
        $DanoQuimico                   = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_quimico_porcent');
        $ExtrasCondicion               = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('extra_condicion_porcent');
        $OtrosCondicion                = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_condicion_porcent');
        $SumCondicion                  = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sum_condicion');






        $ConditionChunk = collect(
            [
            //Condition
            'Chanchito Blanco'       => $ChanchitoBlanco,
            'Daño por Polilla'       => $DanoPolilla,
            'Desgarro Peduncular'    => $DesgarroPeduncular,
            'Deshidratación'         => $Deshidratacion,
            'Escamas'                => $Escamas,
            'Grieta de Crecimiento'  => $GrietaCrecimiento,
            'Herida Peduncular'      => $HeridaPeduncular,
            'Heridas Abiertas'       => $HeridaAbierta,
            'Herida Cicatrizada'     => $HeridaCicatrizada,
            'Machucones'             => $Machucones,
            'Partiduras'             => $Partiduras,
            'Pudriciones'            => $Pudriciones,
            'Quemadura de Sol'       => $QuemaduraSol,
            'Residuos Quimicos'      => $ResiduosQuimicos,
            'Sobremadurez'           => $Sobremadurez,
            'Daño Químico'           => $DanoQuimico,
            'Extras Condicion'       => $ExtrasCondicion,
            'Otros Condicion'        => $OtrosCondicion,

            ]
            );



            $QualityChunk = collect(
            [
                //Calidad
                'Sobre Calibre'              => $SobreCalibre,
                'Pre Calibre'                => $PreCalibre,
                'color de Fondo Amarillo'    => $colorFondoAmarillo,
                'Dano por Granizo'           => $DanoGranizo,
                'Daño por Helada'            => $DanoHelada,
                'Falta Color Cubrimiento'    => $FaltaColorCubrimiento,
                'Frutos Deformes'            => $Deformes,
                'Golpe de Sol'               => $GolpeSol,
                'Litiasis'                   => $Litiasis,
                'Manchas'                    => $Manchas,
                'Ramaleo'                    => $Ramaleo,
                'Roce'                       => $Roce,
                'Russet'                     => $Russet,
                'Extras Calidad'             => $ExtrasCalidad,
                'Otros Calidad'              => $OtrosCalidad,
                ]
            );



            $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
            $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

            $CalidadDefectos         = $QualityChunk->sortDesc()->all();
            $CondicionDefectos       = $ConditionChunk->sortDesc()->all();


            $SumaDefectosCalidad     = $SobreCalibre+$PreCalibre+$colorFondoAmarillo+$DanoGranizo+$DanoHelada+$FaltaColorCubrimiento+$Deformes+$GolpeSol+
            $Litiasis+$Manchas+$Ramaleo+$Roce+$Russet+$ExtrasCalidad+$OtrosCalidad;

            $SumaDefectosCondicion   = $ChanchitoBlanco+$DanoPolilla+$DesgarroPeduncular+$Deshidratacion+$Escamas+$GrietaCrecimiento+$HeridaPeduncular+
            $HeridaAbierta+$HeridaCicatrizada+$Machucones+$Partiduras+$Pudriciones+$QuemaduraSol+$ResiduosQuimicos+$Sobremadurez+$DanoQuimico+$ExtrasCondicion+$OtrosCondicion;



            //CATEGORIAS
            $sumaTotalCategorias = $muestraFisrt->categoria_1_porcent+$muestraFisrt->categoria_2_porcent+$muestraFisrt->categoria_golden_porcent+$muestraFisrt->categoria_bosc_porcent+
            $muestraFisrt->total_defectos_frutos_porcent;






        return view('Peras.Recepciones.Informes.Informe', $dataCalibres)
            ->with('recepciones', $recepciones)
            ->with('muestraFisrt', $muestraFisrt)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenesCount', $imagenesCount)
            //Puntos Criticos
            ->with('SumaDefectosCalidad', $SumaDefectosCalidad)
            ->with('SumaDefectosCondicion', $SumaDefectosCondicion)
            ->with('ConditionCriticalPoints', $ConditionCriticalPoints)
            ->with('QualityCriticalPoints', $QualityCriticalPoints)
            ->with('CalidadDefectos', $CalidadDefectos)
            ->with('CondicionDefectos', $CondicionDefectos)
            //Calibres
            ->with('calibresCount', $calibresCount)
            ->with('calibresResult', $calibresResult)
            //TEMPERATURAS
            ->with('TemperaturasSampleCount', $TemperaturasSampleCount)
            ->with('muestrasTemperaturas', $muestrasTemperaturas)
            ->with('TemperaturasIncompletos', $TemperaturasIncompletos)
            //Firmezas
            ->with('colorCubrimiento', $colorCubrimiento)
            ->with('colorFondo', $colorFondo)
            ->with('firmezaMin', $firmezaMin)
            ->with('firmezaMax', $firmezaMax)
            ->with('firmezaAvg', $firmezaAvg)
            ->with('BrixAvg', $BrixAvg)
            ->with('firmezasCount', $firmezasCount)
            ->with('firmezasGet', $firmezasGet)
            //Brix
            ->with('maxBrix', $maxBrix)
            ->with('minBrix', $minBrix)
            //DEFECTOS
            ->with('Pudriciones', $Pudriciones)
            ->with('HeridaAbierta', $HeridaAbierta)
            //CATEGORIAS
            ->with('sumaTotalCategorias', $sumaTotalCategorias);




    }










    //INFORME PDF
    public function PdfInforme($url, $muestra)
    {

        $fecha  = Carbon::now();



        $recepciones         = PerasRecepcion::where('url', $url)->first();
        $muestraFisrt        = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestras            = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
        $imagenes            = PerasRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $imagenesCount       = PerasRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();



        $calibresCount         = PerasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('peso_fruto', '>', 0)->count();


        //dataCalibres
        $dataCalibres      = [];
        $calibresResult    = PerasRecepcionCalibre::groupBy('calibre', 'numero_orden')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestra)
            ->where('calibre', '!=', null)
            ->select([
                DB::raw("COUNT(`calibre`) AS `numero_calibres`"),
                'calibre', 'numero_orden'
            ])
            ->orderBy('numero_orden')
            ->get();



        foreach($calibresResult as $calRes){


            $calibresCountFind       = PerasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', $calRes->calibre)->count();

            if($calibresCount > 0){
                $porcentCalibre   = $calibresCountFind*100/$calibresCount;
            } else {
                $porcentCalibre   = 0;
            }

            $dataCalibres['labelCal'][]     = $calRes->calibre;
            $dataCalibres['dataCal'][]      = $porcentCalibre;

        }

        $dataCalibres['dataCalibres'] = json_encode($dataCalibres);




        //FIRMEZAS
        $firmezasCount         = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->count();
        $firmezasGet           = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->get();
        $colorCubrimiento      = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('color_cubrimiento', '>', 0)->avg('color_cubrimiento');
        $colorFondo            = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('color_fondo', '>', 0)->avg('color_fondo');
        $firmezaMin            = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('firmeza_min', '>', 0)->avg('firmeza_min');
        $firmezaMax            = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('firmeza_max', '>', 0)->avg('firmeza_max');
        $firmezaAvg            = collect([$firmezaMin, $firmezaMax])->avg();


        $BrixAvg               = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('brix', '>', 0)->avg('brix');
        $maxBrix               = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('brix', '>', 0)->max('brix');
        $minBrix               = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('brix', '>', 0)->min('brix');




        //Temperaturas
        //Muestras Firmezas
        $TemperaturasSampleCount     = PerasRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $TemperaturasIncompletos     = PerasRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('temperatura', NULL)->count();
        $muestrasTemperaturas        = PerasRecepcionTemperatura::groupBy('recepcion_id')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestraFisrt->numero)
            ->where('temperatura', '>', 0)
            ->select([
                DB::raw("AVG(`temperatura`) AS `avg_temperatura`"),
                DB::raw("MIN(`temperatura`) AS `min_temperatura`"),
                DB::raw("MAX(`temperatura`) AS `max_temperatura`"),
                'recepcion_id'
            ])
            ->get();





        //NOTA FINAL REPORTE
        //Muestras Calidad
        $SobreCalibre                   = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sobre_calibre_porcent');
        $PreCalibre                     = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('precalibre_porcent');
        $colorFondoAmarillo             = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('color_fondo_amarillo_porcent');
        $DanoGranizo                    = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_granizo_porcent');
        $DanoHelada                     = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_helada_porcent');
        $FaltaColorCubrimiento          = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('falta_color_cubrimiento_porcent');
        $Deformes                       = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deformes_porcent');
        $GolpeSol                       = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('golpe_sol_porcent');
        $Litiasis                       = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('litiasis_porcent');
        $Manchas                        = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('manchas_porcent');
        $Ramaleo                        = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('ramaleo_porcent');
        $Roce                           = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('roce_porcent');
        $Russet                         = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('russet_porcent');
        $ExtrasCalidad                  = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('extra_calidad_porcent');
        $OtrosCalidad                   = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_calidad_porcent');
        $SumCalidad                     = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sum_calidad');




       //Muestras Condición
       $ChanchitoBlanco               = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('chanchito_blanco_porcent');
       $DanoPolilla                   = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_polilla_porcent');
       $DesgarroPeduncular            = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('desgarro_peduncular_porcent');
       $Deshidratacion                = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deshidratacion_porcent');
       $Escamas                       = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('escamas_porcent');
       $GrietaCrecimiento             = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('grieta_crecimiento_porcent');
       $HeridaPeduncular              = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('herida_peduncular_porcent');
       $HeridaAbierta                 = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('herida_abierta_porcent');
       $HeridaCicatrizada             = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('herida_cicatrizada_porcent');
       $Machucones                    = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('machucones_porcent');
       $Partiduras                    = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('partiduras_porcent');
       $Pudriciones                   = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('pudriciones_porcent');
       $QuemaduraSol                  = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('quemadura_sol_porcent');
       $ResiduosQuimicos              = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('residuos_quimicos_porcent');
       $Sobremadurez                  = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sobremadurez_porcent');
       $DanoQuimico                   = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_quimico_porcent');
       $ExtrasCondicion               = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('extra_condicion_porcent');
       $OtrosCondicion                = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_condicion_porcent');
       $SumCondicion                  = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sum_condicion');






       $ConditionChunk = collect(
           [
           //Condition
           'Chanchito Blanco'       => $ChanchitoBlanco,
           'Daño por Polilla'       => $DanoPolilla,
           'Desgarro Peduncular'    => $DesgarroPeduncular,
           'Deshidratación'         => $Deshidratacion,
           'Escamas'                => $Escamas,
           'Grieta de Crecimiento'  => $GrietaCrecimiento,
           'Herida Peduncular'      => $HeridaPeduncular,
           'Heridas Abiertas'       => $HeridaAbierta,
           'Herida Cicatrizada'     => $HeridaCicatrizada,
           'Machucones'             => $Machucones,
           'Partiduras'             => $Partiduras,
           'Pudriciones'            => $Pudriciones,
           'Quemadura de Sol'       => $QuemaduraSol,
           'Residuos Quimicos'      => $ResiduosQuimicos,
           'Sobremadurez'           => $Sobremadurez,
           'Daño Químico'           => $DanoQuimico,
           'Extras Condicion'       => $ExtrasCondicion,
           'Otros Condicion'        => $OtrosCondicion,

           ]
           );



           $QualityChunk = collect(
           [
               //Calidad
               'Sobre Calibre'              => $SobreCalibre,
               'Pre Calibre'                => $PreCalibre,
               'color de Fondo Amarillo'    => $colorFondoAmarillo,
               'Dano por Granizo'           => $DanoGranizo,
               'Daño por Helada'            => $DanoHelada,
               'Falta Color Cubrimiento'    => $FaltaColorCubrimiento,
               'Frutos Deformes'            => $Deformes,
               'Golpe de Sol'               => $GolpeSol,
               'Litiasis'                   => $Litiasis,
               'Manchas'                    => $Manchas,
               'Ramaleo'                    => $Ramaleo,
               'Roce'                       => $Roce,
               'Russet'                     => $Russet,
               'Extras Calidad'             => $ExtrasCalidad,
               'Otros Calidad'              => $OtrosCalidad,
               ]
           );



           $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
           $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

           $CalidadDefectos         = $QualityChunk->sortDesc()->all();
           $CondicionDefectos       = $ConditionChunk->sortDesc()->all();


           $SumaDefectosCalidad     = $SobreCalibre+$PreCalibre+$colorFondoAmarillo+$DanoGranizo+$DanoHelada+$FaltaColorCubrimiento+$Deformes+$GolpeSol+
           $Litiasis+$Manchas+$Ramaleo+$Roce+$Russet+$ExtrasCalidad+$OtrosCalidad;

           $SumaDefectosCondicion   = $ChanchitoBlanco+$DanoPolilla+$DesgarroPeduncular+$Deshidratacion+$Escamas+$GrietaCrecimiento+$HeridaPeduncular+
           $HeridaAbierta+$HeridaCicatrizada+$Machucones+$Partiduras+$Pudriciones+$QuemaduraSol+$ResiduosQuimicos+$Sobremadurez+$DanoQuimico+$ExtrasCondicion+$OtrosCondicion;



           //CATEGORIAS
           $sumaTotalCategorias = $muestraFisrt->categoria_1_porcent+$muestraFisrt->categoria_2_porcent+$muestraFisrt->categoria_golden_porcent+$muestraFisrt->categoria_bosc_porcent+
           $muestraFisrt->total_defectos_frutos_porcent;






        $pdf = PDF::loadView('Peras.Recepciones.Informes.PDFInforme',
        compact(
        'fecha',
        'recepciones',
        'muestraFisrt',
        'muestras',
        'imagenes',
        'imagenesCount',
        //Puntos Criticos
        'SumaDefectosCalidad',
        'SumaDefectosCondicion',
        'ConditionCriticalPoints',
        'QualityCriticalPoints',
        'CalidadDefectos',
        'CondicionDefectos',
        //Calibres
        'calibresCount',
        'calibresResult',
        //TEMPERATURAS
        'TemperaturasSampleCount',
        'muestrasTemperaturas',
        'TemperaturasIncompletos',
        //Firmezas
        'colorCubrimiento',
        'colorFondo',
        'firmezaMin',
        'firmezaMax',
        'firmezaAvg',
        'BrixAvg',
        'firmezasCount',
        'firmezasGet',
        //Brix
        'maxBrix',
        'minBrix',
        //DEFECTOS
        'Pudriciones',
        'HeridaAbierta',
        ));

        $pdf->set_option('isRemoteEnabled', true);
        $pdf->set_option('defaultFont', 'sans-serif');
        //  $pdf->setPaper('LETTER', 'landscape');


        return $pdf->stream("Informe de Recepciones ".$recepciones->especie.".Pdf");

    }











    //EXPORTAR FIRMEZAS INFORME
    public function FirmezaExportExcel($id, $muestra)
    {

        return Excel::download(new FirmezasRecepcionInformeExport($id, $muestra), 'Firmezas - QC MANAGER.xlsx');

    }







}
