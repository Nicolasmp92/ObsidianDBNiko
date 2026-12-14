<?php

namespace App\Http\Controllers\Dagen\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Dagen\Procesos\DagenProceso;
use App\Models\Dagen\Procesos\DagenProcesoDescarte;
use App\Models\Dagen\Procesos\DagenProcesoDescarteImagen;
use App\Models\Dagen\Procesos\DagenProcesoEmbalaje;
use App\Models\Dagen\Procesos\DagenProcesoImagen;
use App\Models\Dagen\Procesos\DagenProcesoMuestra;
use App\Models\Dagen\Procesos\DagenProcesoPesoEnvases;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;




class ProcesosDagenInformeController extends Controller
{


     //INFORME WEB
     public function InformeWeb($id, $muestra)
     {


         $procesos           = DagenProceso::find($id);
         $embalajeSelect     = DagenProcesoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
         $embalajes          = DagenProcesoEmbalaje::where('proceso_id', $procesos->id)->get();

         $muestras           = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();

         $imagenes           = DagenProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
         $imagenesCount      = DagenProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();




         //Grafico de Notas
         $MuestrasCount      = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

         //Calidad
         $ACalidad           = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'A')->count();
         $BCalidad           = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'B')->count();
         $CCalidad           = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'C')->count();

         //Condición
         $UnoCondicion       = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '1')->count();
         $DosCondicion       = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '2')->count();
         $TresCondicion      = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '3')->count();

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
        $SinPLU                    = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_plu_porcent');
        $ConPLU                    = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('con_plu_porcent');
        $FondoVerde                = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fondo_verde_porcent');
        $CuerudoSevero             = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cuerudo_severo_porcent');
        $FaltaCubrimiento          = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_cubrimiento_porcent');
        $Deformes                  = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
        $FrutosDobles              = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dobles_porcent');
        $Manchas                   = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_porcent');
        $Roce                      = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('roce_porcent');
        $GolpeSol                  = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
        $Russet                    = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_porcent');
        $HeridasCicatrizadas       = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_cicatrizadas_porcent');
        $BajoCalibre               = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bajo_calibre_porcent');
        $SobreCalibre              = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
        $CajasBajoPeso             = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cajas_bajo_peso_porcent');
        $OtrosCalidad              = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
        $SumCalidad                = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');


        //RESULTADOS CONDICION
        $AusenciaPedunculo         = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ausencia_pedunculo_porcent');
        $Deshidratacion            = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_porcent');
        $DesgarroPeduncular        = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('desgarro_peduncular_porcent');
        $FrutosBlandos             = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fruta_blanda_porcent');
        $Sobremadurez              = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobremadurez_porcent');
        $GomaExterna               = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('goma_externa_porcent');
        $GrietaCrecimiento         = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grieta_crecimiento_porcent');
        $HeridasAbiertas           = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_abierta_porcent');
        $Machucones                = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucones_porcent');
        $Partiduras                = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_porcent');
        $SuturaAbierta             = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sutura_abierta_porcent');
        $Pudriciones               = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudriciones_porcent');
        $ResiduosQuimicos          = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_quimicos_porcent');
        $DanoInsectos              = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_insectos_porcent');
        $HombrosBlandos            = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('hombros_blandos_porcent');
        $QuemadoSol                = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('quemado_sol_porcent');
        $OtrosCondicion            = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');







         $ConditionChunk = collect(
             [
                 //CONDICION
                 'Ausencia Pedúnculo'       => $AusenciaPedunculo,
                 'Deshidratación'           => $Deshidratacion,
                 'Desgarro Peduncular'      => $DesgarroPeduncular,
                 'Frutos Blandos'           => $FrutosBlandos,
                 'Sobremadurez'             => $Sobremadurez,
                 'Goma Externa'             => $GomaExterna,
                 'Grieta de Crecimiento'    => $GrietaCrecimiento,
                 'Heridas Abiertas'         => $HeridasAbiertas,
                 'Machucones'               => $Machucones,
                 'Partiduras'               => $Partiduras,
                 'Sutura Abierta'           => $SuturaAbierta,
                 'Pudriciones'              => $Pudriciones,
                 'Residuos Quimicos'        => $ResiduosQuimicos,
                 'Daño Insectos'            => $DanoInsectos,
                 'Hombros Blandos'          => $HombrosBlandos,
                 'Quemado de Sol'           => $QuemadoSol,
                 'Otros Condicion'          => $OtrosCondicion,

             ]
             );



             $QualityChunk = collect(
             [
                //CALIDAD
                'Fondo Verde'            => $FondoVerde,
                'Cuerudo Severo'         => $CuerudoSevero,
                'Falta de Cubrimiento'   => $FaltaCubrimiento,
                'Deformes'               => $Deformes,
                'Frutos Dobles'          => $FrutosDobles,
                'Manchas'                => $Manchas,
                'Roce'                   => $Roce,
                'Golpe de Sol'           => $GolpeSol,
                'Russet'                 => $Russet,
                'Heridas Cicatrizadas'   => $HeridasCicatrizadas,
                'Bajo Calibre'           => $BajoCalibre,
                'Sobre Calibre'          => $SobreCalibre,
                'Cajas Bajo Peso'        => $CajasBajoPeso,
                'Otros Calidad'          => $OtrosCalidad,
             ]
             );

             //Suma Calidad
             $SumaDefectosCalidad = $FondoVerde+$CuerudoSevero+$FaltaCubrimiento+$Deformes+$FrutosDobles+$Manchas+$Roce+$GolpeSol+$Russet+$HeridasCicatrizadas+$BajoCalibre+
             $SobreCalibre+$CajasBajoPeso+$OtrosCalidad;

             //Suma Condicion
             $SumaDefectosCondicion = $AusenciaPedunculo+$Deshidratacion+$DesgarroPeduncular+$FrutosBlandos+$Sobremadurez+$GomaExterna+$GrietaCrecimiento+$HeridasAbiertas+$Machucones+
             $Partiduras+$SuturaAbierta+$Pudriciones+$ResiduosQuimicos+$DanoInsectos+$HombrosBlandos+$QuemadoSol+$OtrosCondicion;



             $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
             $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

             $CalidadDefectos         = $QualityChunk->sortDesc()->all();
             $CondicionDefectos       = $ConditionChunk->sortDesc()->all();


             //BRIX
             $BrixMin      = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '>', 0)->min('brix');
             $BrixMax      = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '>', 0)->max('brix');

             $BrixAvgMin   = collect($BrixMin)->min();
             $BrixAvgMax   = collect($BrixMax)->max();
             $BrixAvg      = collect([$BrixAvgMin, $BrixAvgMax])->avg();


            $pesosEnvasesCount  = DagenProcesoPesoEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
            $pesosEnvases       = DagenProcesoPesoEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
            $porcentPesosEnv    = DagenProcesoPesoEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('aceptado_porcent');




             return view('Dagen.Procesos.Informes.InformeWeb')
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
                 //Defectos
                 ->with('Pudriciones', $Pudriciones)
                 ->with('HeridasAbiertas', $HeridasAbiertas)
                 ->with('SinPLU', $SinPLU)
                 ->with('ConPLU', $ConPLU)
                 //Pesos Envases
                 ->with('pesosEnvasesCount', $pesosEnvasesCount)
                 ->with('pesosEnvases', $pesosEnvases)
                 ->with('porcentPesosEnv', $porcentPesosEnv);


     }






     //INFORME DESCARTE
     public function InformeDescarte($id)
     {


         $procesos           = DagenProceso::find($id);
         $embalajes          = DagenProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
         $muestras           = DagenProcesoDescarte::where('proceso_id', $procesos->id)->get();
         $imagenes           = DagenProcesoDescarteImagen::where('proceso_id', $procesos->id)->get();
         $imagenesCount      = DagenProcesoDescarteImagen::where('proceso_id', $procesos->id)->count();

         $promExport = DagenProcesoDescarte::groupBy('tipo_descarte', 'proceso_id')
             ->where('proceso_id', $procesos->id)
             ->select([
                 DB::raw("AVG(`exportable_porcent`) AS `total_exportable_porcent`"),
                 'tipo_descarte', 'proceso_id'
             ])
             ->orderBy('tipo_descarte')
             ->get();




         return view('Dagen.Procesos.Informes.InformeDescarte')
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


         $procesos           = DagenProceso::find($id);
         $embalajeSelect     = DagenProcesoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
         $embalajes          = DagenProcesoEmbalaje::where('proceso_id', $procesos->id)->get();

         $muestras           = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();

         $imagenes           = DagenProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
         $imagenesCount      = DagenProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();




         //Grafico de Notas
         $MuestrasCount      = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

         //Calidad
         $ACalidad           = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'A')->count();
         $BCalidad           = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'B')->count();
         $CCalidad           = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'C')->count();

         //Condición
         $UnoCondicion       = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '1')->count();
         $DosCondicion       = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '2')->count();
         $TresCondicion      = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '3')->count();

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
        $SinPLU                    = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_plu_porcent');
        $ConPLU                    = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('con_plu_porcent');
        $FondoVerde                = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fondo_verde_porcent');
        $CuerudoSevero             = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cuerudo_severo_porcent');
        $FaltaCubrimiento          = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_cubrimiento_porcent');
        $Deformes                  = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
        $FrutosDobles              = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dobles_porcent');
        $Manchas                   = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_porcent');
        $Roce                      = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('roce_porcent');
        $GolpeSol                  = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
        $Russet                    = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_porcent');
        $HeridasCicatrizadas       = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_cicatrizadas_porcent');
        $BajoCalibre               = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bajo_calibre_porcent');
        $SobreCalibre              = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
        $CajasBajoPeso             = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cajas_bajo_peso_porcent');
        $OtrosCalidad              = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
        $SumCalidad                = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');


        //RESULTADOS CONDICION
        $AusenciaPedunculo         = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ausencia_pedunculo_porcent');
        $Deshidratacion            = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_porcent');
        $DesgarroPeduncular        = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('desgarro_peduncular_porcent');
        $FrutosBlandos             = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fruta_blanda_porcent');
        $Sobremadurez              = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobremadurez_porcent');
        $GomaExterna               = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('goma_externa_porcent');
        $GrietaCrecimiento         = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grieta_crecimiento_porcent');
        $HeridasAbiertas           = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_abierta_porcent');
        $Machucones                = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucones_porcent');
        $Partiduras                = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_porcent');
        $SuturaAbierta             = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sutura_abierta_porcent');
        $Pudriciones               = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudriciones_porcent');
        $ResiduosQuimicos          = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_quimicos_porcent');
        $DanoInsectos              = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_insectos_porcent');
        $HombrosBlandos            = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('hombros_blandos_porcent');
        $QuemadoSol                = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('quemado_sol_porcent');
        $OtrosCondicion            = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');







         $ConditionChunk = collect(
             [
                 //CONDICION
                 'Ausencia Pedúnculo'       => $AusenciaPedunculo,
                 'Deshidratación'           => $Deshidratacion,
                 'Desgarro Peduncular'      => $DesgarroPeduncular,
                 'Frutos Blandos'           => $FrutosBlandos,
                 'Sobremadurez'             => $Sobremadurez,
                 'Goma Externa'             => $GomaExterna,
                 'Grieta de Crecimiento'    => $GrietaCrecimiento,
                 'Heridas Abiertas'         => $HeridasAbiertas,
                 'Machucones'               => $Machucones,
                 'Partiduras'               => $Partiduras,
                 'Sutura Abierta'           => $SuturaAbierta,
                 'Pudriciones'              => $Pudriciones,
                 'Residuos Quimicos'        => $ResiduosQuimicos,
                 'Daño Insectos'            => $DanoInsectos,
                 'Hombros Blandos'          => $HombrosBlandos,
                 'Quemado de Sol'           => $QuemadoSol,
                 'Otros Condicion'          => $OtrosCondicion,

             ]
             );



             $QualityChunk = collect(
             [
                //CALIDAD
                'Fondo Verde'            => $FondoVerde,
                'Cuerudo Severo'         => $CuerudoSevero,
                'Falta de Cubrimiento'   => $FaltaCubrimiento,
                'Deformes'               => $Deformes,
                'Frutos Dobles'          => $FrutosDobles,
                'Manchas'                => $Manchas,
                'Roce'                   => $Roce,
                'Golpe de Sol'           => $GolpeSol,
                'Russet'                 => $Russet,
                'Heridas Cicatrizadas'   => $HeridasCicatrizadas,
                'Bajo Calibre'           => $BajoCalibre,
                'Sobre Calibre'          => $SobreCalibre,
                'Cajas Bajo Peso'        => $CajasBajoPeso,
                'Otros Calidad'          => $OtrosCalidad,
             ]
             );

             //Suma Calidad
             $SumaDefectosCalidad = $FondoVerde+$CuerudoSevero+$FaltaCubrimiento+$Deformes+$FrutosDobles+$Manchas+$Roce+$GolpeSol+$Russet+$HeridasCicatrizadas+$BajoCalibre+
             $SobreCalibre+$CajasBajoPeso+$OtrosCalidad;

             //Suma Condicion
             $SumaDefectosCondicion = $AusenciaPedunculo+$Deshidratacion+$DesgarroPeduncular+$FrutosBlandos+$Sobremadurez+$GomaExterna+$GrietaCrecimiento+$HeridasAbiertas+$Machucones+
             $Partiduras+$SuturaAbierta+$Pudriciones+$ResiduosQuimicos+$DanoInsectos+$HombrosBlandos+$QuemadoSol+$OtrosCondicion;



             $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
             $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

             $CalidadDefectos         = $QualityChunk->sortDesc()->all();
             $CondicionDefectos       = $ConditionChunk->sortDesc()->all();


             //BRIX
             $BrixMin      = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '>', 0)->min('brix');
             $BrixMax      = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('brix', '>', 0)->max('brix');

             $BrixAvgMin   = collect($BrixMin)->min();
             $BrixAvgMax   = collect($BrixMax)->max();
             $BrixAvg      = collect([$BrixAvgMin, $BrixAvgMax])->avg();


            $pesosEnvasesCount  = DagenProcesoPesoEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
            $pesosEnvases       = DagenProcesoPesoEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
            $porcentPesosEnv    = DagenProcesoPesoEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('aceptado_porcent');






              $pdf = PDF::loadView('Dagen.Procesos.Informes.PDFInforme',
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
                'HeridasAbiertas',
                'SinPLU',
                'ConPLU',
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
