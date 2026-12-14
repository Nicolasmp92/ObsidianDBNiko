<?php

namespace App\Http\Controllers\Carozos\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Carozos\Procesos\CarozosProceso;
use App\Models\Carozos\Procesos\CarozosProcesoDescarte;
use App\Models\Carozos\Procesos\CarozosProcesoDescarteImagen;
use App\Models\Carozos\Procesos\CarozosProcesoEmbalaje;
use App\Models\Carozos\Procesos\CarozosProcesoEvaluacionCalibre;
use App\Models\Carozos\Procesos\CarozosProcesoImagen;
use App\Models\Carozos\Procesos\CarozosProcesoMuestra;
use App\Models\Carozos\Procesos\CarozosProcesoPesosEnvases;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;





class ProcesosCarozosInformeController extends Controller
{


    //INFORME WEB
    public function InformeWeb($id, $muestra)
    {


        $procesos           = CarozosProceso::find($id);
        $embalajeSelect     = CarozosProcesoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
        $embalajes          = CarozosProcesoEmbalaje::where('proceso_id', $procesos->id)->get();

        $muestras           = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();

        $imagenes           = CarozosProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $imagenesCount      = CarozosProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
        $muestrasCalibresCount     = CarozosProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->count();




        //Grafico de Notas
        $MuestrasCount      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        //Calidad
        $ACalidad           = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'A')->count();
        $BCalidad           = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'B')->count();
        $CCalidad           = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'C')->count();

        //Condición
        $UnoCondicion       = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '1')->count();
        $DosCondicion       = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '2')->count();
        $TresCondicion      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '3')->count();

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
        $SinPLu                        = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_plu_porcent');
        $ConPLu                        = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('con_plu_porcent');
        $FondoVerde                    = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fondo_verde_porcent');
        $FaltaCubrimiento              = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_cubrimiento_porcent');
        $HeridasCicatrizadas           = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_cicatrizadas_porcent');
        $Russet                        = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_porcent');
        $Manchas                       = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_roce_porcent');
        $GolpeSol                      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
        $Deformes                      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
        $Inking                        = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('inking_porcent');
        $Virosis                       = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('virosis_porcent');
        $BajoCalibre                   = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bajo_calibre_porcent');
        $SobreCalibre                  = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
        $Gomosis                       = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('gomosis_porcent');
        $Ramaleo                       = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ramaleo_porcent');
        $OtrosCalidad                  = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
        $SumCalidad                    = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');



        //RESULTADOS CONDICION
        $CarozoPartido                 = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('carozo_partido_porcent');
        $Deshidratacion                = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_porcent');
        $DesgarroPeduncular            = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('desgarro_peduncular_porcent');
        $FrutaElastica                 = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fruta_elastica_porcent');
        $GrietaCrecimiento             = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grieta_crecimiento_porcent');
        $SuturaAbierta                 = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sutura_abierta_porcent');
        $FrutaBlanda                   = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fruta_blanda_porcent');
        $Machucones                    = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucones_porcent');
        $PuntaBlanda                   = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('punta_blanda_porcent');
        $HeridasAbiertas               = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_porcent');
        $DanoInsectos                  = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_insectos_porcent');
        $Pudriciones                   = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudricion_porcent');
        $ResiduosQuimicos              = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_quimicos_porcent');
        $PresenciaInsectos             = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('presencia_insectos_porcent');
        $DanoMecanico                  = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_mecanico_porcent');
        $OtrosCondicion                = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');







        $ConditionChunk = collect(
            [
                //CONDICION
                'Carozo Partido'           => $CarozoPartido,
                'Deshidratación'           => $Deshidratacion,
                'Desgarro Peduncular'      => $DesgarroPeduncular,
                'Fruta Elástica'           => $FrutaElastica,
                'Grieta de Crecimiento'    => $GrietaCrecimiento,
                'Sutura Abierta'           => $SuturaAbierta,
                'Fruta Blanda'             => $FrutaBlanda,
                'Machucones'               => $Machucones,
                'Punta Blanda'             => $PuntaBlanda,
                'Heridas Abiertas'         => $HeridasAbiertas,
                'Daño por Insectos'        => $DanoInsectos,
                'Pudriciones'              => $Pudriciones,
                'Residuos Químicos'        => $ResiduosQuimicos,
                'Presencia de Insectos'    => $PresenciaInsectos,
                'Daño Mecánico'            => $DanoMecanico,
                'Otros Condicion'          => $OtrosCondicion,

            ]
            );



            $QualityChunk = collect(
            [
                //CALIDAD
                'Fondo Verde'            => $FondoVerde,
                'Falta Cubrimiento'      => $FaltaCubrimiento,
                'Heridas Cicatrizadas'   => $HeridasCicatrizadas,
                'Russet'                 => $Russet,
                'Manchas'                => $Manchas,
                'Golpe de Sol'           => $GolpeSol,
                'Deformes'               => $Deformes,
                'Inking'                 => $Inking,
                'Virosis'                => $Virosis,
                'Bajo Calibre'           => $BajoCalibre,
                'Sobre Calibre'          => $SobreCalibre,
                'Gomosis'                => $Gomosis,
                'Ramaleo'                => $Ramaleo,
                'Otros Calidad'          => $OtrosCalidad,
            ]
            );

            //Suma Calidad
            $SumaDefectosCalidad = $FondoVerde+$FaltaCubrimiento+$HeridasCicatrizadas+$Russet+$Manchas+$GolpeSol+$Deformes+$Inking+$Virosis+$BajoCalibre+$SobreCalibre+$Gomosis+$Ramaleo+$OtrosCalidad;

            //Suma Condicion
            $SumaDefectosCondicion = $CarozoPartido+$Deshidratacion+$DesgarroPeduncular+$FrutaElastica+$GrietaCrecimiento+$SuturaAbierta+$FrutaBlanda+$Machucones+$PuntaBlanda+
            $HeridasAbiertas+$DanoInsectos+$Pudriciones+$ResiduosQuimicos+$PresenciaInsectos+$DanoMecanico+$OtrosCondicion;



            $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
            $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

            $CalidadDefectos         = $QualityChunk->sortDesc()->all();
            $CondicionDefectos       = $ConditionChunk->sortDesc()->all();


            //BRIX
            $BrixMin      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '!=', NULL)->min('brix');
            $BrixMax      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '!=', NULL)->max('brix');

            $BrixAvgMin   = collect($BrixMin)->min();
            $BrixAvgMax   = collect($BrixMax)->max();
            $BrixAvg      = collect([$BrixAvgMin, $BrixAvgMax])->avg();


                //PSI
                $PSIMin      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('psi_min', '>', 0)->avg('psi_min');
                $PSIMax      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('psi_max', '>', 0)->avg('psi_max');
                $PSIAvg      = collect([$PSIMin, $PSIMax])->avg();


                $pesosEnvasesCount  = CarozosProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
                $pesosEnvases       = CarozosProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
                $porcentPesosEnv    = CarozosProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('aceptado_porcent');




            return view('Carozos.Procesos.Informes.InformeWeb')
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


        $procesos           = CarozosProceso::find($id);
        $embalajes          = CarozosProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
        $muestras           = CarozosProcesoDescarte::where('proceso_id', $procesos->id)->get();
        $imagenes           = CarozosProcesoDescarteImagen::where('proceso_id', $procesos->id)->get();
        $imagenesCount      = CarozosProcesoDescarteImagen::where('proceso_id', $procesos->id)->count();
        $muestrasCalibresCount     = CarozosProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->count();

        $promExport = CarozosProcesoDescarte::groupBy('tipo_descarte', 'proceso_id')
            ->where('proceso_id', $procesos->id)
            ->select([
                DB::raw("AVG(`exportable_porcent`) AS `total_exportable_porcent`"),
                'tipo_descarte', 'proceso_id'
            ])
            ->orderBy('tipo_descarte')
            ->get();




        return view('Carozos.Procesos.Informes.InformeDescarte')
            ->with('procesos', $procesos)
            ->with('embalajes', $embalajes)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenesCount', $imagenesCount)
            ->with('promExport', $promExport)
            ->with('muestrasCalibresCount', $muestrasCalibresCount);


    }






    //INFORME PDF
    public function PDFInforme($id, $muestra)
    {

        $fecha              = Carbon::now();


        $procesos           = CarozosProceso::find($id);
        $embalajeSelect     = CarozosProcesoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
        $embalajes          = CarozosProcesoEmbalaje::where('proceso_id', $procesos->id)->get();

        $muestras           = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();

        $imagenes           = CarozosProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $imagenesCount      = CarozosProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
        $muestrasCalibresCount     = CarozosProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->count();



        //Grafico de Notas
        $MuestrasCount      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        //Calidad
        $ACalidad           = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'A')->count();
        $BCalidad           = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'B')->count();
        $CCalidad           = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'C')->count();

        //Condición
        $UnoCondicion       = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '1')->count();
        $DosCondicion       = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '2')->count();
        $TresCondicion      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '3')->count();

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
         $SinPLu                        = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_plu_porcent');
         $ConPLu                        = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('con_plu_porcent');
         $FondoVerde                    = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fondo_verde_porcent');
         $FaltaCubrimiento              = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_cubrimiento_porcent');
         $HeridasCicatrizadas           = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_cicatrizadas_porcent');
         $Russet                        = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_porcent');
         $Manchas                       = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_roce_porcent');
         $GolpeSol                      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
         $Deformes                      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
         $Inking                        = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('inking_porcent');
         $Virosis                       = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('virosis_porcent');
         $BajoCalibre                   = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bajo_calibre_porcent');
         $SobreCalibre                  = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
         $Gomosis                       = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('gomosis_porcent');
         $Ramaleo                       = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ramaleo_porcent');
         $OtrosCalidad                  = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
         $SumCalidad                    = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');



         //RESULTADOS CONDICION
         $CarozoPartido                 = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('carozo_partido_porcent');
         $Deshidratacion                = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_porcent');
         $DesgarroPeduncular            = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('desgarro_peduncular_porcent');
         $FrutaElastica                 = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fruta_elastica_porcent');
         $GrietaCrecimiento             = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grieta_crecimiento_porcent');
         $SuturaAbierta                 = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sutura_abierta_porcent');
         $FrutaBlanda                   = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fruta_blanda_porcent');
         $Machucones                    = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucones_porcent');
         $PuntaBlanda                   = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('punta_blanda_porcent');
         $HeridasAbiertas               = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_porcent');
         $DanoInsectos                  = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_insectos_porcent');
         $Pudriciones                   = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudricion_porcent');
         $ResiduosQuimicos              = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_quimicos_porcent');
         $PresenciaInsectos             = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('presencia_insectos_porcent');
         $DanoMecanico                  = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_mecanico_porcent');
         $OtrosCondicion                = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');







         $ConditionChunk = collect(
             [
                 //CONDICION
                 'Carozo Partido'           => $CarozoPartido,
                 'Deshidratación'           => $Deshidratacion,
                 'Desgarro Peduncular'      => $DesgarroPeduncular,
                 'Fruta Elástica'           => $FrutaElastica,
                 'Grieta de Crecimiento'    => $GrietaCrecimiento,
                 'Sutura Abierta'           => $SuturaAbierta,
                 'Fruta Blanda'             => $FrutaBlanda,
                 'Machucones'               => $Machucones,
                 'Punta Blanda'             => $PuntaBlanda,
                 'Heridas Abiertas'         => $HeridasAbiertas,
                 'Daño por Insectos'        => $DanoInsectos,
                 'Pudriciones'              => $Pudriciones,
                 'Residuos Químicos'        => $ResiduosQuimicos,
                 'Presencia de Insectos'    => $PresenciaInsectos,
                 'Daño Mecánico'            => $DanoMecanico,
                 'Otros Condicion'          => $OtrosCondicion,

             ]
             );



             $QualityChunk = collect(
             [
                 //CALIDAD
                 'Fondo Verde'            => $FondoVerde,
                 'Falta Cubrimiento'      => $FaltaCubrimiento,
                 'Heridas Cicatrizadas'   => $HeridasCicatrizadas,
                 'Russet'                 => $Russet,
                 'Manchas'                => $Manchas,
                 'Golpe de Sol'           => $GolpeSol,
                 'Deformes'               => $Deformes,
                 'Inking'                 => $Inking,
                 'Virosis'                => $Virosis,
                 'Bajo Calibre'           => $BajoCalibre,
                 'Sobre Calibre'          => $SobreCalibre,
                 'Gomosis'                => $Gomosis,
                 'Ramaleo'                => $Ramaleo,
                 'Otros Calidad'          => $OtrosCalidad,
             ]
             );

             //Suma Calidad
             $SumaDefectosCalidad = $FondoVerde+$FaltaCubrimiento+$HeridasCicatrizadas+$Russet+$Manchas+$GolpeSol+$Deformes+$Inking+$Virosis+$BajoCalibre+$SobreCalibre+$Gomosis+$Ramaleo+$OtrosCalidad;

             //Suma Condicion
             $SumaDefectosCondicion = $CarozoPartido+$Deshidratacion+$DesgarroPeduncular+$FrutaElastica+$GrietaCrecimiento+$SuturaAbierta+$FrutaBlanda+$Machucones+$PuntaBlanda+
             $HeridasAbiertas+$DanoInsectos+$Pudriciones+$ResiduosQuimicos+$PresenciaInsectos+$DanoMecanico+$OtrosCondicion;



            $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
            $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

            $CalidadDefectos         = $QualityChunk->sortDesc()->all();
            $CondicionDefectos       = $ConditionChunk->sortDesc()->all();


            //BRIX
            $BrixMin      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '!=', NULL)->min('brix');
            $BrixMax      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '!=', NULL)->max('brix');

            $BrixAvgMin   = collect($BrixMin)->min();
            $BrixAvgMax   = collect($BrixMax)->max();
            $BrixAvg      = collect([$BrixAvgMin, $BrixAvgMax])->avg();


            //PSI
            $PSIMin      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('psi_min', '>', 0)->avg('psi_min');
            $PSIMax      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('psi_max', '>', 0)->avg('psi_max');
            $PSIAvg      = collect([$PSIMin, $PSIMax])->avg();


            $pesosEnvasesCount  = CarozosProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
            $pesosEnvases       = CarozosProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
            $porcentPesosEnv    = CarozosProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('aceptado_porcent');






             $pdf = PDF::loadView('Carozos.Procesos.Informes.PDFInforme',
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

        $procesos                  = CarozosProceso::find($id);
        $muestras                  = CarozosProcesoEvaluacionCalibre::orderBy('id', 'Desc')->where('proceso_id', $procesos->id)->get();
        $embalajes                 = CarozosProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
        $muestrasCalibresCount     = CarozosProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->count();



        //PORCENTAJES
        $porcentAprobado        = CarozosProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->avg('aceptado_porcent');
        $porcentBajoCalibre     = CarozosProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->avg('bajo_calibre_porcent');
        $porcentSobreCalibre    = CarozosProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->avg('sobre_calibre_porcent');


        $evaluacionCalibres = CarozosProcesoEvaluacionCalibre::groupBy('calibre', 'rango_min', 'rango_max', 'tipo_medicion', 'proceso_id')
            ->where('proceso_id', $procesos->id)
            ->select([
                DB::raw("AVG(`aceptado_porcent`) AS `total_aceptado_porcent`"),
                DB::raw("AVG(`bajo_calibre_porcent`) AS `total_bajo_calibre_porcent`"),
                DB::raw("AVG(`sobre_calibre_porcent`) AS `total_sobre_calibre_porcent`"),
                'calibre', 'rango_min', 'rango_max', 'tipo_medicion', 'proceso_id'])
            ->orderBy('calibre', 'asc')
            ->get();




        return view('Carozos.Procesos.Informes.InformeCalibres')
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
