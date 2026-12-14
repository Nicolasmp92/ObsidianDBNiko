<?php

namespace App\Http\Controllers\Manzana\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Manzana\Procesos\ManzanaProceso;
use App\Models\Manzana\Procesos\ManzanaProcesoEmbalaje;
use App\Models\Manzana\Procesos\ManzanaProcesoMuestra;
use Illuminate\Http\Request;
use Illuminate\Support\Str;



class ManzanasMuestrasController extends Controller
{



    public function __construct()
    {
        $this->middleware('auth');
    }




    //GUARDAR
    public function Save(Request $request, $id)
    {


        $procesos           = ManzanaProceso::find($id);
        $embalajeSelect     = ManzanaProcesoEmbalaje::find($request->embalaje_id);

        //PSI
        $valorPSI_1      = $request->psi_1;
        $valorPSI_2      = $request->psi_2;
        $valoresPSI      = [$valorPSI_1, $valorPSI_2];

        $maxPSIValor    = collect($valoresPSI)->max();
        $minPSIValor    = collect($valoresPSI)->min();

        //PLU
        if($embalajeSelect->posee_plu == 'SI'){

            $ConPLU         = $request->numero_frutos-$request->sin_plu;
            $ConPLUPorcent  = 100-$request->sin_plu_porcent;

        } else {
            $ConPLU         = NULL;
            $ConPLUPorcent  = NULL;
        }


        $muestras  = new ManzanaProcesoMuestra();

        //Info General
        $muestras->temporada                 = $procesos->temporada;
        $muestras->proceso                   = $procesos->proceso;
        $muestras->codigo                    = $procesos->codigo;
        $muestras->exportadora               = $procesos->exportadora;
        $muestras->exportadora_id            = $procesos->exportadora_id;
        $muestras->productor                 = $procesos->productor;
        $muestras->productor_id              = $procesos->productor_id;
        $muestras->campo_id                  = $procesos->campo_id;
        $muestras->campo                     = $procesos->campo;
        $muestras->csg                       = $procesos->csg;
        $muestras->especie                   = $procesos->especie;
        $muestras->especie_id                = $procesos->especie_id;
        $muestras->variedad                  = $procesos->variedad;
        $muestras->variedad_id               = $procesos->variedad_id;
        $muestras->fecha_proceso             = $procesos->fecha_proceso;
        $muestras->planta                    = $procesos->planta;

        //Muestra
        $muestras->lote                               = $request->lote;
        $muestras->hora                               = $request->hora;
        $muestras->calibre                            = $request->calibre;
        $muestras->numero_frutos                      = $request->numero_frutos;
        $muestras->nota_apertura                      = $request->nota_apertura;
        $muestras->nota_embalaje                      = $request->nota_embalaje;
        $muestras->embalaje                           = $request->embalaje;
        $muestras->etiqueta                           = $request->etiqueta;
        $muestras->categoria                          = $request->categoria;
        $muestras->temperatura                        = $request->temperatura;
        $muestras->peso_neto                          = $request->peso_neto;
        $muestras->numero_salida                      = $request->numero_salida;

        //CALIDAD
        $muestras->sin_plu                            = $request->sin_plu;
        $muestras->sin_plu_porcent                    = $request->sin_plu_porcent;
        $muestras->con_plu                            = $ConPLU;
        $muestras->con_plu_porcent                    = $ConPLUPorcent;


        $muestras->coloracion_blanca                  = $request->coloracion_blanca;
        $muestras->coloracion_blanca_porcent          = $request->coloracion_blanca_porcent;
        $muestras->coloracion_rojiza                  = $request->coloracion_rojiza;
        $muestras->coloracion_rojiza_porcent          = $request->coloracion_rojiza_porcent;
        $muestras->corcho                             = $request->corcho;
        $muestras->corcho_porcent                     = $request->corcho_porcent;
        $muestras->dano_granizo                       = $request->dano_granizo;
        $muestras->dano_granizo_porcent               = $request->dano_granizo_porcent;
        $muestras->dano_helada                        = $request->dano_helada;
        $muestras->dano_helada_porcent                = $request->dano_helada_porcent;
        $muestras->falta_color                        = $request->falta_color;
        $muestras->falta_color_porcent                = $request->falta_color_porcent;
        $muestras->deformes                           = $request->deformes;
        $muestras->deformes_porcent                   = $request->deformes_porcent;
        $muestras->golpe_sol                          = $request->golpe_sol;
        $muestras->golpe_sol_porcent                  = $request->golpe_sol_porcent;
        $muestras->infiltracion                       = $request->infiltracion;
        $muestras->infiltracion_porcent               = $request->infiltracion_porcent;
        $muestras->manchas                            = $request->manchas;
        $muestras->manchas_porcent                    = $request->manchas_porcent;
        $muestras->bajo_calibre                       = $request->bajo_calibre;
        $muestras->bajo_calibre_porcent               = $request->bajo_calibre_porcent;
        $muestras->sobre_calibre                      = $request->sobre_calibre;
        $muestras->sobre_calibre_porcent              = $request->sobre_calibre_porcent;
        $muestras->ramaleo                            = $request->ramaleo;
        $muestras->ramaleo_porcent                    = $request->ramaleo_porcent;
        $muestras->roce                               = $request->roce;
        $muestras->roce_porcent                       = $request->roce_porcent;
        $muestras->russet_peduncular                  = $request->russet_peduncular;
        $muestras->russet_peduncular_porcent          = $request->russet_peduncular_porcent;
        $muestras->russet_superficial                 = $request->russet_superficial;
        $muestras->russet_superficial_porcent         = $request->russet_superficial_porcent;
        $muestras->venturia                           = $request->venturia;
        $muestras->venturia_porcent                   = $request->venturia_porcent;
        $muestras->cruce_categoria                    = $request->cruce_categoria;
        $muestras->cruce_categoria_porcent            = $request->cruce_categoria_porcent;
        $muestras->otros_calidad                      = $request->otros_calidad;
        $muestras->otros_calidad_porcent              = $request->otros_calidad_porcent;
        $muestras->sum_calidad                        = $request->sum_calidad;
        $muestras->sum_calidad_porcent                = $request->sum_calidad_porcent;
        $muestras->nota_calidad                       = $request->nota_calidad;


        //CONDICION
        $muestras->bitter_pit                                   = $request->bitter_pit;
        $muestras->bitter_pit_porcent                           = $request->bitter_pit_porcent;
        $muestras->chanchito_blanco                             = $request->chanchito_blanco;
        $muestras->chanchito_blanco_porcent                     = $request->chanchito_blanco_porcent;
        $muestras->corazon_acuoso                               = $request->corazon_acuoso;
        $muestras->corazon_acuoso_porcent                       = $request->corazon_acuoso_porcent;
        $muestras->corazon_mohoso                               = $request->corazon_mohoso;
        $muestras->corazon_mohoso_porcent                       = $request->corazon_mohoso_porcent;
        $muestras->dano_polilla                                 = $request->dano_polilla;
        $muestras->dano_polilla_porcent                         = $request->dano_polilla_porcent;
        $muestras->desgarro_peduncular                          = $request->desgarro_peduncular;
        $muestras->desgarro_peduncular_porcent                  = $request->desgarro_peduncular_porcent;
        $muestras->deshidratacion_fruto                         = $request->deshidratacion_fruto;
        $muestras->deshidratacion_fruto_porcent                 = $request->deshidratacion_fruto_porcent;
        $muestras->escaldado_superficial                        = $request->escaldado_superficial;
        $muestras->escaldado_superficial_porcent                = $request->escaldado_superficial_porcent;
        $muestras->escama_san_jose                              = $request->escama_san_jose;
        $muestras->escama_san_jose_porcent                      = $request->escama_san_jose_porcent;
        $muestras->grietas_checking                             = $request->grietas_checking;
        $muestras->grietas_checking_porcent                     = $request->grietas_checking_porcent;
        $muestras->grietas_cracking                             = $request->grietas_cracking;
        $muestras->grietas_cracking_porcent                     = $request->grietas_cracking_porcent;
        $muestras->grietas_flecking                             = $request->grietas_flecking;
        $muestras->grietas_flecking_porcent                     = $request->grietas_flecking_porcent;
        $muestras->herida_peduncular                            = $request->herida_peduncular;
        $muestras->herida_peduncular_porcent                    = $request->herida_peduncular_porcent;
        $muestras->herida_abierta                               = $request->herida_abierta;
        $muestras->herida_abierta_porcent                       = $request->herida_abierta_porcent;
        $muestras->herida_cicatrizada                           = $request->herida_cicatrizada;
        $muestras->herida_cicatrizada_porcent                   = $request->herida_cicatrizada_porcent;
        $muestras->machucon                                     = $request->machucon;
        $muestras->machucon_porcent                             = $request->machucon_porcent;
        $muestras->lenticelosis                                 = $request->lenticelosis;
        $muestras->lenticelosis_porcent                         = $request->lenticelosis_porcent;
        $muestras->pardeamiento_interno                         = $request->pardeamiento_interno;
        $muestras->pardeamiento_interno_porcent                 = $request->pardeamiento_interno_porcent;
        $muestras->partidura_peduncular                         = $request->partidura_peduncular;
        $muestras->partidura_peduncular_porcent                 = $request->partidura_peduncular_porcent;
        $muestras->pudriciones                                  = $request->pudriciones;
        $muestras->pudriciones_porcent                          = $request->pudriciones_porcent;
        $muestras->pulgon_lanigero                              = $request->pulgon_lanigero;
        $muestras->pulgon_lanigero_porcent                      = $request->pulgon_lanigero_porcent;
        $muestras->quemadura_sol                                = $request->quemadura_sol;
        $muestras->quemadura_sol_porcent                        = $request->quemadura_sol_porcent;
        $muestras->residuos_quimicos                            = $request->residuos_quimicos;
        $muestras->residuos_quimicos_porcent                    = $request->residuos_quimicos_porcent;
        $muestras->sobremadurez                                 = $request->sobremadurez;
        $muestras->sobremadurez_porcent                         = $request->sobremadurez_porcent;
        $muestras->dano_tijera                                  = $request->dano_tijera;
        $muestras->dano_tijera_porcent                          = $request->dano_tijera_porcent;
        $muestras->partidura_calicinal                          = $request->partidura_calicinal;
        $muestras->partidura_calicinal_porcent                  = $request->partidura_calicinal_porcent;
        $muestras->otros_condicion                              = $request->otros_condicion;
        $muestras->otros_condicion_porcent                      = $request->otros_condicion_porcent;
        $muestras->sum_condicion                                = $request->sum_condicion;
        $muestras->sum_condicion_porcent                        = $request->sum_condicion_porcent;
        $muestras->nota_condicion                               = $request->nota_condicion;


        $muestras->observaciones                                = Str::upper($request->observaciones);
        $muestras->brix                                         = $request->brix;
        $muestras->psi_min                                      = $minPSIValor;
        $muestras->psi_max                                      = $maxPSIValor;
        $muestras->embalaje_id                                  = $embalajeSelect->id;
        $muestras->proceso_id                                   = $procesos->id;
        $muestras->save();



        //RESULTADOS CALIDAD
        $SinPLu                      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_plu_porcent');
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




        //***********************NOTA CALIDAD******************************* */
         //Nota Calidad
        //Nota A
        if($ColorBlanca >= 0 && $ColorBlanca <= 5.0){
            $notaCalidad = 'A';
        } else if($ColorRojiza >= 0 && $ColorRojiza <= 5.0){
            $notaCalidad = 'A';
        } else if($Corcho >= 0 && $Corcho <= 7.0){
            $notaCalidad = 'A';
        } else if($DanoGranizo >= 0 && $DanoGranizo <= 5.0){
            $notaCalidad = 'A';
        } else if($DanoHelada >= 0 && $DanoHelada <= 5.0){
            $notaCalidad = 'A';
        } else if($FaltaColor >= 0 && $FaltaColor <= 5.0){
            $notaCalidad = 'A';
        } else if($Deformes >= 0 && $Deformes <= 7.0){
            $notaCalidad = 'A';
        } else if($GolpeSol >= 0 && $GolpeSol <= 2.0){
            $notaCalidad = 'A';
        } else if($Infiltracion >= 0 && $Infiltracion <= 5.0){
            $notaCalidad = 'A';
        } else if($Manchas >= 0 && $Manchas <= 7.0){
            $notaCalidad = 'A';
        } else if($BajoCalibre >= 0 && $BajoCalibre <= 5.0){
            $notaCalidad = 'A';
        } else if($SobreCalibre >= 0 && $SobreCalibre <= 5.0){
            $notaCalidad = 'A';
        } else if($Ramaleo >= 0 && $Ramaleo <= 7.0){
            $notaCalidad = 'A';
        } else if($Roce >= 0 && $Roce <= 7.0){
            $notaCalidad = 'A';
        } else if($RussetPeduncular >= 0 && $RussetPeduncular <= 7.0){
            $notaCalidad = 'A';
        } else if($RussetSuperficial >= 0 && $RussetSuperficial <= 7.0){
            $notaCalidad = 'A';
        } else if($CruceCategoria >= 0 && $CruceCategoria <= 5.0){
            $notaCalidad = 'A';
        } else if($Venturia >= 0 && $Venturia <= 7.0){
            $notaCalidad = 'A';
        }




        //Nota B
        if($ColorBlanca >= 5.0001 && $ColorBlanca <= 7.0){
            $notaCalidad = 'B';
        } else if($ColorRojiza >= 5.0001 && $ColorRojiza <= 7.0){
            $notaCalidad = 'B';
        } else if($Corcho >= 7.0001 && $Corcho <= 10.0){
            $notaCalidad = 'B';
        } else if($DanoGranizo >= 5.0001 && $DanoGranizo <= 7.0){
            $notaCalidad = 'B';
        } else if($DanoHelada >= 5.0001 && $DanoHelada <= 7.0){
            $notaCalidad = 'B';
        } else if($FaltaColor >= 5.0001 && $FaltaColor <= 7.0){
            $notaCalidad = 'B';
        } else if($Deformes >= 7.0001 && $Deformes <= 10.0){
            $notaCalidad = 'B';
        } else if($GolpeSol >= 2.0001 && $GolpeSol <= 5.0){
            $notaCalidad = 'B';
        } else if($Infiltracion >= 5.0001 && $Infiltracion <= 7.0){
            $notaCalidad = 'B';
        } else if($Manchas >= 7.0001 && $Manchas <= 10.0){
            $notaCalidad = 'B';
        } else if($BajoCalibre >= 5.0001 && $BajoCalibre <= 7.0){
            $notaCalidad = 'B';
        } else if($SobreCalibre >= 5.0001 && $SobreCalibre <= 7.0){
            $notaCalidad = 'B';
        } else if($Ramaleo >= 7.0001 && $Ramaleo <= 10.0){
            $notaCalidad = 'B';
        } else if($Roce >= 7.0001 && $Roce <= 10.0){
            $notaCalidad = 'B';
        } else if($RussetPeduncular >= 7.0001 && $RussetPeduncular <= 10.0){
            $notaCalidad = 'B';
        } else if($RussetSuperficial >= 7.0001 && $RussetSuperficial <= 10.0){
            $notaCalidad = 'B';
        } else if($CruceCategoria >= 5.0001 && $CruceCategoria <= 10.0){
            $notaCalidad = 'B';
        } else if($Venturia >= 7.0001 && $Venturia <= 10.0){
            $notaCalidad = 'B';
        }



        //Nota C
        if($ColorBlanca >= 7.0001){
            $notaCalidad = 'C';
        } else if($ColorRojiza >= 7.0001){
            $notaCalidad = 'C';
        } else if($Corcho >= 10.0001){
            $notaCalidad = 'C';
        } else if($DanoGranizo >= 7.0001){
            $notaCalidad = 'C';
        } else if($DanoHelada >= 7.0001){
            $notaCalidad = 'C';
        } else if($FaltaColor >= 7.0001){
            $notaCalidad = 'C';
        } else if($Deformes >= 10.0001){
            $notaCalidad = 'C';
        } else if($GolpeSol >= 5.0001){
            $notaCalidad = 'C';
        } else if($Infiltracion >= 7.0001){
            $notaCalidad = 'C';
        } else if($Manchas >= 10.0001){
            $notaCalidad = 'C';
        } else if($BajoCalibre >= 7.0001){
            $notaCalidad = 'C';
        } else if($SobreCalibre >= 7.0001){
            $notaCalidad = 'C';
        } else if($Ramaleo >= 10.0001){
            $notaCalidad = 'C';
        } else if($Roce >= 10.0001){
            $notaCalidad = 'C';
        } else if($RussetPeduncular >= 10.0001){
            $notaCalidad = 'C';
        } else if($RussetSuperficial >= 10.0001){
            $notaCalidad = 'C';
        } else if($CruceCategoria >= 10.0001){
            $notaCalidad = 'C';
        } else if($Venturia >= 10.0001){
            $notaCalidad = 'C';
        }




       //***********************NOTA CONDICION******************************* */
        //Nota 1
        if ($CorazonAcuoso >= 0 && $CorazonAcuoso <= 3.0) {
            $notaCondicion = '1';
        } else if ($DesgarroPeduncular >= 0 && $DesgarroPeduncular <= 2.0) {
            $notaCondicion = '1';
        } else if ($GrietasChecking >= 0 && $GrietasChecking <= 2.0) {
            $notaCondicion = '1';
        } else if ($GrietasCracking >= 0 && $GrietasCracking <= 2.0) {
            $notaCondicion = '1';
        } else if ($GrietasFlecking >= 0 && $GrietasFlecking <= 2.0) {
            $notaCondicion = '1';
        } else if ($HeridaPeduncular >= 0 && $HeridaPeduncular <= 2.0) {
            $notaCondicion = '1';
        } else if ($HeridaAbierta >= 0 && $HeridaAbierta <= 2.0) {
            $notaCondicion = '1';
        } else if ($HeridaCicatrizada >= 0 && $HeridaCicatrizada <= 5.0) {
            $notaCondicion = '1';
        } else if ($Machucon >= 0 && $Machucon <= 4.0) {
            $notaCondicion = '1';
        } else if ($PartiduraPeduncular >= 0 && $PartiduraPeduncular <= 2.0) {
            $notaCondicion = '1';
        } else if ($QuemaduraSol >= 0 && $QuemaduraSol <= 2.0) {
            $notaCondicion = '1';
        } else if ($Sobremadurez >= 0 && $Sobremadurez <= 2.0) {
            $notaCondicion = '1';
        } else if ($DanoTijera >= 0 && $DanoTijera <= 2.0) {
            $notaCondicion = '1';
        }



        //Nota 2
        if ($BitterPit >= 0.0001 && $BitterPit <= 3.0) {
            $notaCondicion = '2';
        } else if ($CorazonAcuoso >= 3.0001 && $CorazonAcuoso <= 5.0) {
            $notaCondicion = '2';
        } else if ($CorazonMohoso >= 0.0001 && $CorazonMohoso <= 3.0) {
            $notaCondicion = '2';
        } else if ($DesgarroPeduncular >= 2.0001 && $DesgarroPeduncular <= 4.0) {
            $notaCondicion = '2';
        } else if ($DeshidratacionFruto >= 0.0001 && $DeshidratacionFruto <= 3.0) {
            $notaCondicion = '2';
        } else if ($EscaldadoSuperficial >= 0.0001 && $EscaldadoSuperficial <= 3.0) {
            $notaCondicion = '2';
        } else if ($GrietasChecking >= 2.0001 && $GrietasChecking <= 4.0) {
            $notaCondicion = '2';
        } else if ($GrietasCracking >= 2.0001 && $GrietasCracking <= 4.0) {
            $notaCondicion = '2';
        } else if ($GrietasFlecking >= 2.0001 && $GrietasFlecking <= 4.0) {
            $notaCondicion = '2';
        } else if ($HeridaPeduncular >= 2.0001 && $HeridaPeduncular <= 4.0) {
            $notaCondicion = '2';
        } else if ($HeridaAbierta >= 2.0001 && $HeridaAbierta <= 4.0) {
            $notaCondicion = '2';
        } else if ($HeridaCicatrizada >= 5.0001 && $HeridaCicatrizada <= 7.0) {
            $notaCondicion = '2';
        } else if ($Machucon >= 4.0001 && $Machucon <= 8.0) {
            $notaCondicion = '2';
        } else if ($Lenticelosis >= 0.0001 && $Lenticelosis <= 3.0) {
            $notaCondicion = '2';
        } else if ($PardeamientoInterno >= 0.0001 && $PardeamientoInterno <= 3.0) {
            $notaCondicion = '2';
        } else if ($PartiduraPeduncular >= 2.0001 && $PartiduraPeduncular <= 4.0) {
            $notaCondicion = '2';
        } else if ($Pudriciones >= 0.0001 && $Pudriciones <= 2.0) {
            $notaCondicion = '2';
        } else if ($QuemaduraSol >= 2.0001 && $QuemaduraSol <= 4.0) {
            $notaCondicion = '2';
        } else if ($Sobremadurez >= 2.0001 && $Sobremadurez <= 4.0) {
            $notaCondicion = '2';
        } else if ($DanoTijera >= 2.0001 && $DanoTijera <= 4.0) {
            $notaCondicion = '2';
        }




        //Nota 3
        if ($BitterPit >= 3.0001) {
            $notaCondicion = '3';
        } else if ($ChanchitoBlanco >= 0.0001) {
            $notaCondicion = '3';
        } else if ($CorazonAcuoso >= 5.0001) {
            $notaCondicion = '3';
        } else if ($CorazonMohoso >= 3.0001) {
            $notaCondicion = '3';
        } else if ($DanoPolilla >= 0.0001) {
            $notaCondicion = '3';
        } else if ($DesgarroPeduncular >= 4.0001) {
            $notaCondicion = '3';
        } else if ($DeshidratacionFruto >= 3.0001) {
            $notaCondicion = '3';
        } else if ($EscaldadoSuperficial >= 3.0001) {
            $notaCondicion = '3';
        } else if ($EscamaSanJose >= 0.0001) {
            $notaCondicion = '3';
        } else if ($GrietasChecking >= 4.0001) {
            $notaCondicion = '3';
        } else if ($GrietasCracking >= 4.0001) {
            $notaCondicion = '3';
        } else if ($GrietasFlecking >= 4.0001) {
            $notaCondicion = '3';
        } else if ($HeridaPeduncular >= 4.0001) {
            $notaCondicion = '3';
        } else if ($HeridaAbierta >= 4.0001) {
            $notaCondicion = '3';
        } else if ($HeridaCicatrizada >= 7.0001) {
            $notaCondicion = '3';
        } else if ($Machucon >= 8.0001) {
            $notaCondicion = '3';
        } else if ($Lenticelosis >= 3.0001) {
            $notaCondicion = '3';
        } else if ($PardeamientoInterno >= 3.0001) {
            $notaCondicion = '3';
        } else if ($PartiduraPeduncular >= 4.0001) {
            $notaCondicion = '3';
        } else if ($Pudriciones >= 2.0001) {
            $notaCondicion = '3';
        } else if ($PulgonLanigero >= 0.0001) {
            $notaCondicion = '3';
        } else if ($QuemaduraSol >= 4.0001) {
            $notaCondicion = '3';
        } else if ($ResiduosQuimicos >= 0.0001) {
            $notaCondicion = '3';
        } else if ($Sobremadurez >= 4.0001) {
            $notaCondicion = '3';
        } else if ($DanoTijera >= 4.0001) {
            $notaCondicion = '3';
        }


        $embalajeSelect->nota_calidad      = $notaCalidad;
        $embalajeSelect->nota_condicion    = $notaCondicion;
        $embalajeSelect->save();




        return back()
            ->with('Guardar-registro', 'ok');
    }








