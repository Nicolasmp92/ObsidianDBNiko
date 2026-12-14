<?php

namespace App\Http\Controllers\Nueces\Ensacado;

use App\Http\Controllers\Controller;
use App\Models\Exportadoras\ExportadoraCalibre;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Nueces\Ensacado\NuecesEnsacado;
use App\Models\Nueces\Ensacado\NuecesEnsacadoEmbalaje;
use App\Models\Nueces\Ensacado\NuecesEnsacadoMuestra;
use Illuminate\Http\Request;
use Illuminate\Support\Str;




class NuecesMuestrasController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }




    //GUARDAR
    public function Save(Request $request, $id)
    {


        $procesos           = NuecesEnsacado::find($id);
        $embalajeUso        = NuecesEnsacadoEmbalaje::find($request->embalaje_id);



        $muestras  = new NuecesEnsacadoMuestra();

        //Info General
        $muestras->proceso                            = $procesos->proceso;
        $muestras->codigo                             = $procesos->codigo;
        $muestras->exportadora                        = $procesos->exportadora;
        $muestras->exportadora_id                     = $procesos->exportadora_id;
        $muestras->productor                          = $procesos->productor;
        $muestras->productor_id                       = $procesos->productor_id;
        $muestras->campo_id                           = $procesos->campo_id;
        $muestras->campo                              = $procesos->campo;
        $muestras->csg                                = $procesos->csg;
        $muestras->temporada                          = $procesos->temporada;
        $muestras->especie                            = $procesos->especie;
        $muestras->especie_id                         = $procesos->especie_id;
        $muestras->variedad                           = $procesos->variedad;
        $muestras->variedad_id                        = $procesos->variedad_id;
        $muestras->fecha_proceso                      = $procesos->fecha_proceso;
        $muestras->planta                             = $procesos->planta;

        //Muestra
        $muestras->lote                               = $request->lote;
        $muestras->hora                               = $request->hora;
        $muestras->calibre                            = $request->calibre;
        $muestras->numero_frutos                      = $request->numero_frutos;
        $muestras->nota_apertura                      = $request->nota_apertura;
        $muestras->nota_embalaje                      = $request->nota_embalaje;
        $muestras->embalaje                           = $request->embalaje;
        $muestras->envase                             = $request->envase;
        $muestras->etiqueta                           = $request->etiqueta;
        $muestras->categoria                          = $request->categoria;
        $muestras->numero_salida                      = $request->numero_salida;
        $muestras->peso_neto                          = $request->peso_neto;

        //Defectos
        $muestras->casco_abierto                      = $request->casco_abierto;
        $muestras->casco_abierto_porcent              = $request->casco_abierto_porcent;
        $muestras->nuez_quebrada                      = $request->nuez_quebrada;
        $muestras->nuez_quebrada_porcent              = $request->nuez_quebrada_porcent;
        $muestras->nuez_trizada                       = $request->nuez_trizada;
        $muestras->nuez_trizada_porcent               = $request->nuez_trizada_porcent;
        $muestras->nuez_partida                       = $request->nuez_partida;
        $muestras->nuez_partida_porcent               = $request->nuez_partida_porcent;
        $muestras->mancha_leve                        = $request->mancha_leve;
        $muestras->mancha_leve_porcent                = $request->mancha_leve_porcent;
        $muestras->mancha_severa                      = $request->mancha_severa;
        $muestras->mancha_severa_porcent              = $request->mancha_severa_porcent;
        $muestras->pelon_adherido                     = $request->pelon_adherido;
        $muestras->pelon_adherido_porcent             = $request->pelon_adherido_porcent;
        $muestras->cascara_imperfecta                 = $request->cascara_imperfecta;
        $muestras->cascara_imperfecta_porcent         = $request->cascara_imperfecta_porcent;
        $muestras->manchas_humedad                    = $request->manchas_humedad;
        $muestras->manchas_humedad_porcent            = $request->manchas_humedad_porcent;
        $muestras->hongos                             = $request->hongos;
        $muestras->hongos_porcent                     = $request->hongos_porcent;
        $muestras->mancha_dorada_leve                 = $request->mancha_dorada_leve;
        $muestras->mancha_dorada_leve_porcent         = $request->mancha_dorada_leve_porcent;
        $muestras->mancha_dorada_severa               = $request->mancha_dorada_severa;
        $muestras->mancha_dorada_severa_porcent       = $request->mancha_dorada_severa_porcent;
        $muestras->sobre_calibre                      = $request->sobre_calibre;
        $muestras->sobre_calibre_porcent              = $request->sobre_calibre_porcent;
        $muestras->bajo_calibre                       = $request->bajo_calibre;
        $muestras->bajo_calibre_porcent               = $request->bajo_calibre_porcent;
        $muestras->otros_defectos                     = $request->otros_defectos;
        $muestras->otros_defectos_porcent             = $request->otros_defectos_porcent;
        $muestras->sum_defectos                       = $request->sum_defectos;

        $muestras->observaciones                      = Str::upper($request->observaciones);
        $muestras->nota_muestra                       = $request->nota_muestra;
        $muestras->embalaje_id                        = $embalajeUso->id;
        $muestras->proceso_id                         = $procesos->id;
        $muestras->save();






        //% Defectos
        $CascoAbierto               = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('casco_abierto_porcent');
        $NuezQuebrada               = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('nuez_quebrada_porcent');
        $NuezTrizada                = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('nuez_trizada_porcent');
        $NuezPartida                = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('nuez_partida_porcent');
        $ManchaLeve                 = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('mancha_leve_porcent');
        $ManchaSevera               = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('mancha_severa_porcent');
        $PelonAdherido              = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('pelon_adherido_porcent');
        $CascaraImperfecta          = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('cascara_imperfecta_porcent');
        $ManchaHumedad              = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('manchas_humedad_porcent');
        $Hongos                     = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('hongos_porcent');
        $ManchaDoradaLeve           = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('mancha_dorada_leve_porcent');
        $ManchaDoradaSevera         = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('mancha_dorada_severa_porcent');
        $SobreCalibre               = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('sobre_calibre_porcent');
        $BajoCalibre                = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('bajo_calibre_porcent');
        $OtrosDefectos              = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('otros_defectos_porcent');
        $SumDefectos                = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('sum_defectos');





        //Nota A
        if($CascoAbierto >= 0 && $CascoAbierto <= 9.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($NuezQuebrada >= 0 && $NuezQuebrada <= 9.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($NuezTrizada >= 0 && $NuezTrizada <= 9.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($NuezPartida >= 0 && $NuezPartida <= 9.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($CascaraImperfecta >= 0 && $CascaraImperfecta <= 9.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($ManchaLeve >= 0 && $ManchaLeve <= 7.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($ManchaSevera >= 0 && $ManchaSevera <= 5.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($PelonAdherido >= 0 && $PelonAdherido <= 3.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($ManchaDoradaLeve >= 0 && $ManchaDoradaLeve <= 5.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($ManchaDoradaSevera >= 0 && $ManchaDoradaSevera <= 49.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($SobreCalibre >= 0 && $SobreCalibre <= 5.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($BajoCalibre >= 0 && $BajoCalibre <= 5.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($SumDefectos >= 0 && $SumDefectos <= 10.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        }




        //Nota B
        if($CascoAbierto >= 9.0001 && $CascoAbierto <= 14.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'CASCO ABIERTO';
        } else if($NuezQuebrada >= 9.0001 && $NuezQuebrada <= 10.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'NUEZ QUEBRADA';
        } else if($NuezTrizada >= 9.0001 && $NuezTrizada <= 10.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'NUEZ TRIZADA';
        } else if($NuezPartida >= 9.0001 && $NuezPartida <= 10.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'NUEZ PARTIDA';
        } else if($CascaraImperfecta >= 9.0001 && $CascaraImperfecta <= 10.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'NUEZ IMPERFECTA';
        } else if($ManchaLeve >= 7.0001 && $ManchaLeve <= 11.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'MANCHA LEVE';
        } else if($ManchaSevera >= 5.0001 && $ManchaSevera <= 7.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'MANCHA SEVERA';
        } else if($PelonAdherido >= 3.0001 && $PelonAdherido <= 5.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'PELON ADHERIDO';
        } else if($ManchaDoradaLeve >= 5.0001 && $ManchaDoradaLeve <= 15.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'MANCHA DORADA LEVE';
        } else if($ManchaDoradaSevera >= 49.0001 && $ManchaDoradaSevera <= 70.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'MANCHA DORADA SEVERA';
        } else if($SobreCalibre >= 5.0001 && $SobreCalibre <= 15.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'SOBRE CALIBRE';
        } else if($BajoCalibre >= 5.0001 && $BajoCalibre <= 15.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'BAJO CALIBRE';
        } else if($SumDefectos >= 10.0001 && $SumDefectos <= 15.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'SUMA DEFECTOS';
        }



        //Nota C
        if($CascoAbierto >= 14.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'CASCO ABIERTO';
        } else if($NuezQuebrada >= 10.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'NUEZ QUEBRADA';
        } else if($NuezTrizada >= 10.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'NUEZ TRIZADA';
        } else if($NuezPartida >= 10.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'NUEZ PARTIDA';
        } else if($CascaraImperfecta >= 10.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'NUEZ IMPERFECTA';
        } else if($ManchaLeve >= 11.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'MANCHA LEVE';
        } else if($ManchaSevera >= 7.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'MANCHA SEVERA';
        } else if($PelonAdherido >= 5.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'PELON ADHERIDO';
        } else if($ManchaDoradaLeve >= 15.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'MANCHA DORADA LEVE';
        } else if($ManchaDoradaSevera >= 70.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'MANCHA DORADA SEVERA';
        } else if($SobreCalibre >= 15.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'SOBRE CALIBRE';
        } else if($BajoCalibre >= 15.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'BAJO CALIBRE';
        } else if($SumDefectos >= 15.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'SUMA DEFECTOS';
        }



        $embalajeUso->nota_muestra     = $notaDefectos;
        $embalajeUso->causal_muestra   = $causalDefectos;
        $embalajeUso->save();




        return back()
            ->with('Guardar-registro', 'ok');
    }








    //EDITAR
    public function Edit($id)
    {

        $muestras     = NuecesEnsacadoMuestra::find($id);
        $procesos     = NuecesEnsacado::find($muestras->proceso_id);


         //Calibres
         $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->count();
         if($CalibresVariedad > 0){
             $calibres           = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->get();
         } else {
             $calibres           = ExportadoraCalibreEspecie::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('estado', 'Activo')->get();
         }


        return view('Nueces.Ensacado.EditarMuestra')
            ->with('muestras', $muestras)
            ->with('procesos', $procesos)
            ->with('calibres', $calibres);


    }









    //UPDATE
    public function Update(Request $request, $id)
    {

        $muestras     = NuecesEnsacadoMuestra::find($id);
        $procesos     = NuecesEnsacado::find($muestras->proceso_id);
        $embalajeUso  = NuecesEnsacadoEmbalaje::find($muestras->embalaje_id);



       //Muestra
       $muestras->lote                               = $request->lote;
       $muestras->hora                               = $request->hora;
       $muestras->calibre                            = $request->calibre;
       $muestras->numero_frutos                      = $request->numero_frutos;
       $muestras->nota_apertura                      = $request->nota_apertura;
       $muestras->nota_embalaje                      = $request->nota_embalaje;
       $muestras->embalaje                           = $request->embalaje;
       $muestras->envase                             = $request->envase;
       $muestras->etiqueta                           = $request->etiqueta;
       $muestras->categoria                          = $request->categoria;
       $muestras->numero_salida                      = $request->numero_salida;
       $muestras->peso_neto                          = $request->peso_neto;

       //Defectos
       $muestras->casco_abierto                      = $request->casco_abierto;
       $muestras->casco_abierto_porcent              = $request->casco_abierto_porcent;
       $muestras->nuez_quebrada                      = $request->nuez_quebrada;
       $muestras->nuez_quebrada_porcent              = $request->nuez_quebrada_porcent;
       $muestras->nuez_trizada                       = $request->nuez_trizada;
       $muestras->nuez_trizada_porcent               = $request->nuez_trizada_porcent;
       $muestras->nuez_partida                       = $request->nuez_partida;
       $muestras->nuez_partida_porcent               = $request->nuez_partida_porcent;
       $muestras->mancha_leve                        = $request->mancha_leve;
       $muestras->mancha_leve_porcent                = $request->mancha_leve_porcent;
       $muestras->mancha_severa                      = $request->mancha_severa;
       $muestras->mancha_severa_porcent              = $request->mancha_severa_porcent;
       $muestras->pelon_adherido                     = $request->pelon_adherido;
       $muestras->pelon_adherido_porcent             = $request->pelon_adherido_porcent;
       $muestras->cascara_imperfecta                 = $request->cascara_imperfecta;
       $muestras->cascara_imperfecta_porcent         = $request->cascara_imperfecta_porcent;
       $muestras->manchas_humedad                    = $request->manchas_humedad;
       $muestras->manchas_humedad_porcent            = $request->manchas_humedad_porcent;
       $muestras->hongos                             = $request->hongos;
       $muestras->hongos_porcent                     = $request->hongos_porcent;
       $muestras->mancha_dorada_leve                 = $request->mancha_dorada_leve;
       $muestras->mancha_dorada_leve_porcent         = $request->mancha_dorada_leve_porcent;
       $muestras->mancha_dorada_severa               = $request->mancha_dorada_severa;
       $muestras->mancha_dorada_severa_porcent       = $request->mancha_dorada_severa_porcent;
       $muestras->sobre_calibre                      = $request->sobre_calibre;
       $muestras->sobre_calibre_porcent              = $request->sobre_calibre_porcent;
       $muestras->bajo_calibre                       = $request->bajo_calibre;
       $muestras->bajo_calibre_porcent               = $request->bajo_calibre_porcent;
       $muestras->otros_defectos                     = $request->otros_defectos;
       $muestras->otros_defectos_porcent             = $request->otros_defectos_porcent;
       $muestras->sum_defectos                       = $request->sum_defectos;

       $muestras->observaciones                      = Str::upper($request->observaciones);
       $muestras->nota_muestra                       = $request->nota_muestra;
       $muestras->embalaje_id                        = $embalajeUso->id;
       $muestras->proceso_id                         = $procesos->id;
       $muestras->save();






       //% Defectos
       $CascoAbierto               = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('casco_abierto_porcent');
       $NuezQuebrada               = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('nuez_quebrada_porcent');
       $NuezTrizada                = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('nuez_trizada_porcent');
       $NuezPartida                = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('nuez_partida_porcent');
       $ManchaLeve                 = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('mancha_leve_porcent');
       $ManchaSevera               = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('mancha_severa_porcent');
       $PelonAdherido              = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('pelon_adherido_porcent');
       $CascaraImperfecta          = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('cascara_imperfecta_porcent');
       $ManchaHumedad              = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('manchas_humedad_porcent');
       $Hongos                     = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('hongos_porcent');
       $ManchaDoradaLeve           = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('mancha_dorada_leve_porcent');
       $ManchaDoradaSevera         = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('mancha_dorada_severa_porcent');
       $SobreCalibre               = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('sobre_calibre_porcent');
       $BajoCalibre                = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('bajo_calibre_porcent');
       $OtrosDefectos              = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('otros_defectos_porcent');
       $SumDefectos                = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('sum_defectos');





       //Nota A
       if($CascoAbierto >= 0 && $CascoAbierto <= 9.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($NuezQuebrada >= 0 && $NuezQuebrada <= 9.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($NuezTrizada >= 0 && $NuezTrizada <= 9.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($NuezPartida >= 0 && $NuezPartida <= 9.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($CascaraImperfecta >= 0 && $CascaraImperfecta <= 9.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($ManchaLeve >= 0 && $ManchaLeve <= 7.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($ManchaSevera >= 0 && $ManchaSevera <= 5.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($PelonAdherido >= 0 && $PelonAdherido <= 3.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($ManchaDoradaLeve >= 0 && $ManchaDoradaLeve <= 5.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($ManchaDoradaSevera >= 0 && $ManchaDoradaSevera <= 49.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($SobreCalibre >= 0 && $SobreCalibre <= 5.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($BajoCalibre >= 0 && $BajoCalibre <= 5.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($SumDefectos >= 0 && $SumDefectos <= 10.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        }




        //Nota B
        if($CascoAbierto >= 9.0001 && $CascoAbierto <= 14.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'CASCO ABIERTO';
        } else if($NuezQuebrada >= 9.0001 && $NuezQuebrada <= 10.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'NUEZ QUEBRADA';
        } else if($NuezTrizada >= 9.0001 && $NuezTrizada <= 10.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'NUEZ TRIZADA';
        } else if($NuezPartida >= 9.0001 && $NuezPartida <= 10.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'NUEZ PARTIDA';
        } else if($CascaraImperfecta >= 9.0001 && $CascaraImperfecta <= 10.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'NUEZ IMPERFECTA';
        } else if($ManchaLeve >= 7.0001 && $ManchaLeve <= 11.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'MANCHA LEVE';
        } else if($ManchaSevera >= 5.0001 && $ManchaSevera <= 7.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'MANCHA SEVERA';
        } else if($PelonAdherido >= 3.0001 && $PelonAdherido <= 5.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'PELON ADHERIDO';
        } else if($ManchaDoradaLeve >= 5.0001 && $ManchaDoradaLeve <= 15.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'MANCHA DORADA LEVE';
        } else if($ManchaDoradaSevera >= 49.0001 && $ManchaDoradaSevera <= 70.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'MANCHA DORADA SEVERA';
        } else if($SobreCalibre >= 5.0001 && $SobreCalibre <= 15.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'SOBRE CALIBRE';
        } else if($BajoCalibre >= 5.0001 && $BajoCalibre <= 15.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'BAJO CALIBRE';
        } else if($SumDefectos >= 10.0001 && $SumDefectos <= 15.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'SUMA DEFECTOS';
        }



        //Nota C
        if($CascoAbierto >= 14.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'CASCO ABIERTO';
        } else if($NuezQuebrada >= 10.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'NUEZ QUEBRADA';
        } else if($NuezTrizada >= 10.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'NUEZ TRIZADA';
        } else if($NuezPartida >= 10.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'NUEZ PARTIDA';
        } else if($CascaraImperfecta >= 10.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'NUEZ IMPERFECTA';
        } else if($ManchaLeve >= 11.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'MANCHA LEVE';
        } else if($ManchaSevera >= 7.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'MANCHA SEVERA';
        } else if($PelonAdherido >= 5.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'PELON ADHERIDO';
        } else if($ManchaDoradaLeve >= 15.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'MANCHA DORADA LEVE';
        } else if($ManchaDoradaSevera >= 70.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'MANCHA DORADA SEVERA';
        } else if($SobreCalibre >= 15.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'SOBRE CALIBRE';
        } else if($BajoCalibre >= 15.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'BAJO CALIBRE';
        } else if($SumDefectos >= 15.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'SUMA DEFECTOS';
        }



        $embalajeUso->nota_muestra     = $notaDefectos;
        $embalajeUso->causal_muestra   = $causalDefectos;
        $embalajeUso->save();






        return redirect(url('Nueces/Ensacado/Embalaje', ['id' => $procesos->id, 'muestra' => $muestras->Embalaje->numero ]))
            ->with('Update-registro', 'ok');
    }








    //DELETE
    public function Delete(Request $request, $id)
    {

        $muestras = NuecesEnsacadoMuestra::find($id);
        $muestras->delete();

        $procesos           = NuecesEnsacado::find($request->proceso_id);
        $embalajeUso        = NuecesEnsacadoEmbalaje::find($request->embalaje_id);

          //% Defectos
       $CascoAbierto               = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('casco_abierto_porcent');
       $NuezQuebrada               = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('nuez_quebrada_porcent');
       $NuezTrizada                = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('nuez_trizada_porcent');
       $NuezPartida                = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('nuez_partida_porcent');
       $ManchaLeve                 = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('mancha_leve_porcent');
       $ManchaSevera               = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('mancha_severa_porcent');
       $PelonAdherido              = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('pelon_adherido_porcent');
       $CascaraImperfecta          = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('cascara_imperfecta_porcent');
       $ManchaHumedad              = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('manchas_humedad_porcent');
       $Hongos                     = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('hongos_porcent');
       $ManchaDoradaLeve           = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('mancha_dorada_leve_porcent');
       $ManchaDoradaSevera         = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('mancha_dorada_severa_porcent');
       $SobreCalibre               = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('sobre_calibre_porcent');
       $BajoCalibre                = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('bajo_calibre_porcent');
       $OtrosDefectos              = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('otros_defectos_porcent');
       $SumDefectos                = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('sum_defectos');





        //Nota A
        if($CascoAbierto >= 0 && $CascoAbierto <= 9.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($NuezQuebrada >= 0 && $NuezQuebrada <= 9.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($NuezTrizada >= 0 && $NuezTrizada <= 9.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($NuezPartida >= 0 && $NuezPartida <= 9.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($CascaraImperfecta >= 0 && $CascaraImperfecta <= 9.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($ManchaLeve >= 0 && $ManchaLeve <= 7.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($ManchaSevera >= 0 && $ManchaSevera <= 5.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($PelonAdherido >= 0 && $PelonAdherido <= 3.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($ManchaDoradaLeve >= 0 && $ManchaDoradaLeve <= 5.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($ManchaDoradaSevera >= 0 && $ManchaDoradaSevera <= 49.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($SobreCalibre >= 0 && $SobreCalibre <= 5.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($BajoCalibre >= 0 && $BajoCalibre <= 5.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        } else if($SumDefectos >= 0 && $SumDefectos <= 10.0){
            $notaDefectos   = 'A';
            $causalDefectos = '';
        }




        //Nota B
        if($CascoAbierto >= 9.0001 && $CascoAbierto <= 14.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'CASCO ABIERTO';
        } else if($NuezQuebrada >= 9.0001 && $NuezQuebrada <= 10.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'NUEZ QUEBRADA';
        } else if($NuezTrizada >= 9.0001 && $NuezTrizada <= 10.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'NUEZ TRIZADA';
        } else if($NuezPartida >= 9.0001 && $NuezPartida <= 10.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'NUEZ PARTIDA';
        } else if($CascaraImperfecta >= 9.0001 && $CascaraImperfecta <= 10.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'NUEZ IMPERFECTA';
        } else if($ManchaLeve >= 7.0001 && $ManchaLeve <= 11.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'MANCHA LEVE';
        } else if($ManchaSevera >= 5.0001 && $ManchaSevera <= 7.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'MANCHA SEVERA';
        } else if($PelonAdherido >= 3.0001 && $PelonAdherido <= 5.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'PELON ADHERIDO';
        } else if($ManchaDoradaLeve >= 5.0001 && $ManchaDoradaLeve <= 15.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'MANCHA DORADA LEVE';
        } else if($ManchaDoradaSevera >= 49.0001 && $ManchaDoradaSevera <= 70.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'MANCHA DORADA SEVERA';
        } else if($SobreCalibre >= 5.0001 && $SobreCalibre <= 15.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'SOBRE CALIBRE';
        } else if($BajoCalibre >= 5.0001 && $BajoCalibre <= 15.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'BAJO CALIBRE';
        } else if($SumDefectos >= 10.0001 && $SumDefectos <= 15.0){
            $notaDefectos   = 'B';
            $causalDefectos = 'SUMA DEFECTOS';
        }



        //Nota C
        if($CascoAbierto >= 14.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'CASCO ABIERTO';
        } else if($NuezQuebrada >= 10.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'NUEZ QUEBRADA';
        } else if($NuezTrizada >= 10.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'NUEZ TRIZADA';
        } else if($NuezPartida >= 10.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'NUEZ PARTIDA';
        } else if($CascaraImperfecta >= 10.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'NUEZ IMPERFECTA';
        } else if($ManchaLeve >= 11.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'MANCHA LEVE';
        } else if($ManchaSevera >= 7.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'MANCHA SEVERA';
        } else if($PelonAdherido >= 5.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'PELON ADHERIDO';
        } else if($ManchaDoradaLeve >= 15.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'MANCHA DORADA LEVE';
        } else if($ManchaDoradaSevera >= 70.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'MANCHA DORADA SEVERA';
        } else if($SobreCalibre >= 15.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'SOBRE CALIBRE';
        } else if($BajoCalibre >= 15.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'BAJO CALIBRE';
        } else if($SumDefectos >= 15.0001){
            $notaDefectos   = 'C';
            $causalDefectos = 'SUMA DEFECTOS';
        }



        $embalajeUso->nota_muestra     = $notaDefectos;
        $embalajeUso->causal_muestra   = $causalDefectos;
        $embalajeUso->save();


        return back()
            ->with('Delete-registro', 'ok');
    }








}
