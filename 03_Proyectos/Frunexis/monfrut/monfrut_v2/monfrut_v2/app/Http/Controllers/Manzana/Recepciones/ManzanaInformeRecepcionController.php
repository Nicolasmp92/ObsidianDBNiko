<?php

namespace App\Http\Controllers\Manzana\Recepciones;

use App\Exports\Manzanas\Recepciones\FirmezasRecepcionInformeExport;
use App\Http\Controllers\Controller;
use App\Models\Exportadoras\ExportadoraCalibre;
use App\Models\Manzana\Recepciones\ManzanaRecepcion;
use App\Models\Manzana\Recepciones\ManzanaRecepcionCalibre;
use App\Models\Manzana\Recepciones\ManzanaRecepcionFirmeza;
use App\Models\Manzana\Recepciones\ManzanaRecepcionImagen;
use App\Models\Manzana\Recepciones\ManzanaRecepcionMuestra;
use App\Models\Manzana\Recepciones\ManzanaRecepcionTemperatura;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;




class ManzanaInformeRecepcionController extends Controller
{



    //INFORME WEB
    public function Informe($url, $muestra)
    {



        $recepciones         = ManzanaRecepcion::where('url', $url)->first();
        $muestraFisrt        = ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestras            = ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
        $imagenes            = ManzanaRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $imagenesCount       = ManzanaRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();

        $firmezas            = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $firmezasCount       = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();

        //Firmezas
        $almidon             = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('almidon', '>', 0)->avg('almidon');
        $PsiMinAvg           = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('firmeza_min', '>', 0)->avg('firmeza_min');
        $PsiMaxAvg           = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('firmeza_max', '>', 0)->avg('firmeza_max');
        $AvgPSI              = collect([$PsiMinAvg, $PsiMaxAvg])->avg();
        $BrixAvg             = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('brix', '>', 0)->avg('brix');
        $maxBrix             = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('brix', '>', 0)->min('brix');
        $minBrix             = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('brix', '>', 0)->max('brix');




        //Muestras Temperaturas
        $TemperaturasSampleCount     = ManzanaRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $TemperaturasIncompletos     = ManzanaRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('temperatura', NULL)->count();
        $TemperaturasGet             = ManzanaRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('temperatura', '>', 0)->get();
        $muestrasTemperaturas        = ManzanaRecepcionTemperatura::groupBy('recepcion_id')
            ->where('temperatura', '>', 0)
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestraFisrt->numero)
            ->select([
                DB::raw("AVG(`temperatura`) AS `avg_temperatura`"),
                DB::raw("MIN(`temperatura`) AS `min_temperatura`"),
                DB::raw("MAX(`temperatura`) AS `max_temperatura`"),
                'recepcion_id'
            ])
            ->get();



        //Calibres
        $calibresCount         = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('peso_fruto', '!=', null)->count();
        $calibresSinPeso       = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('peso_fruto', '=', null)->count();



        //dataCalibres
        $dataCalibres      = [];
        $calibresResult    = ManzanaRecepcionCalibre::groupBy('calibre', 'numero_orden')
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


            $calibresCountFind       = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', $calRes->calibre)->count();

            if($calibresCount > 0){
                $porcentCalibre   = $calibresCountFind*100/$calibresCount;
            } else {
                $porcentCalibre   = 0;
            }

