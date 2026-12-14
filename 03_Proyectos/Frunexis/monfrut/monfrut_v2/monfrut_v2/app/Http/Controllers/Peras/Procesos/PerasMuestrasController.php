<?php

namespace App\Http\Controllers\Peras\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Peras\Procesos\PerasProceso;
use App\Models\Peras\Procesos\PerasProcesoEmbalaje;
use App\Models\Peras\Procesos\PerasProcesoMuestra;
use Illuminate\Http\Request;
use Illuminate\Support\Str;



class PerasMuestrasController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }




    //GUARDAR
    public function Save(Request $request, $id)
    {


        $procesos           = PerasProceso::find($id);
        $embalajeSelect     = PerasProcesoEmbalaje::find($request->embalaje_id);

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


        $muestras  = new PerasProcesoMuestra();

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
        $muestras->turno                     = $procesos->turno;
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

        $muestras->bajo_calibre                       = $request->bajo_calibre;
        $muestras->bajo_calibre_porcent               = $request->bajo_calibre_porcent;
        $muestras->sobre_calibre                      = $request->sobre_calibre;
        $muestras->sobre_calibre_porcent              = $request->sobre_calibre_porcent;
        $muestras->fondo_amarillo                     = $request->fondo_amarillo;
        $muestras->fondo_amarillo_porcent             = $request->fondo_amarillo_porcent;
        $muestras->falta_cubrimiento                  = $request->falta_cubrimiento;
        $muestras->falta_cubrimiento_porcent          = $request->falta_cubrimiento_porcent;
        $muestras->manchas                            = $request->manchas;
        $muestras->manchas_porcent                    = $request->manchas_porcent;
        $muestras->roce                               = $request->roce;
        $muestras->roce_porcent                       = $request->roce_porcent;
        $muestras->russet                             = $request->russet;
        $muestras->russet_porcent                     = $request->russet_porcent;
        $muestras->coloracion_severa                  = $request->coloracion_severa;
        $muestras->coloracion_severa_porcent          = $request->coloracion_severa_porcent;
        $muestras->descalibre                         = $request->descalibre;
        $muestras->descalibre_porcent                 = $request->descalibre_porcent;
        $muestras->golpe_sol                          = $request->golpe_sol;
        $muestras->golpe_sol_porcent                  = $request->golpe_sol_porcent;
        $muestras->ramaleo                            = $request->ramaleo;
        $muestras->ramaleo_porcent                    = $request->ramaleo_porcent;
        $muestras->deformes                           = $request->deformes;
        $muestras->deformes_porcent                   = $request->deformes_porcent;
        $muestras->herida_cicatrizada                 = $request->herida_cicatrizada;
        $muestras->herida_cicatrizada_porcent         = $request->herida_cicatrizada_porcent;
        $muestras->litiasis                           = $request->litiasis;
        $muestras->litiasis_porcent                   = $request->litiasis_porcent;
        $muestras->cuello_curvo_severo                = $request->cuello_curvo_severo;
        $muestras->cuello_curvo_severo_porcent        = $request->cuello_curvo_severo_porcent;
        $muestras->dano_heladas                       = $request->dano_heladas;
        $muestras->dano_heladas_porcent               = $request->dano_heladas_porcent;
        $muestras->dano_granizo                       = $request->dano_granizo;
        $muestras->dano_granizo_porcent               = $request->dano_granizo_porcent;
        $muestras->pedunculo_cortado                  = $request->pedunculo_cortado;
        $muestras->pedunculo_cortado_porcent          = $request->pedunculo_cortado_porcent;
        $muestras->sin_pedunculo                      = $request->sin_pedunculo;
        $muestras->sin_pedunculo_porcent              = $request->sin_pedunculo_porcent;
        $muestras->presencia_insecto                  = $request->presencia_insecto;
        $muestras->presencia_insecto_porcent          = $request->presencia_insecto_porcent;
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
        $muestras->chanchito_blanco                   = $request->chanchito_blanco;
        $muestras->chanchito_blanco_porcent	          = $request->chanchito_blanco_porcent;
        $muestras->dano_polilla                       = $request->dano_polilla;
        $muestras->dano_polilla_porcent               = $request->dano_polilla_porcent;
        $muestras->desgarro_peduncular                = $request->desgarro_peduncular;
        $muestras->desgarro_peduncular_porcent        = $request->desgarro_peduncular_porcent;
        $muestras->deshidratacion                     = $request->deshidratacion;
        $muestras->deshidratacion_porcent             = $request->deshidratacion_porcent;
        $muestras->escamas                            = $request->escamas;
        $muestras->escamas_porcent                    = $request->escamas_porcent;
        $muestras->grieta_crecimiento                 = $request->grieta_crecimiento;
        $muestras->grieta_crecimiento_porcent         = $request->grieta_crecimiento_porcent;
        $muestras->herida_peduncular                  = $request->herida_peduncular;
        $muestras->herida_peduncular_porcent          = $request->herida_peduncular_porcent;
        $muestras->heridas                            = $request->heridas;
        $muestras->heridas_porcent                    = $request->heridas_porcent;
        $muestras->machucones                         = $request->machucones;
        $muestras->machucones_porcent                 = $request->machucones_porcent;
        $muestras->partiduras                         = $request->partiduras;
        $muestras->partiduras_porcent                 = $request->partiduras_porcent;
        $muestras->pudriciones                        = $request->pudriciones;
        $muestras->pudriciones_porcent                = $request->pudriciones_porcent;
        $muestras->quemado_sol                        = $request->quemado_sol;
        $muestras->quemado_sol_porcent                = $request->quemado_sol_porcent;
        $muestras->residuos_quimicos                  = $request->residuos_quimicos;
        $muestras->residuos_quimicos_porcent          = $request->residuos_quimicos_porcent;
        $muestras->sobremadurez                       = $request->sobremadurez;
        $muestras->sobremadurez_porcent               = $request->sobremadurez_porcent;
        $muestras->frutos_blandos                     = $request->frutos_blandos;
        $muestras->frutos_blandos_porcent             = $request->frutos_blandos_porcent;
        $muestras->sobremadurez_interno               = $request->sobremadurez_interno;
        $muestras->sobremadurez_interno_porcent       = $request->sobremadurez_interno_porcent;
        $muestras->dano_mecanico                      = $request->dano_mecanico;
        $muestras->dano_mecanico_porcent              = $request->dano_mecanico_porcent;
        $muestras->dano_quimico                       = $request->dano_quimico;
        $muestras->dano_quimico_porcent               = $request->dano_quimico_porcent;
        $muestras->otros_condicion                    = $request->otros_condicion;
        $muestras->otros_condicion_porcent            = $request->otros_condicion_porcent;
        $muestras->sum_condicion                      = $request->sum_condicion;
        $muestras->sum_condicion_porcent              = $request->sum_condicion_porcent;
        $muestras->nota_condicion                     = $request->nota_condicion;


        $muestras->observaciones                      = Str::upper($request->observaciones);
        $muestras->brix                               = $request->brix;
        $muestras->psi_min                            = $minPSIValor;
        $muestras->psi_max                            = $maxPSIValor;
        $muestras->embalaje_id                        = $embalajeSelect->id;
        $muestras->proceso_id                         = $procesos->id;
        $muestras->save();



        //RESULTADOS CALIDAD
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




        //***********************NOTA CALIDAD******************************* */
         //*********CALIDAD*********** */
        //Nota A
        if($FondoAmarillo >= 0 && $FondoAmarillo <= 5.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'FONDO AMARILLO';
        } else if($DanoGranizo >= 0 && $DanoGranizo <= 5.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'DAÑO GRANIZO';
        } else if($DanoHeladas >= 0 && $DanoHeladas <= 5.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'DAÑO HELADAS';
        } else if($FaltaCubrimiento >= 0 && $FaltaCubrimiento <= 5.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'FALTA CUBRIMIENTO';
        } else if($Deformes >= 0 && $Deformes <= 7.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'DEFORMES';
        } else if ($HeridaCicatrizada >= 0 && $HeridaCicatrizada <= 5.0) {
            $notaCalidad  = 'A';
            $causaCalidad = 'HERIDAS CICATRIZADAS';
        } else if($GolpeSol >= 0 && $GolpeSol <= 2.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'GOLPE DE SOL';
        } else if($Litiasis >= 0 && $Litiasis <= 7.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'LITIASIS';
        } else if($Manchas >= 0 && $Manchas <= 7.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'MANCHAS';
        } else if($BajoCalibre >= 0 && $BajoCalibre <= 5.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'BAJO CALIBRE';
        } else if($SobreCalibre >= 0 && $SobreCalibre <= 5.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'SOBRE CALIBRE';
        } else if($Ramaleo >= 0 && $Ramaleo <= 7.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'RAMALEO';
        } else if($Roce >= 0 && $Roce <= 7.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'ROCE';
        } else if($Russet >= 0 && $Russet <= 7.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'RUSSET';
        } else if($CruceCategoria >= 0 && $CruceCategoria <= 10.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'CRUCE CATEGORIA';
        }


        //Nota B
        if($FondoAmarillo >= 5.0001 && $FondoAmarillo <= 7.0){
            $notaCalidad = 'B';
            $causaCalidad = 'FONDO AMARILLO';
        } else if($DanoGranizo >= 5.0001 && $DanoGranizo <= 7.0){
            $notaCalidad = 'B';
            $causaCalidad = 'DAÑO GRANIZO';
        } else if($DanoHeladas >= 5.0001 && $DanoHeladas <= 7.0){
            $notaCalidad = 'B';
            $causaCalidad = 'DAÑO HELADAS';
        } else if($FaltaCubrimiento >= 5.0001 && $FaltaCubrimiento <= 7.0){
            $notaCalidad = 'B';
            $causaCalidad = 'FALTA CUBRIMIENTO';
        } else if($Deformes >= 7.0001 && $Deformes <= 10.0){
            $notaCalidad = 'B';
            $causaCalidad = 'DEFORMES';
        } else if ($HeridaCicatrizada >= 5.0001 && $HeridaCicatrizada <= 7.0) {
            $notaCalidad  = 'B';
            $causaCalidad = 'HERIDAS CICATRIZADAS';
        } else if($GolpeSol >= 2.0001 && $GolpeSol <= 5.0){
            $notaCalidad = 'B';
            $causaCalidad = 'GOLPE DE SOL';
        } else if($Litiasis >= 7.0001 && $Litiasis <= 10.0){
            $notaCalidad = 'B';
            $causaCalidad = 'LITIASIS';
        } else if($Manchas >= 7.0001 && $Manchas <= 10.0){
            $notaCalidad = 'B';
            $causaCalidad = 'MANCHAS';
        } else if($BajoCalibre >= 5.0001 && $BajoCalibre <= 7.0){
            $notaCalidad = 'B';
            $causaCalidad = 'BAJO CALIBRE';
        } else if($SobreCalibre >= 5.0001 && $SobreCalibre <= 7.0){
            $notaCalidad = 'B';
            $causaCalidad = 'SOBRE CALIBRE';
        } else if($Ramaleo >= 7.0001 && $Ramaleo <= 10.0){
            $notaCalidad = 'B';
            $causaCalidad = 'RAMALEO';
        } else if($Roce >= 7.0001 && $Roce <= 10.0){
            $notaCalidad = 'B';
            $causaCalidad = 'ROCE';
        } else if($Russet >= 7.0001 && $Russet <= 10.0){
            $notaCalidad = 'B';
            $causaCalidad = 'RUSSET';
        } else if($CruceCategoria >= 10.0001 && $CruceCategoria <= 15.0){
            $notaCalidad  = 'B';
            $causaCalidad = 'CRUCE CATEGORIA';
        }



        //Nota C
        if($FondoAmarillo >= 7.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'FONDO AMARILLO';
        } else if($DanoGranizo >= 7.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'DAÑO GRANIZO';
        } else if($DanoHeladas >= 7.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'DAÑO HELADAS';
        } else if($FaltaCubrimiento >= 7.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'FALTA CUBRIMIENTO';
        } else if($Deformes >= 10.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'DEFORMES';
        } else if ($HeridaCicatrizada >= 7.0001) {
            $notaCalidad  = 'C';
            $causaCalidad = 'HERIDAS CICATRIZADAS';
        } else if($GolpeSol >= 5.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'GOLPE DE SOL';
        } else if($Litiasis >= 10.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'LITIASIS';
        } else if($Manchas >= 10.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'MANCHAS';
        } else if($BajoCalibre >= 7.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'BAJO CALIBRE';
        } else if($SobreCalibre >= 7.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'SOBRE CALIBRE';
        } else if($Ramaleo >= 10.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'RAMALEO';
        } else if($Roce >= 10.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'ROCE';
        } else if($Russet >= 10.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'RUSSET';
        } else if($CruceCategoria >= 15.0001){
            $notaCalidad  = 'C';
            $causaCalidad = 'CRUCE CATEGORIA';
        }





         //*********CONDICION*********** */
         //Nota 1
         if ($DesgarroPeduncular >= 0 && $DesgarroPeduncular <= 2.0) {
            $notaCondicion  = '1';
            $causaCondicion = 'DESGARRO PEDUNCULAR';
        } else if ($GrietaCrecimiento >= 0 && $GrietaCrecimiento <= 2.0) {
            $notaCondicion  = '1';
            $causaCondicion = 'GRIETA CRECIMIENTO';
        } else if ($HeridaPeduncular >= 0 && $HeridaPeduncular <= 2.0) {
            $notaCondicion  = '1';
            $causaCondicion = 'HERIDA PEDUNCULAR';
        } else if ($HeridasAbiertas >= 0 && $HeridasAbiertas <= 2.0) {
            $notaCondicion  = '1';
            $causaCondicion = 'HERIDAS ABIERTAS';
        }  else if ($Machucones >= 0 && $Machucones <= 4.0) {
            $notaCondicion  = '1';
            $causaCondicion = 'MACHUCONES';
        } else if ($Partiduras >= 0 && $Partiduras <= 2.0) {
            $notaCondicion  = '1';
            $causaCondicion = 'PARTIDURAS';
        }else if ($QuemadoSol >= 0 && $QuemadoSol <= 2.0) {
            $notaCondicion  = '1';
            $causaCondicion = 'QUEMADO DE SOL';
        } else if ($Sobremadurez >= 0 && $Sobremadurez <= 2.0) {
            $notaCondicion  = '1';
            $causaCondicion = 'SOBREMADUREZ';
        }

        //Nota 2
        if ($DesgarroPeduncular >= 2.0001 && $DesgarroPeduncular <= 4.0) {
            $notaCondicion = '2';
            $causaCondicion = 'DESGARRO PEDUNCULAR';
        } else if ($Deshidratacion > 0 && $Deshidratacion <= 3.0) {
            $notaCondicion = '2';
            $causaCondicion = 'DESHIDRATACION';
        } else if ($GrietaCrecimiento >= 2.0001 && $GrietaCrecimiento <= 4.0) {
            $notaCondicion = '2';
            $causaCondicion = 'GRIETA CRECIMIENTO';
        } else if ($HeridaPeduncular >= 2.0001 && $HeridaPeduncular <= 4.0) {
            $notaCondicion = '2';
            $causaCondicion = 'HERIDA PEDUNCULAR';
        } else if ($HeridasAbiertas >= 2.0001 && $HeridasAbiertas <= 4.0) {
            $notaCondicion = '2';
            $causaCondicion = 'HERIDAS ABIERTAS';
        }  else if ($Machucones >= 4.0001 && $Machucones <= 8.0) {
            $notaCondicion = '2';
            $causaCondicion = 'MACHUCONES';
        } else if ($Partiduras >= 2.0001 && $Partiduras <= 4.0) {
            $notaCondicion = '2';
            $causaCondicion = 'PARTIDURAS';
        } else if ($Pudriciones > 0 && $Pudriciones <= 2.0) {
            $notaCondicion = '2';
            $causaCondicion = 'PUDRICIONES';
        } else if ($QuemadoSol >= 2.0001 && $QuemadoSol <= 4.0) {
            $notaCondicion = '2';
            $causaCondicion = 'QUEMADO DE SOL';
        } else if ($Sobremadurez >= 2.0001 && $Sobremadurez <= 4.0) {
            $notaCondicion = '2';
            $causaCondicion = 'SOBREMADUREZ';
        }



        //Nota 3
        if ($ChanchitoBlanco > 0) {
            $notaCondicion = '3';
            $causaCondicion = 'CHANCHITO BLANCO';
        } else if ($DanoPolillas > 0) {
            $notaCondicion = '3';
            $causaCondicion = 'DAÑO POR POLILLAS';
        } else if ($DesgarroPeduncular >= 4.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'DESGARRO PEDUNCULAR';
        } else if ($Deshidratacion >= 3.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'DESHIDRATACION';
        } else if ($Escamas > 0) {
            $notaCondicion = '3';
            $causaCondicion = 'ESCAMAS';
        } else if ($GrietaCrecimiento >= 4.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'GRIETA CRECIMIENTO';
        } else if ($HeridaPeduncular >= 4.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'HERIDA PEDUNCULAR';
        } else if ($HeridasAbiertas >= 4.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'HERIDAS ABIERTAS';
        } else if ($Machucones >= 8.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'MACHUCONES';
        } else if ($Partiduras >= 4.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'PARTIDURAS';
        } else if ($Pudriciones > 2.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'PUDRICIONES';
        } else if ($QuemadoSol >= 4.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'QUEMADO DE SOL';
        } else if ($ResiduosQuimicos > 0) {
            $notaCondicion = '3';
            $causaCondicion = 'RESIDUOS QUIMICOS';
        } else if ($DanoQuimico > 0) {
            $notaCondicion = '3';
            $causaCondicion = 'DAÑO QUIMICO';
        } else if ($Sobremadurez >= 4.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'SOBREMADUREZ';
        }




        $embalajeSelect->nota_calidad       = $notaCalidad;
        $embalajeSelect->causa_calidad      = $causaCalidad;
        $embalajeSelect->nota_condicion    = $notaCondicion;
        $embalajeSelect->causa_condicion   = $causaCondicion;
        $embalajeSelect->save();




        return back()
            ->with('Guardar-registro', 'ok');
    }








    //EDITAR
    public function Edit($id)
    {

        $muestras        = PerasProcesoMuestra::find($id);
        $embalajeSelect  = PerasProcesoEmbalaje::find($muestras->embalaje_id);
        $procesos        = PerasProceso::find($muestras->proceso_id);


         //Calibres
         $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->count();
         if($CalibresVariedad > 0){
             $calibres           = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->get();
         } else {
             $calibres           = ExportadoraCalibreEspecie::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('estado', 'Activo')->get();
         }


        return view('Peras.Procesos.EditarMuestra')
            ->with('muestras', $muestras)
            ->with('procesos', $procesos)
            ->with('calibres', $calibres)
            ->with('embalajeSelect', $embalajeSelect);


    }









    //UPDATE
    public function Update(Request $request, $id)
    {

        $muestras        = PerasProcesoMuestra::find($id);
        $procesos        = PerasProceso::find($muestras->proceso_id);
        $embalajeSelect  = PerasProcesoEmbalaje::find($muestras->embalaje_id);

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

        $muestras->bajo_calibre                       = $request->bajo_calibre;
        $muestras->bajo_calibre_porcent               = $request->bajo_calibre_porcent;
        $muestras->sobre_calibre                      = $request->sobre_calibre;
        $muestras->sobre_calibre_porcent              = $request->sobre_calibre_porcent;

        $muestras->fondo_amarillo                     = $request->fondo_amarillo;
        $muestras->fondo_amarillo_porcent             = $request->fondo_amarillo_porcent;
        $muestras->falta_cubrimiento                  = $request->falta_cubrimiento;
        $muestras->falta_cubrimiento_porcent          = $request->falta_cubrimiento_porcent;
        $muestras->manchas                            = $request->manchas;
        $muestras->manchas_porcent                    = $request->manchas_porcent;
        $muestras->roce                               = $request->roce;
        $muestras->roce_porcent                       = $request->roce_porcent;
        $muestras->russet                             = $request->russet;
        $muestras->russet_porcent                     = $request->russet_porcent;
        $muestras->coloracion_severa                  = $request->coloracion_severa;
        $muestras->coloracion_severa_porcent          = $request->coloracion_severa_porcent;
        $muestras->descalibre                         = $request->descalibre;
        $muestras->descalibre_porcent                 = $request->descalibre_porcent;
        $muestras->golpe_sol                          = $request->golpe_sol;
        $muestras->golpe_sol_porcent                  = $request->golpe_sol_porcent;
        $muestras->ramaleo                            = $request->ramaleo;
        $muestras->ramaleo_porcent                    = $request->ramaleo_porcent;
        $muestras->deformes                           = $request->deformes;
        $muestras->deformes_porcent                   = $request->deformes_porcent;
        $muestras->herida_cicatrizada                 = $request->herida_cicatrizada;
        $muestras->herida_cicatrizada_porcent         = $request->herida_cicatrizada_porcent;
        $muestras->litiasis                           = $request->litiasis;
        $muestras->litiasis_porcent                   = $request->litiasis_porcent;
        $muestras->cuello_curvo_severo                = $request->cuello_curvo_severo;
        $muestras->cuello_curvo_severo_porcent        = $request->cuello_curvo_severo_porcent;
        $muestras->dano_heladas                       = $request->dano_heladas;
        $muestras->dano_heladas_porcent               = $request->dano_heladas_porcent;
        $muestras->dano_granizo                       = $request->dano_granizo;
        $muestras->dano_granizo_porcent               = $request->dano_granizo_porcent;
        $muestras->pedunculo_cortado                  = $request->pedunculo_cortado;
        $muestras->pedunculo_cortado_porcent          = $request->pedunculo_cortado_porcent;
        $muestras->sin_pedunculo                      = $request->sin_pedunculo;
        $muestras->sin_pedunculo_porcent              = $request->sin_pedunculo_porcent;
        $muestras->presencia_insecto                  = $request->presencia_insecto;
        $muestras->presencia_insecto_porcent          = $request->presencia_insecto_porcent;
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
        $muestras->chanchito_blanco                   = $request->chanchito_blanco;
        $muestras->chanchito_blanco_porcent	          = $request->chanchito_blanco_porcent;
        $muestras->dano_polilla                       = $request->dano_polilla;
        $muestras->dano_polilla_porcent               = $request->dano_polilla_porcent;
        $muestras->desgarro_peduncular                = $request->desgarro_peduncular;
        $muestras->desgarro_peduncular_porcent        = $request->desgarro_peduncular_porcent;
        $muestras->deshidratacion                     = $request->deshidratacion;
        $muestras->deshidratacion_porcent             = $request->deshidratacion_porcent;
        $muestras->escamas                            = $request->escamas;
        $muestras->escamas_porcent                    = $request->escamas_porcent;
        $muestras->grieta_crecimiento                 = $request->grieta_crecimiento;
        $muestras->grieta_crecimiento_porcent         = $request->grieta_crecimiento_porcent;
        $muestras->herida_peduncular                  = $request->herida_peduncular;
        $muestras->herida_peduncular_porcent          = $request->herida_peduncular_porcent;
        $muestras->heridas                            = $request->heridas;
        $muestras->heridas_porcent                    = $request->heridas_porcent;
        $muestras->machucones                         = $request->machucones;
        $muestras->machucones_porcent                 = $request->machucones_porcent;
        $muestras->partiduras                         = $request->partiduras;
        $muestras->partiduras_porcent                 = $request->partiduras_porcent;
        $muestras->pudriciones                        = $request->pudriciones;
        $muestras->pudriciones_porcent                = $request->pudriciones_porcent;
        $muestras->quemado_sol                        = $request->quemado_sol;
        $muestras->quemado_sol_porcent                = $request->quemado_sol_porcent;
        $muestras->residuos_quimicos                  = $request->residuos_quimicos;
        $muestras->residuos_quimicos_porcent          = $request->residuos_quimicos_porcent;
        $muestras->sobremadurez                       = $request->sobremadurez;
        $muestras->sobremadurez_porcent               = $request->sobremadurez_porcent;
        $muestras->frutos_blandos                     = $request->frutos_blandos;
        $muestras->frutos_blandos_porcent             = $request->frutos_blandos_porcent;
        $muestras->sobremadurez_interno               = $request->sobremadurez_interno;
        $muestras->sobremadurez_interno_porcent       = $request->sobremadurez_interno_porcent;
        $muestras->dano_mecanico                      = $request->dano_mecanico;
        $muestras->dano_mecanico_porcent              = $request->dano_mecanico_porcent;
        $muestras->dano_quimico                       = $request->dano_quimico;
        $muestras->dano_quimico_porcent               = $request->dano_quimico_porcent;
        $muestras->otros_condicion                    = $request->otros_condicion;
        $muestras->otros_condicion_porcent            = $request->otros_condicion_porcent;
        $muestras->sum_condicion                      = $request->sum_condicion;
        $muestras->sum_condicion_porcent              = $request->sum_condicion_porcent;
        $muestras->nota_condicion                     = $request->nota_condicion;


        $muestras->observaciones                      = Str::upper($request->observaciones);
        $muestras->brix                               = $request->brix;
        $muestras->psi_min                            = $minPSIValor;
        $muestras->psi_max                            = $maxPSIValor;
        $muestras->embalaje_id                        = $embalajeSelect->id;
        $muestras->proceso_id                         = $procesos->id;
        $muestras->save();



         //RESULTADOS CALIDAD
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




         //***********************NOTA CALIDAD******************************* */
          //*********CALIDAD*********** */
         //Nota A
         if($FondoAmarillo >= 0 && $FondoAmarillo <= 5.0){
             $notaCalidad  = 'A';
             $causaCalidad = 'FONDO AMARILLO';
         } else if($DanoGranizo >= 0 && $DanoGranizo <= 5.0){
             $notaCalidad  = 'A';
             $causaCalidad = 'DAÑO GRANIZO';
         } else if($DanoHeladas >= 0 && $DanoHeladas <= 5.0){
             $notaCalidad  = 'A';
             $causaCalidad = 'DAÑO HELADAS';
         } else if($FaltaCubrimiento >= 0 && $FaltaCubrimiento <= 5.0){
             $notaCalidad  = 'A';
             $causaCalidad = 'FALTA CUBRIMIENTO';
         } else if($Deformes >= 0 && $Deformes <= 7.0){
             $notaCalidad  = 'A';
             $causaCalidad = 'DEFORMES';
         } else if ($HeridaCicatrizada >= 0 && $HeridaCicatrizada <= 5.0) {
             $notaCalidad  = 'A';
             $causaCalidad = 'HERIDAS CICATRIZADAS';
         } else if($GolpeSol >= 0 && $GolpeSol <= 2.0){
             $notaCalidad  = 'A';
             $causaCalidad = 'GOLPE DE SOL';
         } else if($Litiasis >= 0 && $Litiasis <= 7.0){
             $notaCalidad  = 'A';
             $causaCalidad = 'LITIASIS';
         } else if($Manchas >= 0 && $Manchas <= 7.0){
             $notaCalidad  = 'A';
             $causaCalidad = 'MANCHAS';
         } else if($BajoCalibre >= 0 && $BajoCalibre <= 5.0){
             $notaCalidad  = 'A';
             $causaCalidad = 'BAJO CALIBRE';
         } else if($SobreCalibre >= 0 && $SobreCalibre <= 5.0){
             $notaCalidad  = 'A';
             $causaCalidad = 'SOBRE CALIBRE';
         } else if($Ramaleo >= 0 && $Ramaleo <= 7.0){
             $notaCalidad  = 'A';
             $causaCalidad = 'RAMALEO';
         } else if($Roce >= 0 && $Roce <= 7.0){
             $notaCalidad  = 'A';
             $causaCalidad = 'ROCE';
         } else if($Russet >= 0 && $Russet <= 7.0){
             $notaCalidad  = 'A';
             $causaCalidad = 'RUSSET';
         } else if($CruceCategoria >= 0 && $CruceCategoria <= 10.0){
             $notaCalidad  = 'A';
             $causaCalidad = 'CRUCE CATEGORIA';
         }


         //Nota B
         if($FondoAmarillo >= 5.0001 && $FondoAmarillo <= 7.0){
             $notaCalidad = 'B';
             $causaCalidad = 'FONDO AMARILLO';
         } else if($DanoGranizo >= 5.0001 && $DanoGranizo <= 7.0){
             $notaCalidad = 'B';
             $causaCalidad = 'DAÑO GRANIZO';
         } else if($DanoHeladas >= 5.0001 && $DanoHeladas <= 7.0){
             $notaCalidad = 'B';
             $causaCalidad = 'DAÑO HELADAS';
         } else if($FaltaCubrimiento >= 5.0001 && $FaltaCubrimiento <= 7.0){
             $notaCalidad = 'B';
             $causaCalidad = 'FALTA CUBRIMIENTO';
         } else if($Deformes >= 7.0001 && $Deformes <= 10.0){
             $notaCalidad = 'B';
             $causaCalidad = 'DEFORMES';
         } else if ($HeridaCicatrizada >= 5.0001 && $HeridaCicatrizada <= 7.0) {
             $notaCalidad  = 'B';
             $causaCalidad = 'HERIDAS CICATRIZADAS';
         } else if($GolpeSol >= 2.0001 && $GolpeSol <= 5.0){
             $notaCalidad = 'B';
             $causaCalidad = 'GOLPE DE SOL';
         } else if($Litiasis >= 7.0001 && $Litiasis <= 10.0){
             $notaCalidad = 'B';
             $causaCalidad = 'LITIASIS';
         } else if($Manchas >= 7.0001 && $Manchas <= 10.0){
             $notaCalidad = 'B';
             $causaCalidad = 'MANCHAS';
         } else if($BajoCalibre >= 5.0001 && $BajoCalibre <= 7.0){
             $notaCalidad = 'B';
             $causaCalidad = 'BAJO CALIBRE';
         } else if($SobreCalibre >= 5.0001 && $SobreCalibre <= 7.0){
             $notaCalidad = 'B';
             $causaCalidad = 'SOBRE CALIBRE';
         } else if($Ramaleo >= 7.0001 && $Ramaleo <= 10.0){
             $notaCalidad = 'B';
             $causaCalidad = 'RAMALEO';
         } else if($Roce >= 7.0001 && $Roce <= 10.0){
             $notaCalidad = 'B';
             $causaCalidad = 'ROCE';
         } else if($Russet >= 7.0001 && $Russet <= 10.0){
             $notaCalidad = 'B';
             $causaCalidad = 'RUSSET';
         } else if($CruceCategoria >= 10.0001 && $CruceCategoria <= 15.0){
             $notaCalidad  = 'B';
             $causaCalidad = 'CRUCE CATEGORIA';
         }



         //Nota C
         if($FondoAmarillo >= 7.0001){
             $notaCalidad = 'C';
             $causaCalidad = 'FONDO AMARILLO';
         } else if($DanoGranizo >= 7.0001){
             $notaCalidad = 'C';
             $causaCalidad = 'DAÑO GRANIZO';
         } else if($DanoHeladas >= 7.0001){
             $notaCalidad = 'C';
             $causaCalidad = 'DAÑO HELADAS';
         } else if($FaltaCubrimiento >= 7.0001){
             $notaCalidad = 'C';
             $causaCalidad = 'FALTA CUBRIMIENTO';
         } else if($Deformes >= 10.0001){
             $notaCalidad = 'C';
             $causaCalidad = 'DEFORMES';
         } else if ($HeridaCicatrizada >= 7.0001) {
             $notaCalidad  = 'C';
             $causaCalidad = 'HERIDAS CICATRIZADAS';
         } else if($GolpeSol >= 5.0001){
             $notaCalidad = 'C';
             $causaCalidad = 'GOLPE DE SOL';
         } else if($Litiasis >= 10.0001){
             $notaCalidad = 'C';
             $causaCalidad = 'LITIASIS';
         } else if($Manchas >= 10.0001){
             $notaCalidad = 'C';
             $causaCalidad = 'MANCHAS';
         } else if($BajoCalibre >= 7.0001){
             $notaCalidad = 'C';
             $causaCalidad = 'BAJO CALIBRE';
         } else if($SobreCalibre >= 7.0001){
             $notaCalidad = 'C';
             $causaCalidad = 'SOBRE CALIBRE';
         } else if($Ramaleo >= 10.0001){
             $notaCalidad = 'C';
             $causaCalidad = 'RAMALEO';
         } else if($Roce >= 10.0001){
             $notaCalidad = 'C';
             $causaCalidad = 'ROCE';
         } else if($Russet >= 10.0001){
             $notaCalidad = 'C';
             $causaCalidad = 'RUSSET';
         } else if($CruceCategoria >= 15.0001){
             $notaCalidad  = 'C';
             $causaCalidad = 'CRUCE CATEGORIA';
         }





          //*********CONDICION*********** */
          //Nota 1
          if ($DesgarroPeduncular >= 0 && $DesgarroPeduncular <= 2.0) {
             $notaCondicion  = '1';
             $causaCondicion = 'DESGARRO PEDUNCULAR';
         } else if ($GrietaCrecimiento >= 0 && $GrietaCrecimiento <= 2.0) {
             $notaCondicion  = '1';
             $causaCondicion = 'GRIETA CRECIMIENTO';
         } else if ($HeridaPeduncular >= 0 && $HeridaPeduncular <= 2.0) {
             $notaCondicion  = '1';
             $causaCondicion = 'HERIDA PEDUNCULAR';
         } else if ($HeridasAbiertas >= 0 && $HeridasAbiertas <= 2.0) {
             $notaCondicion  = '1';
             $causaCondicion = 'HERIDAS ABIERTAS';
         }  else if ($Machucones >= 0 && $Machucones <= 4.0) {
             $notaCondicion  = '1';
             $causaCondicion = 'MACHUCONES';
         } else if ($Partiduras >= 0 && $Partiduras <= 2.0) {
             $notaCondicion  = '1';
             $causaCondicion = 'PARTIDURAS';
         }else if ($QuemadoSol >= 0 && $QuemadoSol <= 2.0) {
             $notaCondicion  = '1';
             $causaCondicion = 'QUEMADO DE SOL';
         } else if ($Sobremadurez >= 0 && $Sobremadurez <= 2.0) {
             $notaCondicion  = '1';
             $causaCondicion = 'SOBREMADUREZ';
         }

         //Nota 2
         if ($DesgarroPeduncular >= 2.0001 && $DesgarroPeduncular <= 4.0) {
             $notaCondicion = '2';
             $causaCondicion = 'DESGARRO PEDUNCULAR';
         } else if ($Deshidratacion > 0 && $Deshidratacion <= 3.0) {
             $notaCondicion = '2';
             $causaCondicion = 'DESHIDRATACION';
         } else if ($GrietaCrecimiento >= 2.0001 && $GrietaCrecimiento <= 4.0) {
             $notaCondicion = '2';
             $causaCondicion = 'GRIETA CRECIMIENTO';
         } else if ($HeridaPeduncular >= 2.0001 && $HeridaPeduncular <= 4.0) {
             $notaCondicion = '2';
             $causaCondicion = 'HERIDA PEDUNCULAR';
         } else if ($HeridasAbiertas >= 2.0001 && $HeridasAbiertas <= 4.0) {
             $notaCondicion = '2';
             $causaCondicion = 'HERIDAS ABIERTAS';
         }  else if ($Machucones >= 4.0001 && $Machucones <= 8.0) {
             $notaCondicion = '2';
             $causaCondicion = 'MACHUCONES';
         } else if ($Partiduras >= 2.0001 && $Partiduras <= 4.0) {
             $notaCondicion = '2';
             $causaCondicion = 'PARTIDURAS';
         } else if ($Pudriciones > 0 && $Pudriciones <= 2.0) {
             $notaCondicion = '2';
             $causaCondicion = 'PUDRICIONES';
         } else if ($QuemadoSol >= 2.0001 && $QuemadoSol <= 4.0) {
             $notaCondicion = '2';
             $causaCondicion = 'QUEMADO DE SOL';
         } else if ($Sobremadurez >= 2.0001 && $Sobremadurez <= 4.0) {
             $notaCondicion = '2';
             $causaCondicion = 'SOBREMADUREZ';
         }



         //Nota 3
         if ($ChanchitoBlanco > 0) {
             $notaCondicion = '3';
             $causaCondicion = 'CHANCHITO BLANCO';
         } else if ($DanoPolillas > 0) {
             $notaCondicion = '3';
             $causaCondicion = 'DAÑO POR POLILLAS';
         } else if ($DesgarroPeduncular >= 4.0001) {
             $notaCondicion = '3';
             $causaCondicion = 'DESGARRO PEDUNCULAR';
         } else if ($Deshidratacion >= 3.0001) {
             $notaCondicion = '3';
             $causaCondicion = 'DESHIDRATACION';
         } else if ($Escamas > 0) {
             $notaCondicion = '3';
             $causaCondicion = 'ESCAMAS';
         } else if ($GrietaCrecimiento >= 4.0001) {
             $notaCondicion = '3';
             $causaCondicion = 'GRIETA CRECIMIENTO';
         } else if ($HeridaPeduncular >= 4.0001) {
             $notaCondicion = '3';
             $causaCondicion = 'HERIDA PEDUNCULAR';
         } else if ($HeridasAbiertas >= 4.0001) {
             $notaCondicion = '3';
             $causaCondicion = 'HERIDAS ABIERTAS';
         } else if ($Machucones >= 8.0001) {
             $notaCondicion = '3';
             $causaCondicion = 'MACHUCONES';
         } else if ($Partiduras >= 4.0001) {
             $notaCondicion = '3';
             $causaCondicion = 'PARTIDURAS';
         } else if ($Pudriciones > 2.0001) {
             $notaCondicion = '3';
             $causaCondicion = 'PUDRICIONES';
         } else if ($QuemadoSol >= 4.0001) {
             $notaCondicion = '3';
             $causaCondicion = 'QUEMADO DE SOL';
         } else if ($ResiduosQuimicos > 0) {
             $notaCondicion = '3';
             $causaCondicion = 'RESIDUOS QUIMICOS';
         } else if ($DanoQuimico > 0) {
             $notaCondicion = '3';
             $causaCondicion = 'DAÑO QUIMICO';
         } else if ($Sobremadurez >= 4.0001) {
             $notaCondicion = '3';
             $causaCondicion = 'SOBREMADUREZ';
         }




         $embalajeSelect->nota_calidad       = $notaCalidad;
         $embalajeSelect->causa_calidad      = $causaCalidad;
         $embalajeSelect->nota_condicion    = $notaCondicion;
         $embalajeSelect->causa_condicion   = $causaCondicion;
         $embalajeSelect->save();






        return redirect(url('Peras/Procesos/Embalaje', ['id' => $procesos->id, 'muestra' => $muestras->Embalaje->numero ]))
            ->with('Update-registro', 'ok');
    }








    //DELETE
    public function Delete(Request $request, $id)
    {

        $procesos          = PerasProceso::find($request->proceso_id);
        $embalajeSelect    = PerasProcesoEmbalaje::find($request->embalaje_id);

        $muestras = PerasProcesoMuestra::find($id);
        $muestras->delete();



           //RESULTADOS CALIDAD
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




        //***********************NOTA CALIDAD******************************* */
         //*********CALIDAD*********** */
        //Nota A
        if($FondoAmarillo >= 0 && $FondoAmarillo <= 5.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'FONDO AMARILLO';
        } else if($DanoGranizo >= 0 && $DanoGranizo <= 5.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'DAÑO GRANIZO';
        } else if($DanoHeladas >= 0 && $DanoHeladas <= 5.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'DAÑO HELADAS';
        } else if($FaltaCubrimiento >= 0 && $FaltaCubrimiento <= 5.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'FALTA CUBRIMIENTO';
        } else if($Deformes >= 0 && $Deformes <= 7.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'DEFORMES';
        } else if ($HeridaCicatrizada >= 0 && $HeridaCicatrizada <= 5.0) {
            $notaCalidad  = 'A';
            $causaCalidad = 'HERIDAS CICATRIZADAS';
        } else if($GolpeSol >= 0 && $GolpeSol <= 2.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'GOLPE DE SOL';
        } else if($Litiasis >= 0 && $Litiasis <= 7.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'LITIASIS';
        } else if($Manchas >= 0 && $Manchas <= 7.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'MANCHAS';
        } else if($BajoCalibre >= 0 && $BajoCalibre <= 5.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'BAJO CALIBRE';
        } else if($SobreCalibre >= 0 && $SobreCalibre <= 5.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'SOBRE CALIBRE';
        } else if($Ramaleo >= 0 && $Ramaleo <= 7.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'RAMALEO';
        } else if($Roce >= 0 && $Roce <= 7.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'ROCE';
        } else if($Russet >= 0 && $Russet <= 7.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'RUSSET';
        } else if($CruceCategoria >= 0 && $CruceCategoria <= 10.0){
            $notaCalidad  = 'A';
            $causaCalidad = 'CRUCE CATEGORIA';
        }


        //Nota B
        if($FondoAmarillo >= 5.0001 && $FondoAmarillo <= 7.0){
            $notaCalidad = 'B';
            $causaCalidad = 'FONDO AMARILLO';
        } else if($DanoGranizo >= 5.0001 && $DanoGranizo <= 7.0){
            $notaCalidad = 'B';
            $causaCalidad = 'DAÑO GRANIZO';
        } else if($DanoHeladas >= 5.0001 && $DanoHeladas <= 7.0){
            $notaCalidad = 'B';
            $causaCalidad = 'DAÑO HELADAS';
        } else if($FaltaCubrimiento >= 5.0001 && $FaltaCubrimiento <= 7.0){
            $notaCalidad = 'B';
            $causaCalidad = 'FALTA CUBRIMIENTO';
        } else if($Deformes >= 7.0001 && $Deformes <= 10.0){
            $notaCalidad = 'B';
            $causaCalidad = 'DEFORMES';
        } else if ($HeridaCicatrizada >= 5.0001 && $HeridaCicatrizada <= 7.0) {
            $notaCalidad  = 'B';
            $causaCalidad = 'HERIDAS CICATRIZADAS';
        } else if($GolpeSol >= 2.0001 && $GolpeSol <= 5.0){
            $notaCalidad = 'B';
            $causaCalidad = 'GOLPE DE SOL';
        } else if($Litiasis >= 7.0001 && $Litiasis <= 10.0){
            $notaCalidad = 'B';
            $causaCalidad = 'LITIASIS';
        } else if($Manchas >= 7.0001 && $Manchas <= 10.0){
            $notaCalidad = 'B';
            $causaCalidad = 'MANCHAS';
        } else if($BajoCalibre >= 5.0001 && $BajoCalibre <= 7.0){
            $notaCalidad = 'B';
            $causaCalidad = 'BAJO CALIBRE';
        } else if($SobreCalibre >= 5.0001 && $SobreCalibre <= 7.0){
            $notaCalidad = 'B';
            $causaCalidad = 'SOBRE CALIBRE';
        } else if($Ramaleo >= 7.0001 && $Ramaleo <= 10.0){
            $notaCalidad = 'B';
            $causaCalidad = 'RAMALEO';
        } else if($Roce >= 7.0001 && $Roce <= 10.0){
            $notaCalidad = 'B';
            $causaCalidad = 'ROCE';
        } else if($Russet >= 7.0001 && $Russet <= 10.0){
            $notaCalidad = 'B';
            $causaCalidad = 'RUSSET';
        } else if($CruceCategoria >= 10.0001 && $CruceCategoria <= 15.0){
            $notaCalidad  = 'B';
            $causaCalidad = 'CRUCE CATEGORIA';
        }



        //Nota C
        if($FondoAmarillo >= 7.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'FONDO AMARILLO';
        } else if($DanoGranizo >= 7.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'DAÑO GRANIZO';
        } else if($DanoHeladas >= 7.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'DAÑO HELADAS';
        } else if($FaltaCubrimiento >= 7.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'FALTA CUBRIMIENTO';
        } else if($Deformes >= 10.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'DEFORMES';
        } else if ($HeridaCicatrizada >= 7.0001) {
            $notaCalidad  = 'C';
            $causaCalidad = 'HERIDAS CICATRIZADAS';
        } else if($GolpeSol >= 5.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'GOLPE DE SOL';
        } else if($Litiasis >= 10.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'LITIASIS';
        } else if($Manchas >= 10.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'MANCHAS';
        } else if($BajoCalibre >= 7.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'BAJO CALIBRE';
        } else if($SobreCalibre >= 7.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'SOBRE CALIBRE';
        } else if($Ramaleo >= 10.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'RAMALEO';
        } else if($Roce >= 10.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'ROCE';
        } else if($Russet >= 10.0001){
            $notaCalidad = 'C';
            $causaCalidad = 'RUSSET';
        } else if($CruceCategoria >= 15.0001){
            $notaCalidad  = 'C';
            $causaCalidad = 'CRUCE CATEGORIA';
        }





         //*********CONDICION*********** */
         //Nota 1
         if ($DesgarroPeduncular >= 0 && $DesgarroPeduncular <= 2.0) {
            $notaCondicion  = '1';
            $causaCondicion = 'DESGARRO PEDUNCULAR';
        } else if ($GrietaCrecimiento >= 0 && $GrietaCrecimiento <= 2.0) {
            $notaCondicion  = '1';
            $causaCondicion = 'GRIETA CRECIMIENTO';
        } else if ($HeridaPeduncular >= 0 && $HeridaPeduncular <= 2.0) {
            $notaCondicion  = '1';
            $causaCondicion = 'HERIDA PEDUNCULAR';
        } else if ($HeridasAbiertas >= 0 && $HeridasAbiertas <= 2.0) {
            $notaCondicion  = '1';
            $causaCondicion = 'HERIDAS ABIERTAS';
        }  else if ($Machucones >= 0 && $Machucones <= 4.0) {
            $notaCondicion  = '1';
            $causaCondicion = 'MACHUCONES';
        } else if ($Partiduras >= 0 && $Partiduras <= 2.0) {
            $notaCondicion  = '1';
            $causaCondicion = 'PARTIDURAS';
        }else if ($QuemadoSol >= 0 && $QuemadoSol <= 2.0) {
            $notaCondicion  = '1';
            $causaCondicion = 'QUEMADO DE SOL';
        } else if ($Sobremadurez >= 0 && $Sobremadurez <= 2.0) {
            $notaCondicion  = '1';
            $causaCondicion = 'SOBREMADUREZ';
        }

        //Nota 2
        if ($DesgarroPeduncular >= 2.0001 && $DesgarroPeduncular <= 4.0) {
            $notaCondicion = '2';
            $causaCondicion = 'DESGARRO PEDUNCULAR';
        } else if ($Deshidratacion > 0 && $Deshidratacion <= 3.0) {
            $notaCondicion = '2';
            $causaCondicion = 'DESHIDRATACION';
        } else if ($GrietaCrecimiento >= 2.0001 && $GrietaCrecimiento <= 4.0) {
            $notaCondicion = '2';
            $causaCondicion = 'GRIETA CRECIMIENTO';
        } else if ($HeridaPeduncular >= 2.0001 && $HeridaPeduncular <= 4.0) {
            $notaCondicion = '2';
            $causaCondicion = 'HERIDA PEDUNCULAR';
        } else if ($HeridasAbiertas >= 2.0001 && $HeridasAbiertas <= 4.0) {
            $notaCondicion = '2';
            $causaCondicion = 'HERIDAS ABIERTAS';
        }  else if ($Machucones >= 4.0001 && $Machucones <= 8.0) {
            $notaCondicion = '2';
            $causaCondicion = 'MACHUCONES';
        } else if ($Partiduras >= 2.0001 && $Partiduras <= 4.0) {
            $notaCondicion = '2';
            $causaCondicion = 'PARTIDURAS';
        } else if ($Pudriciones > 0 && $Pudriciones <= 2.0) {
            $notaCondicion = '2';
            $causaCondicion = 'PUDRICIONES';
        } else if ($QuemadoSol >= 2.0001 && $QuemadoSol <= 4.0) {
            $notaCondicion = '2';
            $causaCondicion = 'QUEMADO DE SOL';
        } else if ($Sobremadurez >= 2.0001 && $Sobremadurez <= 4.0) {
            $notaCondicion = '2';
            $causaCondicion = 'SOBREMADUREZ';
        }



        //Nota 3
        if ($ChanchitoBlanco > 0) {
            $notaCondicion = '3';
            $causaCondicion = 'CHANCHITO BLANCO';
        } else if ($DanoPolillas > 0) {
            $notaCondicion = '3';
            $causaCondicion = 'DAÑO POR POLILLAS';
        } else if ($DesgarroPeduncular >= 4.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'DESGARRO PEDUNCULAR';
        } else if ($Deshidratacion >= 3.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'DESHIDRATACION';
        } else if ($Escamas > 0) {
            $notaCondicion = '3';
            $causaCondicion = 'ESCAMAS';
        } else if ($GrietaCrecimiento >= 4.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'GRIETA CRECIMIENTO';
        } else if ($HeridaPeduncular >= 4.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'HERIDA PEDUNCULAR';
        } else if ($HeridasAbiertas >= 4.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'HERIDAS ABIERTAS';
        } else if ($Machucones >= 8.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'MACHUCONES';
        } else if ($Partiduras >= 4.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'PARTIDURAS';
        } else if ($Pudriciones > 2.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'PUDRICIONES';
        } else if ($QuemadoSol >= 4.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'QUEMADO DE SOL';
        } else if ($ResiduosQuimicos > 0) {
            $notaCondicion = '3';
            $causaCondicion = 'RESIDUOS QUIMICOS';
        } else if ($DanoQuimico > 0) {
            $notaCondicion = '3';
            $causaCondicion = 'DAÑO QUIMICO';
        } else if ($Sobremadurez >= 4.0001) {
            $notaCondicion = '3';
            $causaCondicion = 'SOBREMADUREZ';
        }




        $embalajeSelect->nota_calidad       = $notaCalidad;
        $embalajeSelect->causa_calidad      = $causaCalidad;
        $embalajeSelect->nota_condicion    = $notaCondicion;
        $embalajeSelect->causa_condicion   = $causaCondicion;
        $embalajeSelect->save();





        return back()
            ->with('Delete-registro', 'ok');


    }



}
