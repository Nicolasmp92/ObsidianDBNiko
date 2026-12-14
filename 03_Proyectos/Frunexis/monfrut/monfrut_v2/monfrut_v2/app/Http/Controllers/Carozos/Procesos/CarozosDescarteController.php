<?php

namespace App\Http\Controllers\Carozos\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Carozos\Procesos\CarozosProceso;
use App\Models\Carozos\Procesos\CarozosProcesoDescarte;
use App\Models\Carozos\Procesos\CarozosProcesoDescarteImagen;
use App\Models\Carozos\Procesos\CarozosProcesoEmbalaje;
use App\Models\Carozos\Procesos\CarozosProcesoImagen;
use App\Models\Data\NormaCalidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;




class CarozosDescarteController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }



    //INDEX
    public function Index($id)
    {

        $procesos           = CarozosProceso::find($id);
        $hora               = now()->isoFormat('HH:mm');
        $muestras           = CarozosProcesoDescarte::where('proceso_id', $procesos->id)->get();
        $imagenes           = CarozosProcesoDescarteImagen::where('proceso_id', $procesos->id)->get();
        $imagenCount        = CarozosProcesoDescarteImagen::where('proceso_id', $procesos->id)->count();
        $normasCalidad      = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();

        $promExport         = CarozosProcesoDescarte::groupBy('tipo_descarte', 'proceso_id')
            ->where('proceso_id', $procesos->id)
            ->select([
                DB::raw("AVG(`exportable_porcent`) AS `total_exportable_porcent`"),
                'tipo_descarte', 'proceso_id'
            ])
            ->orderBy('tipo_descarte')
            ->get();


        $embalajes          = CarozosProcesoEmbalaje::where('proceso_id', $procesos->id)->get();



        return view('Carozos.Procesos.Descarte')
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

        $procesos = CarozosProceso::find($id);

        $muestras = new CarozosProcesoDescarte();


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

        $muestras    = CarozosProcesoDescarte::find($id);
        $procesos    = CarozosProceso::find($muestras->proceso_id);


        return view('Carozos.Procesos.EditarDescarte')
            ->with('muestras', $muestras)
            ->with('procesos', $procesos);
    }








    //UPDATE
    public function Update(Request $request, $id)
    {
        $muestras    = CarozosProcesoDescarte::find($id);
        $procesos    = CarozosProceso::find($muestras->proceso_id);

        //Muestra
        $muestras->numero_frutos                      = $request->numero_frutos;
        $muestras->lote                               = $request->lote;
        $muestras->hora                               = $request->hora;
        $muestras->tipo_descarte                      = $request->tipo_descarte;


         //CALIDAD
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

         $muestras->exportable                        = $request->exportable;
         $muestras->exportable_porcent                = $request->exportable_porcent;
         $muestras->total_muestra                     = $request->total_muestra;
         $muestras->observaciones                     = Str::upper($request->observaciones);
         $muestras->proceso_id                        = $procesos->id;
         $muestras->save();


        return redirect()->route('carozos.procesos.descarte', $procesos->id);

    }






    //DELETE
    public function Delete($id)
    {
        $muestras = CarozosProcesoDescarte::find($id);
        $muestras->delete();

        return back()
            ->with('Delete-registro', 'ok');
    }







    //*********************************************IMAGENES DESCARTE*************************************************** */

     //GUARDAR IMÁGENES
     public function ImgSave(Request $request, $id)
     {

         $procesos           = CarozosProceso::find($id);

         foreach($request->destino as $key=>$destino){

             $gallery      = $request->destino[$key];
             $extension    = $request->destino[$key]->extension();
             $name         = Str::uuid().'.'.$extension;

             $ruta         = storage_path().'/app/public/Carozos/Procesos/Descarte-Img/'.$name;
             Image::make($request->destino[$key])->resize(640, 480)->save($ruta);



             $imagenes = new CarozosProcesoDescarteImagen();

             $imagenes->imagenes                           = 'public/Carozos/Procesos/Descarte-Img/'.$name;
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

             DB::table('carozos_procesos_descarte_imagenes')->where('id', $request->imagen[$key])->update($update);

         }

         return back()
             ->with('Update-registro', 'ok');

     }












     //ELIMINAR IMAGENES
     public function ImgDelete(Request $request)
     {

         $deletes = $request->borrarRegistros;

         foreach ($deletes as $delete) {

            $imagenes = CarozosProcesoDescarteImagen::where('id', $delete)->first();

             if(Storage::delete($imagenes->imagenes)){
                $imagenes->delete();

            }
         }

            return back()
                ->with('Delete-registro', 'ok');

     }










}
