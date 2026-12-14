<?php

namespace App\Http\Controllers\Nueces\Ensacado;

use App\Http\Controllers\Controller;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Nueces\Ensacado\NuecesEnsacado;
use App\Models\Nueces\Ensacado\NuecesEnsacadoAnalisisSemilla;
use App\Models\Nueces\Ensacado\NuecesEnsacadoEmbalaje;
use Illuminate\Http\Request;
use Illuminate\Support\Str;




class NuecesAnalisisSemillaController extends Controller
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



        $muestras  = new NuecesEnsacadoAnalisisSemilla();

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
        $muestras->turno                              = $procesos->turno;
        $muestras->planta                             = $procesos->planta;

        //Muestra
        $muestras->lote                               = $request->lote;
        $muestras->hora                               = $request->hora;
        $muestras->peso_muestra                       = $request->peso_muestra;
        $muestras->numero_frutos                      = $request->numero_frutos;
        $muestras->embalaje                           = $request->embalaje;
        $muestras->numero_salida                      = $request->numero_salida;
        $muestras->calibre                            = $request->calibre;

        //MUESTRA
        // $muestras->llenado                            = $request->llenado;
        // $muestras->llenado_porcent                    = $request->llenado_porcent;
        $muestras->peso_cascara                       = $request->peso_cascara;
        $muestras->peso_cascara_porcent               = $request->peso_cascara_porcent;
        $muestras->peso_semilla                       = $request->peso_semilla;
        $muestras->peso_semilla_porcent               = $request->peso_semilla_porcent;
        $muestras->peso_merma                         = $request->peso_merma;
        $muestras->peso_merma_porcent                 = $request->peso_merma_porcent;
        $muestras->peso_total                         = $request->peso_total;
        $muestras->peso_total_porcent                 = $request->peso_total_porcent;

        //CALIBRES
        $muestras->precalibre                         = $request->precalibre;
        $muestras->precalibre_porcent                 = $request->precalibre_porcent;
        $muestras->cal_menor_26                       = $request->cal_menor_26;
        $muestras->cal_menor_26_porcent               = $request->cal_menor_26_porcent;
        $muestras->cal_26_28                          = $request->cal_26_28;
        $muestras->cal_26_28_porcent                  = $request->cal_26_28_porcent;
        $muestras->cal_28_30                          = $request->cal_28_30;
        $muestras->cal_28_30_porcent                  = $request->cal_28_30_porcent;
        $muestras->cal_30_32                          = $request->cal_30_32;
        $muestras->cal_30_32_porcent                  = $request->cal_30_32_porcent;
        $muestras->cal_32_34                          = $request->cal_32_34;
        $muestras->cal_32_34_porcent                  = $request->cal_32_34_porcent;
        $muestras->cal_34_36                          = $request->cal_34_36;
        $muestras->cal_34_36_porcent                  = $request->cal_34_36_porcent;
        $muestras->cal_mayor_36                       = $request->cal_mayor_36;
        $muestras->cal_mayor_36_porcent               = $request->cal_mayor_36_porcent;
        $muestras->total_calibres                     = $request->total_calibres;
        $muestras->total_calibres_porcent             = $request->total_calibres_porcent;

        //DEFECTOS
        $muestras->dano_insectos                      = $request->dano_insectos;
        $muestras->dano_insectos_porcent              = $request->dano_insectos_porcent;
        $muestras->hongo_activo                       = $request->hongo_activo;
        $muestras->hongo_activo_porcent               = $request->hongo_activo_porcent;
        $muestras->hongo_inactivo                     = $request->hongo_inactivo;
        $muestras->hongo_inactivo_porcent             = $request->hongo_inactivo_porcent;
        $muestras->resecas_leves                      = $request->resecas_leves;
        $muestras->resecas_leves_porcent              = $request->resecas_leves_porcent;
        $muestras->resecas_graves                     = $request->resecas_graves;
        $muestras->resecas_graves_porcent             = $request->resecas_graves_porcent;
        $muestras->vanas                              = $request->vanas;
        $muestras->vanas_porcent                      = $request->vanas_porcent;
        $muestras->manchas_leves_semilla              = $request->manchas_leves_semilla;
        $muestras->manchas_leves_semilla_porcent      = $request->manchas_leves_semilla_porcent;
        $muestras->manchas_graves                     = $request->manchas_graves;
        $muestras->manchas_graves_porcent             = $request->manchas_graves_porcent;
        $muestras->mancha_naranja                     = $request->mancha_naranja;
        $muestras->mancha_naranja_porcent             = $request->mancha_naranja_porcent;
        $muestras->rancidez                           = $request->rancidez;
        $muestras->rancidez_porcent                   = $request->rancidez_porcent;
        $muestras->membrana_adherida                  = $request->membrana_adherida;
        $muestras->membrana_adherida_porcent          = $request->membrana_adherida_porcent;
        $muestras->total_defectos                     = $request->total_defectos;
        $muestras->total_defectos_porcent             = $request->total_defectos_porcent;
        $muestras->semilla_sana                       = $request->semilla_sana;
        $muestras->semilla_sana_porcent               = $request->semilla_sana_porcent;
        $muestras->calificacion                       = $request->calificacion;
        $muestras->causal_calificacion                = $request->causal_calificacion;


        //COLORES
        $muestras->extra_light                        = $request->extra_light;
        $muestras->extra_light_porcent                = $request->extra_light_porcent;
        $muestras->light                              = $request->light;
        $muestras->light_porcent                      = $request->light_porcent;
        $muestras->light_ambar                        = $request->light_ambar;
        $muestras->light_ambar_porcent                = $request->light_ambar_porcent;
        $muestras->ambar                              = $request->ambar;
        $muestras->ambar_porcent                      = $request->ambar_porcent;
        $muestras->amarillas                          = $request->amarillas;
        $muestras->amarillas_porcent                  = $request->amarillas_porcent;
        $muestras->total_colores                      = $request->total_colores;
        $muestras->total_colores_porcent              = $request->total_colores_porcent;

        $muestras->observaciones                      = Str::upper($request->observaciones);
        $muestras->embalaje_id                        = $embalajeUso->id;
        $muestras->proceso_id                         = $procesos->id;
        $muestras->save();


         //% Defectos
         $DanoInsectos               = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('dano_insectos_porcent');
         $HongoActivo                = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('hongo_activo_porcent');
         $HongoInactivo              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('hongo_inactivo_porcent');
         $ResecasLeves               = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('resecas_leves_porcent');
         $ResecasGraves              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('resecas_graves_porcent');
         $Vanas                      = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('vanas_porcent');
         $ManchasLeves               = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('manchas_leves_semilla_porcent');
         $ManchasGraves              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('manchas_graves_porcent');
         $ManchaNaranja              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('mancha_naranja_porcent');
         $Rancidez                   = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('rancidez_porcent');
         $MembranaAdherida           = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('membrana_adherida_porcent');
         $SumDefectos                = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('total_defectos_porcent');





        //CALIFICACION
        //Nota A
        if($DanoInsectos >= 0 && $DanoInsectos <= 5.0){
            $calificacion        = 'A';
            $causalcalificacion  = 'NOTA ALTA';

        } else if($HongoActivo >= 0 && $HongoActivo <= 2.0){
            $calificacion        = 'A';
            $causalcalificacion  = 'NOTA ALTA';

        } else if($HongoInactivo >= 0 && $HongoInactivo <= 8.0){
            $calificacion        = 'A';
            $causalcalificacion  = 'NOTA ALTA';

        } else if($ResecasLeves >= 0 && $ResecasLeves <= 15.0){
            $calificacion        = 'A';
            $causalcalificacion  = 'NOTA ALTA';

        } else if($ResecasGraves >= 0 && $ResecasGraves <= 8.0){
            $calificacion        = 'A';
            $causalcalificacion  = 'NOTA ALTA';

        } else if($Vanas >= 0 && $Vanas <= 8.0){
            $calificacion        = 'A';
            $causalcalificacion  = 'NOTA ALTA';

        } else if($ManchasLeves >= 0 && $ManchasLeves <= 8.0){
            $calificacion        = 'A';
            $causalcalificacion  = 'NOTA ALTA';

        } else if($ManchasGraves >= 0 && $ManchasGraves <= 8.0){
            $calificacion        = 'A';
            $causalcalificacion  = 'NOTA ALTA';

        } else if($ManchaNaranja >= 0 && $ManchaNaranja <= 5.0){
            $calificacion        = 'A';
            $causalcalificacion  = 'NOTA ALTA';

        } else if($Rancidez >= 0 && $Rancidez <= 2.0){
            $calificacion        = 'A';
            $causalcalificacion  = 'NOTA ALTA';

        } else if($MembranaAdherida >= 0 && $MembranaAdherida <= 1.0){
            $calificacion        = 'A';
            $causalcalificacion  = 'NOTA ALTA';

        } else if($SumDefectos >= 0 && $SumDefectos <= 15.0){
            $calificacion        = 'A';
            $causalcalificacion  = 'NOTA ALTA';

        }





        //Nota C
        if($DanoInsectos >= 5.0001){
            $calificacion        = 'C';
            $causalcalificacion  = "DAÑO INSECTOS";

        } else if($HongoActivo >= 2.0001){
            $calificacion        = 'C';
            $causalcalificacion  = "HONGO ACTIVO";

        } else if($HongoInactivo >= 8.0001){
            $calificacion        = 'C';
            $causalcalificacion  = "HONGO INACTIVO";

        } else if($ResecasLeves >= 15.0001){
            $calificacion        = 'C';
            $causalcalificacion  = "RESECAS LEVES";

        } else if($ResecasGraves >= 8.0001){
            $calificacion        = 'C';
            $causalcalificacion  = "RESECAS GRAVES";

        } else if($Vanas >= 8.0001){
            $calificacion        = 'C';
            $causalcalificacion  = "VANAS";

        } else if($ManchasLeves >= 8.0001){
            $calificacion        = 'C';
            $causalcalificacion  = "MANCHAS LEVES";

        } else if($ManchasGraves >= 8.0001){
            $calificacion        = 'C';
            $causalcalificacion  = "MANCHAS GRAVES";

        } else if($ManchaNaranja >= 5.0001){
            $calificacion        = 'C';
            $causalcalificacion  = "MANCHA NARANJA";

        } else if($Rancidez >= 2.0001){
            $calificacion        = 'C';
            $causalcalificacion  = "RANCIDEZ";

        } else if($MembranaAdherida >= 1.0001){
            $calificacion        = 'C';
            $causalcalificacion  = "MEMBRANA AHERIDA";

        } else if($SumDefectos >= 15.0001){
            $calificacion        = 'C';
            $causalcalificacion  = "SUM DEFECTOS";

        }




        $embalajeUso->calificacion_semillas          = $calificacion;
        $embalajeUso->causal_calificacion_semillas   = $causalcalificacion;
        $embalajeUso->save();






        return back()
            ->with('Guardar-registro', 'ok');
    }






    //EDITAR
    public function Edit($id)
    {

        $muestras     = NuecesEnsacadoAnalisisSemilla::find($id);
        $procesos     = NuecesEnsacado::find($muestras->proceso_id);

         //Calibres
         $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->count();
         if($CalibresVariedad > 0){
             $calibres           = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->get();
         } else {
             $calibres           = ExportadoraCalibreEspecie::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('estado', 'Activo')->get();
         }



        return view('Nueces.Ensacado.EditarAnalisisSemilla')
            ->with('muestras', $muestras)
            ->with('procesos', $procesos)
            ->with('calibres', $calibres);



    }









    //UPDATE
    public function Update(Request $request, $id)
    {

        $muestras     = NuecesEnsacadoAnalisisSemilla::find($id);
        $procesos     = NuecesEnsacado::find($muestras->proceso_id);
        $embalajeUso  = NuecesEnsacadoEmbalaje::find($muestras->embalaje_id);



         //Muestra
         $muestras->lote                               = $request->lote;
         $muestras->hora                               = $request->hora;
         $muestras->peso_muestra                       = $request->peso_muestra;
         $muestras->numero_frutos                      = $request->numero_frutos;
         $muestras->embalaje                           = $request->embalaje;
         $muestras->numero_salida                      = $request->numero_salida;
         $muestras->calibre                            = $request->calibre;

         //MUESTRA
         // $muestras->llenado                            = $request->llenado;
         // $muestras->llenado_porcent                    = $request->llenado_porcent;
         $muestras->peso_cascara                       = $request->peso_cascara;
         $muestras->peso_cascara_porcent               = $request->peso_cascara_porcent;
         $muestras->peso_semilla                       = $request->peso_semilla;
         $muestras->peso_semilla_porcent               = $request->peso_semilla_porcent;
         $muestras->peso_merma                         = $request->peso_merma;
         $muestras->peso_merma_porcent                 = $request->peso_merma_porcent;
         $muestras->peso_total                         = $request->peso_total;
         $muestras->peso_total_porcent                 = $request->peso_total_porcent;

         //CALIBRES
         $muestras->precalibre                         = $request->precalibre;
         $muestras->precalibre_porcent                 = $request->precalibre_porcent;
         $muestras->cal_menor_26                       = $request->cal_menor_26;
         $muestras->cal_menor_26_porcent               = $request->cal_menor_26_porcent;
         $muestras->cal_26_28                          = $request->cal_26_28;
         $muestras->cal_26_28_porcent                  = $request->cal_26_28_porcent;
         $muestras->cal_28_30                          = $request->cal_28_30;
         $muestras->cal_28_30_porcent                  = $request->cal_28_30_porcent;
         $muestras->cal_30_32                          = $request->cal_30_32;
         $muestras->cal_30_32_porcent                  = $request->cal_30_32_porcent;
         $muestras->cal_32_34                          = $request->cal_32_34;
         $muestras->cal_32_34_porcent                  = $request->cal_32_34_porcent;
         $muestras->cal_34_36                          = $request->cal_34_36;
         $muestras->cal_34_36_porcent                  = $request->cal_34_36_porcent;
         $muestras->cal_mayor_36                       = $request->cal_mayor_36;
         $muestras->cal_mayor_36_porcent               = $request->cal_mayor_36_porcent;
         $muestras->total_calibres                     = $request->total_calibres;
         $muestras->total_calibres_porcent             = $request->total_calibres_porcent;

         //DEFECTOS
         $muestras->dano_insectos                      = $request->dano_insectos;
         $muestras->dano_insectos_porcent              = $request->dano_insectos_porcent;
         $muestras->hongo_activo                       = $request->hongo_activo;
         $muestras->hongo_activo_porcent               = $request->hongo_activo_porcent;
         $muestras->hongo_inactivo                     = $request->hongo_inactivo;
         $muestras->hongo_inactivo_porcent             = $request->hongo_inactivo_porcent;
         $muestras->resecas_leves                      = $request->resecas_leves;
         $muestras->resecas_leves_porcent              = $request->resecas_leves_porcent;
         $muestras->resecas_graves                     = $request->resecas_graves;
         $muestras->resecas_graves_porcent             = $request->resecas_graves_porcent;
         $muestras->vanas                              = $request->vanas;
         $muestras->vanas_porcent                      = $request->vanas_porcent;
         $muestras->manchas_leves_semilla              = $request->manchas_leves_semilla;
         $muestras->manchas_leves_semilla_porcent      = $request->manchas_leves_semilla_porcent;
         $muestras->manchas_graves                     = $request->manchas_graves;
         $muestras->manchas_graves_porcent             = $request->manchas_graves_porcent;
         $muestras->mancha_naranja                     = $request->mancha_naranja;
         $muestras->mancha_naranja_porcent             = $request->mancha_naranja_porcent;
         $muestras->rancidez                           = $request->rancidez;
         $muestras->rancidez_porcent                   = $request->rancidez_porcent;
         $muestras->membrana_adherida                  = $request->membrana_adherida;
         $muestras->membrana_adherida_porcent          = $request->membrana_adherida_porcent;
         $muestras->total_defectos                     = $request->total_defectos;
         $muestras->total_defectos_porcent             = $request->total_defectos_porcent;
         $muestras->semilla_sana                       = $request->semilla_sana;
         $muestras->semilla_sana_porcent               = $request->semilla_sana_porcent;
         $muestras->calificacion                       = $request->calificacion;
         $muestras->causal_calificacion                = $request->causal_calificacion;


         //COLORES
         $muestras->extra_light                        = $request->extra_light;
         $muestras->extra_light_porcent                = $request->extra_light_porcent;
         $muestras->light                              = $request->light;
         $muestras->light_porcent                      = $request->light_porcent;
         $muestras->light_ambar                        = $request->light_ambar;
         $muestras->light_ambar_porcent                = $request->light_ambar_porcent;
         $muestras->ambar                              = $request->ambar;
         $muestras->ambar_porcent                      = $request->ambar_porcent;
         $muestras->amarillas                          = $request->amarillas;
         $muestras->amarillas_porcent                  = $request->amarillas_porcent;
         $muestras->total_colores                      = $request->total_colores;
         $muestras->total_colores_porcent              = $request->total_colores_porcent;

         $muestras->observaciones                      = Str::upper($request->observaciones);
         $muestras->embalaje_id                        = $embalajeUso->id;
         $muestras->proceso_id                         = $procesos->id;
         $muestras->save();



          //% Defectos
          $DanoInsectos               = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('dano_insectos_porcent');
          $HongoActivo                = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('hongo_activo_porcent');
          $HongoInactivo              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('hongo_inactivo_porcent');
          $ResecasLeves               = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('resecas_leves_porcent');
          $ResecasGraves              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('resecas_graves_porcent');
          $Vanas                      = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('vanas_porcent');
          $ManchasLeves               = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('manchas_leves_semilla_porcent');
          $ManchasGraves              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('manchas_graves_porcent');
          $ManchaNaranja              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('mancha_naranja_porcent');
          $Rancidez                   = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('rancidez_porcent');
          $MembranaAdherida           = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('membrana_adherida_porcent');
          $SumDefectos                = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('total_defectos_porcent');





         //CALIFICACION
         //Nota A
         if($DanoInsectos >= 0 && $DanoInsectos <= 5.0){
             $calificacion        = 'A';
             $causalcalificacion  = 'NOTA ALTA';

         } else if($HongoActivo >= 0 && $HongoActivo <= 2.0){
             $calificacion        = 'A';
             $causalcalificacion  = 'NOTA ALTA';

         } else if($HongoInactivo >= 0 && $HongoInactivo <= 8.0){
             $calificacion        = 'A';
             $causalcalificacion  = 'NOTA ALTA';

         } else if($ResecasLeves >= 0 && $ResecasLeves <= 15.0){
             $calificacion        = 'A';
             $causalcalificacion  = 'NOTA ALTA';

         } else if($ResecasGraves >= 0 && $ResecasGraves <= 8.0){
             $calificacion        = 'A';
             $causalcalificacion  = 'NOTA ALTA';

         } else if($Vanas >= 0 && $Vanas <= 8.0){
             $calificacion        = 'A';
             $causalcalificacion  = 'NOTA ALTA';

         } else if($ManchasLeves >= 0 && $ManchasLeves <= 8.0){
             $calificacion        = 'A';
             $causalcalificacion  = 'NOTA ALTA';

         } else if($ManchasGraves >= 0 && $ManchasGraves <= 8.0){
             $calificacion        = 'A';
             $causalcalificacion  = 'NOTA ALTA';

         } else if($ManchaNaranja >= 0 && $ManchaNaranja <= 5.0){
             $calificacion        = 'A';
             $causalcalificacion  = 'NOTA ALTA';

         } else if($Rancidez >= 0 && $Rancidez <= 2.0){
             $calificacion        = 'A';
             $causalcalificacion  = 'NOTA ALTA';

         } else if($MembranaAdherida >= 0 && $MembranaAdherida <= 1.0){
             $calificacion        = 'A';
             $causalcalificacion  = 'NOTA ALTA';

         } else if($SumDefectos >= 0 && $SumDefectos <= 15.0){
             $calificacion        = 'A';
             $causalcalificacion  = 'NOTA ALTA';

         }





         //Nota C
         if($DanoInsectos >= 5.0001){
             $calificacion        = 'C';
             $causalcalificacion  = "DAÑO INSECTOS";

         } else if($HongoActivo >= 2.0001){
             $calificacion        = 'C';
             $causalcalificacion  = "HONGO ACTIVO";

         } else if($HongoInactivo >= 8.0001){
             $calificacion        = 'C';
             $causalcalificacion  = "HONGO INACTIVO";

         } else if($ResecasLeves >= 15.0001){
             $calificacion        = 'C';
             $causalcalificacion  = "RESECAS LEVES";

         } else if($ResecasGraves >= 8.0001){
             $calificacion        = 'C';
             $causalcalificacion  = "RESECAS GRAVES";

         } else if($Vanas >= 8.0001){
             $calificacion        = 'C';
             $causalcalificacion  = "VANAS";

         } else if($ManchasLeves >= 8.0001){
             $calificacion        = 'C';
             $causalcalificacion  = "MANCHAS LEVES";

         } else if($ManchasGraves >= 8.0001){
             $calificacion        = 'C';
             $causalcalificacion  = "MANCHAS GRAVES";

         } else if($ManchaNaranja >= 5.0001){
             $calificacion        = 'C';
             $causalcalificacion  = "MANCHA NARANJA";

         } else if($Rancidez >= 2.0001){
             $calificacion        = 'C';
             $causalcalificacion  = "RANCIDEZ";

         } else if($MembranaAdherida >= 1.0001){
             $calificacion        = 'C';
             $causalcalificacion  = "MEMBRANA AHERIDA";

         } else if($SumDefectos >= 15.0001){
             $calificacion        = 'C';
             $causalcalificacion  = "SUM DEFECTOS";

         }




         $embalajeUso->calificacion_semillas          = $calificacion;
         $embalajeUso->causal_calificacion_semillas   = $causalcalificacion;
         $embalajeUso->save();






        return redirect(url('Nueces/Ensacado/Embalaje', ['id' => $procesos->id, 'muestra' => $muestras->Embalaje->numero ]))
            ->with('Update-registro', 'ok');
    }










    //DELETE
    public function Delete(Request $request, $id)
    {

        $muestras = NuecesEnsacadoAnalisisSemilla::find($id);
        $muestras->delete();


        $procesos           = NuecesEnsacado::find($request->proceso_id);
        $embalajeUso        = NuecesEnsacadoEmbalaje::find($request->embalaje_id);




           //% Defectos
           $DanoInsectos               = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('dano_insectos_porcent');
           $HongoActivo                = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('hongo_activo_porcent');
           $HongoInactivo              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('hongo_inactivo_porcent');
           $ResecasLeves               = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('resecas_leves_porcent');
           $ResecasGraves              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('resecas_graves_porcent');
           $Vanas                      = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('vanas_porcent');
           $ManchasLeves               = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('manchas_leves_semilla_porcent');
           $ManchasGraves              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('manchas_graves_porcent');
           $ManchaNaranja              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('mancha_naranja_porcent');
           $Rancidez                   = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('rancidez_porcent');
           $MembranaAdherida           = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('membrana_adherida_porcent');
           $SumDefectos                = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeUso->id)->avg('total_defectos_porcent');





          //CALIFICACION
          //Nota A
          if($DanoInsectos >= 0 && $DanoInsectos <= 5.0){
              $calificacion        = 'A';
              $causalcalificacion  = 'NOTA ALTA';

          } else if($HongoActivo >= 0 && $HongoActivo <= 2.0){
              $calificacion        = 'A';
              $causalcalificacion  = 'NOTA ALTA';

          } else if($HongoInactivo >= 0 && $HongoInactivo <= 8.0){
              $calificacion        = 'A';
              $causalcalificacion  = 'NOTA ALTA';

          } else if($ResecasLeves >= 0 && $ResecasLeves <= 15.0){
              $calificacion        = 'A';
              $causalcalificacion  = 'NOTA ALTA';

          } else if($ResecasGraves >= 0 && $ResecasGraves <= 8.0){
              $calificacion        = 'A';
              $causalcalificacion  = 'NOTA ALTA';

          } else if($Vanas >= 0 && $Vanas <= 8.0){
              $calificacion        = 'A';
              $causalcalificacion  = 'NOTA ALTA';

          } else if($ManchasLeves >= 0 && $ManchasLeves <= 8.0){
              $calificacion        = 'A';
              $causalcalificacion  = 'NOTA ALTA';

          } else if($ManchasGraves >= 0 && $ManchasGraves <= 8.0){
              $calificacion        = 'A';
              $causalcalificacion  = 'NOTA ALTA';

          } else if($ManchaNaranja >= 0 && $ManchaNaranja <= 5.0){
              $calificacion        = 'A';
              $causalcalificacion  = 'NOTA ALTA';

          } else if($Rancidez >= 0 && $Rancidez <= 2.0){
              $calificacion        = 'A';
              $causalcalificacion  = 'NOTA ALTA';

          } else if($MembranaAdherida >= 0 && $MembranaAdherida <= 1.0){
              $calificacion        = 'A';
              $causalcalificacion  = 'NOTA ALTA';

          } else if($SumDefectos >= 0 && $SumDefectos <= 15.0){
              $calificacion        = 'A';
              $causalcalificacion  = 'NOTA ALTA';

          }





          //Nota C
          if($DanoInsectos >= 5.0001){
              $calificacion        = 'C';
              $causalcalificacion  = "DAÑO INSECTOS";

          } else if($HongoActivo >= 2.0001){
              $calificacion        = 'C';
              $causalcalificacion  = "HONGO ACTIVO";

          } else if($HongoInactivo >= 8.0001){
              $calificacion        = 'C';
              $causalcalificacion  = "HONGO INACTIVO";

          } else if($ResecasLeves >= 15.0001){
              $calificacion        = 'C';
              $causalcalificacion  = "RESECAS LEVES";

          } else if($ResecasGraves >= 8.0001){
              $calificacion        = 'C';
              $causalcalificacion  = "RESECAS GRAVES";

          } else if($Vanas >= 8.0001){
              $calificacion        = 'C';
              $causalcalificacion  = "VANAS";

          } else if($ManchasLeves >= 8.0001){
              $calificacion        = 'C';
              $causalcalificacion  = "MANCHAS LEVES";

          } else if($ManchasGraves >= 8.0001){
              $calificacion        = 'C';
              $causalcalificacion  = "MANCHAS GRAVES";

          } else if($ManchaNaranja >= 5.0001){
              $calificacion        = 'C';
              $causalcalificacion  = "MANCHA NARANJA";

          } else if($Rancidez >= 2.0001){
              $calificacion        = 'C';
              $causalcalificacion  = "RANCIDEZ";

          } else if($MembranaAdherida >= 1.0001){
              $calificacion        = 'C';
              $causalcalificacion  = "MEMBRANA AHERIDA";

          } else if($SumDefectos >= 15.0001){
              $calificacion        = 'C';
              $causalcalificacion  = "SUM DEFECTOS";

          }




          $embalajeUso->calificacion_semillas          = $calificacion;
          $embalajeUso->causal_calificacion_semillas   = $causalcalificacion;
          $embalajeUso->save();




        return back()
            ->with('Delete-registro', 'ok');
    }





}
