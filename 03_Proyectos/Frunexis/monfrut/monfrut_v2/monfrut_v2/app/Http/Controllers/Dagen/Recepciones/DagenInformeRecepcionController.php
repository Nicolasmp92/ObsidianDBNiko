<?php

namespace App\Http\Controllers\Dagen\Recepciones;

use App\Exports\Dagen\Recepciones\FirmezasRecepcionInformeExport;
use App\Http\Controllers\Controller;
use App\Models\Dagen\Recepciones\DagenRecepcion;
use App\Models\Dagen\Recepciones\DagenRecepcionCalibre;
use App\Models\Dagen\Recepciones\DagenRecepcionFirmeza;
use App\Models\Dagen\Recepciones\DagenRecepcionImagen;
use App\Models\Dagen\Recepciones\DagenRecepcionMuestra;
use App\Models\Dagen\Recepciones\DagenRecepcionTemperatura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;



class DagenInformeRecepcionController extends Controller
{


    //INFORME WEB
    public function Informe($id, $muestra)
    {



        $recepciones         = DagenRecepcion::find($id);
        $muestraFisrt        = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestras            = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
        $imagenes            = DagenRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $imagenesCount       = DagenRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();



       //dataCalibres
       $calibresMuestra      = DagenRecepcionCalibre::orderBy('porcentaje', 'Desc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
       $calibresCount        = DagenRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();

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




        //Firmezas
        $firmezasCount         = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('psi_mejilla', '>', 0)->where('brix', '>', 0)->count();
        $firmezasGet           = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->get();
        $colorCubrimiento      = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('color_cubrimiento');
        $PSI_Mejilla           = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('psi_mejilla');
        $BrixAvg               = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('brix');

        //Brix
        $avgBrix            = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('brix', '>', 0)->avg('brix');
        $BrixList           = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('brix', '>', 0)->select('brix')->get();
        $countBrix          = collect($BrixList)->count();
        if($countBrix > 0){
            $maxBrixCollect            = collect($BrixList)->max();
            $minBrixCollect            = collect($BrixList)->min();
            $maxBrix                   = $maxBrixCollect->brix;
            $minBrix                   = $minBrixCollect->brix;
        } else{
            $maxBrix                   = null;
            $minBrix                   = null;
        }



      //Temperaturas
       $TemperaturasSampleCount     = DagenRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
       $muestrasTemperaturas        = DagenRecepcionTemperatura::groupBy('recepcion_id')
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
        $FondoVerde                    = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('fondo_verde_porcent');
        $CuerudoSevero                 = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('cuerudo_severo_porcent');
        $FaltaCubrimiento              = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('falta_cubrimiento_porcent');
        $Deformes                      = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deformes_porcent');
        $FrutosDobles                  = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dobles_porcent');
        $Manchas                       = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('manchas_porcent');
        $Roce                          = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('roce_porcent');
        $GolpeSol                      = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('golpe_sol_porcent');
        $Russet                        = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('russet_porcent');
        $PreCalibre                    = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('pre_calibre_porcent');
        $GomaExterna                   = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('goma_externa_porcent');
        $OtrosCalidad                  = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_calidad_porcent');
        $SumCalidad                    = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sum_calidad_porcent');




       //Muestras Condición
       $AusenciaPedunculo              = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('ausencia_pedunculo_porcent');
       $ChanchitoBlanco                = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('chanchito_blanco_porcent');
       $DanoPolilla                    = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_polilla_porcent');
       $Deshidratacion                 = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deshidratacion_porcent');
       $DesgarroPeduncular             = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('desgarro_peduncular_porcent');
       $EscamaSanJose                  = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('escama_san_jose_porcent');
       $Sobremadurez                   = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sobremadurez_porcent');
       $FrutaBlanda                    = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('fruta_blanda_porcent');
       $Partiduras                     = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('partidura_porcent');
       $SuturaAbierta                  = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sutura_abierta_porcent');
       $HeridasAbiertas                = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('herida_abierta_porcent');
       $HeridasCicatrizadas            = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('herida_cicatrizada_porcent');
       $Machucones                     = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('machucon_porcent');
       $Pudriciones                    = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('pudricion_porcent');
       $Residuos                       = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('residuo_porcent');
       $HombrosBlandos                 = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('hombros_blandos_porcent');
       $QuemadoSol                     = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('quemado_sol_porcent');
       $OtrosCondicion                = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_condicion_porcent');
       $SumCondicion                  = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sum_condicion_porcent');






        $ConditionChunk = collect(
            [
            //Condition
            'Ausencia de Pedúnculo'    => $AusenciaPedunculo,
            'Chanchito Blanco'         => $ChanchitoBlanco,
            'Daño de Polilla'          => $DanoPolilla,
            'Deshidratación'           => $Deshidratacion,
            'Desgarro Peduncular'      => $DesgarroPeduncular,
            'Escama San Jose'          => $EscamaSanJose,
            'Sobremadurez'             => $Sobremadurez,
            'Fruta Blanda'             => $FrutaBlanda,
            'Partiduras'               => $Partiduras,
            'Sutura Abierta'           => $SuturaAbierta,
            'Heridas Abiertas'         => $HeridasAbiertas,
            'Heridas Cicatrizadas'     => $HeridasCicatrizadas,
            'Machucones'               => $Machucones,
            'Pudriciones'              => $Pudriciones,
            'Residuos'                 => $Residuos,
            'Hombros Blandos'          => $HombrosBlandos,
            'Quemado de Sol'           => $QuemadoSol,
            'Otros Condicion'          => $OtrosCondicion,

            ]
            );



            $QualityChunk = collect(
            [
                //Calidad
                'Fondo Verde'            => $FondoVerde,
                'Cuerudo Severo'         => $CuerudoSevero,
                'Falta de Cubrimiento'   => $FaltaCubrimiento,
                'Deformes'               => $Deformes,
                'Frutos Dobles'          => $FrutosDobles,
                'Manchas'                => $Manchas,
                'Roce'                   => $Roce,
                'Golpe de Sol'           => $GolpeSol,
                'Russet'                 => $Russet,
                'Pre Calibre'            => $PreCalibre,
                'Goma Externa'           => $GomaExterna,
                'Otros Calidad'          => $OtrosCalidad,
                ]
            );



            $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
            $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

            $CalidadDefectos         = $QualityChunk->sortDesc()->all();
            $CondicionDefectos       = $ConditionChunk->sortDesc()->all();

            $SumaDefectosCalidad     =  $FondoVerde+$CuerudoSevero+$FaltaCubrimiento+$Deformes+$FrutosDobles+$Manchas+$Roce+$GolpeSol+$Russet+$PreCalibre+$GomaExterna+$OtrosCalidad;

            $SumaDefectosCondicion   =  $AusenciaPedunculo+$ChanchitoBlanco+$DanoPolilla+$Deshidratacion+$DesgarroPeduncular+$EscamaSanJose+$Sobremadurez+$FrutaBlanda+$Partiduras+$SuturaAbierta+
            $HeridasAbiertas+$HeridasCicatrizadas+$Machucones+$Pudriciones+$Residuos+$HombrosBlandos+$QuemadoSol+$OtrosCondicion;








        return view('Dagen.Recepciones.Informes.Informe', $dataCalibres)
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
            ->with('calibresMuestra', $calibresMuestra)
            //TEMPERATURAS
            ->with('TemperaturasSampleCount', $TemperaturasSampleCount)
            ->with('muestrasTemperaturas', $muestrasTemperaturas)
            //Firmezas
            ->with('colorCubrimiento', $colorCubrimiento)
            ->with('PSI_Mejilla', $PSI_Mejilla)
            ->with('BrixAvg', $BrixAvg)
            ->with('firmezasCount', $firmezasCount)
            ->with('firmezasGet', $firmezasGet)
            //Brix
           ->with('avgBrix', $avgBrix)
           ->with('maxBrix', $maxBrix)
           ->with('minBrix', $minBrix);




    }








    //INFORME PDF
    public function PdfInforme($id, $muestra)
    {

            $fecha  = Carbon::now();



            $recepciones         = DagenRecepcion::find($id);
        $muestraFisrt        = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestras            = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
        $imagenes            = DagenRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $imagenesCount       = DagenRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();



       //dataCalibres
       $calibresMuestra      = DagenRecepcionCalibre::orderBy('porcentaje', 'Desc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
       $calibresCount        = DagenRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();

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




        //Firmezas
        $firmezasCount         = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('psi_mejilla', '>', 0)->where('brix', '>', 0)->count();
        $firmezasGet           = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->get();
        $colorCubrimiento      = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('color_cubrimiento');
        $PSI_Mejilla           = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('psi_mejilla');
        $BrixAvg               = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('brix');

        //Brix
        $avgBrix            = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('brix', '>', 0)->avg('brix');
        $BrixList           = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('brix', '>', 0)->select('brix')->get();
        $countBrix          = collect($BrixList)->count();
        if($countBrix > 0){
            $maxBrixCollect            = collect($BrixList)->max();
            $minBrixCollect            = collect($BrixList)->min();
            $maxBrix                   = $maxBrixCollect->brix;
            $minBrix                   = $minBrixCollect->brix;
        } else{
            $maxBrix                   = null;
            $minBrix                   = null;
        }



      //Temperaturas
       $TemperaturasSampleCount     = DagenRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
       $muestrasTemperaturas        = DagenRecepcionTemperatura::groupBy('recepcion_id')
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
        $FondoVerde                    = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('fondo_verde_porcent');
        $CuerudoSevero                 = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('cuerudo_severo_porcent');
        $FaltaCubrimiento              = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('falta_cubrimiento_porcent');
        $Deformes                      = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deformes_porcent');
        $FrutosDobles                  = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dobles_porcent');
        $Manchas                       = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('manchas_porcent');
        $Roce                          = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('roce_porcent');
        $GolpeSol                      = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('golpe_sol_porcent');
        $Russet                        = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('russet_porcent');
        $PreCalibre                    = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('pre_calibre_porcent');
        $GomaExterna                   = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('goma_externa_porcent');
        $OtrosCalidad                  = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_calidad_porcent');
        $SumCalidad                    = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sum_calidad_porcent');




       //Muestras Condición
       $AusenciaPedunculo              = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('ausencia_pedunculo_porcent');
       $ChanchitoBlanco                = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('chanchito_blanco_porcent');
       $DanoPolilla                    = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_polilla_porcent');
       $Deshidratacion                 = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deshidratacion_porcent');
       $DesgarroPeduncular             = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('desgarro_peduncular_porcent');
       $EscamaSanJose                  = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('escama_san_jose_porcent');
       $Sobremadurez                   = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sobremadurez_porcent');
       $FrutaBlanda                    = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('fruta_blanda_porcent');
       $Partiduras                     = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('partidura_porcent');
       $SuturaAbierta                  = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sutura_abierta_porcent');
       $HeridasAbiertas                = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('herida_abierta_porcent');
       $HeridasCicatrizadas            = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('herida_cicatrizada_porcent');
       $Machucones                     = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('machucon_porcent');
       $Pudriciones                    = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('pudricion_porcent');
       $Residuos                       = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('residuo_porcent');
       $HombrosBlandos                 = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('hombros_blandos_porcent');
       $QuemadoSol                     = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('quemado_sol_porcent');
       $OtrosCondicion                = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_condicion_porcent');
       $SumCondicion                  = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sum_condicion_porcent');






        $ConditionChunk = collect(
            [
            //Condition
            'Ausencia de Pedúnculo'    => $AusenciaPedunculo,
            'Chanchito Blanco'         => $ChanchitoBlanco,
            'Daño de Polilla'          => $DanoPolilla,
            'Deshidratación'           => $Deshidratacion,
            'Desgarro Peduncular'      => $DesgarroPeduncular,
            'Escama San Jose'          => $EscamaSanJose,
            'Sobremadurez'             => $Sobremadurez,
            'Fruta Blanda'             => $FrutaBlanda,
            'Partiduras'               => $Partiduras,
            'Sutura Abierta'           => $SuturaAbierta,
            'Heridas Abiertas'         => $HeridasAbiertas,
            'Heridas Cicatrizadas'     => $HeridasCicatrizadas,
            'Machucones'               => $Machucones,
            'Pudriciones'              => $Pudriciones,
            'Residuos'                 => $Residuos,
            'Hombros Blandos'          => $HombrosBlandos,
            'Quemado de Sol'           => $QuemadoSol,
            'Otros Condicion'          => $OtrosCondicion,

            ]
            );



            $QualityChunk = collect(
            [
                //Calidad
                'Fondo Verde'            => $FondoVerde,
                'Cuerudo Severo'         => $CuerudoSevero,
                'Falta de Cubrimiento'   => $FaltaCubrimiento,
                'Deformes'               => $Deformes,
                'Frutos Dobles'          => $FrutosDobles,
                'Manchas'                => $Manchas,
                'Roce'                   => $Roce,
                'Golpe de Sol'           => $GolpeSol,
                'Russet'                 => $Russet,
                'Pre Calibre'            => $PreCalibre,
                'Goma Externa'           => $GomaExterna,
                'Otros Calidad'          => $OtrosCalidad,
                ]
            );



            $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
            $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

            $CalidadDefectos         = $QualityChunk->sortDesc()->all();
            $CondicionDefectos       = $ConditionChunk->sortDesc()->all();

            $SumaDefectosCalidad     =  $FondoVerde+$CuerudoSevero+$FaltaCubrimiento+$Deformes+$FrutosDobles+$Manchas+$Roce+$GolpeSol+$Russet+$PreCalibre+$GomaExterna+$OtrosCalidad;

            $SumaDefectosCondicion   =  $AusenciaPedunculo+$ChanchitoBlanco+$DanoPolilla+$Deshidratacion+$DesgarroPeduncular+$EscamaSanJose+$Sobremadurez+$FrutaBlanda+$Partiduras+$SuturaAbierta+
            $HeridasAbiertas+$HeridasCicatrizadas+$Machucones+$Pudriciones+$Residuos+$HombrosBlandos+$QuemadoSol+$OtrosCondicion;






            $pdf = PDF::loadView('Dagen.Recepciones.Informes.PDFInforme',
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
            'calibresMuestra',
            //TEMPERATURAS
            'TemperaturasSampleCount',
            'muestrasTemperaturas',
            //Firmezas
            'colorCubrimiento',
            'PSI_Mejilla',
            'BrixAvg',
            'firmezasCount',
            'firmezasGet',
            //Brix
           'avgBrix',
           'maxBrix',
           'minBrix',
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
