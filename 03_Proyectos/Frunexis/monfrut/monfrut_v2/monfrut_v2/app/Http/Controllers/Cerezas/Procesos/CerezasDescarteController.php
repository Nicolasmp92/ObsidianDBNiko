<?php

namespace App\Http\Controllers\Cerezas\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Cerezas\Procesos\CerezasProceso;
use App\Models\Cerezas\Procesos\CerezasProcesoDescarte;
use App\Models\Cerezas\Procesos\CerezasProcesoDescarteImagen;
use App\Models\Cerezas\Procesos\CerezasProcesoEmbalaje;
use App\Models\Data\NormaCalidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;




class CerezasDescarteController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }



    //INDEX
    public function Index($id)
    {

        $procesos           = CerezasProceso::find($id);
        $hora               = now()->isoFormat('HH:mm');
        $muestras           = CerezasProcesoDescarte::where('proceso_id', $procesos->id)->get();
        $imagenes           = CerezasProcesoDescarteImagen::where('proceso_id', $procesos->id)->get();
        $imagenCount        = CerezasProcesoDescarteImagen::where('proceso_id', $procesos->id)->count();
        $normasCalidad      = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();

        $promExport         = CerezasProcesoDescarte::groupBy('tipo_descarte', 'proceso_id')
            ->where('proceso_id', $procesos->id)
            ->select([
                DB::raw("AVG(`exportable_porcent`) AS `total_exportable_porcent`"),
                'tipo_descarte', 'proceso_id'
            ])
            ->orderBy('tipo_descarte')
            ->get();


        $embalajes          = CerezasProcesoEmbalaje::where('proceso_id', $procesos->id)->get();



        return view('Cerezas.Procesos.Descarte')
            ->with('procesos', $procesos)
            ->with('hora', $hora)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenCount', $imagenCount)
            ->with('embalajes', $embalajes)
            ->with('promExport', $promExport)
            ->with('normasCalidad', $normasCalidad)
            ->with('normasCalidadCount', $normasCalidadCount);
    }












    //GUARDAR
    public function Save(Request $request, $id)
    {

        $procesos = CerezasProceso::find($id);

        $muestras = new CerezasProcesoDescarte();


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
        $muestras->numero_frutos                      = $request->numero_frutos;
        $muestras->lote                               = $request->lote;
        $muestras->hora                               = $request->hora;
        $muestras->tipo_descarte                      = $request->tipo_descarte;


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
         $muestras->resto_floral                       = $request->resto_floral;
         $muestras->resto_floral_porcent               = $request->resto_floral_porcent;
         $muestras->otros_calidad                      = $request->otros_calidad;
         $muestras->otros_calidad_porcent              = $request->otros_calidad_porcent;
         $muestras->sum_calidad                        = $request->sum_calidad;
         $muestras->sum_calidad_porcent                = $request->sum_calidad_porcent;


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

        $muestras->exportable                                 = $request->exportable;
        $muestras->exportable_porcent                         = $request->exportable_porcent;
        $muestras->total_muestra                              = $request->total_muestra;
        $muestras->observaciones                              = Str::upper($request->observaciones);
        $muestras->proceso_id                                 = $procesos->id;
        $muestras->save();


        return back()
            ->with('Guardar-registro', 'ok');

    }








    //EDITAR
    public function Edit($id)
    {

        $muestras    = CerezasProcesoDescarte::find($id);
        $procesos    = CerezasProceso::find($muestras->proceso_id);


        return view('Cerezas.Procesos.EditarDescarte')
            ->with('muestras', $muestras)
            ->with('procesos', $procesos);
    }








    //UPDATE
    public function Update(Request $request, $id)
    {
        $muestras    = CerezasProcesoDescarte::find($id);
        $procesos    = CerezasProceso::find($muestras->proceso_id);

        //Muestra
        $muestras->numero_frutos                      = $request->numero_frutos;
        $muestras->lote                               = $request->lote;
        $muestras->hora                               = $request->hora;
        $muestras->tipo_descarte                      = $request->tipo_descarte;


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
         $muestras->resto_floral                       = $request->resto_floral;
         $muestras->resto_floral_porcent               = $request->resto_floral_porcent;
         $muestras->otros_calidad                      = $request->otros_calidad;
         $muestras->otros_calidad_porcent              = $request->otros_calidad_porcent;
         $muestras->sum_calidad                        = $request->sum_calidad;
         $muestras->sum_calidad_porcent                = $request->sum_calidad_porcent;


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

         $muestras->exportable                                  = $request->exportable;
         $muestras->exportable_porcent                          = $request->exportable_porcent;
         $muestras->total_muestra                               = $request->total_muestra;
         $muestras->observaciones                               = Str::upper($request->observaciones);
         $muestras->proceso_id                                  = $procesos->id;
         $muestras->save();


        return redirect()->route('cerezas.procesos.descarte', $procesos->id);

    }






    //DELETE
    public function Delete($id)
    {
        $muestras = CerezasProcesoDescarte::find($id);
        $muestras->delete();

        return back()
            ->with('Delete-registro', 'ok');
    }







    //*********************************************IMAGENES DESCARTE*************************************************** */

     //GUARDAR IMÁGENES
     public function ImgSave(Request $request, $id)
     {

         $procesos           = CerezasProceso::find($id);

         foreach($request->destino as $key=>$destino){

             $gallery      = $request->destino[$key];
             $extension    = $request->destino[$key]->extension();
             $name         = Str::uuid().'.'.$extension;

             $ruta         = storage_path().'/app/public/Cerezas/Procesos/Descarte-Img/'.$name;
             Image::make($request->destino[$key])->resize(640, 480)->save($ruta);



             $imagenes = new CerezasProcesoDescarteImagen();

             $imagenes->imagenes                           = 'public/Cerezas/Procesos/Descarte-Img/'.$name;
             $imagenes->proceso_id                         = $procesos->id;
             $imagenes->save();

         }



         return back()

             ->with('Guardar-registro', 'ok');



     }













     //UPDATE DESCRIPCION IMAGENES
     public function ImgUpdate(Request $request)
     {

         foreach($request->imagen as $key => $items){

             $update['id']                              = $request->imagen[$key];
             $update['descripcion']                     = $request->descripcion[$key];

             DB::table('cerezas_procesos_descarte_imagenes')->where('id', $request->imagen[$key])->update($update);

         }

         return back()
             ->with('Update-registro', 'ok');

     }












     //ELIMINAR IMAGENES
     public function ImgDelete(Request $request)
     {

         $deletes = $request->borrarRegistros;

         foreach ($deletes as $delete) {

            $imagenes = CerezasProcesoDescarteImagen::where('id', $delete)->first();

             if(Storage::delete($imagenes->imagenes)){
                $imagenes->delete();

            }
         }

            return back()
                ->with('Delete-registro', 'ok');

     }





}