    //EDITAR
    public function Edit($id)
    {

        $muestras        = ManzanaProcesoMuestra::find($id);
        $embalajeSelect  = ManzanaProcesoEmbalaje::find($muestras->embalaje_id);
        $procesos        = ManzanaProceso::find($muestras->proceso_id);


          //Calibres
          $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->count();
          if($CalibresVariedad > 0){
              $calibres           = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->get();
          } else {
              $calibres           = ExportadoraCalibreEspecie::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('estado', 'Activo')->get();
          }


        return view('Manzana.Procesos.EditarMuestra')
            ->with('muestras', $muestras)
            ->with('calibres', $calibres)
            ->with('procesos', $procesos)
            ->with('embalajeSelect', $embalajeSelect);


    }












    //UPDATE
    public function Update(Request $request, $id)
    {

        $muestras        = ManzanaProcesoMuestra::find($id);
        $procesos        = ManzanaProceso::find($muestras->proceso_id);
        $embalajeSelect  = ManzanaProcesoEmbalaje::find($muestras->embalaje_id);

        //PSI
        $valorPSI_1      = $request->psi_1;
        $valorPSI_2      = $request->psi_2;
        $valoresPSI      = [$valorPSI_1, $valorPSI_2];

        $maxPSIValor    = collect($valoresPSI)->max();
        $minPSIValor    = collect($valoresPSI)->min();

        //PLU
        if($embalajeSelect->posee_plu == 'SI'){

            $ConPLU         = $request->numero_frutos-$request->sin_plu;
            $ConPLUPorcent  = 100-$request->sin_plu_porcent;

        } else {
            $ConPLU         = NULL;
            $ConPLUPorcent  = NULL;
        }


        //Muestra
        $muestras->lote                               = $request->lote;
        $muestras->hora                               = $request->hora;
        $muestras->calibre                            = $request->calibre;
        $muestras->numero_frutos                      = $request->numero_frutos;
        $muestras->nota_apertura                      = $request->nota_apertura;
        $muestras->nota_embalaje                      = $request->nota_embalaje;
        $muestras->embalaje                           = $request->embalaje;
        $muestras->etiqueta                           = $request->etiqueta;
        $muestras->categoria                          = $request->categoria;
        $muestras->temperatura                        = $request->temperatura;
        $muestras->peso_neto                          = $request->peso_neto;
        $muestras->numero_salida                      = $request->numero_salida;

        //CALIDAD
        $muestras->sin_plu                            = $request->sin_plu;
        $muestras->sin_plu_porcent                    = $request->sin_plu_porcent;
        $muestras->con_plu                            = $ConPLU;
        $muestras->con_plu_porcent                    = $ConPLUPorcent;

        $muestras->coloracion_blanca                  = $request->coloracion_blanca;
        $muestras->coloracion_blanca_porcent          = $request->coloracion_blanca_porcent;
        $muestras->coloracion_rojiza                  = $request->coloracion_rojiza;
        $muestras->coloracion_rojiza_porcent          = $request->coloracion_rojiza_porcent;
        $muestras->corcho                             = $request->corcho;
        $muestras->corcho_porcent                     = $request->corcho_porcent;
        $muestras->dano_granizo                       = $request->dano_granizo;
        $muestras->dano_granizo_porcent               = $request->dano_granizo_porcent;
        $muestras->dano_helada                        = $request->dano_helada;
        $muestras->dano_helada_porcent                = $request->dano_helada_porcent;
        $muestras->falta_color                        = $request->falta_color;
        $muestras->falta_color_porcent                = $request->falta_color_porcent;
        $muestras->deformes                           = $request->deformes;
        $muestras->deformes_porcent                   = $request->deformes_porcent;
        $muestras->golpe_sol                          = $request->golpe_sol;
        $muestras->golpe_sol_porcent                  = $request->golpe_sol_porcent;
        $muestras->infiltracion                       = $request->infiltracion;
        $muestras->infiltracion_porcent               = $request->infiltracion_porcent;
        $muestras->manchas                            = $request->manchas;
        $muestras->manchas_porcent                    = $request->manchas_porcent;
        $muestras->bajo_calibre                       = $request->bajo_calibre;
        $muestras->bajo_calibre_porcent               = $request->bajo_calibre_porcent;
        $muestras->sobre_calibre                      = $request->sobre_calibre;
        $muestras->sobre_calibre_porcent              = $request->sobre_calibre_porcent;
        $muestras->ramaleo                            = $request->ramaleo;
        $muestras->ramaleo_porcent                    = $request->ramaleo_porcent;
        $muestras->roce                               = $request->roce;
        $muestras->roce_porcent                       = $request->roce_porcent;
        $muestras->russet_peduncular                  = $request->russet_peduncular;
        $muestras->russet_peduncular_porcent          = $request->russet_peduncular_porcent;
        $muestras->russet_superficial                 = $request->russet_superficial;
        $muestras->russet_superficial_porcent         = $request->russet_superficial_porcent;
        $muestras->venturia                           = $request->venturia;
        $muestras->venturia_porcent                   = $request->venturia_porcent;
        $muestras->cruce_categoria                    = $request->cruce_categoria;
        $muestras->cruce_categoria_porcent            = $request->cruce_categoria_porcent;
        $muestras->otros_calidad                      = $request->otros_calidad;
        $muestras->otros_calidad_porcent              = $request->otros_calidad_porcent;
        $muestras->sum_calidad                        = $request->sum_calidad;
        $muestras->sum_calidad_porcent                = $request->sum_calidad_porcent;
        $muestras->nota_calidad                       = $request->nota_calidad;


        //CONDICION
        $muestras->bitter_pit                                   = $request->bitter_pit;
        $muestras->bitter_pit_porcent                           = $request->bitter_pit_porcent;
        $muestras->chanchito_blanco                             = $request->chanchito_blanco;
        $muestras->chanchito_blanco_porcent                     = $request->chanchito_blanco_porcent;
        $muestras->corazon_acuoso                               = $request->corazon_acuoso;
        $muestras->corazon_acuoso_porcent                       = $request->corazon_acuoso_porcent;
        $muestras->corazon_mohoso                               = $request->corazon_mohoso;
        $muestras->corazon_mohoso_porcent                       = $request->corazon_mohoso_porcent;
        $muestras->dano_polilla                                 = $request->dano_polilla;
        $muestras->dano_polilla_porcent                         = $request->dano_polilla_porcent;
        $muestras->desgarro_peduncular                          = $request->desgarro_peduncular;
        $muestras->desgarro_peduncular_porcent                  = $request->desgarro_peduncular_porcent;
        $muestras->deshidratacion_fruto                         = $request->deshidratacion_fruto;
        $muestras->deshidratacion_fruto_porcent                 = $request->deshidratacion_fruto_porcent;
        $muestras->escaldado_superficial                        = $request->escaldado_superficial;
        $muestras->escaldado_superficial_porcent                = $request->escaldado_superficial_porcent;
        $muestras->escama_san_jose                              = $request->escama_san_jose;
        $muestras->escama_san_jose_porcent                      = $request->escama_san_jose_porcent;
        $muestras->grietas_checking                             = $request->grietas_checking;
        $muestras->grietas_checking_porcent                     = $request->grietas_checking_porcent;
        $muestras->grietas_cracking                             = $request->grietas_cracking;
        $muestras->grietas_cracking_porcent                     = $request->grietas_cracking_porcent;
        $muestras->grietas_flecking                             = $request->grietas_flecking;
        $muestras->grietas_flecking_porcent                     = $request->grietas_flecking_porcent;
        $muestras->herida_peduncular                            = $request->herida_peduncular;
        $muestras->herida_peduncular_porcent                    = $request->herida_peduncular_porcent;
        $muestras->herida_abierta                               = $request->herida_abierta;
        $muestras->herida_abierta_porcent                       = $request->herida_abierta_porcent;
        $muestras->herida_cicatrizada                           = $request->herida_cicatrizada;
        $muestras->herida_cicatrizada_porcent                   = $request->herida_cicatrizada_porcent;
        $muestras->machucon                                     = $request->machucon;
        $muestras->machucon_porcent                             = $request->machucon_porcent;
        $muestras->lenticelosis                                 = $request->lenticelosis;
        $muestras->lenticelosis_porcent                         = $request->lenticelosis_porcent;
        $muestras->pardeamiento_interno                         = $request->pardeamiento_interno;
        $muestras->pardeamiento_interno_porcent                 = $request->pardeamiento_interno_porcent;
        $muestras->partidura_peduncular                         = $request->partidura_peduncular;
        $muestras->partidura_peduncular_porcent                 = $request->partidura_peduncular_porcent;
        $muestras->pudriciones                                  = $request->pudriciones;
        $muestras->pudriciones_porcent                          = $request->pudriciones_porcent;
        $muestras->pulgon_lanigero                              = $request->pulgon_lanigero;
        $muestras->pulgon_lanigero_porcent                      = $request->pulgon_lanigero_porcent;
        $muestras->quemadura_sol                                = $request->quemadura_sol;
        $muestras->quemadura_sol_porcent                        = $request->quemadura_sol_porcent;
        $muestras->residuos_quimicos                            = $request->residuos_quimicos;
        $muestras->residuos_quimicos_porcent                    = $request->residuos_quimicos_porcent;
        $muestras->sobremadurez                                 = $request->sobremadurez;
        $muestras->sobremadurez_porcent                         = $request->sobremadurez_porcent;
        $muestras->dano_tijera                                  = $request->dano_tijera;
        $muestras->dano_tijera_porcent                          = $request->dano_tijera_porcent;
        $muestras->partidura_calicinal                          = $request->partidura_calicinal;
        $muestras->partidura_calicinal_porcent                  = $request->partidura_calicinal_porcent;
        $muestras->otros_condicion                              = $request->otros_condicion;
        $muestras->otros_condicion_porcent                      = $request->otros_condicion_porcent;
        $muestras->sum_condicion                                = $request->sum_condicion;
        $muestras->sum_condicion_porcent                        = $request->sum_condicion_porcent;
        $muestras->nota_condicion                               = $request->nota_condicion;


        $muestras->observaciones                      = Str::upper($request->observaciones);
        $muestras->brix                               = $request->brix;
        $muestras->psi_min                            = $minPSIValor;
        $muestras->psi_max                            = $maxPSIValor;
        $muestras->embalaje_id                        = $embalajeSelect->id;
        $muestras->proceso_id                         = $procesos->id;
        $muestras->save();



        //RESULTADOS CALIDAD
        $SinPLu                      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_plu_porcent');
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




        //***********************NOTA CALIDAD******************************* */
         //Nota Calidad
        //Nota A
        if($ColorBlanca >= 0 && $ColorBlanca <= 5.0){
            $notaCalidad = 'A';
        } else if($ColorRojiza >= 0 && $ColorRojiza <= 5.0){
            $notaCalidad = 'A';
        } else if($Corcho >= 0 && $Corcho <= 7.0){
            $notaCalidad = 'A';
        } else if($DanoGranizo >= 0 && $DanoGranizo <= 5.0){
            $notaCalidad = 'A';
        } else if($DanoHelada >= 0 && $DanoHelada <= 5.0){
            $notaCalidad = 'A';
        } else if($FaltaColor >= 0 && $FaltaColor <= 5.0){
            $notaCalidad = 'A';
        } else if($Deformes >= 0 && $Deformes <= 7.0){
            $notaCalidad = 'A';
        } else if($GolpeSol >= 0 && $GolpeSol <= 2.0){
            $notaCalidad = 'A';
        } else if($Infiltracion >= 0 && $Infiltracion <= 5.0){
            $notaCalidad = 'A';
        } else if($Manchas >= 0 && $Manchas <= 7.0){
            $notaCalidad = 'A';
        } else if($BajoCalibre >= 0 && $BajoCalibre <= 5.0){
            $notaCalidad = 'A';
        } else if($SobreCalibre >= 0 && $SobreCalibre <= 5.0){
            $notaCalidad = 'A';
        } else if($Ramaleo >= 0 && $Ramaleo <= 7.0){
            $notaCalidad = 'A';
        } else if($Roce >= 0 && $Roce <= 7.0){
            $notaCalidad = 'A';
        } else if($RussetPeduncular >= 0 && $RussetPeduncular <= 7.0){
            $notaCalidad = 'A';
        } else if($RussetSuperficial >= 0 && $RussetSuperficial <= 7.0){
            $notaCalidad = 'A';
        } else if($CruceCategoria >= 0 && $CruceCategoria <= 5.0){
            $notaCalidad = 'A';
        } else if($Venturia >= 0 && $Venturia <= 7.0){
            $notaCalidad = 'A';
        }




        //Nota B
        if($ColorBlanca >= 5.0001 && $ColorBlanca <= 7.0){
            $notaCalidad = 'B';
        } else if($ColorRojiza >= 5.0001 && $ColorRojiza <= 7.0){
            $notaCalidad = 'B';
        } else if($Corcho >= 7.0001 && $Corcho <= 10.0){
            $notaCalidad = 'B';
        } else if($DanoGranizo >= 5.0001 && $DanoGranizo <= 7.0){
            $notaCalidad = 'B';
        } else if($DanoHelada >= 5.0001 && $DanoHelada <= 7.0){
            $notaCalidad = 'B';
        } else if($FaltaColor >= 5.0001 && $FaltaColor <= 7.0){
            $notaCalidad = 'B';
        } else if($Deformes >= 7.0001 && $Deformes <= 10.0){
            $notaCalidad = 'B';
        } else if($GolpeSol >= 2.0001 && $GolpeSol <= 5.0){
            $notaCalidad = 'B';
        } else if($Infiltracion >= 5.0001 && $Infiltracion <= 7.0){
            $notaCalidad = 'B';
        } else if($Manchas >= 7.0001 && $Manchas <= 10.0){
            $notaCalidad = 'B';
        } else if($BajoCalibre >= 5.0001 && $BajoCalibre <= 7.0){
            $notaCalidad = 'B';
        } else if($SobreCalibre >= 5.0001 && $SobreCalibre <= 7.0){
            $notaCalidad = 'B';
        } else if($Ramaleo >= 7.0001 && $Ramaleo <= 10.0){
            $notaCalidad = 'B';
        } else if($Roce >= 7.0001 && $Roce <= 10.0){
            $notaCalidad = 'B';
        } else if($RussetPeduncular >= 7.0001 && $RussetPeduncular <= 10.0){
            $notaCalidad = 'B';
        } else if($RussetSuperficial >= 7.0001 && $RussetSuperficial <= 10.0){
            $notaCalidad = 'B';
        } else if($CruceCategoria >= 5.0001 && $CruceCategoria <= 10.0){
            $notaCalidad = 'B';
        } else if($Venturia >= 7.0001 && $Venturia <= 10.0){
            $notaCalidad = 'B';
        }



        //Nota C
        if($ColorBlanca >= 7.0001){
            $notaCalidad = 'C';
        } else if($ColorRojiza >= 7.0001){
            $notaCalidad = 'C';
        } else if($Corcho >= 10.0001){
            $notaCalidad = 'C';
        } else if($DanoGranizo >= 7.0001){
            $notaCalidad = 'C';
        } else if($DanoHelada >= 7.0001){
            $notaCalidad = 'C';
        } else if($FaltaColor >= 7.0001){
            $notaCalidad = 'C';
        } else if($Deformes >= 10.0001){
            $notaCalidad = 'C';
        } else if($GolpeSol >= 5.0001){
            $notaCalidad = 'C';
        } else if($Infiltracion >= 7.0001){
            $notaCalidad = 'C';
        } else if($Manchas >= 10.0001){
            $notaCalidad = 'C';
        } else if($BajoCalibre >= 7.0001){
            $notaCalidad = 'C';
        } else if($SobreCalibre >= 7.0001){
            $notaCalidad = 'C';
        } else if($Ramaleo >= 10.0001){
            $notaCalidad = 'C';
        } else if($Roce >= 10.0001){
            $notaCalidad = 'C';
        } else if($RussetPeduncular >= 10.0001){
            $notaCalidad = 'C';
        } else if($RussetSuperficial >= 10.0001){
            $notaCalidad = 'C';
        } else if($CruceCategoria >= 10.0001){
            $notaCalidad = 'C';
        } else if($Venturia >= 10.0001){
            $notaCalidad = 'C';
        }




       //***********************NOTA CONDICION******************************* */
        //Nota 1
        if ($CorazonAcuoso >= 0 && $CorazonAcuoso <= 3.0) {
            $notaCondicion = '1';
        } else if ($DesgarroPeduncular >= 0 && $DesgarroPeduncular <= 2.0) {
            $notaCondicion = '1';
        } else if ($GrietasChecking >= 0 && $GrietasChecking <= 2.0) {
            $notaCondicion = '1';
        } else if ($GrietasCracking >= 0 && $GrietasCracking <= 2.0) {
            $notaCondicion = '1';
        } else if ($GrietasFlecking >= 0 && $GrietasFlecking <= 2.0) {
            $notaCondicion = '1';
        } else if ($HeridaPeduncular >= 0 && $HeridaPeduncular <= 2.0) {
            $notaCondicion = '1';
        } else if ($HeridaAbierta >= 0 && $HeridaAbierta <= 2.0) {
            $notaCondicion = '1';
        } else if ($HeridaCicatrizada >= 0 && $HeridaCicatrizada <= 5.0) {
            $notaCondicion = '1';
        } else if ($Machucon >= 0 && $Machucon <= 4.0) {
            $notaCondicion = '1';
        } else if ($PartiduraPeduncular >= 0 && $PartiduraPeduncular <= 2.0) {
            $notaCondicion = '1';
        } else if ($QuemaduraSol >= 0 && $QuemaduraSol <= 2.0) {
            $notaCondicion = '1';
        } else if ($Sobremadurez >= 0 && $Sobremadurez <= 2.0) {
            $notaCondicion = '1';
        } else if ($DanoTijera >= 0 && $DanoTijera <= 2.0) {
            $notaCondicion = '1';
        }



        //Nota 2
        if ($BitterPit >= 0.0001 && $BitterPit <= 3.0) {
            $notaCondicion = '2';
        } else if ($CorazonAcuoso >= 3.0001 && $CorazonAcuoso <= 5.0) {
            $notaCondicion = '2';
        } else if ($CorazonMohoso >= 0.0001 && $CorazonMohoso <= 3.0) {
            $notaCondicion = '2';
        } else if ($DesgarroPeduncular >= 2.0001 && $DesgarroPeduncular <= 4.0) {
            $notaCondicion = '2';
        } else if ($DeshidratacionFruto >= 0.0001 && $DeshidratacionFruto <= 3.0) {
            $notaCondicion = '2';
        } else if ($EscaldadoSuperficial >= 0.0001 && $EscaldadoSuperficial <= 3.0) {
            $notaCondicion = '2';
        } else if ($GrietasChecking >= 2.0001 && $GrietasChecking <= 4.0) {
            $notaCondicion = '2';
        } else if ($GrietasCracking >= 2.0001 && $GrietasCracking <= 4.0) {
            $notaCondicion = '2';
        } else if ($GrietasFlecking >= 2.0001 && $GrietasFlecking <= 4.0) {
            $notaCondicion = '2';
        } else if ($HeridaPeduncular >= 2.0001 && $HeridaPeduncular <= 4.0) {
            $notaCondicion = '2';
        } else if ($HeridaAbierta >= 2.0001 && $HeridaAbierta <= 4.0) {
            $notaCondicion = '2';
        } else if ($HeridaCicatrizada >= 5.0001 && $HeridaCicatrizada <= 7.0) {
            $notaCondicion = '2';
        } else if ($Machucon >= 4.0001 && $Machucon <= 8.0) {
            $notaCondicion = '2';
        } else if ($Lenticelosis >= 0.0001 && $Lenticelosis <= 3.0) {
            $notaCondicion = '2';
        } else if ($PardeamientoInterno >= 0.0001 && $PardeamientoInterno <= 3.0) {
            $notaCondicion = '2';
        } else if ($PartiduraPeduncular >= 2.0001 && $PartiduraPeduncular <= 4.0) {
            $notaCondicion = '2';
        } else if ($Pudriciones >= 0.0001 && $Pudriciones <= 2.0) {
            $notaCondicion = '2';
        } else if ($QuemaduraSol >= 2.0001 && $QuemaduraSol <= 4.0) {
            $notaCondicion = '2';
        } else if ($Sobremadurez >= 2.0001 && $Sobremadurez <= 4.0) {
            $notaCondicion = '2';
        } else if ($DanoTijera >= 2.0001 && $DanoTijera <= 4.0) {
            $notaCondicion = '2';
        }




        //Nota 3
        if ($BitterPit >= 3.0001) {
            $notaCondicion = '3';
        } else if ($ChanchitoBlanco >= 0.0001) {
            $notaCondicion = '3';
        } else if ($CorazonAcuoso >= 5.0001) {
            $notaCondicion = '3';
        } else if ($CorazonMohoso >= 3.0001) {
            $notaCondicion = '3';
        } else if ($DanoPolilla >= 0.0001) {
            $notaCondicion = '3';
        } else if ($DesgarroPeduncular >= 4.0001) {
            $notaCondicion = '3';
        } else if ($DeshidratacionFruto >= 3.0001) {
            $notaCondicion = '3';
        } else if ($EscaldadoSuperficial >= 3.0001) {
            $notaCondicion = '3';
        } else if ($EscamaSanJose >= 0.0001) {
            $notaCondicion = '3';
        } else if ($GrietasChecking >= 4.0001) {
            $notaCondicion = '3';
        } else if ($GrietasCracking >= 4.0001) {
            $notaCondicion = '3';
        } else if ($GrietasFlecking >= 4.0001) {
            $notaCondicion = '3';
        } else if ($HeridaPeduncular >= 4.0001) {
            $notaCondicion = '3';
        } else if ($HeridaAbierta >= 4.0001) {
            $notaCondicion = '3';
        } else if ($HeridaCicatrizada >= 7.0001) {
            $notaCondicion = '3';
        } else if ($Machucon >= 8.0001) {
            $notaCondicion = '3';
        } else if ($Lenticelosis >= 3.0001) {
            $notaCondicion = '3';
        } else if ($PardeamientoInterno >= 3.0001) {
            $notaCondicion = '3';
        } else if ($PartiduraPeduncular >= 4.0001) {
            $notaCondicion = '3';
        } else if ($Pudriciones >= 2.0001) {
            $notaCondicion = '3';
        } else if ($PulgonLanigero >= 0.0001) {
            $notaCondicion = '3';
        } else if ($QuemaduraSol >= 4.0001) {
            $notaCondicion = '3';
        } else if ($ResiduosQuimicos >= 0.0001) {
            $notaCondicion = '3';
        } else if ($Sobremadurez >= 4.0001) {
            $notaCondicion = '3';
        } else if ($DanoTijera >= 4.0001) {
            $notaCondicion = '3';
        }


        $embalajeSelect->nota_calidad      = $notaCalidad;
        $embalajeSelect->nota_condicion    = $notaCondicion;
        $embalajeSelect->save();






        return redirect(url('Manzanas/Procesos/Embalaje', ['id' => $procesos->id, 'muestra' => $muestras->Embalaje->numero ]))
            ->with('Update-registro', 'ok');
    }








