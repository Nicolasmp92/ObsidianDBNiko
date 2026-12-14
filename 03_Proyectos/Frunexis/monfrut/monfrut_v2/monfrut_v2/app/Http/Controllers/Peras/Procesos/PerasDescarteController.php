<?php

namespace App\Http\Controllers\Peras\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Data\NormaCalidad;
use App\Models\Peras\Procesos\PerasProceso;
use App\Models\Peras\Procesos\PerasProcesoDescarte;
use App\Models\Peras\Procesos\PerasProcesoDescarteImagen;
use App\Models\Peras\Procesos\PerasProcesoEmbalaje;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;




class PerasDescarteController extends Controller
{



    public function __construct()
    {
        $this->middleware('auth');
    }



    //INDEX
    public function Index($id)
    {

        $procesos           = PerasProceso::find($id);
        $hora               = now()->isoFormat('HH:mm');
        $muestras           = PerasProcesoDescarte::where('proceso_id', $procesos->id)->get();
        $imagenes           = PerasProcesoDescarteImagen::where('proceso_id', $procesos->id)->get();
        $imagenCount        = PerasProcesoDescarteImagen::where('proceso_id', $procesos->id)->count();
        $normasCalidad      = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();

        $promExport         = PerasProcesoDescarte::groupBy('tipo_descarte', 'proceso_id')
            ->where('proceso_id', $procesos->id)
            ->select([
                DB::raw("AVG(`exportable_porcent`) AS `total_exportable_porcent`"),
                'tipo_descarte', 'proceso_id'
            ])
            ->orderBy('tipo_descarte')
            ->get();


        $embalajes          = PerasProcesoEmbalaje::where('proceso_id', $procesos->id)->get();



        return view('Peras.Procesos.Descarte')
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

        $procesos = PerasProceso::find($id);

        $muestras = new PerasProcesoDescarte();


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
        $muestras->otros_calidad                      = $request->otros_calidad;
        $muestras->otros_calidad_porcent              = $request->otros_calidad_porcent;
        $muestras->sum_calidad                        = $request->sum_calidad;
        $muestras->sum_calidad_porcent                = $request->sum_calidad_porcent;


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

        $muestras->exportable                         = $request->exportable;
        $muestras->exportable_porcent                 = $request->exportable_porcent;
        $muestras->total_muestra                      = $request->total_muestra;
        $muestras->observaciones                      = Str::upper($request->observaciones);
        $muestras->proceso_id                         = $procesos->id;
        $muestras->save();


        return back()
            ->with('Guardar-registro', 'ok');

    }








    //EDITAR
    public function Edit($id)
    {

        $muestras    = PerasProcesoDescarte::find($id);
        $procesos    = PerasProceso::find($muestras->proceso_id);


        return view('Peras.Procesos.EditarDescarte')
            ->with('muestras', $muestras)
            ->with('procesos', $procesos);
    }








    //UPDATE
    public function Update(Request $request, $id)
    {
        $muestras    = PerasProcesoDescarte::find($id);
        $procesos    = PerasProceso::find($muestras->proceso_id);

        //Muestra
        $muestras->numero_frutos                      = $request->numero_frutos;
        $muestras->lote                               = $request->lote;
        $muestras->hora                               = $request->hora;
        $muestras->tipo_descarte                      = $request->tipo_descarte;


        //CALIDAD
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
        $muestras->otros_calidad                      = $request->otros_calidad;
        $muestras->otros_calidad_porcent              = $request->otros_calidad_porcent;
        $muestras->sum_calidad                        = $request->sum_calidad;
        $muestras->sum_calidad_porcent                = $request->sum_calidad_porcent;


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

         $muestras->exportable                        = $request->exportable;
         $muestras->exportable_porcent                = $request->exportable_porcent;
         $muestras->total_muestra                     = $request->total_muestra;
         $muestras->observaciones                     = Str::upper($request->observaciones);
         $muestras->proceso_id                        = $procesos->id;
         $muestras->save();


        return redirect()->route('peras.procesos.descarte', $procesos->id)
            ->with('Update-registro', 'ok');

    }






    //DELETE
    public function Delete($id)
    {
        $muestras = PerasProcesoDescarte::find($id);
        $muestras->delete();

        return back()
            ->with('Delete-registro', 'ok');
    }







    //*********************************************IMAGENES DESCARTE*************************************************** */

     //GUARDAR IMÁGENES
     public function ImgSave(Request $request, $id)
     {

         $procesos           = PerasProceso::find($id);

         foreach($request->destino as $key=>$destino){

             $gallery      = $request->destino[$key];
             $extension    = $request->destino[$key]->extension();
             $name         = Str::uuid().'.'.$extension;

             $ruta         = storage_path().'/app/public/Peras/Procesos/Descarte-Img/'.$name;
             Image::make($request->destino[$key])->resize(640, 480)->save($ruta);



             $imagenes = new PerasProcesoDescarteImagen();

             $imagenes->imagenes                           = 'public/Peras/Procesos/Descarte-Img/'.$name;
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

             DB::table('peras_procesos_descarte_imagenes')->where('id', $request->imagen[$key])->update($update);

         }

         return back()
             ->with('Update-registro', 'ok');

     }












     //ELIMINAR IMAGENES
     public function ImgDelete(Request $request)
     {

         $deletes = $request->borrarRegistros;

         foreach ($deletes as $delete) {

            $imagenes = PerasProcesoDescarteImagen::where('id', $delete)->first();

             if(Storage::delete($imagenes->imagenes)){
                $imagenes->delete();

            }
         }

            return back()
                ->with('Delete-registro', 'ok');

     }




}