            $dataCalibres['labelCal'][]     = $calRes->calibre;
            $dataCalibres['dataCal'][]      = $porcentCalibre;

        }

        $dataCalibres['dataCalibres'] = json_encode($dataCalibres);













         //NOTA FINAL REPORTE
        //Muestras Calidad
        $ColoracionBlanca        = $muestraFisrt->coloracion_blanca_porcent;
        $ColoracionRojiza        = $muestraFisrt->coloracion_rojiza_porcent;
        $Corcho                  = $muestraFisrt->corcho_porcent;
        $DanoGranizo             = $muestraFisrt->dano_granizo_porcent;
        $DanoHelada              = $muestraFisrt->dano_helada_porcent;
        $FaltaColorCubrimiento   = $muestraFisrt->falta_color_porcent;
        $Deformes                = $muestraFisrt->deformes_porcent;
        $GolpeSolLeve            = $muestraFisrt->golpe_sol_porcent;
        $GolpeSolSevero          = $muestraFisrt->golpe_sol_severo_porcent;
        $Infiltracion            = $muestraFisrt->infiltracion_porcent;
        $Manchas                 = $muestraFisrt->manchas_porcent;
        $Precalibre              = $muestraFisrt->precalibre_porcent;
        $Ramaleo                 = $muestraFisrt->ramaleo_porcent;
        $Roce                    = $muestraFisrt->roce_porcent;
        $RussetPeduncular        = $muestraFisrt->russet_peduncular_porcent;
        $RussetSuperficial       = $muestraFisrt->russet_superficial_porcent;
        $Venturia                = $muestraFisrt->venturia_porcent;
        $OtrosCalidad            = $muestraFisrt->otros_calidad_porcent;


        //Muestras Condición
        $BitterPit               = $muestraFisrt->bitter_pit_porcent;
        $ChanchitoBlanco         = $muestraFisrt->chanchito_blanco_porcent;
        $CorazonAcuoso           = $muestraFisrt->corazon_acuoso_porcent;
        $CorazonMohoso           = $muestraFisrt->corazon_mohoso_porcent;
        $DanoPolillas            = $muestraFisrt->dano_polilla_porcent;
        $DesgarroPeduncular      = $muestraFisrt->desgarro_peduncular_porcent;
        $DeshidratacionFruto     = $muestraFisrt->deshidratacion_fruto_porcent;
        $EscaldadoSuperficial    = $muestraFisrt->escaldado_superficial_porcent;
        $EscamaSanJose           = $muestraFisrt->escama_san_jose_porcent;
        $GrietasChecking         = $muestraFisrt->grietas_checking_porcent;
        $GrietasCracking         = $muestraFisrt->grietas_cracking_porcent;
        $GrietasFlecking         = $muestraFisrt->grietas_flecking_porcent;
        $HeridaPeduncular        = $muestraFisrt->herida_peduncular_porcent;
        $HeridaAbierta           = $muestraFisrt->herida_abierta_porcent;
        $HeridaCicatrizada       = $muestraFisrt->herida_cicatrizada_porcent;
        $Machucones              = $muestraFisrt->machucon_porcent;
        $Lenticelosis            = $muestraFisrt->lenticelosis_porcent;
        $PardeamientoInterno     = $muestraFisrt->pardeamiento_interno_porcent;
        $PartiduraPeduncular     = $muestraFisrt->partidura_peduncular_porcent;
        $Pudriciones             = $muestraFisrt->pudriciones_porcent;
        $PulgonLanigero          = $muestraFisrt->pulgon_lanigero_porcent;
        $QuemaduraSol            = $muestraFisrt->quemadura_sol_porcent;
        $ResiduosQuimicos        = $muestraFisrt->residuos_quimicos_porcent;
        $Sobremadurez            = $muestraFisrt->sobremadurez_porcent;
        $DanoTijeras             = $muestraFisrt->dano_tijera_porcent;
        $PartiduraCalicinal      = $muestraFisrt->partidura_calicinal_porcent;
        $OtrosCondicion          = $muestraFisrt->otros_condicion_porcent;



        $ConditionChunk = collect(
            [
            //Condition
            'Bitter Pit'                 => $BitterPit,
            'Chanchito Blanco'           => $ChanchitoBlanco,
            'Corazon Acuoso'             => $CorazonAcuoso,
            'Corazon Mohoso'             => $CorazonMohoso,
            'Dano por Polillas'          => $DanoPolillas,
            'Desgarro Peduncular'        => $DesgarroPeduncular,
            'Deshidratación de Fruto'    => $DeshidratacionFruto,
            'Escaldado Superficial'      => $EscaldadoSuperficial,
            'Escama de San Jose'         => $EscamaSanJose,
            'Grietas Checking'           => $GrietasChecking,
            'Grietas Cracking'           => $GrietasCracking,
            'Grietas Flecking'           => $GrietasFlecking,
            'Herida Peduncular'          => $HeridaPeduncular,
            'Heridas Abiertas'           => $HeridaAbierta,
            'Heridas Cicatrizadas'       => $HeridaCicatrizada,
            'Machucones'                 => $Machucones,
            'Lenticelosis'               => $Lenticelosis,
            'Pardeamiento Interno'       => $PardeamientoInterno,
            'Partidura Peduncular'       => $PartiduraPeduncular,
            'Pudriciones'                => $Pudriciones,
            'Pulgon Lanigero'            => $PulgonLanigero,
            'Quemadura de Sol'           => $QuemaduraSol,
            'Residuos Quimicos'          => $ResiduosQuimicos,
            'Sobremadurez'               => $Sobremadurez,
            'Dano por Tijeras'           => $DanoTijeras,
            'Partidura Calicinal'        => $PartiduraCalicinal,
            'Otros Condicion'            => $OtrosCondicion,

            ]
            );
            // $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(2);



            $QualityChunk = collect(
            [
            //Calidad
            'Coloracion Blanca'            => $ColoracionBlanca,
            'Coloracion Rojiza'            => $ColoracionRojiza,
            'Corcho'                       => $Corcho,
            'Dano por Granizo'             => $DanoGranizo,
            'Dano por Helada'              => $DanoHelada,
            'Falta de Color Cubrimiento'   => $FaltaColorCubrimiento,
            'Deformes'                     => $Deformes,
            'Golpe de Sol Leve'            => $GolpeSolLeve,
            'Golpe de Sol Severo'          => $GolpeSolSevero,
            'Infiltracion'                 => $Infiltracion,
            'Manchas'                      => $Manchas,
            'Precalibre'                   => $Precalibre,
            'Ramaleo'                      => $Ramaleo,
            'Roce'                         => $Roce,
            'Russet Peduncular'            => $RussetPeduncular,
            'Russet Superficial'           => $RussetSuperficial,
            'Venturia'                     => $Venturia,
            'Otros Calidad'                => $OtrosCalidad,
                ]
            );
            // $QualityCriticalPoints = $QualityChunk->sortDesc()->take(2);


            $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
            $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

            $CalidadDefectos         = $QualityChunk->sortDesc()->all();
            $CondicionDefectos       = $ConditionChunk->sortDesc()->all();

            $SumaDefectosCalidad     = $ColoracionBlanca+$ColoracionRojiza+$Corcho+$DanoGranizo+$DanoHelada+$FaltaColorCubrimiento+$Deformes+$GolpeSolLeve+
            $GolpeSolSevero+$Infiltracion+$Manchas+$Precalibre+$Ramaleo+$Roce+$RussetPeduncular+$RussetSuperficial+$Venturia+$OtrosCalidad;

            $SumaDefectosCondicion   = $BitterPit+$ChanchitoBlanco+$CorazonAcuoso+$CorazonMohoso+$DanoPolillas+$DesgarroPeduncular+$DeshidratacionFruto+
            $EscaldadoSuperficial+$EscamaSanJose+$GrietasChecking+$GrietasCracking+$GrietasFlecking+$HeridaPeduncular+$HeridaAbierta+$HeridaCicatrizada+
            $Machucones+$Lenticelosis+$PardeamientoInterno+$PartiduraPeduncular+$Pudriciones+$PulgonLanigero+$QuemaduraSol+$ResiduosQuimicos+$Sobremadurez+
            $DanoTijeras+$PartiduraCalicinal+$OtrosCondicion;


        //Imagenes
        $imagenes        = ManzanaRecepcionImagen::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $Countimagenes   = ManzanaRecepcionImagen::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();




        return view('Manzana.Recepciones.Informes.Informe', $dataCalibres)
            ->with('recepciones', $recepciones)
            ->with('muestraFisrt', $muestraFisrt)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenesCount', $imagenesCount)
            //Firmezas
            ->with('almidon', $almidon)
            ->with('PsiMinAvg', $PsiMinAvg)
            ->with('PsiMaxAvg', $PsiMaxAvg)
            ->with('AvgPSI', $AvgPSI)
            ->with('BrixAvg', $BrixAvg)
            ->with('firmezasCount', $firmezasCount)
            //Puntos Criticos
            ->with('SumaDefectosCalidad', $SumaDefectosCalidad)
            ->with('SumaDefectosCondicion', $SumaDefectosCondicion)
            ->with('ConditionCriticalPoints', $ConditionCriticalPoints)
            ->with('QualityCriticalPoints', $QualityCriticalPoints)
            ->with('CalidadDefectos', $CalidadDefectos)
            ->with('CondicionDefectos', $CondicionDefectos)
            //Defectos
            ->with('Pudriciones', $Pudriciones)
            //Imagenes
            ->with('imagenes', $imagenes)
            ->with('Countimagenes', $Countimagenes)
            //Brix
            ->with('maxBrix', $maxBrix)
            ->with('minBrix', $minBrix)
            ->with('firmezas', $firmezas)
            //Temperaturas
            ->with('muestrasTemperaturas', $muestrasTemperaturas)
            ->with('TemperaturasGet', $TemperaturasGet)
            //CALIBRES
            ->with('calibresCount', $calibresCount)
            ->with('calibresResult', $calibresResult);


    }












    public function PDFInforme($url, $muestra)
    {

        $recepciones         = ManzanaRecepcion::where('url', $url)->first();
        $muestraFisrt        = ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestras            = ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
        $imagenes            = ManzanaRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $imagenesCount       = ManzanaRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();

        $firmezas            = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $firmezasCount       = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();

        //Firmezas
        $almidon             = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('almidon', '>', 0)->avg('almidon');
        $PsiMinAvg           = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('firmeza_min', '>', 0)->avg('firmeza_min');
        $PsiMaxAvg           = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('firmeza_max', '>', 0)->avg('firmeza_max');
        $AvgPSI              = collect([$PsiMinAvg, $PsiMaxAvg])->avg();
        $BrixAvg             = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('brix', '>', 0)->avg('brix');
        $maxBrix             = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('brix', '>', 0)->min('brix');
        $minBrix             = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('brix', '>', 0)->max('brix');




        //Muestras Temperaturas
        $TemperaturasSampleCount     = ManzanaRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $TemperaturasIncompletos     = ManzanaRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('temperatura', NULL)->count();
        $TemperaturasGet             = ManzanaRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('temperatura', '>', 0)->get();
        $muestrasTemperaturas        = ManzanaRecepcionTemperatura::groupBy('recepcion_id')
            ->where('temperatura', '>', 0)
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestraFisrt->numero)
            ->select([
                DB::raw("AVG(`temperatura`) AS `avg_temperatura`"),
                DB::raw("MIN(`temperatura`) AS `min_temperatura`"),
                DB::raw("MAX(`temperatura`) AS `max_temperatura`"),
                'recepcion_id'
            ])
            ->get();



        //Calibres
        $calibresCount         = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('peso_fruto', '!=', null)->count();
        $calibresSinPeso       = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('peso_fruto', '=', null)->count();



        //dataCalibres
        $dataCalibres      = [];
        $calibresResult    = ManzanaRecepcionCalibre::groupBy('calibre', 'numero_orden')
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


            $calibresCountFind       = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', $calRes->calibre)->count();

            if($calibresCount > 0){
                $porcentCalibre   = $calibresCountFind*100/$calibresCount;
            } else {
                $porcentCalibre   = 0;
            }

            $dataCalibres['labelCal'][]     = $calRes->calibre;
            $dataCalibres['dataCal'][]      = $porcentCalibre;

        }

        $dataCalibres['dataCalibres'] = json_encode($dataCalibres);













         //NOTA FINAL REPORTE
        //Muestras Calidad
        $ColoracionBlanca        = $muestraFisrt->coloracion_blanca_porcent;
        $ColoracionRojiza        = $muestraFisrt->coloracion_rojiza_porcent;
        $Corcho                  = $muestraFisrt->corcho_porcent;
        $DanoGranizo             = $muestraFisrt->dano_granizo_porcent;
        $DanoHelada              = $muestraFisrt->dano_helada_porcent;
        $FaltaColorCubrimiento   = $muestraFisrt->falta_color_porcent;
        $Deformes                = $muestraFisrt->deformes_porcent;
        $GolpeSolLeve            = $muestraFisrt->golpe_sol_porcent;
        $GolpeSolSevero          = $muestraFisrt->golpe_sol_severo_porcent;
        $Infiltracion            = $muestraFisrt->infiltracion_porcent;
        $Manchas                 = $muestraFisrt->manchas_porcent;
        $Precalibre              = $muestraFisrt->precalibre_porcent;
        $Ramaleo                 = $muestraFisrt->ramaleo_porcent;
        $Roce                    = $muestraFisrt->roce_porcent;
        $RussetPeduncular        = $muestraFisrt->russet_peduncular_porcent;
        $RussetSuperficial       = $muestraFisrt->russet_superficial_porcent;
        $Venturia                = $muestraFisrt->venturia_porcent;
        $OtrosCalidad            = $muestraFisrt->otros_calidad_porcent;


        //Muestras Condición
        $BitterPit               = $muestraFisrt->bitter_pit_porcent;
        $ChanchitoBlanco         = $muestraFisrt->chanchito_blanco_porcent;
        $CorazonAcuoso           = $muestraFisrt->corazon_acuoso_porcent;
        $CorazonMohoso           = $muestraFisrt->corazon_mohoso_porcent;
        $DanoPolillas            = $muestraFisrt->dano_polilla_porcent;
        $DesgarroPeduncular      = $muestraFisrt->desgarro_peduncular_porcent;
        $DeshidratacionFruto     = $muestraFisrt->deshidratacion_fruto_porcent;
        $EscaldadoSuperficial    = $muestraFisrt->escaldado_superficial_porcent;
        $EscamaSanJose           = $muestraFisrt->escama_san_jose_porcent;
        $GrietasChecking         = $muestraFisrt->grietas_checking_porcent;
        $GrietasCracking         = $muestraFisrt->grietas_cracking_porcent;
        $GrietasFlecking         = $muestraFisrt->grietas_flecking_porcent;
        $HeridaPeduncular        = $muestraFisrt->herida_peduncular_porcent;
        $HeridaAbierta           = $muestraFisrt->herida_abierta_porcent;
        $HeridaCicatrizada       = $muestraFisrt->herida_cicatrizada_porcent;
        $Machucones              = $muestraFisrt->machucon_porcent;
        $Lenticelosis            = $muestraFisrt->lenticelosis_porcent;
        $PardeamientoInterno     = $muestraFisrt->pardeamiento_interno_porcent;
        $PartiduraPeduncular     = $muestraFisrt->partidura_peduncular_porcent;
        $Pudriciones             = $muestraFisrt->pudriciones_porcent;
        $PulgonLanigero          = $muestraFisrt->pulgon_lanigero_porcent;
        $QuemaduraSol            = $muestraFisrt->quemadura_sol_porcent;
        $ResiduosQuimicos        = $muestraFisrt->residuos_quimicos_porcent;
        $Sobremadurez            = $muestraFisrt->sobremadurez_porcent;
        $DanoTijeras             = $muestraFisrt->dano_tijera_porcent;
        $PartiduraCalicinal      = $muestraFisrt->partidura_calicinal_porcent;
        $OtrosCondicion          = $muestraFisrt->otros_condicion_porcent;



        $ConditionChunk = collect(
            [
            //Condition
            'Bitter Pit'                 => $BitterPit,
            'Chanchito Blanco'           => $ChanchitoBlanco,
            'Corazon Acuoso'             => $CorazonAcuoso,
            'Corazon Mohoso'             => $CorazonMohoso,
            'Dano por Polillas'          => $DanoPolillas,
            'Desgarro Peduncular'        => $DesgarroPeduncular,
            'Deshidratación de Fruto'    => $DeshidratacionFruto,
            'Escaldado Superficial'      => $EscaldadoSuperficial,
            'Escama de San Jose'         => $EscamaSanJose,
            'Grietas Checking'           => $GrietasChecking,
            'Grietas Cracking'           => $GrietasCracking,
            'Grietas Flecking'           => $GrietasFlecking,
            'Herida Peduncular'          => $HeridaPeduncular,
            'Heridas Abiertas'           => $HeridaAbierta,
            'Heridas Cicatrizadas'       => $HeridaCicatrizada,
            'Machucones'                 => $Machucones,
            'Lenticelosis'               => $Lenticelosis,
            'Pardeamiento Interno'       => $PardeamientoInterno,
            'Partidura Peduncular'       => $PartiduraPeduncular,
            'Pudriciones'                => $Pudriciones,
            'Pulgon Lanigero'            => $PulgonLanigero,
            'Quemadura de Sol'           => $QuemaduraSol,
            'Residuos Quimicos'          => $ResiduosQuimicos,
            'Sobremadurez'               => $Sobremadurez,
            'Dano por Tijeras'           => $DanoTijeras,
            'Partidura Calicinal'        => $PartiduraCalicinal,
            'Otros Condicion'            => $OtrosCondicion,

            ]
            );
            // $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(2);



            $QualityChunk = collect(
            [
            //Calidad
            'Coloracion Blanca'            => $ColoracionBlanca,
            'Coloracion Rojiza'            => $ColoracionRojiza,
            'Corcho'                       => $Corcho,
            'Dano por Granizo'             => $DanoGranizo,
            'Dano por Helada'              => $DanoHelada,
            'Falta de Color Cubrimiento'   => $FaltaColorCubrimiento,
            'Deformes'                     => $Deformes,
            'Golpe de Sol Leve'            => $GolpeSolLeve,
            'Golpe de Sol Severo'          => $GolpeSolSevero,
            'Infiltracion'                 => $Infiltracion,
            'Manchas'                      => $Manchas,
            'Precalibre'                   => $Precalibre,
            'Ramaleo'                      => $Ramaleo,
            'Roce'                         => $Roce,
            'Russet Peduncular'            => $RussetPeduncular,
            'Russet Superficial'           => $RussetSuperficial,
            'Venturia'                     => $Venturia,
            'Otros Calidad'                => $OtrosCalidad,
                ]
            );
            // $QualityCriticalPoints = $QualityChunk->sortDesc()->take(2);


            $QualityCriticalPoints = $QualityChunk->sortDesc()->take(4);
            $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(4);

            $CalidadDefectos         = $QualityChunk->sortDesc()->all();
            $CondicionDefectos       = $ConditionChunk->sortDesc()->all();

            $SumaDefectosCalidad     = $ColoracionBlanca+$ColoracionRojiza+$Corcho+$DanoGranizo+$DanoHelada+$FaltaColorCubrimiento+$Deformes+$GolpeSolLeve+
            $GolpeSolSevero+$Infiltracion+$Manchas+$Precalibre+$Ramaleo+$Roce+$RussetPeduncular+$RussetSuperficial+$Venturia+$OtrosCalidad;

            $SumaDefectosCondicion   = $BitterPit+$ChanchitoBlanco+$CorazonAcuoso+$CorazonMohoso+$DanoPolillas+$DesgarroPeduncular+$DeshidratacionFruto+
            $EscaldadoSuperficial+$EscamaSanJose+$GrietasChecking+$GrietasCracking+$GrietasFlecking+$HeridaPeduncular+$HeridaAbierta+$HeridaCicatrizada+
            $Machucones+$Lenticelosis+$PardeamientoInterno+$PartiduraPeduncular+$Pudriciones+$PulgonLanigero+$QuemaduraSol+$ResiduosQuimicos+$Sobremadurez+
            $DanoTijeras+$PartiduraCalicinal+$OtrosCondicion;


        //Imagenes
        $imagenes        = ManzanaRecepcionImagen::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $Countimagenes   = ManzanaRecepcionImagen::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();

        $fecha           = Carbon::now();






        $pdf = PDF::loadView('Manzana.Recepciones.Informes.PDFInforme',
              compact(
                'fecha',
                'recepciones',
                'muestraFisrt',
                'muestras',
                'imagenes',
                'imagenesCount',
                //Firmezas
                'almidon',
                'PsiMinAvg',
                'PsiMaxAvg',
                'AvgPSI',
                'BrixAvg',
                'firmezasCount',
                //Puntos Criticos
                'SumaDefectosCalidad',
                'SumaDefectosCondicion',
                'ConditionCriticalPoints',
                'QualityCriticalPoints',
                'CalidadDefectos',
                'CondicionDefectos',
                //Defectos
                'Pudriciones',
                //Imagenes
                'imagenes',
                'Countimagenes',
                //Brix
                'maxBrix',
                'minBrix',
                'firmezas',
                //Temperaturas
                'muestrasTemperaturas',
                'TemperaturasGet',
                //CALIBRES
                'calibresCount',
                'calibresResult',
              ));

              $pdf->set_option('isRemoteEnabled', true);
              $pdf->set_option('defaultFont', 'sans-serif');
             //  $pdf->setPaper('LETTER', 'landscape');


              return $pdf->stream('Informe de Recepciones'.' '.$recepciones->especie.'.pdf');


    }















    //EXPORTAR FIRMEZAS INFORME
    public function FirmezaExportExcel($id, $muestra)
    {

        return Excel::download(new FirmezasRecepcionInformeExport($id, $muestra), 'Firmezas - QC MANAGER.xlsx');

    }














}
