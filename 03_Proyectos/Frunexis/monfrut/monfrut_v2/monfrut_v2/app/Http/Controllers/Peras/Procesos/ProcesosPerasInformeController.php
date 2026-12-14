<?php

namespace App\Http\Controllers\Peras\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Peras\Procesos\PerasProceso;
use App\Models\Peras\Procesos\PerasProcesoDescarte;
use App\Models\Peras\Procesos\PerasProcesoDescarteImagen;
use App\Models\Peras\Procesos\PerasProcesoEmbalaje;
use App\Models\Peras\Procesos\PerasProcesoEvaluacionCalibre;
use App\Models\Peras\Procesos\PerasProcesoImagen;
use App\Models\Peras\Procesos\PerasProcesoMuestra;
use App\Models\Peras\Procesos\PerasProcesoPesosEnvases;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;



class ProcesosPerasInformeController extends Controller
{



    //INFORME WEB
    public function InformeWeb($url, $muestra)
    {


        $procesos           = PerasProceso::where('url', $url)->first();
        $embalajeSelect     = PerasProcesoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
        $embalajes          = PerasProcesoEmbalaje::where('proceso_id', $procesos->id)->get();

        $muestras           = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();

        $imagenes           = PerasProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $imagenesCount      = PerasProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
        $muestrasCalibresCount     = PerasProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->count();




        //Grafico de Notas
        $MuestrasCount      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        //Calidad
        $ACalidad           = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'A')->count();
        $BCalidad           = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'B')->count();
        $CCalidad           = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'C')->count();

        //Condición
        $UnoCondicion       = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '1')->count();
        $DosCondicion       = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '2')->count();
        $TresCondicion      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '3')->count();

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
        $SinPLu                        = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_plu_porcent');
        $ConPLu                        = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('con_plu_porcent');
        $BajoCalibre                   = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bajo_calibre_porcent');
        $SobreCalibre                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
        $FondoAmarillo                 = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fondo_amarillo_porcent');
        $FaltaCubrimiento              = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_cubrimiento_porcent');
        $Manchas                       = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_porcent');
        $Roce                          = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('roce_porcent');
        $Russet                        = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_porcent');
        $ColoracionSevera              = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('coloracion_severa_porcent');
        $Descalibre                    = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('descalibre_porcent');
        $GolpeSol                      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
        $Ramaleo                       = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ramaleo_porcent');
        $Deformes                      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
        $HeridaCicatrizada             = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_cicatrizada_porcent');
        $Litiasis                      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('litiasis_porcent');
        $CuelloCurvoSevero             = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cuello_curvo_severo_porcent');
        $DanoHeladas                   = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_heladas_porcent');
        $DanoGranizo                   = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_granizo_porcent');
        $PedunculoCortado              = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pedunculo_cortado_porcent');
        $SinPedunculo                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_pedunculo_porcent');
        $PresenciaInsectos             = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('presencia_insecto_porcent');
        $Venturia                      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('venturia_porcent');
        $CruceCategoria                = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cruce_categoria_porcent');
        $OtrosCalidad                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
        $SumCalidad                    = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');



        //RESULTADOS CONDICION
        $ChanchitoBlanco               = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('chanchito_blanco_porcent');
        $DanoPolillas                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_polilla_porcent');
        $DesgarroPeduncular            = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('desgarro_peduncular_porcent');
        $Deshidratacion                = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_porcent');
        $Escamas                       = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('escamas_porcent');
        $GrietaCrecimiento             = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grieta_crecimiento_porcent');
        $HeridaPeduncular              = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_peduncular_porcent');
        $HeridasAbiertas               = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_porcent');
        $Machucones                    = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucones_porcent');
        $Partiduras                    = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partiduras_porcent');
        $Pudriciones                   = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudriciones_porcent');
        $QuemadoSol                    = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('quemado_sol_porcent');
        $ResiduosQuimicos              = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_quimicos_porcent');
        $Sobremadurez                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobremadurez_porcent');
        $FrutosBlandos                 = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('frutos_blandos_porcent');
        $SobremadurezInterno           = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobremadurez_interno_porcent');
        $DanoMecanico                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_mecanico_porcent');
        $DanoQuimico                   = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_quimico_porcent');
        $OtrosCondicion                = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');
        $SumCondicion                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_condicion_porcent');







        $ConditionChunk = collect(
            [
                //CONDICION
                'Chanchito Blanco'         => $ChanchitoBlanco,
                'Daño por Polillas'        => $DanoPolillas,
                'Desgarro Peduncular'      => $DesgarroPeduncular,
                'Deshidratación'           => $Deshidratacion,
                'Escamas'                  => $Escamas,
                'Grieta de Crecimiento'    => $GrietaCrecimiento,
                'Herida Peduncular'        => $HeridaPeduncular,
                'Heridas Abiertas'         => $HeridasAbiertas,
                'Machucones'               => $Machucones,
                'Partiduras'               => $Partiduras,
                'Pudriciones'              => $Pudriciones,
                'Quemado de Sol'           => $QuemadoSol,
                'Residuos Químicos'        => $ResiduosQuimicos,
                'Sobremadurez'             => $Sobremadurez,
                'Frutos Blandos'           => $FrutosBlandos,
                'Sobremadurez Interno'     => $SobremadurezInterno,
                'Daño Mecánico'            => $DanoMecanico,
                'Daño Químico'             => $DanoQuimico,
                'Otros Condición'          => $OtrosCondicion,

            ]
            );



            $QualityChunk = collect(
            [
                //CALIDAD
                'Sin PLU'               => $SinPLu,
                'Bajo Calibre'          => $BajoCalibre,
                'Sobre Calibre'         => $SobreCalibre,
                'Fondo Amarillo'        => $FondoAmarillo,
                'Falta Cubrimiento'     => $FaltaCubrimiento,
                'Manchas'               => $Manchas,
                'Roce'                  => $Roce,
                'Russet'                => $Russet,
                'Coloración Severa'     => $ColoracionSevera,
                'Descalibre'            => $Descalibre,
                'Golpe de Sol'          => $GolpeSol,
                'Ramaleo'               => $Ramaleo,
                'Deformes'              => $Deformes,
                'Heridas Cicatrizadas'  => $HeridaCicatrizada,
                'Litiasis'              => $Litiasis,
                'Cuello Curvo Severo'   => $CuelloCurvoSevero,
                'Daño por Heladas'      => $DanoHeladas,
                'Daño por Granizo'      => $DanoGranizo,
                'Pedúnculo Cortado'     => $PedunculoCortado,
                'Sin Pedúnculo'         => $SinPedunculo,
                'Presencia Insectos'    => $PresenciaInsectos,
                'Venturia'              => $Venturia,
                'Cruce Categoria'       => $CruceCategoria,
                'Otros Calidad'         => $OtrosCalidad,
            ]
            );

            //Suma Calidad
            $SumaDefectosCalidad = $SinPLu+$BajoCalibre+$SobreCalibre+$FondoAmarillo+$FaltaCubrimiento+$Manchas+$Roce+$Russet+$ColoracionSevera+$Descalibre+
            $GolpeSol+$Ramaleo+$Deformes+$HeridaCicatrizada+$Litiasis+$CuelloCurvoSevero+$DanoHeladas+$DanoGranizo+$PedunculoCortado+$SinPedunculo+$PresenciaInsectos+
            $Venturia+$CruceCategoria+$OtrosCalidad;

            //Suma Condicion
            $SumaDefectosCondicion = $ChanchitoBlanco+$DanoPolillas+$DesgarroPeduncular+$Deshidratacion+$Escamas+$GrietaCrecimiento+$HeridaPeduncular+$HeridasAbiertas+
            $Machucones+$Partiduras+$Pudriciones+$QuemadoSol+$ResiduosQuimicos+$Sobremadurez+$FrutosBlandos+$SobremadurezInterno+$DanoMecanico+$DanoQuimico+$OtrosCondicion;



            $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
            $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

            $CalidadDefectos         = $QualityChunk->sortDesc()->all();
            $CondicionDefectos       = $ConditionChunk->sortDesc()->all();


            //BRIX
            $BrixMin      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '!=', NULL)->min('brix');
            $BrixMax      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '!=', NULL)->max('brix');

            $BrixAvgMin   = collect($BrixMin)->min();
            $BrixAvgMax   = collect($BrixMax)->max();
            $BrixAvg      = collect([$BrixAvgMin, $BrixAvgMax])->avg();


                //PSI
                $PSIMin      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('psi_min', '>', 0)->avg('psi_min');
                $PSIMax      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('psi_max', '>', 0)->avg('psi_max');
                $PSIAvg      = collect([$PSIMin, $PSIMax])->avg();


                $pesosEnvasesCount  = PerasProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
                $pesosEnvases       = PerasProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
                $porcentPesosEnv    = PerasProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('aceptado_porcent');




            return view('Peras.Procesos.Informes.InformeWeb')
                ->with('procesos', $procesos)
                ->with('embalajeSelect', $embalajeSelect)
                ->with('embalajes', $embalajes)
                ->with('muestras', $muestras)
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
                //PSI
                ->with('PSIMin', $PSIMin)
                ->with('PSIMax', $PSIMax)
                ->with('PSIAvg', $PSIAvg)
                //Defectos
                ->with('Pudriciones', $Pudriciones)
                ->with('SinPLu', $SinPLu)
                ->with('ConPLu', $ConPLu)
                //Pesos Envases
                ->with('pesosEnvasesCount', $pesosEnvasesCount)
                ->with('pesosEnvases', $pesosEnvases)
                ->with('porcentPesosEnv', $porcentPesosEnv)
                ->with('muestrasCalibresCount', $muestrasCalibresCount);


    }






    //INFORME DESCARTE
    public function InformeDescarte($id)
    {


        $procesos           = PerasProceso::find($id);
        $embalajes          = PerasProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
        $muestras           = PerasProcesoDescarte::where('proceso_id', $procesos->id)->get();
        $imagenes           = PerasProcesoDescarteImagen::where('proceso_id', $procesos->id)->get();
        $imagenesCount      = PerasProcesoDescarteImagen::where('proceso_id', $procesos->id)->count();
        $muestrasCalibresCount     = PerasProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->count();

        $promExport = PerasProcesoDescarte::groupBy('tipo_descarte', 'proceso_id')
            ->where('proceso_id', $procesos->id)
            ->select([
                DB::raw("AVG(`exportable_porcent`) AS `total_exportable_porcent`"),
                'tipo_descarte', 'proceso_id'
            ])
            ->orderBy('tipo_descarte')
            ->get();




        return view('Peras.Procesos.Informes.InformeDescarte')
            ->with('procesos', $procesos)
            ->with('embalajes', $embalajes)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenesCount', $imagenesCount)
            ->with('promExport', $promExport)
            ->with('muestrasCalibresCount', $muestrasCalibresCount);


    }






    //INFORME PDF
    public function PDFInforme($url, $muestra)
    {

        $fecha              = Carbon::now();


        $procesos           = PerasProceso::where('url', $url)->first();
        $embalajeSelect     = PerasProcesoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
        $embalajes          = PerasProcesoEmbalaje::where('proceso_id', $procesos->id)->get();

        $muestras           = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();

        $imagenes           = PerasProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $imagenesCount      = PerasProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
        $muestrasCalibresCount     = PerasProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->count();




        //Grafico de Notas
        $MuestrasCount      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        //Calidad
        $ACalidad           = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'A')->count();
        $BCalidad           = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'B')->count();
        $CCalidad           = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'C')->count();

        //Condición
        $UnoCondicion       = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '1')->count();
        $DosCondicion       = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '2')->count();
        $TresCondicion      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '3')->count();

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
         $SinPLu                        = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_plu_porcent');
         $ConPLu                        = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('con_plu_porcent');
         $BajoCalibre                   = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bajo_calibre_porcent');
         $SobreCalibre                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
         $FondoAmarillo                 = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fondo_amarillo_porcent');
         $FaltaCubrimiento              = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_cubrimiento_porcent');
         $Manchas                       = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_porcent');
         $Roce                          = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('roce_porcent');
         $Russet                        = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_porcent');
         $ColoracionSevera              = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('coloracion_severa_porcent');
         $Descalibre                    = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('descalibre_porcent');
         $GolpeSol                      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
         $Ramaleo                       = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ramaleo_porcent');
         $Deformes                      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
         $HeridaCicatrizada             = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_cicatrizada_porcent');
         $Litiasis                      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('litiasis_porcent');
         $CuelloCurvoSevero             = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cuello_curvo_severo_porcent');
         $DanoHeladas                   = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_heladas_porcent');
         $DanoGranizo                   = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_granizo_porcent');
         $PedunculoCortado              = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pedunculo_cortado_porcent');
         $SinPedunculo                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_pedunculo_porcent');
         $PresenciaInsectos             = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('presencia_insecto_porcent');
         $Venturia                      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('venturia_porcent');
         $CruceCategoria                = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cruce_categoria_porcent');
         $OtrosCalidad                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
         $SumCalidad                    = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');



         //RESULTADOS CONDICION
         $ChanchitoBlanco               = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('chanchito_blanco_porcent');
         $DanoPolillas                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_polilla_porcent');
         $DesgarroPeduncular            = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('desgarro_peduncular_porcent');
         $Deshidratacion                = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_porcent');
         $Escamas                       = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('escamas_porcent');
         $GrietaCrecimiento             = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grieta_crecimiento_porcent');
         $HeridaPeduncular              = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_peduncular_porcent');
         $HeridasAbiertas               = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_porcent');
         $Machucones                    = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucones_porcent');
         $Partiduras                    = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partiduras_porcent');
         $Pudriciones                   = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudriciones_porcent');
         $QuemadoSol                    = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('quemado_sol_porcent');
         $ResiduosQuimicos              = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_quimicos_porcent');
         $Sobremadurez                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobremadurez_porcent');
         $FrutosBlandos                 = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('frutos_blandos_porcent');
         $SobremadurezInterno           = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobremadurez_interno_porcent');
         $DanoMecanico                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_mecanico_porcent');
         $DanoQuimico                   = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_quimico_porcent');
         $OtrosCondicion                = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');
         $SumCondicion                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_condicion_porcent');







         $ConditionChunk = collect(
             [
                 //CONDICION
                 'Chanchito Blanco'         => $ChanchitoBlanco,
                 'Daño por Polillas'        => $DanoPolillas,
                 'Desgarro Peduncular'      => $DesgarroPeduncular,
                 'Deshidratación'           => $Deshidratacion,
                 'Escamas'                  => $Escamas,
                 'Grieta de Crecimiento'    => $GrietaCrecimiento,
                 'Herida Peduncular'        => $HeridaPeduncular,
                 'Heridas Abiertas'         => $HeridasAbiertas,
                 'Machucones'               => $Machucones,
                 'Partiduras'               => $Partiduras,
                 'Pudriciones'              => $Pudriciones,
                 'Quemado de Sol'           => $QuemadoSol,
                 'Residuos Químicos'        => $ResiduosQuimicos,
                 'Sobremadurez'             => $Sobremadurez,
                 'Frutos Blandos'           => $FrutosBlandos,
                 'Sobremadurez Interno'     => $SobremadurezInterno,
                 'Daño Mecánico'            => $DanoMecanico,
                 'Daño Químico'             => $DanoQuimico,
                 'Otros Condición'          => $OtrosCondicion,

             ]
             );



             $QualityChunk = collect(
             [
                 //CALIDAD
                 'Sin PLU'               => $SinPLu,
                 'Bajo Calibre'          => $BajoCalibre,
                 'Sobre Calibre'         => $SobreCalibre,
                 'Fondo Amarillo'        => $FondoAmarillo,
                 'Falta Cubrimiento'     => $FaltaCubrimiento,
                 'Manchas'               => $Manchas,
                 'Roce'                  => $Roce,
                 'Russet'                => $Russet,
                 'Coloración Severa'     => $ColoracionSevera,
                 'Descalibre'            => $Descalibre,
                 'Golpe de Sol'          => $GolpeSol,
                 'Ramaleo'               => $Ramaleo,
                 'Deformes'              => $Deformes,
                 'Heridas Cicatrizadas'  => $HeridaCicatrizada,
                 'Litiasis'              => $Litiasis,
                 'Cuello Curvo Severo'   => $CuelloCurvoSevero,
                 'Daño por Heladas'      => $DanoHeladas,
                 'Daño por Granizo'      => $DanoGranizo,
                 'Pedúnculo Cortado'     => $PedunculoCortado,
                 'Sin Pedúnculo'         => $SinPedunculo,
                 'Presencia Insectos'    => $PresenciaInsectos,
                 'Venturia'              => $Venturia,
                 'Cruce Categoria'       => $CruceCategoria,
                 'Otros Calidad'         => $OtrosCalidad,
             ]
             );

             //Suma Calidad
             $SumaDefectosCalidad = $SinPLu+$BajoCalibre+$SobreCalibre+$FondoAmarillo+$FaltaCubrimiento+$Manchas+$Roce+$Russet+$ColoracionSevera+$Descalibre+
             $GolpeSol+$Ramaleo+$Deformes+$HeridaCicatrizada+$Litiasis+$CuelloCurvoSevero+$DanoHeladas+$DanoGranizo+$PedunculoCortado+$SinPedunculo+$PresenciaInsectos+
             $Venturia+$CruceCategoria+$OtrosCalidad;

             //Suma Condicion
             $SumaDefectosCondicion = $ChanchitoBlanco+$DanoPolillas+$DesgarroPeduncular+$Deshidratacion+$Escamas+$GrietaCrecimiento+$HeridaPeduncular+$HeridasAbiertas+
             $Machucones+$Partiduras+$Pudriciones+$QuemadoSol+$ResiduosQuimicos+$Sobremadurez+$FrutosBlandos+$SobremadurezInterno+$DanoMecanico+$DanoQuimico+$OtrosCondicion;



             $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
             $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

             $CalidadDefectos         = $QualityChunk->sortDesc()->all();
             $CondicionDefectos       = $ConditionChunk->sortDesc()->all();




            //BRIX
            $BrixMin      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '!=', NULL)->min('brix');
            $BrixMax      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '!=', NULL)->max('brix');

            $BrixAvgMin   = collect($BrixMin)->min();
            $BrixAvgMax   = collect($BrixMax)->max();
            $BrixAvg      = collect([$BrixAvgMin, $BrixAvgMax])->avg();


            //PSI
            $PSIMin      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('psi_min', '>', 0)->avg('psi_min');
            $PSIMax      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('psi_max', '>', 0)->avg('psi_max');
            $PSIAvg      = collect([$PSIMin, $PSIMax])->avg();


            $pesosEnvasesCount  = PerasProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
            $pesosEnvases       = PerasProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
            $porcentPesosEnv    = PerasProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('aceptado_porcent');






            $pdf = PDF::loadView('Peras.Procesos.Informes.PDFInforme',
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
            //PSI
            'PSIMin',
            'PSIMax',
            'PSIAvg',
            //Defectos
            'Pudriciones',
            'SinPLu',
            'ConPLu',
            //Pesos Envases
            'pesosEnvasesCount',
            'pesosEnvases',
            'porcentPesosEnv',
            'muestrasCalibresCount',
                ));

                $pdf->set_option('isRemoteEnabled', true);
                $pdf->set_option('defaultFont', 'sans-serif');
            //  $pdf->setPaper('LETTER', 'landscape');


                return $pdf->stream('Informe de Procesos.Pdf');



    }






        //INFORME DE CALIBRES
        public function InformeCalibres($id)
        {

            $procesos                  = PerasProceso::find($id);
            $muestras                  = PerasProcesoEvaluacionCalibre::orderBy('id', 'Desc')->where('proceso_id', $procesos->id)->get();
            $embalajes                 = PerasProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
            $muestrasCalibresCount     = PerasProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->count();



            //PORCENTAJES
            $porcentAprobado        = PerasProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->avg('aceptado_porcent');
            $porcentBajoCalibre     = PerasProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->avg('bajo_calibre_porcent');
            $porcentSobreCalibre    = PerasProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->avg('sobre_calibre_porcent');


            $evaluacionCalibres = PerasProcesoEvaluacionCalibre::groupBy('calibre', 'rango_min', 'rango_max', 'tipo_medicion', 'proceso_id')
                ->where('proceso_id', $procesos->id)
                ->select([
                    DB::raw("AVG(`aceptado_porcent`) AS `total_aceptado_porcent`"),
                    DB::raw("AVG(`bajo_calibre_porcent`) AS `total_bajo_calibre_porcent`"),
                    DB::raw("AVG(`sobre_calibre_porcent`) AS `total_sobre_calibre_porcent`"),
                    'calibre', 'rango_min', 'rango_max', 'tipo_medicion', 'proceso_id'])
                ->orderBy('calibre', 'asc')
                ->get();




            return view('Peras.Procesos.Informes.InformeCalibres')
                ->with('procesos', $procesos)
                ->with('embalajes', $embalajes)
                ->with('muestras', $muestras)
                ->with('muestrasCalibresCount', $muestrasCalibresCount)
                ->with('evaluacionCalibres', $evaluacionCalibres)
               //PORCENTAJES
               ->with('porcentAprobado', $porcentAprobado)
               ->with('porcentBajoCalibre', $porcentBajoCalibre)
               ->with('porcentSobreCalibre', $porcentSobreCalibre);


        }




}
