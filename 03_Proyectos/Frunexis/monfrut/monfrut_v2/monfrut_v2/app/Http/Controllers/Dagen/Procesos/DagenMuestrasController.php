<?php

namespace App\Http\Controllers\Dagen\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Dagen\Procesos\DagenProceso;
use App\Models\Dagen\Procesos\DagenProcesoEmbalaje;
use App\Models\Dagen\Procesos\DagenProcesoMuestra;
use App\Models\Especies\Calibre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;



class DagenMuestrasController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }




    //GUARDAR
    public function Save(Request $request, $id)
    {


        $procesos           = DagenProceso::find($id);
        $embalajeSelect     = DagenProcesoEmbalaje::find($request->embalaje_id);

        //PLU
        if($embalajeSelect->posee_plu == 'SI'){

            $ConPLU         = $request->numero_frutos-$request->sin_plu;
            $ConPLUPorcent  = 100-$request->sin_plu_porcent;

        } else {
            $ConPLU         = NULL;
            $ConPLUPorcent  = NULL;
        }


        $muestras  = new DagenProcesoMuestra();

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

        $muestras->fondo_verde                        = $request->fondo_verde;
        $muestras->fondo_verde_porcent                = $request->fondo_verde_porcent;
        $muestras->cuerudo_severo                     = $request->cuerudo_severo;
        $muestras->cuerudo_severo_porcent             = $request->cuerudo_severo_porcent;
        $muestras->falta_cubrimiento                  = $request->falta_cubrimiento;
        $muestras->falta_cubrimiento_porcent          = $request->falta_cubrimiento_porcent;
        $muestras->deformes                           = $request->deformes;
        $muestras->deformes_porcent                   = $request->deformes_porcent;
        $muestras->dobles                             = $request->dobles;
        $muestras->dobles_porcent                     = $request->dobles_porcent;
        $muestras->manchas                            = $request->manchas;
        $muestras->manchas_porcent                    = $request->manchas_porcent;
        $muestras->roce                               = $request->roce;
        $muestras->roce_porcent                       = $request->roce_porcent;
        $muestras->golpe_sol                          = $request->golpe_sol;
        $muestras->golpe_sol_porcent                  = $request->golpe_sol_porcent;
        $muestras->russet                             = $request->russet;
        $muestras->russet_porcent                     = $request->russet_porcent;
        $muestras->heridas_cicatrizadas               = $request->heridas_cicatrizadas;
        $muestras->heridas_cicatrizadas_porcent       = $request->heridas_cicatrizadas_porcent;
        $muestras->bajo_calibre                       = $request->bajo_calibre;
        $muestras->bajo_calibre_porcent               = $request->bajo_calibre_porcent;
        $muestras->sobre_calibre                      = $request->sobre_calibre;
        $muestras->sobre_calibre_porcent              = $request->sobre_calibre_porcent;
        $muestras->cajas_bajo_peso                    = $request->cajas_bajo_peso;
        $muestras->cajas_bajo_peso_porcent            = $request->cajas_bajo_peso_porcent;
        $muestras->otros_calidad                      = $request->otros_calidad;
        $muestras->otros_calidad_porcent              = $request->otros_calidad_porcent;

        $muestras->sum_calidad                        = $request->sum_calidad;
        $muestras->sum_calidad_porcent                = $request->sum_calidad_porcent;
        $muestras->nota_calidad                       = $request->nota_calidad;


        //CONDICION
        $muestras->ausencia_pedunculo                 = $request->ausencia_pedunculo;
        $muestras->ausencia_pedunculo_porcent         = $request->ausencia_pedunculo_porcent;
        $muestras->deshidratacion                     = $request->deshidratacion;
        $muestras->deshidratacion_porcent             = $request->deshidratacion_porcent;
        $muestras->desgarro_peduncular                = $request->desgarro_peduncular;
        $muestras->desgarro_peduncular_porcent        = $request->desgarro_peduncular_porcent;
        $muestras->fruta_blanda                       = $request->fruta_blanda;
        $muestras->fruta_blanda_porcent               = $request->fruta_blanda_porcent;
        $muestras->sobremadurez                       = $request->sobremadurez;
        $muestras->sobremadurez_porcent               = $request->sobremadurez_porcent;
        $muestras->goma_externa                       = $request->goma_externa;
        $muestras->goma_externa_porcent               = $request->goma_externa_porcent;
        $muestras->grieta_crecimiento                 = $request->grieta_crecimiento;
        $muestras->grieta_crecimiento_porcent         = $request->grieta_crecimiento_porcent;
        $muestras->herida_abierta                     = $request->herida_abierta;
        $muestras->herida_abierta_porcent             = $request->herida_abierta_porcent;
        $muestras->machucones                         = $request->machucones;
        $muestras->machucones_porcent                 = $request->machucones_porcent;
        $muestras->partidura                          = $request->partidura;
        $muestras->partidura_porcent                  = $request->partidura_porcent;
        $muestras->sutura_abierta                     = $request->sutura_abierta;
        $muestras->sutura_abierta_porcent             = $request->sutura_abierta_porcent;
        $muestras->pudriciones                        = $request->pudriciones;
        $muestras->pudriciones_porcent                = $request->pudriciones_porcent;
        $muestras->residuos_quimicos                  = $request->residuos_quimicos;
        $muestras->residuos_quimicos_porcent          = $request->residuos_quimicos_porcent;
        $muestras->dano_insectos                      = $request->dano_insectos;
        $muestras->dano_insectos_porcent              = $request->dano_insectos_porcent;
        $muestras->hombros_blandos                    = $request->hombros_blandos;
        $muestras->hombros_blandos_porcent            = $request->hombros_blandos_porcent;
        $muestras->quemado_sol                        = $request->quemado_sol;
        $muestras->quemado_sol_porcent                = $request->quemado_sol_porcent;
        $muestras->otros_condicion                    = $request->otros_condicion;
        $muestras->otros_condicion_porcent            = $request->otros_condicion_porcent;

        $muestras->sum_condicion                      = $request->sum_condicion;
        $muestras->sum_condicion_porcent              = $request->sum_condicion_porcent;
        $muestras->nota_condicion                     = $request->nota_condicion;


        $muestras->observaciones                      = Str::upper($request->observaciones);
        $muestras->brix                               = $request->brix;
        $muestras->psi_mejilla                        = $request->psi_mejilla;
        $muestras->embalaje_id                        = $embalajeSelect->id;
        $muestras->proceso_id                         = $procesos->id;
        $muestras->save();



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




        //***********************NOTA CALIDAD******************************* */
         //Nota Calidad
        //Nota A
        if($FondoVerde >= 0 && $FondoVerde <= 5.0){
            $notaCalidad = 'A';

        } else if($CuerudoSevero >= 0 && $CuerudoSevero <= 8.0){
            $notaCalidad = 'A';

        } else if($FaltaCubrimiento >= 0 && $FaltaCubrimiento <= 5.0){
            $notaCalidad = 'A';

        } else if($Deformes >= 0 && $Deformes <= 6.0){
            $notaCalidad = 'A';

        } else if($FrutosDobles >= 0 && $FrutosDobles <= 4.0){
            $notaCalidad = 'A';

        } else if($GolpeSol >= 0 && $GolpeSol <= 4.0){
            $notaCalidad = 'A';

        } else if($Roce >= 0 && $Roce <= 8.0){
            $notaCalidad = 'A';

        } else if($Manchas >= 0 && $Manchas <= 8.0){
            $notaCalidad = 'A';

        } else if($Russet >= 0 && $Russet <= 7.0){
            $notaCalidad = 'A';

        } else if($HeridasCicatrizadas >= 0 && $HeridasCicatrizadas <= 6.0){
            $notaCalidad = 'A';

        } else if($BajoCalibre >= 0 && $BajoCalibre <= 5.0){
            $notaCalidad = 'A';

        } else if($SobreCalibre >= 0 && $SobreCalibre <= 10.0){
            $notaCalidad = 'A';

        } else if($CajasBajoPeso >= 0 && $CajasBajoPeso <= 5.0){
            $notaCalidad = 'A';

        }

        //Nota B
        if($FondoVerde >= 5.0001 && $FondoVerde <= 7.0){
            $notaCalidad = 'B';

        } else if($CuerudoSevero >= 8.0001 && $CuerudoSevero <= 11.0){
            $notaCalidad = 'B';

        } else if($FaltaCubrimiento >= 5.0001 && $FaltaCubrimiento <= 7.0){
            $notaCalidad = 'B';

        } else if($Deformes >= 6.0001 && $Deformes <= 10.0){
            $notaCalidad = 'B';

        } else if($FrutosDobles >= 4.0001 && $FrutosDobles <= 8.0){
            $notaCalidad = 'B';

        } else if($GolpeSol >= 4.0001 && $GolpeSol <= 8.0){
            $notaCalidad = 'B';

        } else if($Roce >= 8.0001 && $Roce <= 11.0){
            $notaCalidad = 'B';

        } else if($Manchas >= 8.0001 && $Manchas <= 11.0){
            $notaCalidad = 'B';

        } else if($Russet >= 7.0001 && $Russet <= 10.0){
            $notaCalidad = 'B';

        } else if($HeridasCicatrizadas >= 6.0001 && $HeridasCicatrizadas <= 10.0){
            $notaCalidad = 'B';

        } else if($BajoCalibre >= 5.0001 && $BajoCalibre <= 7.0){
            $notaCalidad = 'B';

        } else if($SobreCalibre >= 10.0001 && $SobreCalibre <= 15.0){
            $notaCalidad = 'B';

        } else if($CajasBajoPeso >= 5.0001 && $CajasBajoPeso <= 7.0){
            $notaCalidad = 'B';

        }


        //Nota C
        if($FondoVerde >= 7.0001){
            $notaCalidad = 'C';

        } else if($CuerudoSevero >= 11.0001){
            $notaCalidad = 'C';

        } else if($FaltaCubrimiento >= 7.0001){
            $notaCalidad = 'C';

        } else if($Deformes >= 10.0001){
            $notaCalidad = 'C';

        } else if($FrutosDobles >= 8.0001){
            $notaCalidad = 'C';

        } else if($GolpeSol >= 8.0001){
            $notaCalidad = 'C';

        } else if($Roce >= 11.0001){
            $notaCalidad = 'C';

        } else if($Manchas >= 11.0001){
            $notaCalidad = 'C';

        } else if($Russet >= 10.0001){
            $notaCalidad = 'C';

        } else if($HeridasCicatrizadas >= 10.0001){
            $notaCalidad = 'C';

        } else if($BajoCalibre >= 7.0001){
            $notaCalidad = 'C';

        } else if($SobreCalibre >= 15.0001){
            $notaCalidad = 'C';

        } else if($CajasBajoPeso >= 7.0001){
            $notaCalidad = 'C';

        }




       //***********************NOTA CONDICION******************************* */
       if ($AusenciaPedunculo >= 0 && $AusenciaPedunculo <= 8.0) {
        $notaCondicion = '1';

    } else if ($Deshidratacion >= 0 && $Deshidratacion <= 2.0) {
        $notaCondicion = '1';

    } else if ($DesgarroPeduncular >= 0 && $DesgarroPeduncular <= 2.0) {
        $notaCondicion = '1';

    } else if ($FrutosBlandos >= 0 && $FrutosBlandos <= 2.0) {
        $notaCondicion = '1';

    } else if ($Sobremadurez >= 0 && $Sobremadurez <= 2.0) {
        $notaCondicion = '1';

    } else if ($GrietaCrecimiento >= 0 && $GrietaCrecimiento <= 2.0) {
        $notaCondicion = '1';

    } else if ($HeridasAbiertas >= 0 && $HeridasAbiertas <= 2.0) {
        $notaCondicion = '1';

    } else if ($Machucones >= 0 && $Machucones <= 2.0) {
        $notaCondicion = '1';

    } else if ($Partiduras >= 0 && $Partiduras <= 2.0) {
        $notaCondicion = '1';

    } else if ($SuturaAbierta >= 0 && $SuturaAbierta <= 2.0) {
        $notaCondicion = '1';

    } else if ($QuemadoSol >= 0 && $QuemadoSol <= 2.0) {
        $notaCondicion = '1';

    } else if ($HombrosBlandos >= 0 && $HombrosBlandos <= 3.0) {
        $notaCondicion = '1';

    }


    //Nota 2
    if ($AusenciaPedunculo >= 8.0001 && $AusenciaPedunculo <= 11.0) {
        $notaCondicion = '2';

    } else if ($Deshidratacion >= 2.0001 && $Deshidratacion <= 4.0) {
        $notaCondicion = '2';

    } else if ($DesgarroPeduncular >= 2.0001 && $DesgarroPeduncular <= 4.0) {
        $notaCondicion = '2';

    } else if ($FrutosBlandos >= 2.0001 && $FrutosBlandos <= 4.0) {
        $notaCondicion = '2';

    } else if ($Sobremadurez >= 2.0001 && $Sobremadurez <= 4.0) {
        $notaCondicion = '2';

    } else if ($GrietaCrecimiento >= 2.0001 && $GrietaCrecimiento <= 5.0) {
        $notaCondicion = '2';

    } else if ($HeridasAbiertas >= 2.0001 && $HeridasAbiertas <= 4.0) {
        $notaCondicion = '2';

    } else if ($Machucones >= 2.0001 && $Machucones <= 5.0) {
        $notaCondicion = '2';

    } else if ($Partiduras >= 2.0001 && $Partiduras <= 5.0) {
        $notaCondicion = '2';

    } else if ($SuturaAbierta >= 2.0001 && $SuturaAbierta <= 4.0) {
        $notaCondicion = '2';

    } else if ($QuemadoSol >= 2.0001 && $QuemadoSol <= 4.0) {
        $notaCondicion = '2';

    } else if ($HombrosBlandos >= 3.0001 && $HombrosBlandos <= 6.0) {
        $notaCondicion = '2';

    }


    //Nota 3
    if ($AusenciaPedunculo >= 11.0001) {
        $notaCondicion = '3';

    } else if ($Deshidratacion >= 4.0001) {
        $notaCondicion = '3';

    } else if ($DesgarroPeduncular >= 4.0001) {
        $notaCondicion = '3';

    } else if ($FrutosBlandos >= 4.0001) {
        $notaCondicion = '3';

    } else if ($Sobremadurez >= 4.0001) {
        $notaCondicion = '3';

    } else if ($GrietaCrecimiento >= 5.0001) {
        $notaCondicion = '3';

    } else if ($HeridasAbiertas >= 4.0001) {
        $notaCondicion = '3';

    } else if ($Machucones >= 5.0001) {
        $notaCondicion = '3';

    } else if ($Partiduras >= 5.0001) {
        $notaCondicion = '3';

    } else if ($SuturaAbierta >= 4.0001) {
        $notaCondicion = '3';

    } else if ($QuemadoSol >= 4.0001) {
        $notaCondicion = '3';

    } else if ($HombrosBlandos >= 6.0001) {
        $notaCondicion = '3';

    } else if ($GomaExterna > 0) {
        $notaCondicion = '3';

    } else if ($Pudriciones > 0) {
        $notaCondicion = '3';

    } else if ($ResiduosQuimicos > 0) {
        $notaCondicion = '3';

    } else if ($DanoInsectos > 0) {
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

        $muestras        = DagenProcesoMuestra::find($id);
        $embalajeSelect  = DagenProcesoEmbalaje::find($muestras->embalaje_id);
        $procesos        = DagenProceso::find($muestras->proceso_id);
        $Calibres        = Calibre::orderBy('numero_orden', 'asc')->where('especie_id', $procesos->especie_id)->where('estado', 'Activo')->get();


        return view('Dagen.Procesos.EditarMuestra')
            ->with('muestras', $muestras)
            ->with('procesos', $procesos)
            ->with('embalajeSelect', $embalajeSelect)
            ->with('Calibres', $Calibres);


    }









    //UPDATE
    public function Update(Request $request, $id)
    {

        $muestras        = DagenProcesoMuestra::find($id);
        $procesos        = DagenProceso::find($muestras->proceso_id);
        $embalajeSelect  = DagenProcesoEmbalaje::find($muestras->embalaje_id);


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

        $muestras->fondo_verde                        = $request->fondo_verde;
        $muestras->fondo_verde_porcent                = $request->fondo_verde_porcent;
        $muestras->cuerudo_severo                     = $request->cuerudo_severo;
        $muestras->cuerudo_severo_porcent             = $request->cuerudo_severo_porcent;
        $muestras->falta_cubrimiento                  = $request->falta_cubrimiento;
        $muestras->falta_cubrimiento_porcent          = $request->falta_cubrimiento_porcent;
        $muestras->deformes                           = $request->deformes;
        $muestras->deformes_porcent                   = $request->deformes_porcent;
        $muestras->dobles                             = $request->dobles;
        $muestras->dobles_porcent                     = $request->dobles_porcent;
        $muestras->manchas                            = $request->manchas;
        $muestras->manchas_porcent                    = $request->manchas_porcent;
        $muestras->roce                               = $request->roce;
        $muestras->roce_porcent                       = $request->roce_porcent;
        $muestras->golpe_sol                          = $request->golpe_sol;
        $muestras->golpe_sol_porcent                  = $request->golpe_sol_porcent;
        $muestras->russet                             = $request->russet;
        $muestras->russet_porcent                     = $request->russet_porcent;
        $muestras->heridas_cicatrizadas               = $request->heridas_cicatrizadas;
        $muestras->heridas_cicatrizadas_porcent       = $request->heridas_cicatrizadas_porcent;
        $muestras->bajo_calibre                       = $request->bajo_calibre;
        $muestras->bajo_calibre_porcent               = $request->bajo_calibre_porcent;
        $muestras->sobre_calibre                      = $request->sobre_calibre;
        $muestras->sobre_calibre_porcent              = $request->sobre_calibre_porcent;
        $muestras->cajas_bajo_peso                    = $request->cajas_bajo_peso;
        $muestras->cajas_bajo_peso_porcent            = $request->cajas_bajo_peso_porcent;
        $muestras->otros_calidad                      = $request->otros_calidad;
        $muestras->otros_calidad_porcent              = $request->otros_calidad_porcent;

        $muestras->sum_calidad                        = $request->sum_calidad;
        $muestras->sum_calidad_porcent                = $request->sum_calidad_porcent;
        $muestras->nota_calidad                       = $request->nota_calidad;


        //CONDICION
        $muestras->ausencia_pedunculo                 = $request->ausencia_pedunculo;
        $muestras->ausencia_pedunculo_porcent         = $request->ausencia_pedunculo_porcent;
        $muestras->deshidratacion                     = $request->deshidratacion;
        $muestras->deshidratacion_porcent             = $request->deshidratacion_porcent;
        $muestras->desgarro_peduncular                = $request->desgarro_peduncular;
        $muestras->desgarro_peduncular_porcent        = $request->desgarro_peduncular_porcent;
        $muestras->fruta_blanda                       = $request->fruta_blanda;
        $muestras->fruta_blanda_porcent               = $request->fruta_blanda_porcent;
        $muestras->sobremadurez                       = $request->sobremadurez;
        $muestras->sobremadurez_porcent               = $request->sobremadurez_porcent;
        $muestras->goma_externa                       = $request->goma_externa;
        $muestras->goma_externa_porcent               = $request->goma_externa_porcent;
        $muestras->grieta_crecimiento                 = $request->grieta_crecimiento;
        $muestras->grieta_crecimiento_porcent         = $request->grieta_crecimiento_porcent;
        $muestras->herida_abierta                     = $request->herida_abierta;
        $muestras->herida_abierta_porcent             = $request->herida_abierta_porcent;
        $muestras->machucones                         = $request->machucones;
        $muestras->machucones_porcent                 = $request->machucones_porcent;
        $muestras->partidura                          = $request->partidura;
        $muestras->partidura_porcent                  = $request->partidura_porcent;
        $muestras->sutura_abierta                     = $request->sutura_abierta;
        $muestras->sutura_abierta_porcent             = $request->sutura_abierta_porcent;
        $muestras->pudriciones                        = $request->pudriciones;
        $muestras->pudriciones_porcent                = $request->pudriciones_porcent;
        $muestras->residuos_quimicos                  = $request->residuos_quimicos;
        $muestras->residuos_quimicos_porcent          = $request->residuos_quimicos_porcent;
        $muestras->dano_insectos                      = $request->dano_insectos;
        $muestras->dano_insectos_porcent              = $request->dano_insectos_porcent;
        $muestras->hombros_blandos                    = $request->hombros_blandos;
        $muestras->hombros_blandos_porcent            = $request->hombros_blandos_porcent;
        $muestras->quemado_sol                        = $request->quemado_sol;
        $muestras->quemado_sol_porcent                = $request->quemado_sol_porcent;
        $muestras->otros_condicion                    = $request->otros_condicion;
        $muestras->otros_condicion_porcent            = $request->otros_condicion_porcent;

        $muestras->sum_condicion                      = $request->sum_condicion;
        $muestras->sum_condicion_porcent              = $request->sum_condicion_porcent;
        $muestras->nota_condicion                     = $request->nota_condicion;


        $muestras->observaciones                      = Str::upper($request->observaciones);
        $muestras->brix                               = $request->brix;
        $muestras->psi_mejilla                        = $request->psi_mejilla;
        $muestras->embalaje_id                        = $embalajeSelect->id;
        $muestras->proceso_id                         = $procesos->id;
        $muestras->save();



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




        //***********************NOTA CALIDAD******************************* */
         //Nota Calidad
        //Nota A
        if($FondoVerde >= 0 && $FondoVerde <= 5.0){
            $notaCalidad = 'A';

        } else if($CuerudoSevero >= 0 && $CuerudoSevero <= 8.0){
            $notaCalidad = 'A';

        } else if($FaltaCubrimiento >= 0 && $FaltaCubrimiento <= 5.0){
            $notaCalidad = 'A';

        } else if($Deformes >= 0 && $Deformes <= 6.0){
            $notaCalidad = 'A';

        } else if($FrutosDobles >= 0 && $FrutosDobles <= 4.0){
            $notaCalidad = 'A';

        } else if($GolpeSol >= 0 && $GolpeSol <= 4.0){
            $notaCalidad = 'A';

        } else if($Roce >= 0 && $Roce <= 8.0){
            $notaCalidad = 'A';

        } else if($Manchas >= 0 && $Manchas <= 8.0){
            $notaCalidad = 'A';

        } else if($Russet >= 0 && $Russet <= 7.0){
            $notaCalidad = 'A';

        } else if($HeridasCicatrizadas >= 0 && $HeridasCicatrizadas <= 6.0){
            $notaCalidad = 'A';

        } else if($BajoCalibre >= 0 && $BajoCalibre <= 5.0){
            $notaCalidad = 'A';

        } else if($SobreCalibre >= 0 && $SobreCalibre <= 10.0){
            $notaCalidad = 'A';

        } else if($CajasBajoPeso >= 0 && $CajasBajoPeso <= 5.0){
            $notaCalidad = 'A';

        }

        //Nota B
        if($FondoVerde >= 5.0001 && $FondoVerde <= 7.0){
            $notaCalidad = 'B';

        } else if($CuerudoSevero >= 8.0001 && $CuerudoSevero <= 11.0){
            $notaCalidad = 'B';

        } else if($FaltaCubrimiento >= 5.0001 && $FaltaCubrimiento <= 7.0){
            $notaCalidad = 'B';

        } else if($Deformes >= 6.0001 && $Deformes <= 10.0){
            $notaCalidad = 'B';

        } else if($FrutosDobles >= 4.0001 && $FrutosDobles <= 8.0){
            $notaCalidad = 'B';

        } else if($GolpeSol >= 4.0001 && $GolpeSol <= 8.0){
            $notaCalidad = 'B';

        } else if($Roce >= 8.0001 && $Roce <= 11.0){
            $notaCalidad = 'B';

        } else if($Manchas >= 8.0001 && $Manchas <= 11.0){
            $notaCalidad = 'B';

        } else if($Russet >= 7.0001 && $Russet <= 10.0){
            $notaCalidad = 'B';

        } else if($HeridasCicatrizadas >= 6.0001 && $HeridasCicatrizadas <= 10.0){
            $notaCalidad = 'B';

        } else if($BajoCalibre >= 5.0001 && $BajoCalibre <= 7.0){
            $notaCalidad = 'B';

        } else if($SobreCalibre >= 10.0001 && $SobreCalibre <= 15.0){
            $notaCalidad = 'B';

        } else if($CajasBajoPeso >= 5.0001 && $CajasBajoPeso <= 7.0){
            $notaCalidad = 'B';

        }


        //Nota C
        if($FondoVerde >= 7.0001){
            $notaCalidad = 'C';

        } else if($CuerudoSevero >= 11.0001){
            $notaCalidad = 'C';

        } else if($FaltaCubrimiento >= 7.0001){
            $notaCalidad = 'C';

        } else if($Deformes >= 10.0001){
            $notaCalidad = 'C';

        } else if($FrutosDobles >= 8.0001){
            $notaCalidad = 'C';

        } else if($GolpeSol >= 8.0001){
            $notaCalidad = 'C';

        } else if($Roce >= 11.0001){
            $notaCalidad = 'C';

        } else if($Manchas >= 11.0001){
            $notaCalidad = 'C';

        } else if($Russet >= 10.0001){
            $notaCalidad = 'C';

        } else if($HeridasCicatrizadas >= 10.0001){
            $notaCalidad = 'C';

        } else if($BajoCalibre >= 7.0001){
            $notaCalidad = 'C';

        } else if($SobreCalibre >= 15.0001){
            $notaCalidad = 'C';

        } else if($CajasBajoPeso >= 7.0001){
            $notaCalidad = 'C';

        }




       //***********************NOTA CONDICION******************************* */
        if ($AusenciaPedunculo >= 0 && $AusenciaPedunculo <= 8.0) {
            $notaCondicion = '1';

        } else if ($Deshidratacion >= 0 && $Deshidratacion <= 2.0) {
            $notaCondicion = '1';

        } else if ($DesgarroPeduncular >= 0 && $DesgarroPeduncular <= 2.0) {
            $notaCondicion = '1';

        } else if ($FrutosBlandos >= 0 && $FrutosBlandos <= 2.0) {
            $notaCondicion = '1';

        } else if ($Sobremadurez >= 0 && $Sobremadurez <= 2.0) {
            $notaCondicion = '1';

        } else if ($GrietaCrecimiento >= 0 && $GrietaCrecimiento <= 2.0) {
            $notaCondicion = '1';

        } else if ($HeridasAbiertas >= 0 && $HeridasAbiertas <= 2.0) {
            $notaCondicion = '1';

        } else if ($Machucones >= 0 && $Machucones <= 2.0) {
            $notaCondicion = '1';

        } else if ($Partiduras >= 0 && $Partiduras <= 2.0) {
            $notaCondicion = '1';

        } else if ($SuturaAbierta >= 0 && $SuturaAbierta <= 2.0) {
            $notaCondicion = '1';

        } else if ($QuemadoSol >= 0 && $QuemadoSol <= 2.0) {
            $notaCondicion = '1';

        } else if ($HombrosBlandos >= 0 && $HombrosBlandos <= 3.0) {
            $notaCondicion = '1';

        }


        //Nota 2
        if ($AusenciaPedunculo >= 8.0001 && $AusenciaPedunculo <= 11.0) {
            $notaCondicion = '2';

        } else if ($Deshidratacion >= 2.0001 && $Deshidratacion <= 4.0) {
            $notaCondicion = '2';

        } else if ($DesgarroPeduncular >= 2.0001 && $DesgarroPeduncular <= 4.0) {
            $notaCondicion = '2';

        } else if ($FrutosBlandos >= 2.0001 && $FrutosBlandos <= 4.0) {
            $notaCondicion = '2';

        } else if ($Sobremadurez >= 2.0001 && $Sobremadurez <= 4.0) {
            $notaCondicion = '2';

        } else if ($GrietaCrecimiento >= 2.0001 && $GrietaCrecimiento <= 5.0) {
            $notaCondicion = '2';

        } else if ($HeridasAbiertas >= 2.0001 && $HeridasAbiertas <= 4.0) {
            $notaCondicion = '2';

        } else if ($Machucones >= 2.0001 && $Machucones <= 5.0) {
            $notaCondicion = '2';

        } else if ($Partiduras >= 2.0001 && $Partiduras <= 5.0) {
            $notaCondicion = '2';

        } else if ($SuturaAbierta >= 2.0001 && $SuturaAbierta <= 4.0) {
            $notaCondicion = '2';

        } else if ($QuemadoSol >= 2.0001 && $QuemadoSol <= 4.0) {
            $notaCondicion = '2';

        } else if ($HombrosBlandos >= 3.0001 && $HombrosBlandos <= 6.0) {
            $notaCondicion = '2';

        }


        //Nota 3
        if ($AusenciaPedunculo >= 11.0001) {
            $notaCondicion = '3';

        } else if ($Deshidratacion >= 4.0001) {
            $notaCondicion = '3';

        } else if ($DesgarroPeduncular >= 4.0001) {
            $notaCondicion = '3';

        } else if ($FrutosBlandos >= 4.0001) {
            $notaCondicion = '3';

        } else if ($Sobremadurez >= 4.0001) {
            $notaCondicion = '3';

        } else if ($GrietaCrecimiento >= 5.0001) {
            $notaCondicion = '3';

        } else if ($HeridasAbiertas >= 4.0001) {
            $notaCondicion = '3';

        } else if ($Machucones >= 5.0001) {
            $notaCondicion = '3';

        } else if ($Partiduras >= 5.0001) {
            $notaCondicion = '3';

        } else if ($SuturaAbierta >= 4.0001) {
            $notaCondicion = '3';

        } else if ($QuemadoSol >= 4.0001) {
            $notaCondicion = '3';

        } else if ($HombrosBlandos >= 6.0001) {
            $notaCondicion = '3';

        } else if ($GomaExterna > 0) {
            $notaCondicion = '3';

        } else if ($Pudriciones > 0) {
            $notaCondicion = '3';

        } else if ($ResiduosQuimicos > 0) {
            $notaCondicion = '3';

        } else if ($DanoInsectos > 0) {
            $notaCondicion = '3';

        }






        $embalajeSelect->nota_calidad      = $notaCalidad;
        $embalajeSelect->nota_condicion    = $notaCondicion;
        $embalajeSelect->save();






        return redirect(url('Dagen/Procesos/Embalaje', ['id' => $procesos->id, 'muestra' => $muestras->Embalaje->numero ]))
            ->with('Update-registro', 'ok');
    }








    //DELETE
    public function Delete(Request $request, $id)
    {

        $procesos          = DagenProceso::find($request->proceso_id);
        $embalajeSelect    = DagenProcesoEmbalaje::find($request->embalaje_id);

        $muestras = DagenProcesoMuestra::find($id);
        $muestras->delete();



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




        //***********************NOTA CALIDAD******************************* */
         //Nota Calidad
        //Nota A
        if($FondoVerde >= 0 && $FondoVerde <= 5.0){
            $notaCalidad = 'A';

        } else if($CuerudoSevero >= 0 && $CuerudoSevero <= 8.0){
            $notaCalidad = 'A';

        } else if($FaltaCubrimiento >= 0 && $FaltaCubrimiento <= 5.0){
            $notaCalidad = 'A';

        } else if($Deformes >= 0 && $Deformes <= 6.0){
            $notaCalidad = 'A';

        } else if($FrutosDobles >= 0 && $FrutosDobles <= 4.0){
            $notaCalidad = 'A';

        } else if($GolpeSol >= 0 && $GolpeSol <= 4.0){
            $notaCalidad = 'A';

        } else if($Roce >= 0 && $Roce <= 8.0){
            $notaCalidad = 'A';

        } else if($Manchas >= 0 && $Manchas <= 8.0){
            $notaCalidad = 'A';

        } else if($Russet >= 0 && $Russet <= 7.0){
            $notaCalidad = 'A';

        } else if($HeridasCicatrizadas >= 0 && $HeridasCicatrizadas <= 6.0){
            $notaCalidad = 'A';

        } else if($BajoCalibre >= 0 && $BajoCalibre <= 5.0){
            $notaCalidad = 'A';

        } else if($SobreCalibre >= 0 && $SobreCalibre <= 10.0){
            $notaCalidad = 'A';

        } else if($CajasBajoPeso >= 0 && $CajasBajoPeso <= 5.0){
            $notaCalidad = 'A';

        }

        //Nota B
        if($FondoVerde >= 5.0001 && $FondoVerde <= 7.0){
            $notaCalidad = 'B';

        } else if($CuerudoSevero >= 8.0001 && $CuerudoSevero <= 11.0){
            $notaCalidad = 'B';

        } else if($FaltaCubrimiento >= 5.0001 && $FaltaCubrimiento <= 7.0){
            $notaCalidad = 'B';

        } else if($Deformes >= 6.0001 && $Deformes <= 10.0){
            $notaCalidad = 'B';

        } else if($FrutosDobles >= 4.0001 && $FrutosDobles <= 8.0){
            $notaCalidad = 'B';

        } else if($GolpeSol >= 4.0001 && $GolpeSol <= 8.0){
            $notaCalidad = 'B';

        } else if($Roce >= 8.0001 && $Roce <= 11.0){
            $notaCalidad = 'B';

        } else if($Manchas >= 8.0001 && $Manchas <= 11.0){
            $notaCalidad = 'B';

        } else if($Russet >= 7.0001 && $Russet <= 10.0){
            $notaCalidad = 'B';

        } else if($HeridasCicatrizadas >= 6.0001 && $HeridasCicatrizadas <= 10.0){
            $notaCalidad = 'B';

        } else if($BajoCalibre >= 5.0001 && $BajoCalibre <= 7.0){
            $notaCalidad = 'B';

        } else if($SobreCalibre >= 10.0001 && $SobreCalibre <= 15.0){
            $notaCalidad = 'B';

        } else if($CajasBajoPeso >= 5.0001 && $CajasBajoPeso <= 7.0){
            $notaCalidad = 'B';

        }


        //Nota C
        if($FondoVerde >= 7.0001){
            $notaCalidad = 'C';

        } else if($CuerudoSevero >= 11.0001){
            $notaCalidad = 'C';

        } else if($FaltaCubrimiento >= 7.0001){
            $notaCalidad = 'C';

        } else if($Deformes >= 10.0001){
            $notaCalidad = 'C';

        } else if($FrutosDobles >= 8.0001){
            $notaCalidad = 'C';

        } else if($GolpeSol >= 8.0001){
            $notaCalidad = 'C';

        } else if($Roce >= 11.0001){
            $notaCalidad = 'C';

        } else if($Manchas >= 11.0001){
            $notaCalidad = 'C';

        } else if($Russet >= 10.0001){
            $notaCalidad = 'C';

        } else if($HeridasCicatrizadas >= 10.0001){
            $notaCalidad = 'C';

        } else if($BajoCalibre >= 7.0001){
            $notaCalidad = 'C';

        } else if($SobreCalibre >= 15.0001){
            $notaCalidad = 'C';

        } else if($CajasBajoPeso >= 7.0001){
            $notaCalidad = 'C';

        }




       //***********************NOTA CONDICION******************************* */
        if ($AusenciaPedunculo >= 0 && $AusenciaPedunculo <= 8.0) {
            $notaCondicion = '1';

        } else if ($Deshidratacion >= 0 && $Deshidratacion <= 2.0) {
            $notaCondicion = '1';

        } else if ($DesgarroPeduncular >= 0 && $DesgarroPeduncular <= 2.0) {
            $notaCondicion = '1';

        } else if ($FrutosBlandos >= 0 && $FrutosBlandos <= 2.0) {
            $notaCondicion = '1';

        } else if ($Sobremadurez >= 0 && $Sobremadurez <= 2.0) {
            $notaCondicion = '1';

        } else if ($GrietaCrecimiento >= 0 && $GrietaCrecimiento <= 2.0) {
            $notaCondicion = '1';

        } else if ($HeridasAbiertas >= 0 && $HeridasAbiertas <= 2.0) {
            $notaCondicion = '1';

        } else if ($Machucones >= 0 && $Machucones <= 2.0) {
            $notaCondicion = '1';

        } else if ($Partiduras >= 0 && $Partiduras <= 2.0) {
            $notaCondicion = '1';

        } else if ($SuturaAbierta >= 0 && $SuturaAbierta <= 2.0) {
            $notaCondicion = '1';

        } else if ($QuemadoSol >= 0 && $QuemadoSol <= 2.0) {
            $notaCondicion = '1';

        } else if ($HombrosBlandos >= 0 && $HombrosBlandos <= 3.0) {
            $notaCondicion = '1';

        }


        //Nota 2
        if ($AusenciaPedunculo >= 8.0001 && $AusenciaPedunculo <= 11.0) {
            $notaCondicion = '2';

        } else if ($Deshidratacion >= 2.0001 && $Deshidratacion <= 4.0) {
            $notaCondicion = '2';

        } else if ($DesgarroPeduncular >= 2.0001 && $DesgarroPeduncular <= 4.0) {
            $notaCondicion = '2';

        } else if ($FrutosBlandos >= 2.0001 && $FrutosBlandos <= 4.0) {
            $notaCondicion = '2';

        } else if ($Sobremadurez >= 2.0001 && $Sobremadurez <= 4.0) {
            $notaCondicion = '2';

        } else if ($GrietaCrecimiento >= 2.0001 && $GrietaCrecimiento <= 5.0) {
            $notaCondicion = '2';

        } else if ($HeridasAbiertas >= 2.0001 && $HeridasAbiertas <= 4.0) {
            $notaCondicion = '2';

        } else if ($Machucones >= 2.0001 && $Machucones <= 5.0) {
            $notaCondicion = '2';

        } else if ($Partiduras >= 2.0001 && $Partiduras <= 5.0) {
            $notaCondicion = '2';

        } else if ($SuturaAbierta >= 2.0001 && $SuturaAbierta <= 4.0) {
            $notaCondicion = '2';

        } else if ($QuemadoSol >= 2.0001 && $QuemadoSol <= 4.0) {
            $notaCondicion = '2';

        } else if ($HombrosBlandos >= 3.0001 && $HombrosBlandos <= 6.0) {
            $notaCondicion = '2';

        }


        //Nota 3
        if ($AusenciaPedunculo >= 11.0001) {
            $notaCondicion = '3';

        } else if ($Deshidratacion >= 4.0001) {
            $notaCondicion = '3';

        } else if ($DesgarroPeduncular >= 4.0001) {
            $notaCondicion = '3';

        } else if ($FrutosBlandos >= 4.0001) {
            $notaCondicion = '3';

        } else if ($Sobremadurez >= 4.0001) {
            $notaCondicion = '3';

        } else if ($GrietaCrecimiento >= 5.0001) {
            $notaCondicion = '3';

        } else if ($HeridasAbiertas >= 4.0001) {
            $notaCondicion = '3';

        } else if ($Machucones >= 5.0001) {
            $notaCondicion = '3';

        } else if ($Partiduras >= 5.0001) {
            $notaCondicion = '3';

        } else if ($SuturaAbierta >= 4.0001) {
            $notaCondicion = '3';

        } else if ($QuemadoSol >= 4.0001) {
            $notaCondicion = '3';

        } else if ($HombrosBlandos >= 6.0001) {
            $notaCondicion = '3';

        } else if ($GomaExterna > 0) {
            $notaCondicion = '3';

        } else if ($Pudriciones > 0) {
            $notaCondicion = '3';

        } else if ($ResiduosQuimicos > 0) {
            $notaCondicion = '3';

        } else if ($DanoInsectos > 0) {
            $notaCondicion = '3';

        }






        $embalajeSelect->nota_calidad      = $notaCalidad;
        $embalajeSelect->nota_condicion    = $notaCondicion;
        $embalajeSelect->save();





        return back()
            ->with('Delete-registro', 'ok');


    }






}
