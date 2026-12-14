<?php

namespace App\Http\Controllers\Carozos\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Carozos\Procesos\CarozosProceso;
use App\Models\Carozos\Procesos\CarozosProcesoEmbalaje;
use App\Models\Carozos\Procesos\CarozosProcesoMuestra;
use Illuminate\Http\Request;
use Illuminate\Support\Str;




class CarozosMuestrasController extends Controller
{



    public function __construct()
    {
        $this->middleware('auth');
    }




    //GUARDAR
    public function Save(Request $request, $id)
    {


        $procesos           = CarozosProceso::find($id);
        $embalajeSelect     = CarozosProcesoEmbalaje::find($request->embalaje_id);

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


        $muestras  = new CarozosProcesoMuestra();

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
        $muestras->falta_cubrimiento                  = $request->falta_cubrimiento;
        $muestras->falta_cubrimiento_porcent          = $request->falta_cubrimiento_porcent;
        $muestras->heridas_cicatrizadas               = $request->heridas_cicatrizadas;
        $muestras->heridas_cicatrizadas_porcent       = $request->heridas_cicatrizadas_porcent;
        $muestras->russet                             = $request->russet;
        $muestras->russet_porcent                     = $request->russet_porcent;
        $muestras->manchas_roce                       = $request->manchas_roce;
        $muestras->manchas_roce_porcent               = $request->manchas_roce_porcent;
        $muestras->golpe_sol                          = $request->golpe_sol;
        $muestras->golpe_sol_porcent                  = $request->golpe_sol_porcent;
        $muestras->deformes                           = $request->deformes;
        $muestras->deformes_porcent                   = $request->deformes_porcent;
        $muestras->inking                             = $request->inking;
        $muestras->inking_porcent                     = $request->inking_porcent;
        $muestras->virosis                            = $request->virosis;
        $muestras->virosis_porcent                    = $request->virosis_porcent;
        $muestras->bajo_calibre                       = $request->bajo_calibre;
        $muestras->bajo_calibre_porcent               = $request->bajo_calibre_porcent;
        $muestras->sobre_calibre                      = $request->sobre_calibre;
        $muestras->sobre_calibre_porcent              = $request->sobre_calibre_porcent;
        $muestras->gomosis                            = $request->gomosis;
        $muestras->gomosis_porcent                    = $request->gomosis_porcent;
        $muestras->ramaleo                            = $request->ramaleo;
        $muestras->ramaleo_porcent                    = $request->ramaleo_porcent;
        $muestras->otros_calidad                      = $request->otros_calidad;
        $muestras->otros_calidad_porcent              = $request->otros_calidad_porcent;
        $muestras->sum_calidad                        = $request->sum_calidad;
        $muestras->sum_calidad_porcent                = $request->sum_calidad_porcent;
        $muestras->nota_calidad                       = $request->nota_calidad;


        //CONDICION
        $muestras->carozo_partido                     = $request->carozo_partido;
        $muestras->carozo_partido_porcent             = $request->carozo_partido_porcent;
        $muestras->deshidratacion                     = $request->deshidratacion;
        $muestras->deshidratacion_porcent             = $request->deshidratacion_porcent;
        $muestras->desgarro_peduncular                = $request->desgarro_peduncular;
        $muestras->desgarro_peduncular_porcent        = $request->desgarro_peduncular_porcent;
        $muestras->fruta_elastica                     = $request->fruta_elastica;
        $muestras->fruta_elastica_porcent             = $request->fruta_elastica_porcent;
        $muestras->grieta_crecimiento                 = $request->grieta_crecimiento;
        $muestras->grieta_crecimiento_porcent         = $request->grieta_crecimiento_porcent;
        $muestras->sutura_abierta                     = $request->sutura_abierta;
        $muestras->sutura_abierta_porcent             = $request->sutura_abierta_porcent;
        $muestras->fruta_blanda                       = $request->fruta_blanda;
        $muestras->fruta_blanda_porcent               = $request->fruta_blanda_porcent;
        $muestras->machucones                         = $request->machucones;
        $muestras->machucones_porcent                 = $request->machucones_porcent;
        $muestras->punta_blanda                       = $request->punta_blanda;
        $muestras->punta_blanda_porcent               = $request->punta_blanda_porcent;
        $muestras->heridas                            = $request->heridas;
        $muestras->heridas_porcent                    = $request->heridas_porcent;
        $muestras->dano_insectos                      = $request->dano_insectos;
        $muestras->dano_insectos_porcent              = $request->dano_insectos_porcent;
        $muestras->pudricion                          = $request->pudricion;
        $muestras->pudricion_porcent                  = $request->pudricion_porcent;
        $muestras->residuos_quimicos                  = $request->residuos_quimicos;
        $muestras->residuos_quimicos_porcent          = $request->residuos_quimicos_porcent;
        $muestras->presencia_insectos                 = $request->presencia_insectos;
        $muestras->presencia_insectos_porcent         = $request->presencia_insectos_porcent;
        $muestras->dano_mecanico                      = $request->dano_mecanico;
        $muestras->dano_mecanico_porcent              = $request->dano_mecanico_porcent;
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
        $OtrosCondicion                = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');




        //***********************NOTA CALIDAD******************************* */
         //Nota Calidad
        //Nota A
        if($FondoVerde >= 0 && $FondoVerde <= 5.0){
            $notaCalidad = 'A';

        } else if($FaltaCubrimiento >= 0 && $FaltaCubrimiento <= 5.0){
            $notaCalidad = 'A';

        } else if($HeridasCicatrizadas >= 0 && $HeridasCicatrizadas <= 5.0){
            $notaCalidad = 'A';

        } else if($Russet >= 0 && $Russet <= 7.0){
            $notaCalidad = 'A';

        } else if($Manchas >= 0 && $Manchas <= 7.0){
            $notaCalidad = 'A';

        } else if($GolpeSol >= 0 && $GolpeSol <= 2.0){
            $notaCalidad = 'A';

        } else if($Deformes >= 0 && $Deformes <= 7.0){
            $notaCalidad = 'A';

        } else if($Inking >= 0 && $Inking <= 5.0){
            $notaCalidad = 'A';

        } else if($Virosis >= 0 && $Virosis <= 5.0){
            $notaCalidad = 'A';

        } else if($BajoCalibre >= 0 && $BajoCalibre <= 5.0){
            $notaCalidad = 'A';

        } else if($SobreCalibre >= 0 && $SobreCalibre <= 10.0){
            $notaCalidad = 'A';

        }


        //Nota B
        if($FondoVerde >= 5.0001 && $FondoVerde <= 7.0){
            $notaCalidad = 'B';

        } else if($FaltaCubrimiento >= 5.0001 && $FaltaCubrimiento <= 7.0){
            $notaCalidad = 'B';

        } else if($HeridasCicatrizadas >= 5.0001 && $HeridasCicatrizadas <= 7.0){
            $notaCalidad = 'B';

        } else if($Russet >= 7.0001 && $Russet <= 10.0){
            $notaCalidad = 'B';

        } else if($Manchas >= 7.0001 && $Manchas <= 10.0){
            $notaCalidad = 'B';

        } else if($GolpeSol >= 2.0001 && $GolpeSol <= 5.0){
            $notaCalidad = 'B';

        } else if($Deformes >= 7.0001 && $Deformes <= 10.0){
            $notaCalidad = 'B';

        } else if($Inking >= 5.0001 && $Inking <= 7.0){
            $notaCalidad = 'B';

        } else if($Virosis >= 5.0001 && $Virosis <= 7.0){
            $notaCalidad = 'B';

        } else if($BajoCalibre >= 5.0001 && $BajoCalibre <= 7.0){
            $notaCalidad = 'B';

        } else if($SobreCalibre >= 10.0001 && $SobreCalibre <= 15.0){
            $notaCalidad = 'B';

        }


        //Nota C
        if($FondoVerde >= 7.0001){
            $notaCalidad = 'C';

        } else if($FaltaCubrimiento >= 7.0001){
            $notaCalidad = 'C';

        } else if($HeridasCicatrizadas >= 7.0001){
            $notaCalidad = 'C';

        } else if($Russet >= 10.0001){
            $notaCalidad = 'C';

        } else if($Manchas >= 10.0001){
            $notaCalidad = 'C';

        } else if($GolpeSol >= 5.0001){
            $notaCalidad = 'C';

        } else if($Deformes >= 10.0001){
            $notaCalidad = 'C';

        } else if($Inking >= 7.0001){
            $notaCalidad = 'C';

        } else if($Virosis >= 7.0001){
            $notaCalidad = 'C';

        } else if($BajoCalibre >= 7.0001){
            $notaCalidad = 'C';

        } else if($SobreCalibre >= 15.0001){
            $notaCalidad = 'C';

        }




       //***********************NOTA CONDICION******************************* */
        //Nota 1
        if ($CarozoPartido >= 0 && $CarozoPartido <= 3.0) {
            $notaCondicion = '1';

        } else if ($Deshidratacion >= 0 && $Deshidratacion <= 2.0) {
            $notaCondicion = '1';

        } else if ($DesgarroPeduncular >= 0 && $DesgarroPeduncular <= 2.0) {
            $notaCondicion = '1';

        } else if ($FrutaElastica >= 0 && $FrutaElastica <= 3.0) {
            $notaCondicion = '1';

        } else if ($GrietaCrecimiento >= 0 && $GrietaCrecimiento <= 2.0) {
            $notaCondicion = '1';

        } else if ($SuturaAbierta >= 0 && $SuturaAbierta <= 2.0) {
            $notaCondicion = '1';

        } else if ($FrutaBlanda >= 0 && $FrutaBlanda <= 2.0) {
            $notaCondicion = '1';

        } else if ($Machucones >= 0 && $Machucones <= 4.0) {
            $notaCondicion = '1';

        } else if ($PuntaBlanda >= 0 && $PuntaBlanda <= 2.0) {
            $notaCondicion = '1';

        } else if ($HeridasAbiertas >= 0 && $HeridasAbiertas <= 2.0) {
            $notaCondicion = '1';

        } else if ($DanoInsectos >= 0 && $DanoInsectos <= 2.0) {
            $notaCondicion = '1';

        }






        //Nota 2
        if ($CarozoPartido >= 3.01 && $CarozoPartido <= 6.0) {
            $notaCondicion = '2';

        } else if ($Deshidratacion >= 2.01 && $Deshidratacion <= 4.0) {
            $notaCondicion = '2';

        } else if ($DesgarroPeduncular >= 2.01 && $DesgarroPeduncular <= 4.0) {
            $notaCondicion = '2';

        } else if ($FrutaElastica >= 3.01 && $FrutaElastica <= 6.0) {
            $notaCondicion = '2';

        } else if ($GrietaCrecimiento >= 2.01 && $GrietaCrecimiento <= 4.0) {
            $notaCondicion = '2';

        } else if ($SuturaAbierta >= 2.01 && $SuturaAbierta <= 4.0) {
            $notaCondicion = '2';

        } else if ($FrutaBlanda >= 2.01 && $FrutaBlanda <= 4.0) {
            $notaCondicion = '2';

        } else if ($Machucones >= 4.01 && $Machucones <= 8.0) {
            $notaCondicion = '2';

        } else if ($PuntaBlanda >= 2.01 && $PuntaBlanda <= 4.0) {
            $notaCondicion = '2';

        } else if ($HeridasAbiertas >= 2.01 && $HeridasAbiertas <= 6.0) {
            $notaCondicion = '2';

        } else if ($DanoInsectos >= 2.01 && $DanoInsectos <= 6.0) {
            $notaCondicion = '2';

        }




        //Nota 3
        if ($CarozoPartido >= 6.01) {
            $notaCondicion = '3';

        } else if ($Deshidratacion >= 4.01) {
            $notaCondicion = '3';

        } else if ($DesgarroPeduncular >= 4.01) {
            $notaCondicion = '3';

        } else if ($FrutaElastica >= 6.01) {
            $notaCondicion = '3';

        } else if ($GrietaCrecimiento >= 4.01) {
            $notaCondicion = '3';

        } else if ($SuturaAbierta >= 4.01) {
            $notaCondicion = '3';

        } else if ($FrutaBlanda >= 4.01) {
            $notaCondicion = '3';

        } else if ($Machucones >= 8.01) {
            $notaCondicion = '3';

        } else if ($PuntaBlanda >= 4.01) {
            $notaCondicion = '3';

        } else if ($HeridasAbiertas >= 6.01) {
            $notaCondicion = '3';

        } else if ($DanoInsectos >= 6.01) {
            $notaCondicion = '3';

        }  else if ($Pudriciones > 0) {
            $notaCondicion = '3';

        } else if ($PresenciaInsectos > 0) {
            $notaCondicion = '3';

        } else if ($ResiduosQuimicos > 0) {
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

        $muestras        = CarozosProcesoMuestra::find($id);
        $embalajeSelect  = CarozosProcesoEmbalaje::find($muestras->embalaje_id);
        $procesos        = CarozosProceso::find($muestras->proceso_id);


        return view('Carozos.Procesos.EditarMuestra')
            ->with('muestras', $muestras)
            ->with('procesos', $procesos)
            ->with('embalajeSelect', $embalajeSelect);


    }









    //UPDATE
    public function Update(Request $request, $id)
    {

        $muestras        = CarozosProcesoMuestra::find($id);
        $procesos        = CarozosProceso::find($muestras->proceso_id);
        $embalajeSelect  = CarozosProcesoEmbalaje::find($muestras->embalaje_id);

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
        $muestras->fondo_verde                        = $request->fondo_verde;
        $muestras->fondo_verde_porcent                = $request->fondo_verde_porcent;
        $muestras->falta_cubrimiento                  = $request->falta_cubrimiento;
        $muestras->falta_cubrimiento_porcent          = $request->falta_cubrimiento_porcent;
        $muestras->heridas_cicatrizadas               = $request->heridas_cicatrizadas;
        $muestras->heridas_cicatrizadas_porcent       = $request->heridas_cicatrizadas_porcent;
        $muestras->russet                             = $request->russet;
        $muestras->russet_porcent                     = $request->russet_porcent;
        $muestras->manchas_roce                       = $request->manchas_roce;
        $muestras->manchas_roce_porcent               = $request->manchas_roce_porcent;
        $muestras->golpe_sol                          = $request->golpe_sol;
        $muestras->golpe_sol_porcent                  = $request->golpe_sol_porcent;
        $muestras->deformes                           = $request->deformes;
        $muestras->deformes_porcent                   = $request->deformes_porcent;
        $muestras->inking                             = $request->inking;
        $muestras->inking_porcent                     = $request->inking_porcent;
        $muestras->virosis                            = $request->virosis;
        $muestras->virosis_porcent                    = $request->virosis_porcent;
        $muestras->bajo_calibre                       = $request->bajo_calibre;
        $muestras->bajo_calibre_porcent               = $request->bajo_calibre_porcent;
        $muestras->sobre_calibre                      = $request->sobre_calibre;
        $muestras->sobre_calibre_porcent              = $request->sobre_calibre_porcent;
        $muestras->gomosis                            = $request->gomosis;
        $muestras->gomosis_porcent                    = $request->gomosis_porcent;
        $muestras->ramaleo                            = $request->ramaleo;
        $muestras->ramaleo_porcent                    = $request->ramaleo_porcent;
        $muestras->otros_calidad                      = $request->otros_calidad;
        $muestras->otros_calidad_porcent              = $request->otros_calidad_porcent;
        $muestras->sum_calidad                        = $request->sum_calidad;
        $muestras->sum_calidad_porcent                = $request->sum_calidad_porcent;
        $muestras->nota_calidad                       = $request->nota_calidad;


        //CONDICION
        $muestras->carozo_partido                     = $request->carozo_partido;
        $muestras->carozo_partido_porcent             = $request->carozo_partido_porcent;
        $muestras->deshidratacion                     = $request->deshidratacion;
        $muestras->deshidratacion_porcent             = $request->deshidratacion_porcent;
        $muestras->desgarro_peduncular                = $request->desgarro_peduncular;
        $muestras->desgarro_peduncular_porcent        = $request->desgarro_peduncular_porcent;
        $muestras->fruta_elastica                     = $request->fruta_elastica;
        $muestras->fruta_elastica_porcent             = $request->fruta_elastica_porcent;
        $muestras->grieta_crecimiento                 = $request->grieta_crecimiento;
        $muestras->grieta_crecimiento_porcent         = $request->grieta_crecimiento_porcent;
        $muestras->sutura_abierta                     = $request->sutura_abierta;
        $muestras->sutura_abierta_porcent             = $request->sutura_abierta_porcent;
        $muestras->fruta_blanda                       = $request->fruta_blanda;
        $muestras->fruta_blanda_porcent               = $request->fruta_blanda_porcent;
        $muestras->machucones                         = $request->machucones;
        $muestras->machucones_porcent                 = $request->machucones_porcent;
        $muestras->punta_blanda                       = $request->punta_blanda;
        $muestras->punta_blanda_porcent               = $request->punta_blanda_porcent;
        $muestras->heridas                            = $request->heridas;
        $muestras->heridas_porcent                    = $request->heridas_porcent;
        $muestras->dano_insectos                      = $request->dano_insectos;
        $muestras->dano_insectos_porcent              = $request->dano_insectos_porcent;
        $muestras->pudricion                          = $request->pudricion;
        $muestras->pudricion_porcent                  = $request->pudricion_porcent;
        $muestras->residuos_quimicos                  = $request->residuos_quimicos;
        $muestras->residuos_quimicos_porcent          = $request->residuos_quimicos_porcent;
        $muestras->presencia_insectos                 = $request->presencia_insectos;
        $muestras->presencia_insectos_porcent         = $request->presencia_insectos_porcent;
        $muestras->dano_mecanico                      = $request->dano_mecanico;
        $muestras->dano_mecanico_porcent              = $request->dano_mecanico_porcent;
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
        $OtrosCondicion                = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');




        //***********************NOTA CALIDAD******************************* */
         //Nota Calidad
        //Nota A
        if($FondoVerde >= 0 && $FondoVerde <= 5.0){
            $notaCalidad = 'A';

        } else if($FaltaCubrimiento >= 0 && $FaltaCubrimiento <= 5.0){
            $notaCalidad = 'A';

        } else if($HeridasCicatrizadas >= 0 && $HeridasCicatrizadas <= 5.0){
            $notaCalidad = 'A';

        } else if($Russet >= 0 && $Russet <= 7.0){
            $notaCalidad = 'A';

        } else if($Manchas >= 0 && $Manchas <= 7.0){
            $notaCalidad = 'A';

        } else if($GolpeSol >= 0 && $GolpeSol <= 2.0){
            $notaCalidad = 'A';

        } else if($Deformes >= 0 && $Deformes <= 7.0){
            $notaCalidad = 'A';

        } else if($Inking >= 0 && $Inking <= 5.0){
            $notaCalidad = 'A';

        } else if($Virosis >= 0 && $Virosis <= 5.0){
            $notaCalidad = 'A';

        } else if($BajoCalibre >= 0 && $BajoCalibre <= 5.0){
            $notaCalidad = 'A';

        } else if($SobreCalibre >= 0 && $SobreCalibre <= 10.0){
            $notaCalidad = 'A';

        }


        //Nota B
        if($FondoVerde >= 5.0001 && $FondoVerde <= 7.0){
            $notaCalidad = 'B';

        } else if($FaltaCubrimiento >= 5.0001 && $FaltaCubrimiento <= 7.0){
            $notaCalidad = 'B';

        } else if($HeridasCicatrizadas >= 5.0001 && $HeridasCicatrizadas <= 7.0){
            $notaCalidad = 'B';

        } else if($Russet >= 7.0001 && $Russet <= 10.0){
            $notaCalidad = 'B';

        } else if($Manchas >= 7.0001 && $Manchas <= 10.0){
            $notaCalidad = 'B';

        } else if($GolpeSol >= 2.0001 && $GolpeSol <= 5.0){
            $notaCalidad = 'B';

        } else if($Deformes >= 7.0001 && $Deformes <= 10.0){
            $notaCalidad = 'B';

        } else if($Inking >= 5.0001 && $Inking <= 7.0){
            $notaCalidad = 'B';

        } else if($Virosis >= 5.0001 && $Virosis <= 7.0){
            $notaCalidad = 'B';

        } else if($BajoCalibre >= 5.0001 && $BajoCalibre <= 7.0){
            $notaCalidad = 'B';

        } else if($SobreCalibre >= 10.0001 && $SobreCalibre <= 15.0){
            $notaCalidad = 'B';

        }


        //Nota C
        if($FondoVerde >= 7.0001){
            $notaCalidad = 'C';

        } else if($FaltaCubrimiento >= 7.0001){
            $notaCalidad = 'C';

        } else if($HeridasCicatrizadas >= 7.0001){
            $notaCalidad = 'C';

        } else if($Russet >= 10.0001){
            $notaCalidad = 'C';

        } else if($Manchas >= 10.0001){
            $notaCalidad = 'C';

        } else if($GolpeSol >= 5.0001){
            $notaCalidad = 'C';

        } else if($Deformes >= 10.0001){
            $notaCalidad = 'C';

        } else if($Inking >= 7.0001){
            $notaCalidad = 'C';

        } else if($Virosis >= 7.0001){
            $notaCalidad = 'C';

        } else if($BajoCalibre >= 7.0001){
            $notaCalidad = 'C';

        } else if($SobreCalibre >= 15.0001){
            $notaCalidad = 'C';

        }




       //***********************NOTA CONDICION******************************* */
        //Nota 1
        if ($CarozoPartido >= 0 && $CarozoPartido <= 3.0) {
            $notaCondicion = '1';

        } else if ($Deshidratacion >= 0 && $Deshidratacion <= 2.0) {
            $notaCondicion = '1';

        } else if ($DesgarroPeduncular >= 0 && $DesgarroPeduncular <= 2.0) {
            $notaCondicion = '1';

        } else if ($FrutaElastica >= 0 && $FrutaElastica <= 3.0) {
            $notaCondicion = '1';

        } else if ($GrietaCrecimiento >= 0 && $GrietaCrecimiento <= 2.0) {
            $notaCondicion = '1';

        } else if ($SuturaAbierta >= 0 && $SuturaAbierta <= 2.0) {
            $notaCondicion = '1';

        } else if ($FrutaBlanda >= 0 && $FrutaBlanda <= 2.0) {
            $notaCondicion = '1';

        } else if ($Machucones >= 0 && $Machucones <= 4.0) {
            $notaCondicion = '1';

        } else if ($PuntaBlanda >= 0 && $PuntaBlanda <= 2.0) {
            $notaCondicion = '1';

        } else if ($HeridasAbiertas >= 0 && $HeridasAbiertas <= 2.0) {
            $notaCondicion = '1';

        } else if ($DanoInsectos >= 0 && $DanoInsectos <= 2.0) {
            $notaCondicion = '1';

        }






        //Nota 2
        if ($CarozoPartido >= 3.01 && $CarozoPartido <= 6.0) {
            $notaCondicion = '2';

        } else if ($Deshidratacion >= 2.01 && $Deshidratacion <= 4.0) {
            $notaCondicion = '2';

        } else if ($DesgarroPeduncular >= 2.01 && $DesgarroPeduncular <= 4.0) {
            $notaCondicion = '2';

        } else if ($FrutaElastica >= 3.01 && $FrutaElastica <= 6.0) {
            $notaCondicion = '2';

        } else if ($GrietaCrecimiento >= 2.01 && $GrietaCrecimiento <= 4.0) {
            $notaCondicion = '2';

        } else if ($SuturaAbierta >= 2.01 && $SuturaAbierta <= 4.0) {
            $notaCondicion = '2';

        } else if ($FrutaBlanda >= 2.01 && $FrutaBlanda <= 4.0) {
            $notaCondicion = '2';

        } else if ($Machucones >= 4.01 && $Machucones <= 8.0) {
            $notaCondicion = '2';

        } else if ($PuntaBlanda >= 2.01 && $PuntaBlanda <= 4.0) {
            $notaCondicion = '2';

        } else if ($HeridasAbiertas >= 2.01 && $HeridasAbiertas <= 6.0) {
            $notaCondicion = '2';

        } else if ($DanoInsectos >= 2.01 && $DanoInsectos <= 6.0) {
            $notaCondicion = '2';

        }




        //Nota 3
        if ($CarozoPartido >= 6.01) {
            $notaCondicion = '3';

        } else if ($Deshidratacion >= 4.01) {
            $notaCondicion = '3';

        } else if ($DesgarroPeduncular >= 4.01) {
            $notaCondicion = '3';

        } else if ($FrutaElastica >= 6.01) {
            $notaCondicion = '3';

        } else if ($GrietaCrecimiento >= 4.01) {
            $notaCondicion = '3';

        } else if ($SuturaAbierta >= 4.01) {
            $notaCondicion = '3';

        } else if ($FrutaBlanda >= 4.01) {
            $notaCondicion = '3';

        } else if ($Machucones >= 8.01) {
            $notaCondicion = '3';

        } else if ($PuntaBlanda >= 4.01) {
            $notaCondicion = '3';

        } else if ($HeridasAbiertas >= 6.01) {
            $notaCondicion = '3';

        } else if ($DanoInsectos >= 6.01) {
            $notaCondicion = '3';

        }  else if ($Pudriciones > 0) {
            $notaCondicion = '3';

        } else if ($PresenciaInsectos > 0) {
            $notaCondicion = '3';

        } else if ($ResiduosQuimicos > 0) {
            $notaCondicion = '3';

        }






        $embalajeSelect->nota_calidad      = $notaCalidad;
        $embalajeSelect->nota_condicion    = $notaCondicion;
        $embalajeSelect->save();






        return redirect(url('Carozos/Procesos/Embalaje', ['id' => $procesos->id, 'muestra' => $muestras->Embalaje->numero ]))
            ->with('Update-registro', 'ok');
    }








    //DELETE
    public function Delete(Request $request, $id)
    {

        $procesos          = CarozosProceso::find($request->proceso_id);
        $embalajeSelect    = CarozosProcesoEmbalaje::find($request->embalaje_id);

        $muestras = CarozosProcesoMuestra::find($id);
        $muestras->delete();



          //RESULTADOS CALIDAD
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
        $OtrosCondicion                = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');




        //***********************NOTA CALIDAD******************************* */
         //Nota Calidad
        //Nota A
        if($FondoVerde >= 0 && $FondoVerde <= 5.0){
            $notaCalidad = 'A';

        } else if($FaltaCubrimiento >= 0 && $FaltaCubrimiento <= 5.0){
            $notaCalidad = 'A';

        } else if($HeridasCicatrizadas >= 0 && $HeridasCicatrizadas <= 5.0){
            $notaCalidad = 'A';

        } else if($Russet >= 0 && $Russet <= 7.0){
            $notaCalidad = 'A';

        } else if($Manchas >= 0 && $Manchas <= 7.0){
            $notaCalidad = 'A';

        } else if($GolpeSol >= 0 && $GolpeSol <= 2.0){
            $notaCalidad = 'A';

        } else if($Deformes >= 0 && $Deformes <= 7.0){
            $notaCalidad = 'A';

        } else if($Inking >= 0 && $Inking <= 5.0){
            $notaCalidad = 'A';

        } else if($Virosis >= 0 && $Virosis <= 5.0){
            $notaCalidad = 'A';

        } else if($BajoCalibre >= 0 && $BajoCalibre <= 5.0){
            $notaCalidad = 'A';

        } else if($SobreCalibre >= 0 && $SobreCalibre <= 10.0){
            $notaCalidad = 'A';

        }


        //Nota B
        if($FondoVerde >= 5.0001 && $FondoVerde <= 7.0){
            $notaCalidad = 'B';

        } else if($FaltaCubrimiento >= 5.0001 && $FaltaCubrimiento <= 7.0){
            $notaCalidad = 'B';

        } else if($HeridasCicatrizadas >= 5.0001 && $HeridasCicatrizadas <= 7.0){
            $notaCalidad = 'B';

        } else if($Russet >= 7.0001 && $Russet <= 10.0){
            $notaCalidad = 'B';

        } else if($Manchas >= 7.0001 && $Manchas <= 10.0){
            $notaCalidad = 'B';

        } else if($GolpeSol >= 2.0001 && $GolpeSol <= 5.0){
            $notaCalidad = 'B';

        } else if($Deformes >= 7.0001 && $Deformes <= 10.0){
            $notaCalidad = 'B';

        } else if($Inking >= 5.0001 && $Inking <= 7.0){
            $notaCalidad = 'B';

        } else if($Virosis >= 5.0001 && $Virosis <= 7.0){
            $notaCalidad = 'B';

        } else if($BajoCalibre >= 5.0001 && $BajoCalibre <= 7.0){
            $notaCalidad = 'B';

        } else if($SobreCalibre >= 10.0001 && $SobreCalibre <= 15.0){
            $notaCalidad = 'B';

        }


        //Nota C
        if($FondoVerde >= 7.0001){
            $notaCalidad = 'C';

        } else if($FaltaCubrimiento >= 7.0001){
            $notaCalidad = 'C';

        } else if($HeridasCicatrizadas >= 7.0001){
            $notaCalidad = 'C';

        } else if($Russet >= 10.0001){
            $notaCalidad = 'C';

        } else if($Manchas >= 10.0001){
            $notaCalidad = 'C';

        } else if($GolpeSol >= 5.0001){
            $notaCalidad = 'C';

        } else if($Deformes >= 10.0001){
            $notaCalidad = 'C';

        } else if($Inking >= 7.0001){
            $notaCalidad = 'C';

        } else if($Virosis >= 7.0001){
            $notaCalidad = 'C';

        } else if($BajoCalibre >= 7.0001){
            $notaCalidad = 'C';

        } else if($SobreCalibre >= 15.0001){
            $notaCalidad = 'C';

        }




       //***********************NOTA CONDICION******************************* */
        //Nota 1
        if ($CarozoPartido >= 0 && $CarozoPartido <= 3.0) {
            $notaCondicion = '1';

        } else if ($Deshidratacion >= 0 && $Deshidratacion <= 2.0) {
            $notaCondicion = '1';

        } else if ($DesgarroPeduncular >= 0 && $DesgarroPeduncular <= 2.0) {
            $notaCondicion = '1';

        } else if ($FrutaElastica >= 0 && $FrutaElastica <= 3.0) {
            $notaCondicion = '1';

        } else if ($GrietaCrecimiento >= 0 && $GrietaCrecimiento <= 2.0) {
            $notaCondicion = '1';

        } else if ($SuturaAbierta >= 0 && $SuturaAbierta <= 2.0) {
            $notaCondicion = '1';

        } else if ($FrutaBlanda >= 0 && $FrutaBlanda <= 2.0) {
            $notaCondicion = '1';

        } else if ($Machucones >= 0 && $Machucones <= 4.0) {
            $notaCondicion = '1';

        } else if ($PuntaBlanda >= 0 && $PuntaBlanda <= 2.0) {
            $notaCondicion = '1';

        } else if ($HeridasAbiertas >= 0 && $HeridasAbiertas <= 2.0) {
            $notaCondicion = '1';

        } else if ($DanoInsectos >= 0 && $DanoInsectos <= 2.0) {
            $notaCondicion = '1';

        }






        //Nota 2
        if ($CarozoPartido >= 3.01 && $CarozoPartido <= 6.0) {
            $notaCondicion = '2';

        } else if ($Deshidratacion >= 2.01 && $Deshidratacion <= 4.0) {
            $notaCondicion = '2';

        } else if ($DesgarroPeduncular >= 2.01 && $DesgarroPeduncular <= 4.0) {
            $notaCondicion = '2';

        } else if ($FrutaElastica >= 3.01 && $FrutaElastica <= 6.0) {
            $notaCondicion = '2';

        } else if ($GrietaCrecimiento >= 2.01 && $GrietaCrecimiento <= 4.0) {
            $notaCondicion = '2';

        } else if ($SuturaAbierta >= 2.01 && $SuturaAbierta <= 4.0) {
            $notaCondicion = '2';

        } else if ($FrutaBlanda >= 2.01 && $FrutaBlanda <= 4.0) {
            $notaCondicion = '2';

        } else if ($Machucones >= 4.01 && $Machucones <= 8.0) {
            $notaCondicion = '2';

        } else if ($PuntaBlanda >= 2.01 && $PuntaBlanda <= 4.0) {
            $notaCondicion = '2';

        } else if ($HeridasAbiertas >= 2.01 && $HeridasAbiertas <= 6.0) {
            $notaCondicion = '2';

        } else if ($DanoInsectos >= 2.01 && $DanoInsectos <= 6.0) {
            $notaCondicion = '2';

        }




        //Nota 3
        if ($CarozoPartido >= 6.01) {
            $notaCondicion = '3';

        } else if ($Deshidratacion >= 4.01) {
            $notaCondicion = '3';

        } else if ($DesgarroPeduncular >= 4.01) {
            $notaCondicion = '3';

        } else if ($FrutaElastica >= 6.01) {
            $notaCondicion = '3';

        } else if ($GrietaCrecimiento >= 4.01) {
            $notaCondicion = '3';

        } else if ($SuturaAbierta >= 4.01) {
            $notaCondicion = '3';

        } else if ($FrutaBlanda >= 4.01) {
            $notaCondicion = '3';

        } else if ($Machucones >= 8.01) {
            $notaCondicion = '3';

        } else if ($PuntaBlanda >= 4.01) {
            $notaCondicion = '3';

        } else if ($HeridasAbiertas >= 6.01) {
            $notaCondicion = '3';

        } else if ($DanoInsectos >= 6.01) {
            $notaCondicion = '3';

        }  else if ($Pudriciones > 0) {
            $notaCondicion = '3';

        } else if ($PresenciaInsectos > 0) {
            $notaCondicion = '3';

        } else if ($ResiduosQuimicos > 0) {
            $notaCondicion = '3';

        }






        $embalajeSelect->nota_calidad      = $notaCalidad;
        $embalajeSelect->nota_condicion    = $notaCondicion;
        $embalajeSelect->save();





        return back()
            ->with('Delete-registro', 'ok');


    }


}