    //DELETE
    public function Delete(Request $request, $id)
    {

        $procesos          = ManzanaProceso::find($request->proceso_id);
        $embalajeSelect    = ManzanaProcesoEmbalaje::find($request->embalaje_id);

        $muestras = ManzanaProcesoMuestra::find($id);
        $muestras->delete();



         //RESULTADOS CALIDAD
         $SinPLu                      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_plu_porcent');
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




         //***********************NOTA CALIDAD******************************* */
          //Nota Calidad
         //Nota A
         if($ColorBlanca >= 0 && $ColorBlanca <= 5.0){
             $notaCalidad = 'A';
         } else if($ColorRojiza >= 0 && $ColorRojiza <= 5.0){
             $notaCalidad = 'A';
         } else if($Corcho >= 0 && $Corcho <= 7.0){
             $notaCalidad = 'A';
         } else if($DanoGranizo >= 0 && $DanoGranizo <= 5.0){
             $notaCalidad = 'A';
         } else if($DanoHelada >= 0 && $DanoHelada <= 5.0){
             $notaCalidad = 'A';
         } else if($FaltaColor >= 0 && $FaltaColor <= 5.0){
             $notaCalidad = 'A';
         } else if($Deformes >= 0 && $Deformes <= 7.0){
             $notaCalidad = 'A';
         } else if($GolpeSol >= 0 && $GolpeSol <= 2.0){
             $notaCalidad = 'A';
         } else if($Infiltracion >= 0 && $Infiltracion <= 5.0){
             $notaCalidad = 'A';
         } else if($Manchas >= 0 && $Manchas <= 7.0){
             $notaCalidad = 'A';
         } else if($BajoCalibre >= 0 && $BajoCalibre <= 5.0){
             $notaCalidad = 'A';
         } else if($SobreCalibre >= 0 && $SobreCalibre <= 5.0){
             $notaCalidad = 'A';
         } else if($Ramaleo >= 0 && $Ramaleo <= 7.0){
             $notaCalidad = 'A';
         } else if($Roce >= 0 && $Roce <= 7.0){
             $notaCalidad = 'A';
         } else if($RussetPeduncular >= 0 && $RussetPeduncular <= 7.0){
             $notaCalidad = 'A';
         } else if($RussetSuperficial >= 0 && $RussetSuperficial <= 7.0){
             $notaCalidad = 'A';
         } else if($CruceCategoria >= 0 && $CruceCategoria <= 5.0){
             $notaCalidad = 'A';
         } else if($Venturia >= 0 && $Venturia <= 7.0){
             $notaCalidad = 'A';
         }




         //Nota B
         if($ColorBlanca >= 5.0001 && $ColorBlanca <= 7.0){
             $notaCalidad = 'B';
         } else if($ColorRojiza >= 5.0001 && $ColorRojiza <= 7.0){
             $notaCalidad = 'B';
         } else if($Corcho >= 7.0001 && $Corcho <= 10.0){
             $notaCalidad = 'B';
         } else if($DanoGranizo >= 5.0001 && $DanoGranizo <= 7.0){
             $notaCalidad = 'B';
         } else if($DanoHelada >= 5.0001 && $DanoHelada <= 7.0){
             $notaCalidad = 'B';
         } else if($FaltaColor >= 5.0001 && $FaltaColor <= 7.0){
             $notaCalidad = 'B';
         } else if($Deformes >= 7.0001 && $Deformes <= 10.0){
             $notaCalidad = 'B';
         } else if($GolpeSol >= 2.0001 && $GolpeSol <= 5.0){
             $notaCalidad = 'B';
         } else if($Infiltracion >= 5.0001 && $Infiltracion <= 7.0){
             $notaCalidad = 'B';
         } else if($Manchas >= 7.0001 && $Manchas <= 10.0){
             $notaCalidad = 'B';
         } else if($BajoCalibre >= 5.0001 && $BajoCalibre <= 7.0){
             $notaCalidad = 'B';
         } else if($SobreCalibre >= 5.0001 && $SobreCalibre <= 7.0){
             $notaCalidad = 'B';
         } else if($Ramaleo >= 7.0001 && $Ramaleo <= 10.0){
             $notaCalidad = 'B';
         } else if($Roce >= 7.0001 && $Roce <= 10.0){
             $notaCalidad = 'B';
         } else if($RussetPeduncular >= 7.0001 && $RussetPeduncular <= 10.0){
             $notaCalidad = 'B';
         } else if($RussetSuperficial >= 7.0001 && $RussetSuperficial <= 10.0){
             $notaCalidad = 'B';
         } else if($CruceCategoria >= 5.0001 && $CruceCategoria <= 10.0){
             $notaCalidad = 'B';
         } else if($Venturia >= 7.0001 && $Venturia <= 10.0){
             $notaCalidad = 'B';
         }



         //Nota C
         if($ColorBlanca >= 7.0001){
             $notaCalidad = 'C';
         } else if($ColorRojiza >= 7.0001){
             $notaCalidad = 'C';
         } else if($Corcho >= 10.0001){
             $notaCalidad = 'C';
         } else if($DanoGranizo >= 7.0001){
             $notaCalidad = 'C';
         } else if($DanoHelada >= 7.0001){
             $notaCalidad = 'C';
         } else if($FaltaColor >= 7.0001){
             $notaCalidad = 'C';
         } else if($Deformes >= 10.0001){
             $notaCalidad = 'C';
         } else if($GolpeSol >= 5.0001){
             $notaCalidad = 'C';
         } else if($Infiltracion >= 7.0001){
             $notaCalidad = 'C';
         } else if($Manchas >= 10.0001){
             $notaCalidad = 'C';
         } else if($BajoCalibre >= 7.0001){
             $notaCalidad = 'C';
         } else if($SobreCalibre >= 7.0001){
             $notaCalidad = 'C';
         } else if($Ramaleo >= 10.0001){
             $notaCalidad = 'C';
         } else if($Roce >= 10.0001){
             $notaCalidad = 'C';
         } else if($RussetPeduncular >= 10.0001){
             $notaCalidad = 'C';
         } else if($RussetSuperficial >= 10.0001){
             $notaCalidad = 'C';
         } else if($CruceCategoria >= 10.0001){
             $notaCalidad = 'C';
         } else if($Venturia >= 10.0001){
             $notaCalidad = 'C';
         }




        //***********************NOTA CONDICION******************************* */
         //Nota 1
         if ($CorazonAcuoso >= 0 && $CorazonAcuoso <= 3.0) {
             $notaCondicion = '1';
         } else if ($DesgarroPeduncular >= 0 && $DesgarroPeduncular <= 2.0) {
             $notaCondicion = '1';
         } else if ($GrietasChecking >= 0 && $GrietasChecking <= 2.0) {
             $notaCondicion = '1';
         } else if ($GrietasCracking >= 0 && $GrietasCracking <= 2.0) {
             $notaCondicion = '1';
         } else if ($GrietasFlecking >= 0 && $GrietasFlecking <= 2.0) {
             $notaCondicion = '1';
         } else if ($HeridaPeduncular >= 0 && $HeridaPeduncular <= 2.0) {
             $notaCondicion = '1';
         } else if ($HeridaAbierta >= 0 && $HeridaAbierta <= 2.0) {
             $notaCondicion = '1';
         } else if ($HeridaCicatrizada >= 0 && $HeridaCicatrizada <= 5.0) {
             $notaCondicion = '1';
         } else if ($Machucon >= 0 && $Machucon <= 4.0) {
             $notaCondicion = '1';
         } else if ($PartiduraPeduncular >= 0 && $PartiduraPeduncular <= 2.0) {
             $notaCondicion = '1';
         } else if ($QuemaduraSol >= 0 && $QuemaduraSol <= 2.0) {
             $notaCondicion = '1';
         } else if ($Sobremadurez >= 0 && $Sobremadurez <= 2.0) {
             $notaCondicion = '1';
         } else if ($DanoTijera >= 0 && $DanoTijera <= 2.0) {
             $notaCondicion = '1';
         }



         //Nota 2
         if ($BitterPit >= 0.0001 && $BitterPit <= 3.0) {
             $notaCondicion = '2';
         } else if ($CorazonAcuoso >= 3.0001 && $CorazonAcuoso <= 5.0) {
             $notaCondicion = '2';
         } else if ($CorazonMohoso >= 0.0001 && $CorazonMohoso <= 3.0) {
             $notaCondicion = '2';
         } else if ($DesgarroPeduncular >= 2.0001 && $DesgarroPeduncular <= 4.0) {
             $notaCondicion = '2';
         } else if ($DeshidratacionFruto >= 0.0001 && $DeshidratacionFruto <= 3.0) {
             $notaCondicion = '2';
         } else if ($EscaldadoSuperficial >= 0.0001 && $EscaldadoSuperficial <= 3.0) {
             $notaCondicion = '2';
         } else if ($GrietasChecking >= 2.0001 && $GrietasChecking <= 4.0) {
             $notaCondicion = '2';
         } else if ($GrietasCracking >= 2.0001 && $GrietasCracking <= 4.0) {
             $notaCondicion = '2';
         } else if ($GrietasFlecking >= 2.0001 && $GrietasFlecking <= 4.0) {
             $notaCondicion = '2';
         } else if ($HeridaPeduncular >= 2.0001 && $HeridaPeduncular <= 4.0) {
             $notaCondicion = '2';
         } else if ($HeridaAbierta >= 2.0001 && $HeridaAbierta <= 4.0) {
             $notaCondicion = '2';
         } else if ($HeridaCicatrizada >= 5.0001 && $HeridaCicatrizada <= 7.0) {
             $notaCondicion = '2';
         } else if ($Machucon >= 4.0001 && $Machucon <= 8.0) {
             $notaCondicion = '2';
         } else if ($Lenticelosis >= 0.0001 && $Lenticelosis <= 3.0) {
             $notaCondicion = '2';
         } else if ($PardeamientoInterno >= 0.0001 && $PardeamientoInterno <= 3.0) {
             $notaCondicion = '2';
         } else if ($PartiduraPeduncular >= 2.0001 && $PartiduraPeduncular <= 4.0) {
             $notaCondicion = '2';
         } else if ($Pudriciones >= 0.0001 && $Pudriciones <= 2.0) {
             $notaCondicion = '2';
         } else if ($QuemaduraSol >= 2.0001 && $QuemaduraSol <= 4.0) {
             $notaCondicion = '2';
         } else if ($Sobremadurez >= 2.0001 && $Sobremadurez <= 4.0) {
             $notaCondicion = '2';
         } else if ($DanoTijera >= 2.0001 && $DanoTijera <= 4.0) {
             $notaCondicion = '2';
         }




         //Nota 3
         if ($BitterPit >= 3.0001) {
             $notaCondicion = '3';
         } else if ($ChanchitoBlanco >= 0.0001) {
             $notaCondicion = '3';
         } else if ($CorazonAcuoso >= 5.0001) {
             $notaCondicion = '3';
         } else if ($CorazonMohoso >= 3.0001) {
             $notaCondicion = '3';
         } else if ($DanoPolilla >= 0.0001) {
             $notaCondicion = '3';
         } else if ($DesgarroPeduncular >= 4.0001) {
             $notaCondicion = '3';
         } else if ($DeshidratacionFruto >= 3.0001) {
             $notaCondicion = '3';
         } else if ($EscaldadoSuperficial >= 3.0001) {
             $notaCondicion = '3';
         } else if ($EscamaSanJose >= 0.0001) {
             $notaCondicion = '3';
         } else if ($GrietasChecking >= 4.0001) {
             $notaCondicion = '3';
         } else if ($GrietasCracking >= 4.0001) {
             $notaCondicion = '3';
         } else if ($GrietasFlecking >= 4.0001) {
             $notaCondicion = '3';
         } else if ($HeridaPeduncular >= 4.0001) {
             $notaCondicion = '3';
         } else if ($HeridaAbierta >= 4.0001) {
             $notaCondicion = '3';
         } else if ($HeridaCicatrizada >= 7.0001) {
             $notaCondicion = '3';
         } else if ($Machucon >= 8.0001) {
             $notaCondicion = '3';
         } else if ($Lenticelosis >= 3.0001) {
             $notaCondicion = '3';
         } else if ($PardeamientoInterno >= 3.0001) {
             $notaCondicion = '3';
         } else if ($PartiduraPeduncular >= 4.0001) {
             $notaCondicion = '3';
         } else if ($Pudriciones >= 2.0001) {
             $notaCondicion = '3';
         } else if ($PulgonLanigero >= 0.0001) {
             $notaCondicion = '3';
         } else if ($QuemaduraSol >= 4.0001) {
             $notaCondicion = '3';
         } else if ($ResiduosQuimicos >= 0.0001) {
             $notaCondicion = '3';
         } else if ($Sobremadurez >= 4.0001) {
             $notaCondicion = '3';
         } else if ($DanoTijera >= 4.0001) {
             $notaCondicion = '3';
         }


         $embalajeSelect->nota_calidad      = $notaCalidad;
         $embalajeSelect->nota_condicion    = $notaCondicion;
         $embalajeSelect->save();





        return back()
            ->with('Delete-registro', 'ok');


    }




}
