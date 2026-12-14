<?php

namespace App\Http\Controllers\Manzana\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Manzana\Procesos\ManzanaProceso;
use App\Models\Manzana\Procesos\ManzanaProcesoDescarte;
use App\Models\Manzana\Procesos\ManzanaProcesoDescarteImagen;
use App\Models\Manzana\Procesos\ManzanaProcesoEmbalaje;
use App\Models\Manzana\Procesos\ManzanaProcesoImagen;
use App\Models\Manzana\Procesos\ManzanaProcesoMuestra;
use App\Models\Manzana\Procesos\ManzanaProcesoPesosEnvases;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;



class ProcesosManzanasInformeController extends Controller
{



        //INFORME WEB
        public function InformeWeb($id, $muestra)
        {


            $procesos           = ManzanaProceso::find($id);
            $embalajeSelect     = ManzanaProcesoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
            $embalajes          = ManzanaProcesoEmbalaje::where('proceso_id', $procesos->id)->get();

            $muestras           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();

            $imagenes           = ManzanaProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
            $imagenesCount      = ManzanaProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();




            //Grafico de Notas
            $MuestrasCount      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

            //Calidad
            $ACalidad           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'A')->count();
            $BCalidad           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'B')->count();
            $CCalidad           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'C')->count();

            //Condición
            $UnoCondicion       = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '1')->count();
            $DosCondicion       = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '2')->count();
            $TresCondicion      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '3')->count();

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
            $SinPLu                      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_plu_porcent');
            $ConPLu                      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('con_plu_porcent');
            $ColorBlanca                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('coloracion_blanca_porcent');
            $ColorRojiza                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('coloracion_rojiza_porcent');
            $Corcho                      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('corcho_porcent');
            $DanoGranizo                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_granizo_porcent');
            $DanoHelada                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_helada_porcent');
            $FaltaColor                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_color_porcent');
            $Deformes                    = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
            $GolpeSol                    = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
            $Infiltracion                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('infiltracion_porcent');
            $Manchas                     = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_porcent');
            $BajoCalibre                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bajo_calibre_porcent');
            $SobreCalibre                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
            $Ramaleo                     = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ramaleo_porcent');
            $Roce                        = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('roce_porcent');
            $RussetPeduncular            = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_peduncular');
            $RussetSuperficial           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_superficial');
            $Venturia                    = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('venturia_porcent');
            $CruceCategoria              = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cruce_categoria_porcent');
            $OtrosCalidad                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
            $SumCondicion                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');


            //RESULTADOS CONDICION
            $BitterPit                      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bitter_pit_porcent');
            $ChanchitoBlanco                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('chanchito_blanco_porcent');
            $CorazonAcuoso                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('corazon_acuoso_porcent');
            $CorazonMohoso                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('corazon_mohoso_porcent');
            $DanoPolilla                    = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_polilla_porcent');
            $DesgarroPeduncular             = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('desgarro_peduncular_porcent');
            $DeshidratacionFruto            = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_fruto_porcent');
            $EscaldadoSuperficial           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('escaldado_superficial_porcent');
            $EscamaSanJose                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('escama_san_jose_porcent');
            $GrietasChecking                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grietas_checking_porcent');
            $GrietasCracking                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grietas_cracking_porcent');
            $GrietasFlecking                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grietas_flecking_porcent');
            $HeridaPeduncular               = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_peduncular_porcent');
            $HeridaAbierta                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_abierta_porcent');
            $HeridaCicatrizada              = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_cicatrizada_porcent');
            $Machucon                       = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucon_porcent');
            $Lenticelosis                   = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('lenticelosis_porcent');
            $PardeamientoInterno            = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pardeamiento_interno_porcent');
            $PartiduraPeduncular            = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_peduncular_porcent');
            $Pudriciones                    = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudriciones_porcent');
            $PulgonLanigero                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pulgon_lanigero_porcent');
            $QuemaduraSol                   = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('quemadura_sol_porcent');
            $ResiduosQuimicos               = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_quimicos_porcent');
            $Sobremadurez                   = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobremadurez_porcent');
            $DanoTijera                     = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_tijera_porcent');
            $PartiduraCalicinal             = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_calicinal_porcent');
            $OtrosCondicion                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');
            $SumCondicion                   = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_condicion_porcent');







            $ConditionChunk = collect(
                [
                    //CONDICION
                    'Bitter Pit'             => $BitterPit,
                    'Chanchito Blanco'       => $ChanchitoBlanco,
                    'Corazon Acuoso'         => $CorazonAcuoso,
                    'Corazon Mohoso'         => $CorazonMohoso,
                    'Dano Polilla'           => $DanoPolilla,
                    'Desgarro Peduncular'    => $DesgarroPeduncular,
                    'Deshidratacion Fruto'   => $DeshidratacionFruto,
                    'Escaldado Superficial'  => $EscaldadoSuperficial,
                    'Escama San Jose'        => $EscamaSanJose,
                    'Grietas Checking'       => $GrietasChecking,
                    'Grietas Cracking'       => $GrietasCracking,
                    'Grietas Flecking'       => $GrietasFlecking,
                    'Herida Peduncular'      => $HeridaPeduncular,
                    'Herida Abierta'         => $HeridaAbierta,
                    'Herida Cicatrizada'     => $HeridaCicatrizada,
                    'Machucon'               => $Machucon,
                    'Lenticelosis'           => $Lenticelosis,
                    'Pardeamiento Interno'   => $PardeamientoInterno,
                    'Partidura Peduncular'   => $PartiduraPeduncular,
                    'Pudriciones'            => $Pudriciones,
                    'Pulgon Lanigero'        => $PulgonLanigero,
                    'Quemadura de Sol'       => $QuemaduraSol,
                    'Residuos Quimicos'      => $ResiduosQuimicos,
                    'Sobremadurez'           => $Sobremadurez,
                    'Dano Tijera'            => $DanoTijera,
                    'Partidura Calicinal'    => $PartiduraCalicinal,
                    'Otros Condicion'        => $OtrosCondicion,

                ]
                );



                $QualityChunk = collect(
                [
                    //CALIDAD
                    'Coloracion Blanca'      => $ColorBlanca,
                    'Coloracion Rojiza'      => $ColorRojiza,
                    'Corcho'                 => $Corcho,
                    'Dano por Granizo'       => $DanoGranizo,
                    'Dano por Helada'        => $DanoHelada,
                    'Falta de Color'         => $FaltaColor,
                    'Manchas'                => $Manchas,
                    'Deformes'               => $Deformes,
                    'Golpe de Sol'           => $GolpeSol,
                    'Infiltracion'           => $Infiltracion,
                    'Bajo Calibre'           => $BajoCalibre,
                    'Sobre Calibre'          => $SobreCalibre,
                    'Ramaleo'                => $Ramaleo,
                    'Roce'                   => $Roce,
                    'Russet Peduncular'      => $RussetPeduncular,
                    'Russet Superficial'     => $RussetSuperficial,
                    'Venturia'               => $Venturia,
                    'Cruce de Categoria'     => $CruceCategoria,
                    'Otros Calidad'          => $OtrosCalidad,
                ]
                );

                //Suma Calidad
                $SumaDefectosCalidad = $ColorBlanca+$ColorRojiza+$Corcho+$DanoGranizo+$DanoHelada+$FaltaColor+$Manchas+$Deformes+$GolpeSol+$Infiltracion+$BajoCalibre+
                $SobreCalibre+$Ramaleo+$Roce+$RussetPeduncular+$RussetSuperficial+$Venturia+$CruceCategoria+$OtrosCalidad;

                //Suma Condicion
                $SumaDefectosCondicion = $BitterPit+$ChanchitoBlanco+$CorazonAcuoso+$CorazonMohoso+$DanoPolilla+$DesgarroPeduncular+$DeshidratacionFruto+
                $EscaldadoSuperficial+$EscamaSanJose+$GrietasChecking+$GrietasCracking+$GrietasFlecking+$HeridaPeduncular+$HeridaAbierta+$HeridaCicatrizada+
                $Machucon+$Lenticelosis+$PardeamientoInterno+$PartiduraPeduncular+$Pudriciones+$PulgonLanigero+$QuemaduraSol+$ResiduosQuimicos+$Sobremadurez+
                $DanoTijera+$PartiduraCalicinal+$OtrosCondicion;




                $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
                $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

                $CalidadDefectos         = $QualityChunk->sortDesc()->all();
                $CondicionDefectos       = $ConditionChunk->sortDesc()->all();


                //BRIX
                $BrixMin      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '!=', NULL)->min('brix');
                $BrixMax      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '!=', NULL)->max('brix');

                $BrixAvgMin   = collect($BrixMin)->min();
                $BrixAvgMax   = collect($BrixMax)->max();
                $BrixAvg      = collect([$BrixAvgMin, $BrixAvgMax])->avg();


                    //PSI
                    $PSIMin      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('psi_min', '>', 0)->avg('psi_min');
                    $PSIMax      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('psi_max', '>', 0)->avg('psi_max');
                    $PSIAvg      = collect([$PSIMin, $PSIMax])->avg();


                    $pesosEnvasesCount  = ManzanaProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
                    $pesosEnvases       = ManzanaProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
                    $porcentPesosEnv    = ManzanaProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('aceptado_porcent');




                return view('Manzana.Procesos.Informes.InformeWeb')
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
                    ->with('porcentPesosEnv', $porcentPesosEnv);


        }






        //INFORME DESCARTE
        public function InformeDescarte($id)
        {


            $procesos           = ManzanaProceso::find($id);
            $embalajes          = ManzanaProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
            $muestras           = ManzanaProcesoDescarte::where('proceso_id', $procesos->id)->get();
            $imagenes           = ManzanaProcesoDescarteImagen::where('proceso_id', $procesos->id)->get();
            $imagenesCount      = ManzanaProcesoDescarteImagen::where('proceso_id', $procesos->id)->count();

            $promExport = ManzanaProcesoDescarte::groupBy('tipo_descarte', 'proceso_id')
                ->where('proceso_id', $procesos->id)
                ->select([
                    DB::raw("AVG(`exportable_porcent`) AS `total_exportable_porcent`"),
                    'tipo_descarte', 'proceso_id'
                ])
                ->orderBy('tipo_descarte')
                ->get();




            return view('Manzana.Procesos.Informes.InformeDescarte')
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


            $procesos           = ManzanaProceso::find($id);
            $embalajeSelect     = ManzanaProcesoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
            $embalajes          = ManzanaProcesoEmbalaje::where('proceso_id', $procesos->id)->get();

            $muestras           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();

            $imagenes           = ManzanaProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
            $imagenesCount      = ManzanaProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();




            //Grafico de Notas
            $MuestrasCount      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

            //Calidad
            $ACalidad           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'A')->count();
            $BCalidad           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'B')->count();
            $CCalidad           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'C')->count();

            //Condición
            $UnoCondicion       = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '1')->count();
            $DosCondicion       = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '2')->count();
            $TresCondicion      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '3')->count();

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
            $SinPLu                      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_plu_porcent');
            $ConPLu                      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('con_plu_porcent');
            $ColorBlanca                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('coloracion_blanca_porcent');
            $ColorRojiza                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('coloracion_rojiza_porcent');
            $Corcho                      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('corcho_porcent');
            $DanoGranizo                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_granizo_porcent');
            $DanoHelada                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_helada_porcent');
            $FaltaColor                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_color_porcent');
            $Deformes                    = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
            $GolpeSol                    = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
            $Infiltracion                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('infiltracion_porcent');
            $Manchas                     = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_porcent');
            $BajoCalibre                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bajo_calibre_porcent');
            $SobreCalibre                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
            $Ramaleo                     = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ramaleo_porcent');
            $Roce                        = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('roce_porcent');
            $RussetPeduncular            = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_peduncular');
            $RussetSuperficial           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_superficial');
            $Venturia                    = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('venturia_porcent');
            $CruceCategoria              = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cruce_categoria_porcent');
            $OtrosCalidad                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
            $SumCondicion                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');


            //RESULTADOS CONDICION
            $BitterPit                      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bitter_pit_porcent');
            $ChanchitoBlanco                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('chanchito_blanco_porcent');
            $CorazonAcuoso                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('corazon_acuoso_porcent');
            $CorazonMohoso                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('corazon_mohoso_porcent');
            $DanoPolilla                    = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_polilla_porcent');
            $DesgarroPeduncular             = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('desgarro_peduncular_porcent');
            $DeshidratacionFruto            = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_fruto_porcent');
            $EscaldadoSuperficial           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('escaldado_superficial_porcent');
            $EscamaSanJose                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('escama_san_jose_porcent');
            $GrietasChecking                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grietas_checking_porcent');
            $GrietasCracking                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grietas_cracking_porcent');
            $GrietasFlecking                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grietas_flecking_porcent');
            $HeridaPeduncular               = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_peduncular_porcent');
            $HeridaAbierta                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_abierta_porcent');
            $HeridaCicatrizada              = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_cicatrizada_porcent');
            $Machucon                       = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucon_porcent');
            $Lenticelosis                   = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('lenticelosis_porcent');
            $PardeamientoInterno            = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pardeamiento_interno_porcent');
            $PartiduraPeduncular            = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_peduncular_porcent');
            $Pudriciones                    = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudriciones_porcent');
            $PulgonLanigero                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pulgon_lanigero_porcent');
            $QuemaduraSol                   = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('quemadura_sol_porcent');
            $ResiduosQuimicos               = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_quimicos_porcent');
            $Sobremadurez                   = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobremadurez_porcent');
            $DanoTijera                     = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_tijera_porcent');
            $OtrosCondicion                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');
            $SumCondicion                   = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_condicion_porcent');







            $ConditionChunk = collect(
                [
                    //CONDICION
                    'Bitter Pit'             => $BitterPit,
                    'Chanchito Blanco'       => $ChanchitoBlanco,
                    'Corazon Acuoso'         => $CorazonAcuoso,
                    'Corazon Mohoso'         => $CorazonMohoso,
                    'Dano Polilla'           => $DanoPolilla,
                    'Desgarro Peduncular'    => $DesgarroPeduncular,
                    'Deshidratacion Fruto'   => $DeshidratacionFruto,
                    'Escaldado Superficial'  => $EscaldadoSuperficial,
                    'Escama San Jose'        => $EscamaSanJose,
                    'Grietas Checking'       => $GrietasChecking,
                    'Grietas Cracking'       => $GrietasCracking,
                    'Grietas Flecking'       => $GrietasFlecking,
                    'Herida Peduncular'      => $HeridaPeduncular,
                    'Herida Abierta'         => $HeridaAbierta,
                    'Herida Cicatrizada'     => $HeridaCicatrizada,
                    'Machucon'               => $Machucon,
                    'Lenticelosis'           => $Lenticelosis,
                    'Pardeamiento Interno'   => $PardeamientoInterno,
                    'Partidura Peduncular'   => $PartiduraPeduncular,
                    'Pudriciones'            => $Pudriciones,
                    'Pulgon Lanigero'        => $PulgonLanigero,
                    'Quemadura de Sol'       => $QuemaduraSol,
                    'Residuos Quimicos'      => $ResiduosQuimicos,
                    'Sobremadurez'           => $Sobremadurez,
                    'Dano Tijera'            => $DanoTijera,
                    'Otros Condicion'        => $OtrosCondicion,

                ]
                );



                $QualityChunk = collect(
                [
                    //CALIDAD
                    'Coloracion Blanca'      => $ColorBlanca,
                    'Coloracion Rojiza'      => $ColorRojiza,
                    'Corcho'                 => $Corcho,
                    'Dano por Granizo'       => $DanoGranizo,
                    'Dano por Helada'        => $DanoHelada,
                    'Falta de Color'         => $FaltaColor,
                    'Manchas'                => $Manchas,
                    'Deformes'               => $Deformes,
                    'Golpe de Sol'           => $GolpeSol,
                    'Infiltracion'           => $Infiltracion,
                    'Bajo Calibre'           => $BajoCalibre,
                    'Sobre Calibre'          => $SobreCalibre,
                    'Ramaleo'                => $Ramaleo,
                    'Roce'                   => $Roce,
                    'Russet Peduncular'      => $RussetPeduncular,
                    'Russet Superficial'     => $RussetSuperficial,
                    'Venturia'               => $Venturia,
                    'Cruce de Categoria'     => $CruceCategoria,
                    'Otros Calidad'          => $OtrosCalidad,
                ]
                );

                //Suma Calidad
                $SumaDefectosCalidad = $ColorBlanca+$ColorRojiza+$Corcho+$DanoGranizo+$DanoHelada+$FaltaColor+$Manchas+$Deformes+$GolpeSol+$Infiltracion+$BajoCalibre+
                $SobreCalibre+$Ramaleo+$Roce+$RussetPeduncular+$RussetSuperficial+$Venturia+$CruceCategoria+$OtrosCalidad;

                //Suma Condicion
                $SumaDefectosCondicion = $BitterPit+$ChanchitoBlanco+$CorazonAcuoso+$CorazonMohoso+$DanoPolilla+$DesgarroPeduncular+$DeshidratacionFruto+
                $EscaldadoSuperficial+$EscamaSanJose+$GrietasChecking+$GrietasCracking+$GrietasFlecking+$HeridaPeduncular+$HeridaAbierta+$HeridaCicatrizada+
                $Machucon+$Lenticelosis+$PardeamientoInterno+$PartiduraPeduncular+$Pudriciones+$PulgonLanigero+$QuemaduraSol+$ResiduosQuimicos+$Sobremadurez+
                $DanoTijera+$OtrosCondicion;




                $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
                $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

                $CalidadDefectos         = $QualityChunk->sortDesc()->all();
                $CondicionDefectos       = $ConditionChunk->sortDesc()->all();


                //BRIX
                $BrixMin      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '!=', NULL)->min('brix');
                $BrixMax      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '!=', NULL)->max('brix');

                $BrixAvgMin   = collect($BrixMin)->min();
                $BrixAvgMax   = collect($BrixMax)->max();
                $BrixAvg      = collect([$BrixAvgMin, $BrixAvgMax])->avg();


                    //PSI
                    $PSIMin      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('psi_min', '>', 0)->avg('psi_min');
                    $PSIMax      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('psi_max', '>', 0)->avg('psi_max');
                    $PSIAvg      = collect([$PSIMin, $PSIMax])->avg();


                    $pesosEnvasesCount  = ManzanaProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
                    $pesosEnvases       = ManzanaProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
                    $porcentPesosEnv    = ManzanaProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('aceptado_porcent');






                 $pdf = PDF::loadView('Manzana.Procesos.Informes.PDFInforme',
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
                 ));

                 $pdf->set_option('isRemoteEnabled', true);
                 $pdf->set_option('defaultFont', 'sans-serif');
                //  $pdf->setPaper('LETTER', 'landscape');


                 return $pdf->stream('Informe de Procesos.Pdf');



        }




}
