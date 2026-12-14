<?php

namespace App\Http\Controllers\Carozos\Recepciones;

use App\Exports\Carozos\Recepciones\FirmezasRecepcionInformeExport;
use App\Http\Controllers\Controller;
use App\Models\Carozos\Recepciones\CarozosRecepcion;
use App\Models\Carozos\Recepciones\CarozosRecepcionCalibre;
use App\Models\Carozos\Recepciones\CarozosRecepcionFirmeza;
use App\Models\Carozos\Recepciones\CarozosRecepcionImagen;
use App\Models\Carozos\Recepciones\CarozosRecepcionMuestra;
use App\Models\Carozos\Recepciones\CarozosRecepcionTemperatura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;




class CarozosInformeRecepcionController extends Controller
{


     //INFORME WEB
     public function Informe($id, $muestra)
     {



         $recepciones         = CarozosRecepcion::find($id);
         $muestraFisrt        = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
         $muestras            = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
         $imagenes            = CarozosRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
         $imagenesCount       = CarozosRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();



         $calibresCount         = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('peso_fruto', '>', 0)->count();


        //dataCalibres
        $dataCalibres      = [];
        $calibresResult    = CarozosRecepcionCalibre::groupBy('calibre', 'numero_orden')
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


            $calibresCountFind       = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', $calRes->calibre)->count();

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
        $firmezasCount         = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->count();
        $firmezasGet           = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->get();
        $colorCubrimiento      = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('color_cubrimiento');
        $colorFondo            = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('color_fondo');
        $FirmezaHombros        = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('firmeza_hombros');
        $Mejilla_1             = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('mejilla_1');
        $Mejilla_2             = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('mejilla_2');
        $FirmezaPunta          = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('firmeza_punta');
        $FirmezaSutura         = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('firmeza_sutura');
        $BrixAvg               = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('brix');



        //Brix
        $avgBrix            = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('brix');
        $BrixList           = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->select('brix')->get();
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
        //Muestras Firmezas
        $TemperaturasSampleCount     = CarozosRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $TemperaturasIncompletos     = CarozosRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('temperatura', NULL)->count();
        $muestrasTemperaturas        = CarozosRecepcionTemperatura::groupBy('recepcion_id')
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
         $FaltaColor                    = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('falta_cubrimiento_porcent');
         $Deformes                      = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deformes_porcent');
         $Manchas                       = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('manchas_porcent');
         $GolpeSol                      = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('golpe_sol_porcent');
         $Russet                        = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('russet_porcent');
         $Precalibre                    = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('precalibre_porcent');
         $Roce                          = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('roce_porcent');
         $FondoVerde                    = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('fondo_verde_porcent');
         $Virosis                       = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('virosis_porcent');
         $GomaExterna                   = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('goma_externa_porcent');
         $Inking                        = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('inking_porcent');
         $Ramaleo                       = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('ramaleo_porcent');
         $OtrosCalidad                  = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_calidad_porcent');
         $SumCalidad                    = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sum_calidad_porcent');




        //Muestras Condición
         $ChanchitoBlanco               = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('chanchito_blanco_porcent');
         $DanoPolilla                   = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_polilla_porcent');
         $Deshidratacion                = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deshidratacion_porcent');
         $Escamas                       = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('escamas_porcent');
         $HeridasAbiertas               = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('heridas_porcent');
         $HeridasCicatrizadas           = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('heridas_cicatrizadas_porcent');
         $Machucones                    = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('machucones_porcent');
         $Pudricion                     = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('pudricion_porcent');
         $Residuos                      = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('residuos_productos_porcent');
         $FrutaBlanda                   = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('fruta_blanda_porcent');
         $DesgarroPeduncular            = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('desgarro_peduncular_porcent');
         $QuemaduraSol                  = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('quemadura_sol_porcent');
         $CarozoPartido                 = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('carozo_partido_porcent');
         $GrietaCrecimiento             = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('grieta_crecimiento_porcent');
         $DanoTrips                     = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_trips_porcent');
         $HombrosBlandos                = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('hombros_blandos_porcent');
         $PuntaBlanda                   = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('punta_blanda_porcent');
         $SuturaAbierta                 = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sutura_abierta_porcent');
         $DanoMecanico                  = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_mecanico_porcent');
         $OtrosCondicion                = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_condicion_porcent');
         $SumCondicion                  = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sum_condicion_porcent');






         $ConditionChunk = collect(
             [
             //Condition
             'Chanchito Blanco'       => $ChanchitoBlanco,
             'Daño por Polillas'      => $DanoPolilla,
             'Deshidratación'         => $Deshidratacion,
             'Escamas'                => $Escamas,
             'Heridas Abiertas'       => $HeridasAbiertas,
             'Heridas Cicatrizadas'   => $HeridasCicatrizadas,
             'Machucones'             => $Machucones,
             'Pudrición'              => $Pudricion,
             'Residuos'               => $Residuos,
             'Fruta Blanda'           => $FrutaBlanda,
             'Desgarro Peduncular'    => $DesgarroPeduncular,
             'Quemadura de Sol'       => $QuemaduraSol,
             'Carozo Partido'         => $CarozoPartido,
             'Grieta de Crecimiento'  => $GrietaCrecimiento,
             'Dano por Trips'         => $DanoTrips,
             'Hombros Blandos'        => $HombrosBlandos,
             'Punta Blanda'           => $PuntaBlanda,
             'Sutura Abierta'         => $SuturaAbierta,
             'Daño Mecánico'          => $DanoMecanico,
             'Otros Condicion'        => $OtrosCondicion,

             ]
             );



             $QualityChunk = collect(
             [
                 //Calidad
                 'Falta de Color'     => $FaltaColor,
                 'Deformes'           => $Deformes,
                 'Manchas'            => $Manchas,
                 'Golpe de Sol'       => $GolpeSol,
                 'Russet'             => $Russet,
                 'Precalibre'         => $Precalibre,
                 'Roce'               => $Roce,
                 'Fondo Verde'        => $FondoVerde,
                 'Virosis'            => $Virosis,
                 'Goma Externa'       => $GomaExterna,
                 'Inking'             => $Inking,
                 'Ramaleo'            => $Ramaleo,
                 'Otros Calidad'      => $OtrosCalidad,
                 ]
             );



             $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
             $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

             $CalidadDefectos         = $QualityChunk->sortDesc()->all();
             $CondicionDefectos       = $ConditionChunk->sortDesc()->all();

             $SumaDefectosCalidad     = $FaltaColor+$Deformes+$Manchas+$GolpeSol+$Russet+$Precalibre+$Roce+$FondoVerde+$Virosis+$GomaExterna+$Inking+$Ramaleo+$OtrosCalidad;

             $SumaDefectosCondicion   = $ChanchitoBlanco+$DanoPolilla+$Deshidratacion+$Escamas+$HeridasAbiertas+$HeridasCicatrizadas+$Machucones+$Pudricion+$Residuos+
             $FrutaBlanda+$DesgarroPeduncular+$QuemaduraSol+$CarozoPartido+$GrietaCrecimiento+$DanoTrips+$HombrosBlandos+$PuntaBlanda+$SuturaAbierta+$DanoMecanico+$OtrosCondicion;







         return view('Carozos.Recepciones.Informes.Informe', $dataCalibres)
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
             ->with('FirmezaHombros', $FirmezaHombros)
             ->with('Mejilla_1', $Mejilla_1)
             ->with('Mejilla_2', $Mejilla_2)
             ->with('FirmezaPunta', $FirmezaPunta)
             ->with('FirmezaSutura', $FirmezaSutura)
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



        $recepciones         = CarozosRecepcion::find($id);
         $muestraFisrt        = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
         $muestras            = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
         $imagenes            = CarozosRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
         $imagenesCount       = CarozosRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();



         $calibresCount         = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('peso_fruto', '>', 0)->count();


        //dataCalibres
        $dataCalibres      = [];
        $calibresResult    = CarozosRecepcionCalibre::groupBy('calibre', 'numero_orden')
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


            $calibresCountFind       = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', $calRes->calibre)->count();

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
        $firmezasCount         = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->count();
        $firmezasGet           = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->get();
        $colorCubrimiento      = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('color_cubrimiento');
        $colorFondo            = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('color_fondo');
        $FirmezaHombros        = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('firmeza_hombros');
        $Mejilla_1             = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('mejilla_1');
        $Mejilla_2             = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('mejilla_2');
        $FirmezaPunta          = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('firmeza_punta');
        $FirmezaSutura         = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('firmeza_sutura');
        $BrixAvg               = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('brix');



        //Brix
        $avgBrix            = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('brix');
        $BrixList           = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->select('brix')->get();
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
        //Muestras Firmezas
        $TemperaturasSampleCount     = CarozosRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $TemperaturasIncompletos     = CarozosRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('temperatura', NULL)->count();
        $muestrasTemperaturas        = CarozosRecepcionTemperatura::groupBy('recepcion_id')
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
         $FaltaColor                    = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('falta_cubrimiento_porcent');
         $Deformes                      = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deformes_porcent');
         $Manchas                       = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('manchas_porcent');
         $GolpeSol                      = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('golpe_sol_porcent');
         $Russet                        = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('russet_porcent');
         $Precalibre                    = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('precalibre_porcent');
         $Roce                          = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('roce_porcent');
         $FondoVerde                    = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('fondo_verde_porcent');
         $Virosis                       = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('virosis_porcent');
         $GomaExterna                   = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('goma_externa_porcent');
         $Inking                        = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('inking_porcent');
         $Ramaleo                       = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('ramaleo_porcent');
         $OtrosCalidad                  = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_calidad_porcent');
         $SumCalidad                    = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sum_calidad_porcent');




        //Muestras Condición
         $ChanchitoBlanco               = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('chanchito_blanco_porcent');
         $DanoPolilla                   = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_polilla_porcent');
         $Deshidratacion                = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('deshidratacion_porcent');
         $Escamas                       = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('escamas_porcent');
         $HeridasAbiertas               = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('heridas_porcent');
         $HeridasCicatrizadas           = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('heridas_cicatrizadas_porcent');
         $Machucones                    = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('machucones_porcent');
         $Pudricion                     = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('pudricion_porcent');
         $Residuos                      = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('residuos_productos_porcent');
         $FrutaBlanda                   = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('fruta_blanda_porcent');
         $DesgarroPeduncular            = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('desgarro_peduncular_porcent');
         $QuemaduraSol                  = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('quemadura_sol_porcent');
         $CarozoPartido                 = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('carozo_partido_porcent');
         $GrietaCrecimiento             = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('grieta_crecimiento_porcent');
         $DanoTrips                     = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_trips_porcent');
         $HombrosBlandos                = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('hombros_blandos_porcent');
         $PuntaBlanda                   = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('punta_blanda_porcent');
         $SuturaAbierta                 = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sutura_abierta_porcent');
         $DanoMecanico                  = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_mecanico_porcent');
         $OtrosCondicion                = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_condicion_porcent');
         $SumCondicion                  = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('sum_condicion_porcent');






         $ConditionChunk = collect(
             [
             //Condition
             'Chanchito Blanco'       => $ChanchitoBlanco,
             'Daño por Polillas'      => $DanoPolilla,
             'Deshidratación'         => $Deshidratacion,
             'Escamas'                => $Escamas,
             'Heridas Abiertas'       => $HeridasAbiertas,
             'Heridas Cicatrizadas'   => $HeridasCicatrizadas,
             'Machucones'             => $Machucones,
             'Pudrición'              => $Pudricion,
             'Residuos'               => $Residuos,
             'Fruta Blanda'           => $FrutaBlanda,
             'Desgarro Peduncular'    => $DesgarroPeduncular,
             'Quemadura de Sol'       => $QuemaduraSol,
             'Carozo Partido'         => $CarozoPartido,
             'Grieta de Crecimiento'  => $GrietaCrecimiento,
             'Dano por Trips'         => $DanoTrips,
             'Hombros Blandos'        => $HombrosBlandos,
             'Punta Blanda'           => $PuntaBlanda,
             'Sutura Abierta'         => $SuturaAbierta,
             'Daño Mecánico'          => $DanoMecanico,
             'Otros Condicion'        => $OtrosCondicion,

             ]
             );



             $QualityChunk = collect(
             [
                 //Calidad
                 'Falta de Color'     => $FaltaColor,
                 'Deformes'           => $Deformes,
                 'Manchas'            => $Manchas,
                 'Golpe de Sol'       => $GolpeSol,
                 'Russet'             => $Russet,
                 'Precalibre'         => $Precalibre,
                 'Roce'               => $Roce,
                 'Fondo Verde'        => $FondoVerde,
                 'Virosis'            => $Virosis,
                 'Goma Externa'       => $GomaExterna,
                 'Inking'             => $Inking,
                 'Ramaleo'            => $Ramaleo,
                 'Otros Calidad'      => $OtrosCalidad,
                 ]
             );



             $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
             $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

             $CalidadDefectos         = $QualityChunk->sortDesc()->all();
             $CondicionDefectos       = $ConditionChunk->sortDesc()->all();

             $SumaDefectosCalidad     = $FaltaColor+$Deformes+$Manchas+$GolpeSol+$Russet+$Precalibre+$Roce+$FondoVerde+$Virosis+$GomaExterna+$Inking+$Ramaleo+$OtrosCalidad;

             $SumaDefectosCondicion   = $ChanchitoBlanco+$DanoPolilla+$Deshidratacion+$Escamas+$HeridasAbiertas+$HeridasCicatrizadas+$Machucones+$Pudricion+$Residuos+
             $FrutaBlanda+$DesgarroPeduncular+$QuemaduraSol+$CarozoPartido+$GrietaCrecimiento+$DanoTrips+$HombrosBlandos+$PuntaBlanda+$SuturaAbierta+$DanoMecanico+$OtrosCondicion;






        $pdf = PDF::loadView('Carozos.Recepciones.Informes.PDFInforme',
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
        'FirmezaHombros',
        'Mejilla_1',
        'Mejilla_2',
        'FirmezaPunta',
        'FirmezaSutura',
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
