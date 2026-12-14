<?php

namespace App\Http\Controllers\ProcesosVivo\Cerezas;

use App\Http\Controllers\Controller;
use App\Models\Cerezas\Procesos\CerezasProceso;
use App\Models\Cerezas\Procesos\CerezasProcesoDescarte;
use App\Models\Cerezas\Procesos\CerezasProcesoEmbalaje;
use App\Models\Cerezas\Procesos\CerezasProcesoMuestra;
use App\Models\PreSif\CerezasPreSif;
use App\Models\Temporadas\UsoTemporada;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CerezasVivoController extends Controller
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


         $procesos        = CerezasProceso::whereBetween('fecha_proceso', [$fromDate, $toDate])->latest()->first();

         $listaProcesos   = CerezasProceso::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->where('id', '!=', $procesos->id)
            ->orderBy('id', 'Desc')
            ->paginate(10);




        return view('ProcesosVivo.Cerezas.Index')
            ->with('temporada', $temporada)
            ->with('procesos', $procesos)
            ->with('listaProcesos', $listaProcesos);

    }







    //INDEX VIVO
    public function VivoIndex($id)
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;

            $fechaCarbon = Carbon::now();

            $procesos     = CerezasProceso::whereBetween('fecha_proceso', [$fromDate, $toDate])->latest()->first();


            $muestras     = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->get();


            //OBTENER DEFECTOS TOTAL DEL PROCESO
            //RESULTADOS CALIDAD
            $Manchas                       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('manchas_porcent');
            $FrutosDobles                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('dobles_porcent');
            $HeridasCicatrizadas           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('cicatrizadas_porcent');
            $Russet                        = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('russet_porcent');
            $AusenciaPedicelo              = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('ausencia_pedicelo_porcent');
            $GolpeSol                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('golpe_sol_porcent');
            $Deformes                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('deformes_porcent');
            $SuturaCompleta                = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('sutura_completa_porcent');
            $FaltaColor                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('falta_color_porcent');
            $Precalibre                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('precalibre_porcent');
            $SobreCalibre                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('sobre_calibre_porcent');
            $OtrosCalidad                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('otros_calidad_porcent');
            $SumCalidad                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('sum_calidad_porcent');



           //RESULTADOS CONDICION
            $DeshPedicelo                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('deshidratacion_pedicelo_porcent');
            $DeshPediceloSevera            = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('deshidratacion_pedicelo_severa_porcent');
            $FrutosBlandos                 = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('blandos_porcent');
            $Machucones                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('machucones_porcent');
            $PartiduraLongitudinal         = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('partiduras_longitudinal_porcent');
            $PartiduraMediaLuna            = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('partidura_media_luna_porcent');
            $PartiduraApical               = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('partidura_apical_porcent');
            $Pitting                       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('pitting_porcent');
            $DeshFrutos                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('deshidratacion_porcent');
            $Pudriciones                   = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('pudriciones_porcent');
            $HeridasAbiertas               = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('heridas_porcent');
            $DanoPajaros                   = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('dano_pajaros_porcent');
            $DanoInsectos                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('dano_insectos_porcent');
            $Residuos                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('residuos_porcent');
            $PresenciaInsectos             = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('presencia_insectos_porcent');
            $OtrosCondicion                = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('otros_condicion_porcent');
            $SumCondicion                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('sum_condicion_porcent');



            $ConditionChunkTotal = collect(
                [
                    //CONDICION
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


             $QualityChunkTotal = collect(
             [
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

             $sumCalidadTotal = $Manchas+$FrutosDobles+$HeridasCicatrizadas+$Russet+$AusenciaPedicelo+$GolpeSol+$Deformes+$SuturaCompleta+$FaltaColor+$Precalibre+
             $SobreCalibre+$OtrosCalidad;

             $sumaCondicionTotal = $DeshPedicelo+$DeshPediceloSevera+$FrutosBlandos+$Machucones+$PartiduraLongitudinal+$PartiduraMediaLuna+$PartiduraApical+
             $Pitting+$DeshFrutos+$Pudriciones+$HeridasAbiertas+$DanoPajaros+$DanoInsectos+$Residuos+$PresenciaInsectos+$OtrosCondicion;


             $CalidadDefectosTotal         = $QualityChunkTotal->sortDesc()->take(6);
             $CondicionDefectosTotal       = $ConditionChunkTotal->sortDesc()->take(6);









                //***********************NOTA CALIDAD******************************* */
                //Nota A
                if($Manchas >= 0 && $Manchas <= 5.0){
                    $notaCalidad = 'A';

                } else if($SuturaCompleta >= 0 && $SuturaCompleta <= 5.0){
                    $notaCalidad = 'A';

                } else if($FrutosDobles >= 0 && $FrutosDobles <= 5.0){
                    $notaCalidad = 'A';

                } else if($HeridasCicatrizadas >= 0 && $HeridasCicatrizadas <= 5.0){
                    $notaCalidad = 'A';

                } else if($Russet >= 0 && $Russet <= 5.0){
                    $notaCalidad = 'A';

                } else if($AusenciaPedicelo >= 0 && $AusenciaPedicelo <= 6.0){
                    $notaCalidad = 'A';

                } else if($GolpeSol >= 0 && $GolpeSol <= 6.0){
                    $notaCalidad = 'A';

                } else if($Deformes >= 0 && $Deformes <= 6.0){
                    $notaCalidad = 'A';

                } else if($FaltaColor >= 0 && $FaltaColor <= 6.0){
                    $notaCalidad = 'A';

                } else if($Precalibre >= 0 && $Precalibre <= 5.0){
                    $notaCalidad = 'A';

                } else if($SobreCalibre >= 0 && $SobreCalibre <= 6.0){
                    $notaCalidad = 'A';

                } else if($OtrosCalidad >= 0 && $OtrosCalidad <= 5.0){
                    $notaCalidad = 'A';

                } else if($SumCalidad >= 0 && $SumCalidad <= 6.0){
                    $notaCalidad = 'A';
                }



                //Nota B
                if($Manchas >= 5.0001 && $Manchas <= 7.0){
                    $notaCalidad = 'B';

                } else if($SuturaCompleta >= 5.0001 && $SuturaCompleta <= 7.0){
                    $notaCalidad = 'B';

                } else if($FrutosDobles >= 5.0001 && $FrutosDobles <= 7.0){
                    $notaCalidad = 'B';

                } else if($HeridasCicatrizadas >= 5.0001 && $HeridasCicatrizadas <= 7.0){
                    $notaCalidad = 'B';

                } else if($Russet >= 5.0001 && $Russet <= 7.0){
                    $notaCalidad = 'B';

                } else if($AusenciaPedicelo >= 6.0001 && $AusenciaPedicelo <= 10.0){
                    $notaCalidad = 'B';

                } else if($GolpeSol >= 6.0001 && $GolpeSol <= 10.0){
                    $notaCalidad = 'B';

                } else if($Deformes >= 6.0001 && $Deformes <= 10.0){
                    $notaCalidad = 'B';

                } else if($FaltaColor >= 6.0001 && $FaltaColor <= 10.0){
                    $notaCalidad = 'B';

                } else if($Precalibre >= 5.0001 && $Precalibre <= 7.0){
                    $notaCalidad = 'B';

                } else if($SobreCalibre >= 6.0001 && $SobreCalibre <= 10.0){
                    $notaCalidad = 'B';

                } else if($OtrosCalidad >= 5.0001 && $OtrosCalidad <= 7.0){
                    $notaCalidad = 'B';

                } else if($SumCalidad >= 6.0001 && $SumCalidad <= 10.0){
                    $notaCalidad = 'B';
                }


                //Nota C
                if($Manchas >= 7.0001){
                    $notaCalidad = 'C';

                } else if($SuturaCompleta >= 7.0001){
                    $notaCalidad = 'C';

                } else if($FrutosDobles >= 7.0001){
                    $notaCalidad = 'C';

                } else if($HeridasCicatrizadas >= 7.0001){
                    $notaCalidad = 'C';

                } else if($Russet >= 7.0001){
                    $notaCalidad = 'C';

                } else if($AusenciaPedicelo >= 10.0001){
                    $notaCalidad = 'C';

                } else if($GolpeSol >= 10.0001){
                    $notaCalidad = 'C';

                } else if($Deformes >= 10.0001){
                    $notaCalidad = 'C';

                } else if($FaltaColor >= 10.0001){
                    $notaCalidad = 'C';

                } else if($Precalibre >= 7.0001){
                    $notaCalidad = 'C';

                } else if($SobreCalibre >= 10.0001){
                    $notaCalidad = 'C';

                } else if($OtrosCalidad >= 7.0001){
                    $notaCalidad = 'C';

                } else if($SumCalidad >= 10.0001){
                    $notaCalidad = 'C';
                }




                //***********************NOTA CONDICION******************************* */
                //Nota 1
                if ($DeshPedicelo >= 0 && $DeshPedicelo <= 2.0) {
                    $notaCondicion = '1';

                } else if ($DeshPediceloSevera >= 0 && $DeshPediceloSevera <= 1.0) {
                    $notaCondicion = '1';

                } else if ($FrutosBlandos >= 0 && $FrutosBlandos <= 2.0) {
                    $notaCondicion = '1';

                } else if ($Machucones >= 0 && $Machucones <= 3.0) {
                    $notaCondicion = '1';

                } else if ($PartiduraLongitudinal >= 0 && $PartiduraLongitudinal <= 2.0) {
                    $notaCondicion = '1';

                } else if ($PartiduraMediaLuna >= 0 && $PartiduraMediaLuna <= 2.0) {
                    $notaCondicion = '1';

                } else if ($PartiduraApical >= 0 && $PartiduraApical <= 2.0) {
                    $notaCondicion = '1';

                } else if ($Pitting >= 0 && $Pitting <= 3.0) {
                    $notaCondicion = '1';

                } else if ($DeshFrutos >= 0 && $DeshFrutos <= 1.0) {
                    $notaCondicion = '1';

                } else if ($Pudriciones >= 0 && $Pudriciones <= 1.0) {
                    $notaCondicion = '1';

                } else if ($DanoPajaros >= 0 && $DanoPajaros <= 1.0) {
                    $notaCondicion = '1';

                } else if ($HeridasAbiertas >= 0 && $HeridasAbiertas <= 2.0) {
                    $notaCondicion = '1';

                }  else if ($DanoInsectos >= 0 && $DanoInsectos <= 2.0) {
                    $notaCondicion = '1';

                } else if ($OtrosCondicion >= 0 && $OtrosCondicion <= 3.0) {
                    $notaCondicion = '1';

                } else if ($SumCondicion >= 0 && $SumCondicion <= 3.0) {
                    $notaCondicion = '1';
                }




                //Nota 2
                if ($DeshPedicelo >= 2.01 && $DeshPedicelo <= 3.0) {
                    $notaCondicion = '2';

                } else if ($DeshPediceloSevera >= 1.01 && $DeshPediceloSevera <= 2.0) {
                    $notaCondicion = '2';

                } else if ($FrutosBlandos >= 2.01 && $FrutosBlandos <= 3.0) {
                    $notaCondicion = '2';

                } else if ($Machucones >= 3.01 && $Machucones <= 5.0) {
                    $notaCondicion = '2';

                } else if ($PartiduraLongitudinal >= 2.01 && $PartiduraLongitudinal <= 3.0) {
                    $notaCondicion = '2';

                } else if ($PartiduraMediaLuna >= 2.01 && $PartiduraMediaLuna <= 3.0) {
                    $notaCondicion = '2';

                } else if ($PartiduraApical >= 2.01 && $PartiduraApical <= 3.0) {
                    $notaCondicion = '2';

                } else if ($Pitting >= 3.01 && $Pitting <= 5.0) {
                    $notaCondicion = '2';

                } else if ($DeshFrutos >= 1.01 && $DeshFrutos <= 2.0) {
                    $notaCondicion = '2';

                } else if ($Pudriciones >= 1.01 && $Pudriciones <= 2.0) {
                    $notaCondicion = '2';

                } else if ($DanoPajaros >= 1.01 && $DanoPajaros <= 2.0) {
                    $notaCondicion = '2';

                } else if ($HeridasAbiertas >= 2.01 && $HeridasAbiertas <= 3.0) {
                    $notaCondicion = '2';

                } else if ($DanoInsectos >= 2.01 && $DanoInsectos <= 3.0) {
                    $notaCondicion = '2';

                } else if ($OtrosCondicion >= 3.01 && $OtrosCondicion <= 5.0) {
                    $notaCondicion = '2';

                } else if ($SumCondicion >= 3.01 && $SumCondicion <= 5.0) {
                    $notaCondicion = '2';
                }






                //Nota 3
                if ($DeshPedicelo >= 3.01) {
                    $notaCondicion = '3';

                } else if ($DeshPediceloSevera >= 2.01) {
                    $notaCondicion = '3';

                } else if ($FrutosBlandos >= 3.01) {
                    $notaCondicion = '3';

                } else if ($Machucones >= 5.01) {
                    $notaCondicion = '3';

                } else if ($PartiduraLongitudinal >= 3.01) {
                    $notaCondicion = '3';

                } else if ($PartiduraMediaLuna >= 3.01) {
                    $notaCondicion = '3';

                } else if ($PartiduraApical >= 3.01) {
                    $notaCondicion = '3';

                } else if ($Pitting >= 5.01) {
                    $notaCondicion = '3';

                } else if ($DeshFrutos >= 2.01) {
                    $notaCondicion = '3';

                } else if ($Pudriciones >= 2.01) {
                    $notaCondicion = '3';

                } else if ($DanoPajaros >= 2.01) {
                    $notaCondicion = '3';

                } else if ($HeridasAbiertas >= 3.01) {
                    $notaCondicion = '3';

                } else if ($DanoInsectos >= 3.01) {
                    $notaCondicion = '3';

                } else if ($OtrosCondicion >= 5.01) {
                    $notaCondicion = '3';

                } else if ($Residuos > 0) {
                    $notaCondicion = '3';

                } else if ($PresenciaInsectos > 0) {
                    $notaCondicion = '3';

                } else if ($SumCondicion >= 5.01) {
                    $notaCondicion = '3';
                }








        return view('ProcesosVivo.Cerezas.IndexVivo')
            ->with('procesos', $procesos)
            ->with('muestras', $muestras)
            ->with('CalidadDefectosTotal', $CalidadDefectosTotal)
            ->with('CondicionDefectosTotal', $CondicionDefectosTotal)
            //SUMATORIAS TOTALES
            ->with('sumCalidadTotal', $sumCalidadTotal)
            ->with('sumaCondicionTotal', $sumaCondicionTotal)
            //NOTAS
            ->with('notaCalidad', $notaCalidad)
            ->with('notaCondicion', $notaCondicion);



    }









     //INDEX VIVO
     public function AntiguosVivo($id)
     {

            //Temporada
            $temporada          = UsoTemporada::find(1);
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;

             $fechaCarbon = Carbon::now();

             $procesos             = CerezasProceso::find($id);
             $muestras             = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->get();
             $muestrasCount        = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->count();
             $embalajesCount       = CerezasProcesoEmbalaje::where('proceso_id', $procesos->id)->count();
             $embalajes            = CerezasProcesoEmbalaje::where('proceso_id', $procesos->id)->get();





             //OBTENER DEFECTOS TOTAL DEL PROCESO
             //RESULTADOS CALIDAD
             $Manchas                       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('manchas_porcent');
             $FrutosDobles                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('dobles_porcent');
             $HeridasCicatrizadas           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('cicatrizadas_porcent');
             $Russet                        = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('russet_porcent');
             $AusenciaPedicelo              = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('ausencia_pedicelo_porcent');
             $GolpeSol                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('golpe_sol_porcent');
             $Deformes                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('deformes_porcent');
             $SuturaCompleta                = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('sutura_completa_porcent');
             $FaltaColor                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('falta_color_porcent');
             $Precalibre                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('precalibre_porcent');
             $SobreCalibre                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('sobre_calibre_porcent');
             $OtrosCalidad                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('otros_calidad_porcent');
             $SumCalidad                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('sum_calidad_porcent');



            //RESULTADOS CONDICION
             $DeshPedicelo                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('deshidratacion_pedicelo_porcent');
             $DeshPediceloSevera            = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('deshidratacion_pedicelo_severa_porcent');
             $FrutosBlandos                 = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('blandos_porcent');
             $Machucones                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('machucones_porcent');
             $PartiduraLongitudinal         = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('partiduras_longitudinal_porcent');
             $PartiduraMediaLuna            = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('partidura_media_luna_porcent');
             $PartiduraApical               = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('partidura_apical_porcent');
             $Pitting                       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('pitting_porcent');
             $DeshFrutos                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('deshidratacion_porcent');
             $Pudriciones                   = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('pudriciones_porcent');
             $HeridasAbiertas               = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('heridas_porcent');
             $DanoPajaros                   = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('dano_pajaros_porcent');
             $DanoInsectos                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('dano_insectos_porcent');
             $Residuos                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('residuos_porcent');
             $PresenciaInsectos             = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('presencia_insectos_porcent');
             $OtrosCondicion                = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('otros_condicion_porcent');
             $SumCondicion                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->avg('sum_condicion_porcent');

             $TotalHeridas     = $HeridasAbiertas+$DanoPajaros;
             $TotalPartiduras  = $PartiduraLongitudinal+$PartiduraMediaLuna+$PartiduraApical;

             //PUDRIONES POR CAJA
             $pudricionesCount = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->sum('pudriciones');

             if($muestrasCount > 0){
                $pudricionesCaja = $pudricionesCount/$muestrasCount;
             } else {
                $pudricionesCaja = 0;
             }

             //HERIDAS ABIERTAS POR CAJA
             $heridasAbiertasCount = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->sum('heridas');
             $danoPajarosCount     = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->sum('dano_pajaros');
             $sumaHeridas          = $heridasAbiertasCount+$danoPajarosCount;

             if($muestrasCount > 0){
                $heridasAbiertasCaja = $sumaHeridas/$muestrasCount;
             } else {
                $heridasAbiertasCaja = 0;
             }


             $ConditionChunkTotal = collect(
                 [
                     //CONDICION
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


              $QualityChunkTotal = collect(
              [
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

              $sumCalidadTotal = $Manchas+$FrutosDobles+$HeridasCicatrizadas+$Russet+$AusenciaPedicelo+$GolpeSol+$Deformes+$SuturaCompleta+$FaltaColor+$Precalibre+
              $SobreCalibre+$OtrosCalidad;

              $sumaCondicionTotal = $DeshPedicelo+$DeshPediceloSevera+$FrutosBlandos+$Machucones+$PartiduraLongitudinal+$PartiduraMediaLuna+$PartiduraApical+
              $Pitting+$DeshFrutos+$Pudriciones+$HeridasAbiertas+$DanoPajaros+$DanoInsectos+$Residuos+$PresenciaInsectos+$OtrosCondicion;


              $CalidadDefectosTotal         = $QualityChunkTotal->sortDesc()->take(6);
              $CondicionDefectosTotal       = $ConditionChunkTotal->sortDesc()->take(6);





              //EXPORTABLES DESCARTES
              $promExportDescarte = CerezasProcesoDescarte::groupBy('tipo_descarte', 'proceso_id')
                ->where('proceso_id', $procesos->id)
                ->select([
                    DB::raw("AVG(`exportable_porcent`) AS `total_exportable_porcent`"),
                    'tipo_descarte', 'proceso_id'
                ])
                ->orderBy('total_exportable_porcent')
                ->get();





            //OBTENER DEFECTOS TOTAL DESCARTE
             //RESULTADOS CALIDAD
             $Manchas                       = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('manchas_porcent');
             $FrutosDobles                  = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('dobles_porcent');
             $HeridasCicatrizadas           = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('cicatrizadas_porcent');
             $Russet                        = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('russet_porcent');
             $AusenciaPedicelo              = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('ausencia_pedicelo_porcent');
             $GolpeSol                      = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('golpe_sol_porcent');
             $Deformes                      = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('deformes_porcent');
             $SuturaCompleta                = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('sutura_completa_porcent');
             $FaltaColor                    = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('falta_color_porcent');
             $Precalibre                    = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('precalibre_porcent');
             $SobreCalibre                  = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('sobre_calibre_porcent');
             $RestoFloral                   = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('resto_floral_porcent');
             $OtrosCalidad                  = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('otros_calidad_porcent');



            //RESULTADOS CONDICION
             $DeshPedicelo                  = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('deshidratacion_pedicelo_porcent');
             $DeshPediceloSevera            = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('deshidratacion_pedicelo_severa_porcent');
             $FrutosBlandos                 = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('blandos_porcent');
             $Machucones                    = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('machucones_porcent');
             $PartiduraLongitudinal         = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('partiduras_longitudinal_porcent');
             $PartiduraMediaLuna            = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('partidura_media_luna_porcent');
             $PartiduraApical               = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('partidura_apical_porcent');
             $Pitting                       = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('pitting_porcent');
             $DeshFrutos                    = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('deshidratacion_porcent');
             $Pudriciones                   = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('pudriciones_porcent');
             $HeridasAbiertas               = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('heridas_porcent');
             $DanoPajaros                   = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('dano_pajaros_porcent');
             $DanoInsectos                  = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('dano_insectos_porcent');
             $Residuos                      = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('residuos_porcent');
             $PresenciaInsectos             = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('presencia_insectos_porcent');
             $OtrosCondicion                = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->avg('otros_condicion_porcent');



             $DescarteChunkTotal = collect(
                [
                    //CONDICION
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
                    'Manchas'                => $Manchas,
                    'Frutos Dobles'          => $FrutosDobles,
                    'Heridas Cicatrizadas'   => $HeridasCicatrizadas,
                    'Russet'                 => $Russet,
                    'Ausencia Pedicelo'      => $AusenciaPedicelo,
                    'Golpe de Sol'           => $GolpeSol,
                    'Deformes'               => $Deformes,
                    'Sutura Completa'        => $SuturaCompleta,
                    'Falta de Color'         => $FaltaColor,
                    // 'Precalibre'             => $Precalibre,
                    'Sobre Calibre'          => $SobreCalibre,
                    'Resto Floral'           => $RestoFloral,
                    'Otros Calidad'          => $OtrosCalidad,

                ]
                );


             $DescarteDefectosTotal         = $DescarteChunkTotal->sortDesc()->take(6);











                 //***********************NOTA CALIDAD******************************* */
                 //Nota A
                 if($Manchas >= 0 && $Manchas <= 5.0){
                     $notaCalidad = 'A';

                 } else if($SuturaCompleta >= 0 && $SuturaCompleta <= 5.0){
                     $notaCalidad = 'A';

                 } else if($FrutosDobles >= 0 && $FrutosDobles <= 5.0){
                     $notaCalidad = 'A';

                 } else if($HeridasCicatrizadas >= 0 && $HeridasCicatrizadas <= 5.0){
                     $notaCalidad = 'A';

                 } else if($Russet >= 0 && $Russet <= 5.0){
                     $notaCalidad = 'A';

                 } else if($AusenciaPedicelo >= 0 && $AusenciaPedicelo <= 6.0){
                     $notaCalidad = 'A';

                 } else if($GolpeSol >= 0 && $GolpeSol <= 6.0){
                     $notaCalidad = 'A';

                 } else if($Deformes >= 0 && $Deformes <= 6.0){
                     $notaCalidad = 'A';

                 } else if($FaltaColor >= 0 && $FaltaColor <= 6.0){
                     $notaCalidad = 'A';

                 } else if($Precalibre >= 0 && $Precalibre <= 5.0){
                     $notaCalidad = 'A';

                 } else if($SobreCalibre >= 0 && $SobreCalibre <= 6.0){
                     $notaCalidad = 'A';

                 } else if($OtrosCalidad >= 0 && $OtrosCalidad <= 5.0){
                     $notaCalidad = 'A';

                 } else if($SumCalidad >= 0 && $SumCalidad <= 6.0){
                     $notaCalidad = 'A';
                 }



                 //Nota B
                 if($Manchas >= 5.0001 && $Manchas <= 7.0){
                     $notaCalidad = 'B';

                 } else if($SuturaCompleta >= 5.0001 && $SuturaCompleta <= 7.0){
                     $notaCalidad = 'B';

                 } else if($FrutosDobles >= 5.0001 && $FrutosDobles <= 7.0){
                     $notaCalidad = 'B';

                 } else if($HeridasCicatrizadas >= 5.0001 && $HeridasCicatrizadas <= 7.0){
                     $notaCalidad = 'B';

                 } else if($Russet >= 5.0001 && $Russet <= 7.0){
                     $notaCalidad = 'B';

                 } else if($AusenciaPedicelo >= 6.0001 && $AusenciaPedicelo <= 10.0){
                     $notaCalidad = 'B';

                 } else if($GolpeSol >= 6.0001 && $GolpeSol <= 10.0){
                     $notaCalidad = 'B';

                 } else if($Deformes >= 6.0001 && $Deformes <= 10.0){
                     $notaCalidad = 'B';

                 } else if($FaltaColor >= 6.0001 && $FaltaColor <= 10.0){
                     $notaCalidad = 'B';

                 } else if($Precalibre >= 5.0001 && $Precalibre <= 7.0){
                     $notaCalidad = 'B';

                 } else if($SobreCalibre >= 6.0001 && $SobreCalibre <= 10.0){
                     $notaCalidad = 'B';

                 } else if($OtrosCalidad >= 5.0001 && $OtrosCalidad <= 7.0){
                     $notaCalidad = 'B';

                 } else if($SumCalidad >= 6.0001 && $SumCalidad <= 10.0){
                     $notaCalidad = 'B';
                 }


                 //Nota C
                 if($Manchas >= 7.0001){
                     $notaCalidad = 'C';

                 } else if($SuturaCompleta >= 7.0001){
                     $notaCalidad = 'C';

                 } else if($FrutosDobles >= 7.0001){
                     $notaCalidad = 'C';

                 } else if($HeridasCicatrizadas >= 7.0001){
                     $notaCalidad = 'C';

                 } else if($Russet >= 7.0001){
                     $notaCalidad = 'C';

                 } else if($AusenciaPedicelo >= 10.0001){
                     $notaCalidad = 'C';

                 } else if($GolpeSol >= 10.0001){
                     $notaCalidad = 'C';

                 } else if($Deformes >= 10.0001){
                     $notaCalidad = 'C';

                 } else if($FaltaColor >= 10.0001){
                     $notaCalidad = 'C';

                 } else if($Precalibre >= 7.0001){
                     $notaCalidad = 'C';

                 } else if($SobreCalibre >= 10.0001){
                     $notaCalidad = 'C';

                 } else if($OtrosCalidad >= 7.0001){
                     $notaCalidad = 'C';

                 } else if($SumCalidad >= 10.0001){
                     $notaCalidad = 'C';
                 }




                 //***********************NOTA CONDICION******************************* */
                 //Nota 1
                 if ($DeshPedicelo >= 0 && $DeshPedicelo <= 2.0) {
                     $notaCondicion = '1';

                 } else if ($DeshPediceloSevera >= 0 && $DeshPediceloSevera <= 1.0) {
                     $notaCondicion = '1';

                 } else if ($FrutosBlandos >= 0 && $FrutosBlandos <= 2.0) {
                     $notaCondicion = '1';

                 } else if ($Machucones >= 0 && $Machucones <= 3.0) {
                     $notaCondicion = '1';

                 } else if ($PartiduraLongitudinal >= 0 && $PartiduraLongitudinal <= 2.0) {
                     $notaCondicion = '1';

                 } else if ($PartiduraMediaLuna >= 0 && $PartiduraMediaLuna <= 2.0) {
                     $notaCondicion = '1';

                 } else if ($PartiduraApical >= 0 && $PartiduraApical <= 2.0) {
                     $notaCondicion = '1';

                 } else if ($Pitting >= 0 && $Pitting <= 3.0) {
                     $notaCondicion = '1';

                 } else if ($DeshFrutos >= 0 && $DeshFrutos <= 1.0) {
                     $notaCondicion = '1';

                 } else if ($Pudriciones >= 0 && $Pudriciones <= 1.0) {
                     $notaCondicion = '1';

                 } else if ($DanoPajaros >= 0 && $DanoPajaros <= 1.0) {
                     $notaCondicion = '1';

                 } else if ($HeridasAbiertas >= 0 && $HeridasAbiertas <= 2.0) {
                     $notaCondicion = '1';

                 }  else if ($DanoInsectos >= 0 && $DanoInsectos <= 2.0) {
                     $notaCondicion = '1';

                 } else if ($OtrosCondicion >= 0 && $OtrosCondicion <= 3.0) {
                     $notaCondicion = '1';

                 } else if ($SumCondicion >= 0 && $SumCondicion <= 3.0) {
                     $notaCondicion = '1';
                 }




                 //Nota 2
                 if ($DeshPedicelo >= 2.01 && $DeshPedicelo <= 3.0) {
                     $notaCondicion = '2';

                 } else if ($DeshPediceloSevera >= 1.01 && $DeshPediceloSevera <= 2.0) {
                     $notaCondicion = '2';

                 } else if ($FrutosBlandos >= 2.01 && $FrutosBlandos <= 3.0) {
                     $notaCondicion = '2';

                 } else if ($Machucones >= 3.01 && $Machucones <= 5.0) {
                     $notaCondicion = '2';

                 } else if ($PartiduraLongitudinal >= 2.01 && $PartiduraLongitudinal <= 3.0) {
                     $notaCondicion = '2';

                 } else if ($PartiduraMediaLuna >= 2.01 && $PartiduraMediaLuna <= 3.0) {
                     $notaCondicion = '2';

                 } else if ($PartiduraApical >= 2.01 && $PartiduraApical <= 3.0) {
                     $notaCondicion = '2';

                 } else if ($Pitting >= 3.01 && $Pitting <= 5.0) {
                     $notaCondicion = '2';

                 } else if ($DeshFrutos >= 1.01 && $DeshFrutos <= 2.0) {
                     $notaCondicion = '2';

                 } else if ($Pudriciones >= 1.01 && $Pudriciones <= 2.0) {
                     $notaCondicion = '2';

                 } else if ($DanoPajaros >= 1.01 && $DanoPajaros <= 2.0) {
                     $notaCondicion = '2';

                 } else if ($HeridasAbiertas >= 2.01 && $HeridasAbiertas <= 3.0) {
                     $notaCondicion = '2';

                 } else if ($DanoInsectos >= 2.01 && $DanoInsectos <= 3.0) {
                     $notaCondicion = '2';

                 } else if ($OtrosCondicion >= 3.01 && $OtrosCondicion <= 5.0) {
                     $notaCondicion = '2';

                 } else if ($SumCondicion >= 3.01 && $SumCondicion <= 5.0) {
                     $notaCondicion = '2';
                 }






                 //Nota 3
                 if ($DeshPedicelo >= 3.01) {
                     $notaCondicion = '3';

                 } else if ($DeshPediceloSevera >= 2.01) {
                     $notaCondicion = '3';

                 } else if ($FrutosBlandos >= 3.01) {
                     $notaCondicion = '3';

                 } else if ($Machucones >= 5.01) {
                     $notaCondicion = '3';

                 } else if ($PartiduraLongitudinal >= 3.01) {
                     $notaCondicion = '3';

                 } else if ($PartiduraMediaLuna >= 3.01) {
                     $notaCondicion = '3';

                 } else if ($PartiduraApical >= 3.01) {
                     $notaCondicion = '3';

                 } else if ($Pitting >= 5.01) {
                     $notaCondicion = '3';

                 } else if ($DeshFrutos >= 2.01) {
                     $notaCondicion = '3';

                 } else if ($Pudriciones >= 2.01) {
                     $notaCondicion = '3';

                 } else if ($DanoPajaros >= 2.01) {
                     $notaCondicion = '3';

                 } else if ($HeridasAbiertas >= 3.01) {
                     $notaCondicion = '3';

                 } else if ($DanoInsectos >= 3.01) {
                     $notaCondicion = '3';

                 } else if ($OtrosCondicion >= 5.01) {
                     $notaCondicion = '3';

                 } else if ($Residuos > 0) {
                     $notaCondicion = '3';

                 } else if ($PresenciaInsectos > 0) {
                     $notaCondicion = '3';

                 } else if ($SumCondicion >= 5.01) {
                     $notaCondicion = '3';
                 }








         return view('ProcesosVivo.Cerezas.IndexVivo')
             ->with('procesos', $procesos)
             ->with('muestras', $muestras)
             ->with('Pudriciones', $Pudriciones)
             ->with('pudricionesCaja', $pudricionesCaja)
             ->with('TotalHeridas', $TotalHeridas)
             ->with('heridasAbiertasCaja', $heridasAbiertasCaja)
             ->with('TotalPartiduras', $TotalPartiduras)
             ->with('CalidadDefectosTotal', $CalidadDefectosTotal)
             ->with('CondicionDefectosTotal', $CondicionDefectosTotal)
             //SUMATORIAS TOTALES
             ->with('sumCalidadTotal', $sumCalidadTotal)
             ->with('sumaCondicionTotal', $sumaCondicionTotal)
             //NOTAS
             ->with('notaCalidad', $notaCalidad)
             ->with('notaCondicion', $notaCondicion)
             //DESCARTE
             ->with('promExportDescarte', $promExportDescarte)
             ->with('DescarteDefectosTotal', $DescarteDefectosTotal)
             //EMBALAJES
             ->with('embalajesCount', $embalajesCount)
             ->with('embalajes', $embalajes);





     }










    //VISTA AJAX
    // public function AjaxVivo($id)
    // {


    //     $procesos     = CerezasProceso::find($id);
    //     $muestras     = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->get();





    //     return view()


    //     return response()->json([
    //         'procesos'                  => $procesos,
    //         'muestras'                  => $muestras,
    //         'muestras'                  => $muestras,
    //         'CalidadDefectosTotal'      => $CalidadDefectosTotal,
    //         'CondicionDefectosTotal'    => $CondicionDefectosTotal,
    //         'FrutosDobles'              => $FrutosDobles,

    //     ]);




    // }







}
