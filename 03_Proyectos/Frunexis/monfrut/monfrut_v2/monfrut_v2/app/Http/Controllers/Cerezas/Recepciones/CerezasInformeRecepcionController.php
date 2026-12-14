<?php

namespace App\Http\Controllers\Cerezas\Recepciones;

use App\Exports\Cerezas\Recepciones\BrixRecepcionInformeExport;
use App\Exports\Cerezas\Recepciones\FirmezasRecepcionInformeExport;
use App\Http\Controllers\Controller;
use App\Models\Cerezas\Recepciones\CerezasRecepcion;
use App\Models\Cerezas\Recepciones\CerezasRecepcionBrix;
use App\Models\Cerezas\Recepciones\CerezasRecepcionCalibre;
use App\Models\Cerezas\Recepciones\CerezasRecepcionColor;
use App\Models\Cerezas\Recepciones\CerezasRecepcionFirmeza;
use App\Models\Cerezas\Recepciones\CerezasRecepcionImagen;
use App\Models\Cerezas\Recepciones\CerezasRecepcionMuestra;
use App\Models\Cerezas\Recepciones\CerezasRecepcionTemperatura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class CerezasInformeRecepcionController extends Controller
{



    //INFORME WEB
    public function Informe($id, $muestra)
    {



        $recepciones         = CerezasRecepcion::find($id);
        $muestraFisrt        = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestras            = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
        $imagenes            = CerezasRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $imagenesCount       = CerezasRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();



        //dataCalibres
        $calibresMuestra      = CerezasRecepcionCalibre::orderBy('numero_orden', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $calibresCount        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();

        $dataCalibres        = [];
        foreach($calibresMuestra as $calRes){

        if($muestraFisrt->peso_muestra > 0){
            $porcentaje = $calRes->peso_frutos*100/$muestraFisrt->peso_muestra;
        } else {
            $porcentaje = 0;
        }


                $dataCalibres['CalLabel'][]        = $calRes->calibre;
                $dataCalibres['CalPorcent'][]      = $porcentaje;

        }

        $dataCalibres['dataCalibres'] = json_encode($dataCalibres);


        //SOLIDOS SOLUBLES
        $muestrasBrix    = CerezasRecepcionBrix::groupBy('recepcion_id',)
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestra)
            ->where('brix', '>', 0)
            ->select([
                DB::raw("AVG(`brix`) AS `avg_brix`"),
                DB::raw("MIN(`brix`) AS `min_brix`"),
                DB::raw("MAX(`brix`) AS `max_brix`"),
                'recepcion_id',
            ])
            ->get();


        $muestrasBrixGroup    = CerezasRecepcionBrix::groupBy('color', 'recepcion_id')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestra)
            ->where('brix', '>', 0)
            ->select([
                DB::raw("AVG(`brix`) AS `avg_brix`"),
                DB::raw("MIN(`brix`) AS `min_brix`"),
                DB::raw("MAX(`brix`) AS `max_brix`"),
                 'color', 'recepcion_id'
             ])
            ->get();





        $muestrasFirmezas        = CerezasRecepcionFirmeza::groupBy('recepcion_id',)
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestra)
            ->where('firmeza', '>', 0)
            ->select([
                DB::raw("AVG(`firmeza`) AS `avg_firmeza`"),
                DB::raw("MIN(`firmeza`) AS `min_firmeza`"),
                DB::raw("MAX(`firmeza`) AS `max_firmeza`"),
                'recepcion_id',
            ])
            ->get();


        $muestrasFirmezasGroup        = CerezasRecepcionFirmeza::groupBy('color', 'recepcion_id')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestra)
            ->where('firmeza', '>', 0)
            ->select([
                DB::raw("AVG(`firmeza`) AS `avg_firmeza`"),
                DB::raw("MIN(`firmeza`) AS `min_firmeza`"),
                DB::raw("MAX(`firmeza`) AS `max_firmeza`"),
                'color', 'recepcion_id'
            ])
            ->get();


        $muestrasTemperaturas        = CerezasRecepcionTemperatura::groupBy('recepcion_id')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestra)
            ->where('temperatura', '>', 0)
            ->select([
                DB::raw("AVG(`temperatura`) AS `avg_temperatura`"),
                DB::raw("MIN(`temperatura`) AS `min_temperatura`"),
                DB::raw("MAX(`temperatura`) AS `max_temperatura`"),
                'recepcion_id'
            ])
            ->get();


        //Colores
        $coloresSamplesCount      = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $coloresMuestra           = CerezasRecepcionColor::orderBy('porcentaje', 'Desc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();





         //NOTA FINAL REPORTE
        //Muestras Calidad
        $FaltaColor                      = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('falta_color_porcent');
        $Deformes                        = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deformes_porcent');
        $FrutosDobles                    = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('frutos_dobles_porcent');
        $GolpeSol                        = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('golpe_sol_porcent');
        $Manchas                         = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('manchas_porcent');
        $Precalibre                      = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('precalibre_porcent');
        $Russet                          = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('russet_porcent');
        $SuturaCompleta                  = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sutura_completa_porcent');
        $OtrosCalidad                    = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_calidad_porcent');
        $SumCalidad                      = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sum_calidad_porcent');






       //Muestras Condición
       $AusenciaPedicelo                 = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('ausencia_pedicelo_porcent');
       $ChanchitoBlanco                  = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('chanchito_blanco_porcent');
       $DanoInsectos                     = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_insecto_porcent');
       $DanoPajaros                      = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_pajaro_porcent');
       $DanoPolilla                      = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_polilla_porcent');
       $DanoTijeras                      = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_tijereta_porcent');
       $DanoTrips                        = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_trips_porcent');
       $DanoDrosophila                   = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_drosophila_porcent');
       $Deshidratacion                   = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deshidratacion_porcent');
       $DeshPedicelo                     = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deshidratacion_pedicelo_porcent');
       $Escamas                          = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('escama_porcent');
       $FrutosBlandos                    = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('blandos_porcent');
       $HeridasAbiertas                  = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('heridas_porcent');
       $HeridasCicatrizadas              = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('herida_cicatrizada_porcent');
       $Machucones                       = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('machucon_porcent');
       $Partiduras                       = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('partiduras_porcent');
       $PielLagarto                      = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('piel_lagarto_porcent');
       $Pitting                          = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('pitting_porcent');
       $Pudriciones                      = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('pudricion_porcent');
       $Residuos                         = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('residuos_porcent');
       $OtrosCondicion                   = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_condicion_porcent');
       $SumCondicion                     = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sum_condicion_porcent');






        $ConditionChunk = collect(
            [
            //Condition
            'Ausencia de Pedicelo'    => $AusenciaPedicelo,
            'Chanchito Blanco'        => $ChanchitoBlanco,
            'Daño de Insectos'        => $DanoInsectos,
            'Daño de Pajaros'         => $DanoPajaros,
            'Daño de Polilla'         => $DanoPolilla,
            'Daño de Tijeras'         => $DanoTijeras,
            'Daño de Trips'           => $DanoTrips,
            'Daño Drosophila'         => $DanoDrosophila,
            'Deshidratación'          => $Deshidratacion,
            'Desh. Pedicelo'          => $DeshPedicelo,
            'Escamas'                 => $Escamas,
            'Frutos Blandos'          => $FrutosBlandos,
            'Heridas Abiertas'        => $HeridasAbiertas,
            'Heridas Cicatrizadas'    => $HeridasCicatrizadas,
            'Machucones'              => $Machucones,
            'Partiduras'              => $Partiduras,
            'Piel de Lagarto'         => $PielLagarto,
            'Pitting'                 => $Pitting,
            'Pudriciones'             => $Pudriciones,
            'Residuos'                => $Residuos,
            'Otros Condicion'         => $OtrosCondicion,

            ]
            );
            // $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(2);



            $QualityChunk = collect(
            [
                //Calidad
                'Falta de Color'    => $FaltaColor,
                'Deformes'          => $Deformes,
                'Frutos Dobles'     => $FrutosDobles,
                'Golpe de Sol'      => $GolpeSol,
                'Manchas'           => $Manchas,
                'Precalibre'        => $Precalibre,
                'Russet'            => $Russet,
                'Sutura Completa'   => $SuturaCompleta,
                'Otros Calidad'     => $OtrosCalidad,
                ]
            );
            // $QualityCriticalPoints = $QualityChunk->sortDesc()->take(2);


            $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
            $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

            $CalidadDefectos         = $QualityChunk->sortDesc()->all();
            $CondicionDefectos       = $ConditionChunk->sortDesc()->all();

            $SumaDefectosCalidad     = $FaltaColor+$Deformes+$FrutosDobles+$GolpeSol+$Manchas+$Precalibre+$Russet+$SuturaCompleta+$OtrosCalidad;

            $SumaDefectosCondicion   = $AusenciaPedicelo+$ChanchitoBlanco+$DanoInsectos+$DanoPajaros+$DanoPolilla+$DanoTijeras+$DanoTrips+$DanoDrosophila+$Deshidratacion+
            $DeshPedicelo+$Escamas+$FrutosBlandos+$HeridasAbiertas+$HeridasCicatrizadas+$Machucones+$Partiduras+$PielLagarto+$Pitting+$Pudriciones+$Residuos+$OtrosCondicion;







        return view('Cerezas.Recepciones.Informes.Informe', $dataCalibres)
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
            ->with('calibresMuestra', $calibresMuestra)
            //Solidos Solubles
            ->with('muestrasBrix', $muestrasBrix)
            ->with('muestrasBrixGroup', $muestrasBrixGroup)
            //Firmezas
            ->with('muestrasFirmezas', $muestrasFirmezas)
            ->with('muestrasFirmezasGroup', $muestrasFirmezasGroup)
            //Colores
            ->with('coloresMuestra', $coloresMuestra)
            ->with('coloresSamplesCount', $coloresSamplesCount)
            //Temperaturas
            ->with('muestrasTemperaturas', $muestrasTemperaturas);


    }






    //INFORME PDF
    public function PdfInforme($id, $muestra)
    {

        $fecha  = Carbon::now();



        $recepciones         = CerezasRecepcion::find($id);
        $muestraFisrt        = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestras            = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
        $imagenes            = CerezasRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $imagenesCount       = CerezasRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();



        //dataCalibres
        $calibresMuestra      = CerezasRecepcionCalibre::orderBy('numero_orden', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $calibresCount        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();

        //DATOS CALIBRES PARA GRAFICA
        $labelsCalibres   = $calibresMuestra->pluck('calibre')->toArray(); // Nombres de productos
        $dataCalibres     = $calibresMuestra->pluck('porcentaje')->toArray();       // Cantidad vendida

         $chartDataCalibres = json_encode([
             'type' => 'bar',
             'data' => [
                 'labels' => $labelsCalibres,
                 'datasets' => [
                     [
                         'label' => 'Calibres',
                         'data' => $dataCalibres,
                         'backgroundColor' => 'rgba(65, 127, 135)',
                         'borderWidth' => 1,
                     ]
                 ],
             ],
         ]);

         // URL de QuickChart para generar el gráfico
         $graficaCalibres = 'https://quickchart.io/chart?c='.urlencode($chartDataCalibres);


        //SOLIDOS SOLUBLES
        $muestrasBrix    = CerezasRecepcionBrix::groupBy('recepcion_id')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestra)
            ->where('brix', '>', 0)
            ->select([
                DB::raw("AVG(`brix`) AS `avg_brix`"),
                DB::raw("MIN(`brix`) AS `min_brix`"),
                DB::raw("MAX(`brix`) AS `max_brix`"),
                'recepcion_id'
            ])
            ->get();


        $muestrasBrixGroup    = CerezasRecepcionBrix::groupBy('color', 'recepcion_id')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestra)
            ->where('brix', '>', 0)
            ->select([
                DB::raw("AVG(`brix`) AS `avg_brix`"),
                DB::raw("MIN(`brix`) AS `min_brix`"),
                DB::raw("MAX(`brix`) AS `max_brix`"),
                 'color', 'recepcion_id'
             ])
            ->get();





        $muestrasFirmezas        = CerezasRecepcionFirmeza::groupBy('recepcion_id')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestra)
            ->where('firmeza', '>', 0)
            ->select([
                DB::raw("AVG(`firmeza`) AS `avg_firmeza`"),
                DB::raw("MIN(`firmeza`) AS `min_firmeza`"),
                DB::raw("MAX(`firmeza`) AS `max_firmeza`"),
                'recepcion_id'
            ])
            ->get();


        $muestrasFirmezasGroup        = CerezasRecepcionFirmeza::groupBy('color', 'recepcion_id')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestra)
            ->where('firmeza', '>', 0)
            ->select([
                DB::raw("AVG(`firmeza`) AS `avg_firmeza`"),
                DB::raw("MIN(`firmeza`) AS `min_firmeza`"),
                DB::raw("MAX(`firmeza`) AS `max_firmeza`"),
                'color', 'recepcion_id'
            ])
            ->get();


        $muestrasTemperaturas        = CerezasRecepcionTemperatura::groupBy('recepcion_id')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestra)
            ->where('temperatura', '>', 0)
            ->select([
                DB::raw("AVG(`temperatura`) AS `avg_temperatura`"),
                DB::raw("MIN(`temperatura`) AS `min_temperatura`"),
                DB::raw("MAX(`temperatura`) AS `max_temperatura`"),
                'recepcion_id'
            ])
            ->get();


        //Colores
        $coloresSamplesCount      = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $coloresMuestra           = CerezasRecepcionColor::orderBy('porcentaje', 'Desc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();




         //DATOS COLORES PARA GRAFICA
         $labelsColores   = $coloresMuestra->pluck('color')->toArray(); // Nombres de productos
         $dataColores     = $coloresMuestra->pluck('porcentaje')->toArray();       // Cantidad vendida

         $chartDataColores = json_encode([
             'type' => 'bar',
             'data' => [
                 'labels' => $labelsColores,
                 'datasets' => [
                     [
                         'label' => 'Calibres',
                         'data' => $dataColores,
                         'backgroundColor' => 'rgba(146, 35, 44)',
                         'borderWidth' => 1,
                     ]
                 ],
             ],
         ]);

         // URL de QuickChart para generar el gráfico
         $graficaColores = 'https://quickchart.io/chart?c='.urlencode($chartDataColores);





         //NOTA FINAL REPORTE
        //Muestras Calidad
        $FaltaColor                      = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('falta_color_porcent');
        $Deformes                        = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deformes_porcent');
        $FrutosDobles                    = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('frutos_dobles_porcent');
        $GolpeSol                        = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('golpe_sol_porcent');
        $Manchas                         = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('manchas_porcent');
        $Precalibre                      = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('precalibre_porcent');
        $Russet                          = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('russet_porcent');
        $SuturaCompleta                  = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sutura_completa_porcent');
        $OtrosCalidad                    = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_calidad_porcent');
        $SumCalidad                      = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sum_calidad_porcent');






       //Muestras Condición
       $AusenciaPedicelo                 = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('ausencia_pedicelo_porcent');
       $ChanchitoBlanco                  = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('chanchito_blanco_porcent');
       $DanoInsectos                     = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_insecto_porcent');
       $DanoPajaros                      = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_pajaro_porcent');
       $DanoPolilla                      = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_polilla_porcent');
       $DanoTijeras                      = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_tijereta_porcent');
       $DanoTrips                        = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_trips_porcent');
       $DanoDrosophila                   = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_drosophila_porcent');
       $Deshidratacion                   = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deshidratacion_porcent');
       $DeshPedicelo                     = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deshidratacion_pedicelo_porcent');
       $Escamas                          = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('escama_porcent');
       $FrutosBlandos                    = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('blandos_porcent');
       $HeridasAbiertas                  = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('heridas_porcent');
       $HeridasCicatrizadas              = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('herida_cicatrizada_porcent');
       $Machucones                       = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('machucon_porcent');
       $Partiduras                       = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('partiduras_porcent');
       $PielLagarto                      = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('piel_lagarto_porcent');
       $Pitting                          = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('pitting_porcent');
       $Pudriciones                      = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('pudricion_porcent');
       $Residuos                         = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('residuos_porcent');
       $OtrosCondicion                   = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_condicion_porcent');
       $SumCondicion                     = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sum_condicion_porcent');






        $ConditionChunk = collect(
            [
            //Condition
            'Ausencia de Pedicelo'    => $AusenciaPedicelo,
            'Chanchito Blanco'        => $ChanchitoBlanco,
            'Daño de Insectos'        => $DanoInsectos,
            'Daño de Pajaros'         => $DanoPajaros,
            'Daño de Polilla'         => $DanoPolilla,
            'Daño de Tijeras'         => $DanoTijeras,
            'Daño de Trips'           => $DanoTrips,
            'Daño Drosophila'         => $DanoDrosophila,
            'Deshidratación'          => $Deshidratacion,
            'Desh. Pedicelo'          => $DeshPedicelo,
            'Escamas'                 => $Escamas,
            'Frutos Blandos'          => $FrutosBlandos,
            'Heridas Abiertas'        => $HeridasAbiertas,
            'Heridas Cicatrizadas'    => $HeridasCicatrizadas,
            'Machucones'              => $Machucones,
            'Partiduras'              => $Partiduras,
            'Piel de Lagarto'         => $PielLagarto,
            'Pitting'                 => $Pitting,
            'Pudriciones'             => $Pudriciones,
            'Residuos'                => $Residuos,
            'Otros Condicion'         => $OtrosCondicion,

            ]
            );
            // $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(2);



            $QualityChunk = collect(
            [
                //Calidad
                'Falta de Color'    => $FaltaColor,
                'Deformes'          => $Deformes,
                'Frutos Dobles'     => $FrutosDobles,
                'Golpe de Sol'      => $GolpeSol,
                'Manchas'           => $Manchas,
                'Precalibre'        => $Precalibre,
                'Russet'            => $Russet,
                'Sutura Completa'   => $SuturaCompleta,
                'Otros Calidad'     => $OtrosCalidad,
                ]
            );
            // $QualityCriticalPoints = $QualityChunk->sortDesc()->take(2);


            $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
            $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

            $CalidadDefectos         = $QualityChunk->sortDesc()->all();
            $CondicionDefectos       = $ConditionChunk->sortDesc()->all();

            $SumaDefectosCalidad     = $FaltaColor+$Deformes+$FrutosDobles+$GolpeSol+$Manchas+$Precalibre+$Russet+$SuturaCompleta+$OtrosCalidad;

            $SumaDefectosCondicion   = $AusenciaPedicelo+$ChanchitoBlanco+$DanoInsectos+$DanoPajaros+$DanoPolilla+$DanoTijeras+$DanoTrips+$DanoDrosophila+$Deshidratacion+
            $DeshPedicelo+$Escamas+$FrutosBlandos+$HeridasAbiertas+$HeridasCicatrizadas+$Machucones+$Partiduras+$PielLagarto+$Pitting+$Pudriciones+$Residuos+$OtrosCondicion;






        $pdf = PDF::loadView('Cerezas.Recepciones.Informes.PDFInforme',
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
        'calibresMuestra',
        //Solidos Solubles
        'muestrasBrix',
        'muestrasBrixGroup',
        //Firmezas
        'muestrasFirmezas',
        'muestrasFirmezasGroup',
        //Colores
        'coloresMuestra',
        'coloresSamplesCount',
        //Temperaturas
        'muestrasTemperaturas',
        //GRAFICAS
        'graficaCalibres',
        'graficaColores',
        ));

        $pdf->set_option('isRemoteEnabled', true);
        $pdf->set_option('defaultFont', 'sans-serif');
       //  $pdf->setPaper('LETTER', 'landscape');


        return $pdf->stream("Informe de Recepciones".$recepciones->especie.".Pdf");

    }













    //EXPORTAR SOLIDOS SOLUBLES INFORME
    public function BrixExportExcel($id, $muestra)
    {

        return Excel::download(new BrixRecepcionInformeExport($id, $muestra), 'Solidos Solubles - QC MANAGER.xlsx');

    }




    //EXPORTAR FIRMEZAS INFORME
    public function FirmExportExcel($id, $muestra)
    {

        return Excel::download(new FirmezasRecepcionInformeExport($id, $muestra), 'Firmezas - QC MANAGER.xlsx');

    }








}
