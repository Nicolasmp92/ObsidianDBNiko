<?php

namespace App\Http\Controllers\Cerezas\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Cerezas\Procesos\CerezasProceso;
use App\Models\Cerezas\Procesos\CerezasProcesoDescarte;
use App\Models\Cerezas\Procesos\CerezasProcesoDescarteImagen;
use App\Models\Cerezas\Procesos\CerezasProcesoEmbalaje;
use App\Models\Cerezas\Procesos\CerezasProcesoImagen;
use App\Models\Cerezas\Procesos\CerezasProcesoMuestra;
use App\Models\Cerezas\Procesos\CerezasProcesoPesosEnvase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;




class ProcesosCerezasInformeController extends Controller
{



    //INFORME WEB
    public function InformeWeb($id, $muestra)
    {


        $procesos           = CerezasProceso::find($id);
        $embalajeSelect     = CerezasProcesoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
        $embalajes          = CerezasProcesoEmbalaje::where('proceso_id', $procesos->id)->get();

        $muestras           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();

        $imagenes           = CerezasProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $imagenesCount      = CerezasProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        $pesosEnvases       = CerezasProcesoPesosEnvase::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $pesosEnvasesCount  = CerezasProcesoPesosEnvase::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

         //GRAFICO PESOS
         $pesosAceptacion    = CerezasProcesoPesosEnvase::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('aceptado_porcent');

         if($pesosEnvasesCount > 0){

            if($pesosAceptacion == 0){
                $pesosRechazos      = 100;
            } else {
                $pesosRechazos      = 100-$pesosAceptacion;
            }

         } else {
             $pesosRechazos      = 0;
         }




        //Grafico de Notas
        $MuestrasCount      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        //Calidad
        $ACalidad           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'A')->count();
        $BCalidad           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'B')->count();
        $CCalidad           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'C')->count();

        //Condición
        $UnoCondicion       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '1')->count();
        $DosCondicion       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '2')->count();
        $TresCondicion      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '3')->count();

        if($MuestrasCount > 0){

            $PorACalidad       = $ACalidad*100/$MuestrasCount;
            $PorBCalidad       = $BCalidad*100/$MuestrasCount;
            $PorCCalidad       = $CCalidad*100/$MuestrasCount;

            $PorUnoCondicion   = $UnoCondicion*100/$MuestrasCount;
            $PorDosCondicion   = $DosCondicion*100/$MuestrasCount;
            $PorTresCondicion  = $TresCondicion*100/$MuestrasCount;

        } else{

            $PorACalidad       = 0;
            $PorBCalidad       = 0;
            $PorCCalidad       = 0;

            $PorUnoCondicion   = 0;
            $PorDosCondicion   = 0;
            $PorTresCondicion  = 0;

        }








        //RESULTADOS CALIDAD
        $Manchas                       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_porcent');
        $FrutosDobles                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dobles_porcent');
        $HeridasCicatrizadas           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cicatrizadas_porcent');
        $Russet                        = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_porcent');
        $AusenciaPedicelo              = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ausencia_pedicelo_porcent');
        $GolpeSol                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
        $Deformes                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
        $SuturaCompleta                = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sutura_completa_porcent');
        $FaltaColor                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_color_porcent');
        $Precalibre                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('precalibre_porcent');
        $SobreCalibre                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
        $OtrosCalidad                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
        $SumCalidad                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');



         //RESULTADOS CONDICION
        $DeshPedicelo                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_pedicelo_porcent');
        $DeshPediceloSevera            = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_pedicelo_severa_porcent');
        $FrutosBlandos                 = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('blandos_porcent');
        $Machucones                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucones_porcent');
        $PartiduraLongitudinal         = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partiduras_longitudinal_porcent');
        $PartiduraMediaLuna            = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_media_luna_porcent');
        $PartiduraApical               = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_apical_porcent');
        $Pitting                       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pitting_porcent');
        $DeshFrutos                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_porcent');
        $Pudriciones                   = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudriciones_porcent');
        $HeridasAbiertas               = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_porcent');
        $DanoPajaros                   = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_pajaros_porcent');
        $DanoInsectos                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_insectos_porcent');
        $Residuos                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_porcent');
        $PresenciaInsectos             = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('presencia_insectos_porcent');
        $OtrosCondicion                = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');
        $SumCondicion                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_condicion_porcent');







        $ConditionChunk = collect(
            [
            //Condition
            'Deshi. Pedicelo'           => $DeshPedicelo,
            'Deshi. Pedicelo Severa'    => $DeshPediceloSevera,
            'Frutos Blandos'            => $FrutosBlandos,
            'Machucones'                => $Machucones,
            'Part. Longitudinal'        => $PartiduraLongitudinal,
            'Part. Media Luna'          => $PartiduraMediaLuna,
            'Part. Apical'              => $PartiduraApical,
            'Pitting'                   => $Pitting,
            'Deshi. Frutos'             => $DeshFrutos,
            'Pudriciones'               => $Pudriciones,
            'Heridas Abiertas'          => $HeridasAbiertas,
            'Daño Pajaros'              => $DanoPajaros,
            'Daño Insectos'             => $DanoInsectos,
            'Residuos'                  => $Residuos,
            'Presencia de Insectos'     => $PresenciaInsectos,
            'Otros Condicion'           => $OtrosCondicion,

            ]
            );


            $QualityChunk = collect(
            [
                //Calidad
                'Manchas'                => $Manchas,
                'Frutos Dobles'          => $FrutosDobles,
                'Heridas Cicatrizadas'   => $HeridasCicatrizadas,
                'Russet'                 => $Russet,
                'Ausencia Pedicelo'      => $AusenciaPedicelo,
                'Golpe de Sol'           => $GolpeSol,
                'Deformes'               => $Deformes,
                'Sutura Completa'        => $SuturaCompleta,
                'Falta de Color'         => $FaltaColor,
                'Precalibre'             => $Precalibre,
                'Sobre Calibre'          => $SobreCalibre,
                'Otros Calidad'          => $OtrosCalidad,

            ]
            );

            //Suma Calidad
            $SumaDefectosCalidad = $Manchas+$FrutosDobles+$HeridasCicatrizadas+$Russet+$AusenciaPedicelo+$GolpeSol+$Deformes+$SuturaCompleta+$FaltaColor+$Precalibre+$SobreCalibre+$OtrosCalidad;

            //Suma Condicion
            $SumaDefectosCondicion = $DeshPedicelo+$DeshPediceloSevera+$FrutosBlandos+$Machucones+$PartiduraLongitudinal+$PartiduraMediaLuna+$PartiduraApical+$Pitting+$DeshFrutos+$Pudriciones+
            $HeridasAbiertas+$DanoPajaros+$DanoInsectos+$Residuos+$PresenciaInsectos+$OtrosCondicion;



            $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
            $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

            $CalidadDefectos         = $QualityChunk->sortDesc()->all();
            $CondicionDefectos       = $ConditionChunk->sortDesc()->all();


            //BRIX
            $BrixMin      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '!=', NULL)->min('brix');
            $BrixMax      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '!=', NULL)->max('brix');

            $BrixAvgMin   = collect($BrixMin)->min();
            $BrixAvgMax   = collect($BrixMax)->max();
            $BrixAvg      = collect([$BrixAvgMin, $BrixAvgMax])->avg();






            return view('Cerezas.Procesos.Informes.InformeWeb')
                ->with('procesos', $procesos)
                ->with('embalajeSelect', $embalajeSelect)
                ->with('embalajes', $embalajes)
                ->with('muestras', $muestras)
                ->with('pesosEnvases', $pesosEnvases)
                ->with('pesosEnvasesCount', $pesosEnvasesCount)
               //Porcentajes Notas Calidad
                ->with('PorACalidad', $PorACalidad)
                ->with('PorBCalidad', $PorBCalidad)
                ->with('PorCCalidad', $PorCCalidad)
                ->with('PorUnoCondicion', $PorUnoCondicion)
                ->with('PorDosCondicion', $PorDosCondicion)
                ->with('PorTresCondicion', $PorTresCondicion)
                 //Puntos Criticos
                 ->with('QualityCriticalPoints', $QualityCriticalPoints)
                 ->with('ConditionCriticalPoints', $ConditionCriticalPoints)
                 ->with('CalidadDefectos', $CalidadDefectos)
                 ->with('CondicionDefectos', $CondicionDefectos)
                 ->with('SumaDefectosCalidad', $SumaDefectosCalidad)
                 ->with('SumaDefectosCondicion', $SumaDefectosCondicion)
                 //Imágenes
                 ->with('imagenes', $imagenes)
                 ->with('imagenesCount', $imagenesCount)
                 //Brix
                 ->with('BrixAvgMin', $BrixAvgMin)
                 ->with('BrixAvgMax', $BrixAvgMax)
                 ->with('BrixAvg', $BrixAvg)
                 //Defectos
                 ->with('Pudriciones', $Pudriciones)
                 ->with('PartiduraApical', $PartiduraApical)
                 ->with('PartiduraMediaLuna', $PartiduraMediaLuna)
                 //PESOS
                 ->with('pesosAceptacion', $pesosAceptacion)
                 ->with('pesosRechazos', $pesosRechazos);


    }






     //INFORME DESCARTE
     public function InformeDescarte($id)
     {


         $procesos           = CerezasProceso::find($id);
         $embalajes          = CerezasProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
         $muestras           = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->get();
         $imagenes           = CerezasProcesoDescarteImagen::where('proceso_id', $procesos->id)->get();
         $imagenesCount      = CerezasProcesoDescarteImagen::where('proceso_id', $procesos->id)->count();

         $promExport = CerezasProcesoDescarte::groupBy('tipo_descarte', 'proceso_id')
             ->where('proceso_id', $procesos->id)
             ->select([
                 DB::raw("AVG(`exportable_porcent`) AS `total_exportable_porcent`"),
                 'tipo_descarte', 'proceso_id'
             ])
             ->orderBy('tipo_descarte')
             ->get();




         return view('Cerezas.Procesos.Informes.InformeDescarte')
             ->with('procesos', $procesos)
             ->with('embalajes', $embalajes)
             ->with('muestras', $muestras)
             ->with('imagenes', $imagenes)
             ->with('imagenesCount', $imagenesCount)
             ->with('promExport', $promExport);


     }








    //INFORME PDF
    public function PDFInforme($id, $muestra)
    {

        $fecha              = Carbon::now();


        $procesos           = CerezasProceso::find($id);
        $embalajeSelect     = CerezasProcesoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
        $embalajes          = CerezasProcesoEmbalaje::where('proceso_id', $procesos->id)->get();

        $muestras           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();

        $imagenes           = CerezasProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $imagenesCount      = CerezasProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();




        //Grafico de Notas
        $MuestrasCount      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        //Calidad
        $ACalidad           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'A')->count();
        $BCalidad           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'B')->count();
        $CCalidad           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'C')->count();

        //Condición
        $UnoCondicion       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '1')->count();
        $DosCondicion       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '2')->count();
        $TresCondicion      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '3')->count();

        if($MuestrasCount > 0){

            $PorACalidad       = $ACalidad*100/$MuestrasCount;
            $PorBCalidad       = $BCalidad*100/$MuestrasCount;
            $PorCCalidad       = $CCalidad*100/$MuestrasCount;

            $PorUnoCondicion   = $UnoCondicion*100/$MuestrasCount;
            $PorDosCondicion   = $DosCondicion*100/$MuestrasCount;
            $PorTresCondicion  = $TresCondicion*100/$MuestrasCount;

        } else{

            $PorACalidad       = 0;
            $PorBCalidad       = 0;
            $PorCCalidad       = 0;

            $PorUnoCondicion   = 0;
            $PorDosCondicion   = 0;
            $PorTresCondicion  = 0;

        }








        //RESULTADOS CALIDAD
        $Manchas                       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_porcent');
        $FrutosDobles                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dobles_porcent');
        $HeridasCicatrizadas           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cicatrizadas_porcent');
        $Russet                        = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_porcent');
        $AusenciaPedicelo              = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ausencia_pedicelo_porcent');
        $GolpeSol                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
        $Deformes                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
        $SuturaCompleta                = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sutura_completa_porcent');
        $FaltaColor                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_color_porcent');
        $Precalibre                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('precalibre_porcent');
        $SobreCalibre                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
        $OtrosCalidad                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
        $SumCalidad                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');



         //RESULTADOS CONDICION
        $DeshPedicelo                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_pedicelo_porcent');
        $DeshPediceloSevera            = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_pedicelo_severa_porcent');
        $FrutosBlandos                 = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('blandos_porcent');
        $Machucones                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucones_porcent');
        $PartiduraLongitudinal         = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partiduras_longitudinal_porcent');
        $PartiduraMediaLuna            = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_media_luna_porcent');
        $PartiduraApical               = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_apical_porcent');
        $Pitting                       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pitting_porcent');
        $DeshFrutos                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_porcent');
        $Pudriciones                   = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudriciones_porcent');
        $HeridasAbiertas               = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_porcent');
        $DanoPajaros                   = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_pajaros_porcent');
        $DanoInsectos                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_insectos_porcent');
        $Residuos                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_porcent');
        $PresenciaInsectos             = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('presencia_insectos_porcent');
        $OtrosCondicion                = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');
        $SumCondicion                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_condicion_porcent');







        $ConditionChunk = collect(
            [
            //Condition
            'Deshi. Pedicelo'           => $DeshPedicelo,
            'Deshi. Pedicelo Severa'    => $DeshPediceloSevera,
            'Frutos Blandos'            => $FrutosBlandos,
            'Machucones'                => $Machucones,
            'Part. Longitudinal'        => $PartiduraLongitudinal,
            'Part. Media Luna'          => $PartiduraMediaLuna,
            'Part. Apical'              => $PartiduraApical,
            'Pitting'                   => $Pitting,
            'Deshi. Frutos'             => $DeshFrutos,
            'Pudriciones'               => $Pudriciones,
            'Heridas Abiertas'          => $HeridasAbiertas,
            'Daño Pajaros'              => $DanoPajaros,
            'Daño Insectos'             => $DanoInsectos,
            'Residuos'                  => $Residuos,
            'Presencia de Insectos'     => $PresenciaInsectos,
            'Otros Condicion'           => $OtrosCondicion,

            ]
            );


            $QualityChunk = collect(
            [
                //Calidad
                'Manchas'                => $Manchas,
                'Frutos Dobles'          => $FrutosDobles,
                'Heridas Cicatrizadas'   => $HeridasCicatrizadas,
                'Russet'                 => $Russet,
                'Ausencia Pedicelo'      => $AusenciaPedicelo,
                'Golpe de Sol'           => $GolpeSol,
                'Deformes'               => $Deformes,
                'Sutura Completa'        => $SuturaCompleta,
                'Falta de Color'         => $FaltaColor,
                'Precalibre'             => $Precalibre,
                'Sobre Calibre'          => $SobreCalibre,
                'Otros Calidad'          => $OtrosCalidad,

            ]
            );

            //Suma Calidad
            $SumaDefectosCalidad = $Manchas+$FrutosDobles+$HeridasCicatrizadas+$Russet+$AusenciaPedicelo+$GolpeSol+$Deformes+$SuturaCompleta+$FaltaColor+$Precalibre+$SobreCalibre+$OtrosCalidad;

            //Suma Condicion
            $SumaDefectosCondicion = $DeshPedicelo+$DeshPediceloSevera+$FrutosBlandos+$Machucones+$PartiduraLongitudinal+$PartiduraMediaLuna+$PartiduraApical+$Pitting+$DeshFrutos+$Pudriciones+
            $HeridasAbiertas+$DanoPajaros+$DanoInsectos+$Residuos+$PresenciaInsectos+$OtrosCondicion;



            $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
            $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

            $CalidadDefectos         = $QualityChunk->sortDesc()->all();
            $CondicionDefectos       = $ConditionChunk->sortDesc()->all();


            //BRIX
            $BrixMin      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '!=', NULL)->min('brix');
            $BrixMax      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '!=', NULL)->max('brix');

            $BrixAvgMin   = collect($BrixMin)->min();
            $BrixAvgMax   = collect($BrixMax)->max();
            $BrixAvg      = collect([$BrixAvgMin, $BrixAvgMax])->avg();






             $pdf = PDF::loadView('Cerezas.Procesos.Informes.PDFInforme',
             compact(
            'fecha',
            'procesos',
            'embalajeSelect',
            'embalajes',
            'muestras',
            //Porcentajes Notas Calidad
            'PorACalidad',
            'PorBCalidad',
            'PorCCalidad',
            'PorUnoCondicion',
            'PorDosCondicion',
            'PorTresCondicion',
            //Puntos Criticos
            'QualityCriticalPoints',
            'ConditionCriticalPoints',
            'CalidadDefectos',
            'CondicionDefectos',
            'SumaDefectosCalidad',
            'SumaDefectosCondicion',
            //Imágenes
            'imagenes',
            'imagenesCount',
            //Brix
            'BrixAvgMin',
            'BrixAvgMax',
            'BrixAvg',
            //Defectos
            'Pudriciones',
            'PartiduraApical',
            'PartiduraMediaLuna',
             ));

             $pdf->set_option('isRemoteEnabled', true);
             $pdf->set_option('defaultFont', 'sans-serif');
            //  $pdf->setPaper('LETTER', 'landscape');


             return $pdf->stream('Informe de Procesos.Pdf');



    }









}
