<?php

namespace App\Http\Controllers\Cerezas\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Cerezas\Procesos\CerezasProceso;
use App\Models\Cerezas\Procesos\CerezasProcesoEmbalaje;
use App\Models\Cerezas\Procesos\CerezasProcesoMuestra;
use App\Models\Especies\Calibre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;




class CerezasMuestrasController extends Controller
{



    public function __construct()
    {
        $this->middleware('auth');
    }




    //GUARDAR
    public function Save(Request $request, $id)
    {


        $procesos           = CerezasProceso::find($id);
        $embalajeSelect     = CerezasProcesoEmbalaje::find($request->embalaje_id);


        $muestras  = new CerezasProcesoMuestra();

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
        $muestras->manchas                            = $request->manchas;
        $muestras->manchas_porcent                    = $request->manchas_porcent;
        $muestras->dobles                             = $request->dobles;
        $muestras->dobles_porcent                     = $request->dobles_porcent;
        $muestras->cicatrizadas                       = $request->cicatrizadas;
        $muestras->cicatrizadas_porcent               = $request->cicatrizadas_porcent;
        $muestras->russet                             = $request->russet;
        $muestras->russet_porcent                     = $request->russet_porcent;
        $muestras->ausencia_pedicelo                  = $request->ausencia_pedicelo;
        $muestras->ausencia_pedicelo_porcent          = $request->ausencia_pedicelo_porcent;
        $muestras->golpe_sol                          = $request->golpe_sol;
        $muestras->golpe_sol_porcent                  = $request->golpe_sol_porcent;
        $muestras->deformes                           = $request->deformes;
        $muestras->deformes_porcent                   = $request->deformes_porcent;
        $muestras->sutura_completa                    = $request->sutura_completa;
        $muestras->sutura_completa_porcent            = $request->sutura_completa_porcent;
        $muestras->falta_color                        = $request->falta_color;
        $muestras->falta_color_porcent                = $request->falta_color_porcent;
        $muestras->precalibre                         = $request->precalibre;
        $muestras->precalibre_porcent                 = $request->precalibre_porcent;
        $muestras->sobre_calibre                      = $request->sobre_calibre;
        $muestras->sobre_calibre_porcent              = $request->sobre_calibre_porcent;
        $muestras->otros_calidad                      = $request->otros_calidad;
        $muestras->otros_calidad_porcent              = $request->otros_calidad_porcent;
        $muestras->sum_calidad                        = $request->sum_calidad;
        $muestras->sum_calidad_porcent                = $request->sum_calidad_porcent;
        $muestras->nota_calidad                       = $request->nota_calidad;


        //CONDICION
        $muestras->deshidratacion_pedicelo                        = $request->deshidratacion_pedicelo;
        $muestras->deshidratacion_pedicelo_porcent                = $request->deshidratacion_pedicelo_porcent;
        $muestras->deshidratacion_pedicelo_severa                 = $request->deshidratacion_pedicelo_severa;
        $muestras->deshidratacion_pedicelo_severa_porcent         = $request->deshidratacion_pedicelo_severa_porcent;
        $muestras->blandos                                        = $request->blandos;
        $muestras->blandos_porcent                                = $request->blandos_porcent;
        $muestras->machucones                                     = $request->machucones;
        $muestras->machucones_porcent                             = $request->machucones_porcent;
        $muestras->partiduras_longitudinal                        = $request->partiduras_longitudinal;
        $muestras->partiduras_longitudinal_porcent                = $request->partiduras_longitudinal_porcent;
        $muestras->partidura_media_luna                           = $request->partidura_media_luna;
        $muestras->partidura_media_luna_porcent                   = $request->partidura_media_luna_porcent;
        $muestras->partidura_apical                               = $request->partidura_apical;
        $muestras->partidura_apical_porcent                       = $request->partidura_apical_porcent;
        $muestras->pitting                                        = $request->pitting;
        $muestras->pitting_porcent                                = $request->pitting_porcent;
        $muestras->deshidratacion                                 = $request->deshidratacion;
        $muestras->deshidratacion_porcent                         = $request->deshidratacion_porcent;
        $muestras->pudriciones                                    = $request->pudriciones;
        $muestras->pudriciones_porcent                            = $request->pudriciones_porcent;
        $muestras->heridas                                        = $request->heridas;
        $muestras->heridas_porcent                                = $request->heridas_porcent;
        $muestras->dano_pajaros                                   = $request->dano_pajaros;
        $muestras->dano_pajaros_porcent                           = $request->dano_pajaros_porcent;
        $muestras->dano_insectos                                  = $request->dano_insectos;
        $muestras->dano_insectos_porcent                          = $request->dano_insectos_porcent;
        $muestras->residuos                                       = $request->residuos;
        $muestras->residuos_porcent                               = $request->residuos_porcent;
        $muestras->presencia_insectos                             = $request->presencia_insectos;
        $muestras->presencia_insectos_porcent                     = $request->presencia_insectos_porcent;
        $muestras->otros_condicion                                = $request->otros_condicion;
        $muestras->otros_condicion_porcent                        = $request->otros_condicion_porcent;
        $muestras->sum_condicion                                  = $request->sum_condicion;
        $muestras->sum_condicion_porcent                          = $request->sum_condicion_porcent;
        $muestras->nota_condicion                                 = $request->nota_condicion;


        $muestras->observaciones                            = Str::upper($request->observaciones);
        $muestras->brix                                     = $request->brix;
        $muestras->embalaje_id                              = $embalajeSelect->id;
        $muestras->proceso_id                               = $procesos->id;
        $muestras->save();



        //RESULTADOS CALIDAD
        $Manchas                       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_porcent');
        $FrutosDobles                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dobles_porcent');
        $HeridasCicatrizadas           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cicatrizadas_porcent');
        $Russet                        = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_porcent');
        $AusenciaPedicelo              = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ausencia_pedicelo_porcent');
        $GolpeSol                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
        $Deformes                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
        $SuturaCompleta                = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sutura_completa_porcent');
        $FaltaColor                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_color_porcent');
        $Precalibre                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('precalibre_porcent');
        $SobreCalibre                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
        $OtrosCalidad                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
        $SumCalidad                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');



         //RESULTADOS CONDICION
        $DeshPedicelo                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_pedicelo_porcent');
        $DeshPediceloSevera            = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_pedicelo_severa_porcent');
        $FrutosBlandos                 = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('blandos_porcent');
        $Machucones                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucones_porcent');
        $PartiduraLongitudinal         = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partiduras_longitudinal_porcent');
        $PartiduraMediaLuna            = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_media_luna_porcent');
        $PartiduraApical               = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_apical_porcent');
        $Pitting                       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pitting_porcent');
        $DeshFrutos                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_porcent');
        $Pudriciones                   = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudriciones_porcent');
        $HeridasAbiertas               = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_porcent');
        $DanoPajaros                   = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_pajaros_porcent');
        $DanoInsectos                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_insectos_porcent');
        $Residuos                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_porcent');
        $PresenciaInsectos             = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('presencia_insectos_porcent');
        $OtrosCondicion                = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');
        $SumCondicion                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_condicion_porcent');




        //***********************NOTA CALIDAD******************************* */
         //Nota A
        if($Manchas >= 0 && $Manchas <= 5.0){
            $notaCalidad = 'A';

        } else if($SuturaCompleta >= 0 && $SuturaCompleta <= 5.0){
            $notaCalidad = 'A';

        } else if($FrutosDobles >= 0 && $FrutosDobles <= 5.0){
            $notaCalidad = 'A';

        } else if($HeridasCicatrizadas >= 0 && $HeridasCicatrizadas <= 5.0){
            $notaCalidad = 'A';

        } else if($Russet >= 0 && $Russet <= 5.0){
            $notaCalidad = 'A';

        } else if($AusenciaPedicelo >= 0 && $AusenciaPedicelo <= 6.0){
            $notaCalidad = 'A';

        } else if($GolpeSol >= 0 && $GolpeSol <= 6.0){
            $notaCalidad = 'A';

        } else if($Deformes >= 0 && $Deformes <= 6.0){
            $notaCalidad = 'A';

        } else if($FaltaColor >= 0 && $FaltaColor <= 6.0){
            $notaCalidad = 'A';

        } else if($Precalibre >= 0 && $Precalibre <= 5.0){
            $notaCalidad = 'A';

        } else if($SobreCalibre >= 0 && $SobreCalibre <= 6.0){
            $notaCalidad = 'A';

        } else if($OtrosCalidad >= 0 && $OtrosCalidad <= 5.0){
            $notaCalidad = 'A';

        } else if($SumCalidad >= 0 && $SumCalidad <= 6.0){
            $notaCalidad = 'A';
        }



        //Nota B
        if($Manchas >= 5.0001 && $Manchas <= 7.0){
            $notaCalidad = 'B';

        } else if($SuturaCompleta >= 5.0001 && $SuturaCompleta <= 7.0){
            $notaCalidad = 'B';

        } else if($FrutosDobles >= 5.0001 && $FrutosDobles <= 7.0){
            $notaCalidad = 'B';

        } else if($HeridasCicatrizadas >= 5.0001 && $HeridasCicatrizadas <= 7.0){
            $notaCalidad = 'B';

        } else if($Russet >= 5.0001 && $Russet <= 7.0){
            $notaCalidad = 'B';

        } else if($AusenciaPedicelo >= 6.0001 && $AusenciaPedicelo <= 10.0){
            $notaCalidad = 'B';

        } else if($GolpeSol >= 6.0001 && $GolpeSol <= 10.0){
            $notaCalidad = 'B';

        } else if($Deformes >= 6.0001 && $Deformes <= 10.0){
            $notaCalidad = 'B';

        } else if($FaltaColor >= 6.0001 && $FaltaColor <= 10.0){
            $notaCalidad = 'B';

        } else if($Precalibre >= 5.0001 && $Precalibre <= 7.0){
            $notaCalidad = 'B';

        } else if($SobreCalibre >= 6.0001 && $SobreCalibre <= 10.0){
            $notaCalidad = 'B';

        } else if($OtrosCalidad >= 5.0001 && $OtrosCalidad <= 7.0){
            $notaCalidad = 'B';

        } else if($SumCalidad >= 6.0001 && $SumCalidad <= 10.0){
            $notaCalidad = 'B';
        }


         //Nota C
        if($Manchas >= 7.0001){
            $notaCalidad = 'C';

        } else if($SuturaCompleta >= 7.0001){
            $notaCalidad = 'C';

        } else if($FrutosDobles >= 7.0001){
            $notaCalidad = 'C';

        } else if($HeridasCicatrizadas >= 7.0001){
            $notaCalidad = 'C';

        } else if($Russet >= 7.0001){
            $notaCalidad = 'C';

        } else if($AusenciaPedicelo >= 10.0001){
            $notaCalidad = 'C';

        } else if($GolpeSol >= 10.0001){
            $notaCalidad = 'C';

        } else if($Deformes >= 10.0001){
            $notaCalidad = 'C';

        } else if($FaltaColor >= 10.0001){
            $notaCalidad = 'C';

        } else if($Precalibre >= 7.0001){
            $notaCalidad = 'C';

        } else if($SobreCalibre >= 10.0001){
            $notaCalidad = 'C';

        } else if($OtrosCalidad >= 7.0001){
            $notaCalidad = 'C';

        } else if($SumCalidad >= 10.0001){
            $notaCalidad = 'C';
        }




       //***********************NOTA CONDICION******************************* */
        //Nota 1
        if ($DeshPedicelo >= 0 && $DeshPedicelo <= 2.0) {
            $notaCondicion = '1';

        } else if ($DeshPediceloSevera >= 0 && $DeshPediceloSevera <= 1.0) {
            $notaCondicion = '1';

        } else if ($FrutosBlandos >= 0 && $FrutosBlandos <= 2.0) {
            $notaCondicion = '1';

        } else if ($Machucones >= 0 && $Machucones <= 3.0) {
            $notaCondicion = '1';

        } else if ($PartiduraLongitudinal >= 0 && $PartiduraLongitudinal <= 2.0) {
            $notaCondicion = '1';

        } else if ($PartiduraMediaLuna >= 0 && $PartiduraMediaLuna <= 2.0) {
            $notaCondicion = '1';

        } else if ($PartiduraApical >= 0 && $PartiduraApical <= 2.0) {
            $notaCondicion = '1';

        } else if ($Pitting >= 0 && $Pitting <= 3.0) {
            $notaCondicion = '1';

        } else if ($DeshFrutos >= 0 && $DeshFrutos <= 1.0) {
            $notaCondicion = '1';

        } else if ($Pudriciones >= 0 && $Pudriciones <= 1.0) {
            $notaCondicion = '1';

        } else if ($DanoPajaros >= 0 && $DanoPajaros <= 1.0) {
            $notaCondicion = '1';

        } else if ($HeridasAbiertas >= 0 && $HeridasAbiertas <= 2.0) {
            $notaCondicion = '1';

        }  else if ($DanoInsectos >= 0 && $DanoInsectos <= 2.0) {
            $notaCondicion = '1';

        } else if ($OtrosCondicion >= 0 && $OtrosCondicion <= 3.0) {
            $notaCondicion = '1';

        } else if ($SumCondicion >= 0 && $SumCondicion <= 3.0) {
            $notaCondicion = '1';
        }




         //Nota 2
        if ($DeshPedicelo >= 2.01 && $DeshPedicelo <= 3.0) {
            $notaCondicion = '2';

        } else if ($DeshPediceloSevera >= 1.01 && $DeshPediceloSevera <= 2.0) {
            $notaCondicion = '2';

        } else if ($FrutosBlandos >= 2.01 && $FrutosBlandos <= 3.0) {
            $notaCondicion = '2';

        } else if ($Machucones >= 3.01 && $Machucones <= 5.0) {
            $notaCondicion = '2';

        } else if ($PartiduraLongitudinal >= 2.01 && $PartiduraLongitudinal <= 3.0) {
            $notaCondicion = '2';

        } else if ($PartiduraMediaLuna >= 2.01 && $PartiduraMediaLuna <= 3.0) {
            $notaCondicion = '2';

        } else if ($PartiduraApical >= 2.01 && $PartiduraApical <= 3.0) {
            $notaCondicion = '2';

        } else if ($Pitting >= 3.01 && $Pitting <= 5.0) {
            $notaCondicion = '2';

        } else if ($DeshFrutos >= 1.01 && $DeshFrutos <= 2.0) {
            $notaCondicion = '2';

        } else if ($Pudriciones >= 1.01 && $Pudriciones <= 2.0) {
            $notaCondicion = '2';

        } else if ($DanoPajaros >= 1.01 && $DanoPajaros <= 2.0) {
            $notaCondicion = '2';

        } else if ($HeridasAbiertas >= 2.01 && $HeridasAbiertas <= 3.0) {
            $notaCondicion = '2';

        } else if ($DanoInsectos >= 2.01 && $DanoInsectos <= 3.0) {
            $notaCondicion = '2';

        } else if ($OtrosCondicion >= 3.01 && $OtrosCondicion <= 5.0) {
            $notaCondicion = '2';

        } else if ($SumCondicion >= 3.01 && $SumCondicion <= 5.0) {
            $notaCondicion = '2';
        }






        //Nota 3
        if ($DeshPedicelo >= 3.01) {
            $notaCondicion = '3';

        } else if ($DeshPediceloSevera >= 2.01) {
            $notaCondicion = '3';

        } else if ($FrutosBlandos >= 3.01) {
            $notaCondicion = '3';

        } else if ($Machucones >= 5.01) {
            $notaCondicion = '3';

        } else if ($PartiduraLongitudinal >= 3.01) {
            $notaCondicion = '3';

        } else if ($PartiduraMediaLuna >= 3.01) {
            $notaCondicion = '3';

        } else if ($PartiduraApical >= 3.01) {
            $notaCondicion = '3';

        } else if ($Pitting >= 5.01) {
            $notaCondicion = '3';

        } else if ($DeshFrutos >= 2.01) {
            $notaCondicion = '3';

        } else if ($Pudriciones >= 2.01) {
            $notaCondicion = '3';

        } else if ($DanoPajaros >= 2.01) {
            $notaCondicion = '3';

        } else if ($HeridasAbiertas >= 3.01) {
            $notaCondicion = '3';

        } else if ($DanoInsectos >= 3.01) {
            $notaCondicion = '3';

        } else if ($OtrosCondicion >= 5.01) {
            $notaCondicion = '3';

        } else if ($Residuos > 0) {
            $notaCondicion = '3';

        } else if ($PresenciaInsectos > 0) {
            $notaCondicion = '3';

        } else if ($SumCondicion >= 5.01) {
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

        $muestras     = CerezasProcesoMuestra::find($id);
        $procesos     = CerezasProceso::find($muestras->proceso_id);

        $Calibres     = Calibre::orderBy('numero_orden', 'asc')->where('especie_id', $procesos->especie_id)->where('estado', 'Activo')->get();

        return view('Cerezas.Procesos.EditarMuestra')
            ->with('muestras', $muestras)
            ->with('procesos', $procesos)
            ->with('Calibres', $Calibres);

    }









    //UPDATE
    public function Update(Request $request, $id)
    {

        $muestras        = CerezasProcesoMuestra::find($id);
        $procesos        = CerezasProceso::find($muestras->proceso_id);
        $embalajeSelect  = CerezasProcesoEmbalaje::find($muestras->embalaje_id);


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
        $muestras->manchas                            = $request->manchas;
        $muestras->manchas_porcent                    = $request->manchas_porcent;
        $muestras->dobles                             = $request->dobles;
        $muestras->dobles_porcent                     = $request->dobles_porcent;
        $muestras->cicatrizadas                       = $request->cicatrizadas;
        $muestras->cicatrizadas_porcent               = $request->cicatrizadas_porcent;
        $muestras->russet                             = $request->russet;
        $muestras->russet_porcent                     = $request->russet_porcent;
        $muestras->ausencia_pedicelo                  = $request->ausencia_pedicelo;
        $muestras->ausencia_pedicelo_porcent          = $request->ausencia_pedicelo_porcent;
        $muestras->golpe_sol                          = $request->golpe_sol;
        $muestras->golpe_sol_porcent                  = $request->golpe_sol_porcent;
        $muestras->deformes                           = $request->deformes;
        $muestras->deformes_porcent                   = $request->deformes_porcent;
        $muestras->sutura_completa                    = $request->sutura_completa;
        $muestras->sutura_completa_porcent            = $request->sutura_completa_porcent;
        $muestras->falta_color                        = $request->falta_color;
        $muestras->falta_color_porcent                = $request->falta_color_porcent;
        $muestras->precalibre                         = $request->precalibre;
        $muestras->precalibre_porcent                 = $request->precalibre_porcent;
        $muestras->sobre_calibre                      = $request->sobre_calibre;
        $muestras->sobre_calibre_porcent              = $request->sobre_calibre_porcent;
        $muestras->otros_calidad                      = $request->otros_calidad;
        $muestras->otros_calidad_porcent              = $request->otros_calidad_porcent;
        $muestras->sum_calidad                        = $request->sum_calidad;
        $muestras->sum_calidad_porcent                = $request->sum_calidad_porcent;
        $muestras->nota_calidad                       = $request->nota_calidad;


        //CONDICION
        $muestras->deshidratacion_pedicelo                        = $request->deshidratacion_pedicelo;
        $muestras->deshidratacion_pedicelo_porcent                = $request->deshidratacion_pedicelo_porcent;
        $muestras->deshidratacion_pedicelo_severa                 = $request->deshidratacion_pedicelo_severa;
        $muestras->deshidratacion_pedicelo_severa_porcent         = $request->deshidratacion_pedicelo_severa_porcent;
        $muestras->blandos                                        = $request->blandos;
        $muestras->blandos_porcent                                = $request->blandos_porcent;
        $muestras->machucones                                     = $request->machucones;
        $muestras->machucones_porcent                             = $request->machucones_porcent;
        $muestras->partiduras_longitudinal                        = $request->partiduras_longitudinal;
        $muestras->partiduras_longitudinal_porcent                = $request->partiduras_longitudinal_porcent;
        $muestras->partidura_media_luna                           = $request->partidura_media_luna;
        $muestras->partidura_media_luna_porcent                   = $request->partidura_media_luna_porcent;
        $muestras->partidura_apical                               = $request->partidura_apical;
        $muestras->partidura_apical_porcent                       = $request->partidura_apical_porcent;
        $muestras->pitting                                        = $request->pitting;
        $muestras->pitting_porcent                                = $request->pitting_porcent;
        $muestras->deshidratacion                                 = $request->deshidratacion;
        $muestras->deshidratacion_porcent                         = $request->deshidratacion_porcent;
        $muestras->pudriciones                                    = $request->pudriciones;
        $muestras->pudriciones_porcent                            = $request->pudriciones_porcent;
        $muestras->heridas                                        = $request->heridas;
        $muestras->heridas_porcent                                = $request->heridas_porcent;
        $muestras->dano_pajaros                                   = $request->dano_pajaros;
        $muestras->dano_pajaros_porcent                           = $request->dano_pajaros_porcent;
        $muestras->dano_insectos                                  = $request->dano_insectos;
        $muestras->dano_insectos_porcent                          = $request->dano_insectos_porcent;
        $muestras->residuos                                       = $request->residuos;
        $muestras->residuos_porcent                               = $request->residuos_porcent;
        $muestras->presencia_insectos                             = $request->presencia_insectos;
        $muestras->presencia_insectos_porcent                     = $request->presencia_insectos_porcent;
        $muestras->otros_condicion                                = $request->otros_condicion;
        $muestras->otros_condicion_porcent                        = $request->otros_condicion_porcent;
        $muestras->sum_condicion                                  = $request->sum_condicion;
        $muestras->sum_condicion_porcent                          = $request->sum_condicion_porcent;
        $muestras->nota_condicion                                 = $request->nota_condicion;


        $muestras->observaciones                            = Str::upper($request->observaciones);
        $muestras->brix                                     = $request->brix;
        $muestras->embalaje_id                              = $embalajeSelect->id;
        $muestras->proceso_id                               = $procesos->id;
        $muestras->save();



        //RESULTADOS CALIDAD
        $Manchas                       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_porcent');
        $FrutosDobles                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dobles_porcent');
        $HeridasCicatrizadas           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cicatrizadas_porcent');
        $Russet                        = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_porcent');
        $AusenciaPedicelo              = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ausencia_pedicelo_porcent');
        $GolpeSol                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
        $Deformes                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
        $SuturaCompleta                = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sutura_completa_porcent');
        $FaltaColor                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_color_porcent');
        $Precalibre                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('precalibre_porcent');
        $SobreCalibre                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
        $OtrosCalidad                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
        $SumCalidad                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');



         //RESULTADOS CONDICION
        $DeshPedicelo                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_pedicelo_porcent');
        $DeshPediceloSevera            = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_pedicelo_severa_porcent');
        $FrutosBlandos                 = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('blandos_porcent');
        $Machucones                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucones_porcent');
        $PartiduraLongitudinal         = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partiduras_longitudinal_porcent');
        $PartiduraMediaLuna            = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_media_luna_porcent');
        $PartiduraApical               = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_apical_porcent');
        $Pitting                       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pitting_porcent');
        $DeshFrutos                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_porcent');
        $Pudriciones                   = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudriciones_porcent');
        $HeridasAbiertas               = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_porcent');
        $DanoPajaros                   = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_pajaros_porcent');
        $DanoInsectos                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_insectos_porcent');
        $Residuos                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_porcent');
        $PresenciaInsectos             = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('presencia_insectos_porcent');
        $OtrosCondicion                = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');
        $SumCondicion                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_condicion_porcent');




        //***********************NOTA CALIDAD******************************* */
         //Nota A
        if($Manchas >= 0 && $Manchas <= 5.0){
            $notaCalidad = 'A';

        } else if($SuturaCompleta >= 0 && $SuturaCompleta <= 5.0){
            $notaCalidad = 'A';

        } else if($FrutosDobles >= 0 && $FrutosDobles <= 5.0){
            $notaCalidad = 'A';

        } else if($HeridasCicatrizadas >= 0 && $HeridasCicatrizadas <= 5.0){
            $notaCalidad = 'A';

        } else if($Russet >= 0 && $Russet <= 5.0){
            $notaCalidad = 'A';

        } else if($AusenciaPedicelo >= 0 && $AusenciaPedicelo <= 6.0){
            $notaCalidad = 'A';

        } else if($GolpeSol >= 0 && $GolpeSol <= 6.0){
            $notaCalidad = 'A';

        } else if($Deformes >= 0 && $Deformes <= 6.0){
            $notaCalidad = 'A';

        } else if($FaltaColor >= 0 && $FaltaColor <= 6.0){
            $notaCalidad = 'A';

        } else if($Precalibre >= 0 && $Precalibre <= 5.0){
            $notaCalidad = 'A';

        } else if($SobreCalibre >= 0 && $SobreCalibre <= 6.0){
            $notaCalidad = 'A';

        } else if($OtrosCalidad >= 0 && $OtrosCalidad <= 5.0){
            $notaCalidad = 'A';

        } else if($SumCalidad >= 0 && $SumCalidad <= 6.0){
            $notaCalidad = 'A';
        }



        //Nota B
        if($Manchas >= 5.0001 && $Manchas <= 7.0){
            $notaCalidad = 'B';

        } else if($SuturaCompleta >= 5.0001 && $SuturaCompleta <= 7.0){
            $notaCalidad = 'B';

        } else if($FrutosDobles >= 5.0001 && $FrutosDobles <= 7.0){
            $notaCalidad = 'B';

        } else if($HeridasCicatrizadas >= 5.0001 && $HeridasCicatrizadas <= 7.0){
            $notaCalidad = 'B';

        } else if($Russet >= 5.0001 && $Russet <= 7.0){
            $notaCalidad = 'B';

        } else if($AusenciaPedicelo >= 6.0001 && $AusenciaPedicelo <= 10.0){
            $notaCalidad = 'B';

        } else if($GolpeSol >= 6.0001 && $GolpeSol <= 10.0){
            $notaCalidad = 'B';

        } else if($Deformes >= 6.0001 && $Deformes <= 10.0){
            $notaCalidad = 'B';

        } else if($FaltaColor >= 6.0001 && $FaltaColor <= 10.0){
            $notaCalidad = 'B';

        } else if($Precalibre >= 5.0001 && $Precalibre <= 7.0){
            $notaCalidad = 'B';

        } else if($SobreCalibre >= 6.0001 && $SobreCalibre <= 10.0){
            $notaCalidad = 'B';

        } else if($OtrosCalidad >= 5.0001 && $OtrosCalidad <= 7.0){
            $notaCalidad = 'B';

        } else if($SumCalidad >= 6.0001 && $SumCalidad <= 10.0){
            $notaCalidad = 'B';
        }


         //Nota C
        if($Manchas >= 7.0001){
            $notaCalidad = 'C';

        } else if($SuturaCompleta >= 7.0001){
            $notaCalidad = 'C';

        } else if($FrutosDobles >= 7.0001){
            $notaCalidad = 'C';

        } else if($HeridasCicatrizadas >= 7.0001){
            $notaCalidad = 'C';

        } else if($Russet >= 7.0001){
            $notaCalidad = 'C';

        } else if($AusenciaPedicelo >= 10.0001){
            $notaCalidad = 'C';

        } else if($GolpeSol >= 10.0001){
            $notaCalidad = 'C';

        } else if($Deformes >= 10.0001){
            $notaCalidad = 'C';

        } else if($FaltaColor >= 10.0001){
            $notaCalidad = 'C';

        } else if($Precalibre >= 7.0001){
            $notaCalidad = 'C';

        } else if($SobreCalibre >= 10.0001){
            $notaCalidad = 'C';

        } else if($OtrosCalidad >= 7.0001){
            $notaCalidad = 'C';

        } else if($SumCalidad >= 10.0001){
            $notaCalidad = 'C';
        }




       //***********************NOTA CONDICION******************************* */
        //Nota 1
        if ($DeshPedicelo >= 0 && $DeshPedicelo <= 2.0) {
            $notaCondicion = '1';

        } else if ($DeshPediceloSevera >= 0 && $DeshPediceloSevera <= 1.0) {
            $notaCondicion = '1';

        } else if ($FrutosBlandos >= 0 && $FrutosBlandos <= 2.0) {
            $notaCondicion = '1';

        } else if ($Machucones >= 0 && $Machucones <= 3.0) {
            $notaCondicion = '1';

        } else if ($PartiduraLongitudinal >= 0 && $PartiduraLongitudinal <= 2.0) {
            $notaCondicion = '1';

        } else if ($PartiduraMediaLuna >= 0 && $PartiduraMediaLuna <= 2.0) {
            $notaCondicion = '1';

        } else if ($PartiduraApical >= 0 && $PartiduraApical <= 2.0) {
            $notaCondicion = '1';

        } else if ($Pitting >= 0 && $Pitting <= 3.0) {
            $notaCondicion = '1';

        } else if ($DeshFrutos >= 0 && $DeshFrutos <= 1.0) {
            $notaCondicion = '1';

        } else if ($Pudriciones >= 0 && $Pudriciones <= 1.0) {
            $notaCondicion = '1';

        } else if ($DanoPajaros >= 0 && $DanoPajaros <= 1.0) {
            $notaCondicion = '1';

        } else if ($HeridasAbiertas >= 0 && $HeridasAbiertas <= 2.0) {
            $notaCondicion = '1';

        }  else if ($DanoInsectos >= 0 && $DanoInsectos <= 2.0) {
            $notaCondicion = '1';

        } else if ($OtrosCondicion >= 0 && $OtrosCondicion <= 3.0) {
            $notaCondicion = '1';

        } else if ($SumCondicion >= 0 && $SumCondicion <= 3.0) {
            $notaCondicion = '1';
        }




         //Nota 2
        if ($DeshPedicelo >= 2.01 && $DeshPedicelo <= 3.0) {
            $notaCondicion = '2';

        } else if ($DeshPediceloSevera >= 1.01 && $DeshPediceloSevera <= 2.0) {
            $notaCondicion = '2';

        } else if ($FrutosBlandos >= 2.01 && $FrutosBlandos <= 3.0) {
            $notaCondicion = '2';

        } else if ($Machucones >= 3.01 && $Machucones <= 5.0) {
            $notaCondicion = '2';

        } else if ($PartiduraLongitudinal >= 2.01 && $PartiduraLongitudinal <= 3.0) {
            $notaCondicion = '2';

        } else if ($PartiduraMediaLuna >= 2.01 && $PartiduraMediaLuna <= 3.0) {
            $notaCondicion = '2';

        } else if ($PartiduraApical >= 2.01 && $PartiduraApical <= 3.0) {
            $notaCondicion = '2';

        } else if ($Pitting >= 3.01 && $Pitting <= 5.0) {
            $notaCondicion = '2';

        } else if ($DeshFrutos >= 1.01 && $DeshFrutos <= 2.0) {
            $notaCondicion = '2';

        } else if ($Pudriciones >= 1.01 && $Pudriciones <= 2.0) {
            $notaCondicion = '2';

        } else if ($DanoPajaros >= 1.01 && $DanoPajaros <= 2.0) {
            $notaCondicion = '2';

        } else if ($HeridasAbiertas >= 2.01 && $HeridasAbiertas <= 3.0) {
            $notaCondicion = '2';

        } else if ($DanoInsectos >= 2.01 && $DanoInsectos <= 3.0) {
            $notaCondicion = '2';

        } else if ($OtrosCondicion >= 3.01 && $OtrosCondicion <= 5.0) {
            $notaCondicion = '2';

        } else if ($SumCondicion >= 3.01 && $SumCondicion <= 5.0) {
            $notaCondicion = '2';
        }






        //Nota 3
        if ($DeshPedicelo >= 3.01) {
            $notaCondicion = '3';

        } else if ($DeshPediceloSevera >= 2.01) {
            $notaCondicion = '3';

        } else if ($FrutosBlandos >= 3.01) {
            $notaCondicion = '3';

        } else if ($Machucones >= 5.01) {
            $notaCondicion = '3';

        } else if ($PartiduraLongitudinal >= 3.01) {
            $notaCondicion = '3';

        } else if ($PartiduraMediaLuna >= 3.01) {
            $notaCondicion = '3';

        } else if ($PartiduraApical >= 3.01) {
            $notaCondicion = '3';

        } else if ($Pitting >= 5.01) {
            $notaCondicion = '3';

        } else if ($DeshFrutos >= 2.01) {
            $notaCondicion = '3';

        } else if ($Pudriciones >= 2.01) {
            $notaCondicion = '3';

        } else if ($DanoPajaros >= 2.01) {
            $notaCondicion = '3';

        } else if ($HeridasAbiertas >= 3.01) {
            $notaCondicion = '3';

        } else if ($DanoInsectos >= 3.01) {
            $notaCondicion = '3';

        } else if ($OtrosCondicion >= 5.01) {
            $notaCondicion = '3';

        } else if ($Residuos > 0) {
            $notaCondicion = '3';

        } else if ($PresenciaInsectos > 0) {
            $notaCondicion = '3';

        } else if ($SumCondicion >= 5.01) {
            $notaCondicion = '3';
        }


        $embalajeSelect->nota_calidad      = $notaCalidad;
        $embalajeSelect->nota_condicion    = $notaCondicion;
        $embalajeSelect->save();






        return redirect(url('Cerezas/Procesos/Embalaje', ['id' => $procesos->id, 'muestra' => $muestras->Embalaje->numero ]))
            ->with('Update-registro', 'ok');
    }








    //DELETE
    public function Delete(Request $request, $id)
    {

        $procesos          = CerezasProceso::find($request->proceso_id);
        $embalajeSelect    = CerezasProcesoEmbalaje::find($request->embalaje_id);

        $muestras = CerezasProcesoMuestra::find($id);
        $muestras->delete();



          //RESULTADOS CALIDAD
          $Manchas                       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_porcent');
          $FrutosDobles                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dobles_porcent');
          $HeridasCicatrizadas           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cicatrizadas_porcent');
          $Russet                        = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_porcent');
          $AusenciaPedicelo              = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ausencia_pedicelo_porcent');
          $GolpeSol                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
          $Deformes                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
          $SuturaCompleta                = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sutura_completa_porcent');
          $FaltaColor                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_color_porcent');
          $Precalibre                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('precalibre_porcent');
          $SobreCalibre                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
          $OtrosCalidad                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
          $SumCalidad                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');



           //RESULTADOS CONDICION
          $DeshPedicelo                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_pedicelo_porcent');
          $DeshPediceloSevera            = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_pedicelo_severa_porcent');
          $FrutosBlandos                 = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('blandos_porcent');
          $Machucones                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucones_porcent');
          $PartiduraLongitudinal         = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partiduras_longitudinal_porcent');
          $PartiduraMediaLuna            = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_media_luna_porcent');
          $PartiduraApical               = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_apical_porcent');
          $Pitting                       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pitting_porcent');
          $DeshFrutos                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_porcent');
          $Pudriciones                   = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudriciones_porcent');
          $HeridasAbiertas               = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_porcent');
          $DanoPajaros                   = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_pajaros_porcent');
          $DanoInsectos                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_insectos_porcent');
          $Residuos                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_porcent');
          $PresenciaInsectos             = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('presencia_insectos_porcent');
          $OtrosCondicion                = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');
          $SumCondicion                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_condicion_porcent');




          //***********************NOTA CALIDAD******************************* */
           //Nota A
          if($Manchas >= 0 && $Manchas <= 5.0){
              $notaCalidad = 'A';

          } else if($SuturaCompleta >= 0 && $SuturaCompleta <= 5.0){
              $notaCalidad = 'A';

          } else if($FrutosDobles >= 0 && $FrutosDobles <= 5.0){
              $notaCalidad = 'A';

          } else if($HeridasCicatrizadas >= 0 && $HeridasCicatrizadas <= 5.0){
              $notaCalidad = 'A';

          } else if($Russet >= 0 && $Russet <= 5.0){
              $notaCalidad = 'A';

          } else if($AusenciaPedicelo >= 0 && $AusenciaPedicelo <= 6.0){
              $notaCalidad = 'A';

          } else if($GolpeSol >= 0 && $GolpeSol <= 6.0){
              $notaCalidad = 'A';

          } else if($Deformes >= 0 && $Deformes <= 6.0){
              $notaCalidad = 'A';

          } else if($FaltaColor >= 0 && $FaltaColor <= 6.0){
              $notaCalidad = 'A';

          } else if($Precalibre >= 0 && $Precalibre <= 5.0){
              $notaCalidad = 'A';

          } else if($SobreCalibre >= 0 && $SobreCalibre <= 6.0){
              $notaCalidad = 'A';

          } else if($OtrosCalidad >= 0 && $OtrosCalidad <= 5.0){
              $notaCalidad = 'A';

          } else if($SumCalidad >= 0 && $SumCalidad <= 6.0){
              $notaCalidad = 'A';
          }



          //Nota B
          if($Manchas >= 5.0001 && $Manchas <= 7.0){
              $notaCalidad = 'B';

          } else if($SuturaCompleta >= 5.0001 && $SuturaCompleta <= 7.0){
              $notaCalidad = 'B';

          } else if($FrutosDobles >= 5.0001 && $FrutosDobles <= 7.0){
              $notaCalidad = 'B';

          } else if($HeridasCicatrizadas >= 5.0001 && $HeridasCicatrizadas <= 7.0){
              $notaCalidad = 'B';

          } else if($Russet >= 5.0001 && $Russet <= 7.0){
              $notaCalidad = 'B';

          } else if($AusenciaPedicelo >= 6.0001 && $AusenciaPedicelo <= 10.0){
              $notaCalidad = 'B';

          } else if($GolpeSol >= 6.0001 && $GolpeSol <= 10.0){
              $notaCalidad = 'B';

          } else if($Deformes >= 6.0001 && $Deformes <= 10.0){
              $notaCalidad = 'B';

          } else if($FaltaColor >= 6.0001 && $FaltaColor <= 10.0){
              $notaCalidad = 'B';

          } else if($Precalibre >= 5.0001 && $Precalibre <= 7.0){
              $notaCalidad = 'B';

          } else if($SobreCalibre >= 6.0001 && $SobreCalibre <= 10.0){
              $notaCalidad = 'B';

          } else if($OtrosCalidad >= 5.0001 && $OtrosCalidad <= 7.0){
              $notaCalidad = 'B';

          } else if($SumCalidad >= 6.0001 && $SumCalidad <= 10.0){
              $notaCalidad = 'B';
          }


           //Nota C
          if($Manchas >= 7.0001){
              $notaCalidad = 'C';

          } else if($SuturaCompleta >= 7.0001){
              $notaCalidad = 'C';

          } else if($FrutosDobles >= 7.0001){
              $notaCalidad = 'C';

          } else if($HeridasCicatrizadas >= 7.0001){
              $notaCalidad = 'C';

          } else if($Russet >= 7.0001){
              $notaCalidad = 'C';

          } else if($AusenciaPedicelo >= 10.0001){
              $notaCalidad = 'C';

          } else if($GolpeSol >= 10.0001){
              $notaCalidad = 'C';

          } else if($Deformes >= 10.0001){
              $notaCalidad = 'C';

          } else if($FaltaColor >= 10.0001){
              $notaCalidad = 'C';

          } else if($Precalibre >= 7.0001){
              $notaCalidad = 'C';

          } else if($SobreCalibre >= 10.0001){
              $notaCalidad = 'C';

          } else if($OtrosCalidad >= 7.0001){
              $notaCalidad = 'C';

          } else if($SumCalidad >= 10.0001){
              $notaCalidad = 'C';
          }




         //***********************NOTA CONDICION******************************* */
          //Nota 1
          if ($DeshPedicelo >= 0 && $DeshPedicelo <= 2.0) {
              $notaCondicion = '1';

          } else if ($DeshPediceloSevera >= 0 && $DeshPediceloSevera <= 1.0) {
              $notaCondicion = '1';

          } else if ($FrutosBlandos >= 0 && $FrutosBlandos <= 2.0) {
              $notaCondicion = '1';

          } else if ($Machucones >= 0 && $Machucones <= 3.0) {
              $notaCondicion = '1';

          } else if ($PartiduraLongitudinal >= 0 && $PartiduraLongitudinal <= 2.0) {
              $notaCondicion = '1';

          } else if ($PartiduraMediaLuna >= 0 && $PartiduraMediaLuna <= 2.0) {
              $notaCondicion = '1';

          } else if ($PartiduraApical >= 0 && $PartiduraApical <= 2.0) {
              $notaCondicion = '1';

          } else if ($Pitting >= 0 && $Pitting <= 3.0) {
              $notaCondicion = '1';

          } else if ($DeshFrutos >= 0 && $DeshFrutos <= 1.0) {
              $notaCondicion = '1';

          } else if ($Pudriciones >= 0 && $Pudriciones <= 1.0) {
              $notaCondicion = '1';

          } else if ($DanoPajaros >= 0 && $DanoPajaros <= 1.0) {
              $notaCondicion = '1';

          } else if ($HeridasAbiertas >= 0 && $HeridasAbiertas <= 2.0) {
              $notaCondicion = '1';

          }  else if ($DanoInsectos >= 0 && $DanoInsectos <= 2.0) {
              $notaCondicion = '1';

          } else if ($OtrosCondicion >= 0 && $OtrosCondicion <= 3.0) {
              $notaCondicion = '1';

          } else if ($SumCondicion >= 0 && $SumCondicion <= 3.0) {
              $notaCondicion = '1';
          }




           //Nota 2
          if ($DeshPedicelo >= 2.01 && $DeshPedicelo <= 3.0) {
              $notaCondicion = '2';

          } else if ($DeshPediceloSevera >= 1.01 && $DeshPediceloSevera <= 2.0) {
              $notaCondicion = '2';

          } else if ($FrutosBlandos >= 2.01 && $FrutosBlandos <= 3.0) {
              $notaCondicion = '2';

          } else if ($Machucones >= 3.01 && $Machucones <= 5.0) {
              $notaCondicion = '2';

          } else if ($PartiduraLongitudinal >= 2.01 && $PartiduraLongitudinal <= 3.0) {
              $notaCondicion = '2';

          } else if ($PartiduraMediaLuna >= 2.01 && $PartiduraMediaLuna <= 3.0) {
              $notaCondicion = '2';

          } else if ($PartiduraApical >= 2.01 && $PartiduraApical <= 3.0) {
              $notaCondicion = '2';

          } else if ($Pitting >= 3.01 && $Pitting <= 5.0) {
              $notaCondicion = '2';

          } else if ($DeshFrutos >= 1.01 && $DeshFrutos <= 2.0) {
              $notaCondicion = '2';

          } else if ($Pudriciones >= 1.01 && $Pudriciones <= 2.0) {
              $notaCondicion = '2';

          } else if ($DanoPajaros >= 1.01 && $DanoPajaros <= 2.0) {
              $notaCondicion = '2';

          } else if ($HeridasAbiertas >= 2.01 && $HeridasAbiertas <= 3.0) {
              $notaCondicion = '2';

          } else if ($DanoInsectos >= 2.01 && $DanoInsectos <= 3.0) {
              $notaCondicion = '2';

          } else if ($OtrosCondicion >= 3.01 && $OtrosCondicion <= 5.0) {
              $notaCondicion = '2';

          } else if ($SumCondicion >= 3.01 && $SumCondicion <= 5.0) {
              $notaCondicion = '2';
          }






          //Nota 3
          if ($DeshPedicelo >= 3.01) {
              $notaCondicion = '3';

          } else if ($DeshPediceloSevera >= 2.01) {
              $notaCondicion = '3';

          } else if ($FrutosBlandos >= 3.01) {
              $notaCondicion = '3';

          } else if ($Machucones >= 5.01) {
              $notaCondicion = '3';

          } else if ($PartiduraLongitudinal >= 3.01) {
              $notaCondicion = '3';

          } else if ($PartiduraMediaLuna >= 3.01) {
              $notaCondicion = '3';

          } else if ($PartiduraApical >= 3.01) {
              $notaCondicion = '3';

          } else if ($Pitting >= 5.01) {
              $notaCondicion = '3';

          } else if ($DeshFrutos >= 2.01) {
              $notaCondicion = '3';

          } else if ($Pudriciones >= 2.01) {
              $notaCondicion = '3';

          } else if ($DanoPajaros >= 2.01) {
              $notaCondicion = '3';

          } else if ($HeridasAbiertas >= 3.01) {
              $notaCondicion = '3';

          } else if ($DanoInsectos >= 3.01) {
              $notaCondicion = '3';

          } else if ($OtrosCondicion >= 5.01) {
              $notaCondicion = '3';

          } else if ($Residuos > 0) {
              $notaCondicion = '3';

          } else if ($PresenciaInsectos > 0) {
              $notaCondicion = '3';

          } else if ($SumCondicion >= 5.01) {
              $notaCondicion = '3';
          }


          $embalajeSelect->nota_calidad      = $notaCalidad;
          $embalajeSelect->nota_condicion    = $notaCondicion;
          $embalajeSelect->save();





        return back()
            ->with('Delete-registro', 'ok');


    }







}
