<?php

namespace App\Http\Controllers\Dagen\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Dagen\Procesos\DagenProceso;
use App\Models\Dagen\Procesos\DagenProcesoDescarte;
use App\Models\Dagen\Procesos\DagenProcesoDescarteImagen;
use App\Models\Dagen\Procesos\DagenProcesoEmbalaje;
use App\Models\Data\NormaCalidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;





class DagenDescarteController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }



    //INDEX
    public function Index($id)
    {

        $procesos           = DagenProceso::find($id);
        $hora               = now()->isoFormat('HH:mm');
        $muestras           = DagenProcesoDescarte::where('proceso_id', $procesos->id)->get();
        $imagenes           = DagenProcesoDescarteImagen::where('proceso_id', $procesos->id)->get();
        $imagenCount        = DagenProcesoDescarteImagen::where('proceso_id', $procesos->id)->count();
        $normasCalidad      = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();

        $promExport         = DagenProcesoDescarte::groupBy('tipo_descarte', 'proceso_id')
            ->where('proceso_id', $procesos->id)
            ->select([
                DB::raw("AVG(`exportable_porcent`) AS `total_exportable_porcent`"),
                'tipo_descarte', 'proceso_id'
            ])
            ->orderBy('tipo_descarte')
            ->get();


        $embalajes          = DagenProcesoEmbalaje::where('proceso_id', $procesos->id)->get();



        return view('Dagen.Procesos.Descarte')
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

        $procesos = DagenProceso::find($id);

        $muestras = new DagenProcesoDescarte();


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

        $muestras    = DagenProcesoDescarte::find($id);
        $procesos    = DagenProceso::find($muestras->proceso_id);


        return view('Dagen.Procesos.EditarDescarte')
            ->with('muestras', $muestras)
            ->with('procesos', $procesos);
    }








    //UPDATE
    public function Update(Request $request, $id)
    {
        $muestras    = DagenProcesoDescarte::find($id);
        $procesos    = DagenProceso::find($muestras->proceso_id);

        //Muestra
        $muestras->numero_frutos                      = $request->numero_frutos;
        $muestras->lote                               = $request->lote;
        $muestras->hora                               = $request->hora;
        $muestras->tipo_descarte                      = $request->tipo_descarte;


         //CALIDAD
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

         $muestras->exportable                        = $request->exportable;
         $muestras->exportable_porcent                = $request->exportable_porcent;
         $muestras->total_muestra                     = $request->total_muestra;
         $muestras->observaciones                     = Str::upper($request->observaciones);
         $muestras->proceso_id                        = $procesos->id;
         $muestras->save();


        return redirect()->route('dagen.procesos.descarte', $procesos->id);

    }






    //DELETE
    public function Delete($id)
    {
        $muestras = DagenProcesoDescarte::find($id);
        $muestras->delete();

        return back()
            ->with('Delete-registro', 'ok');
    }







    //*********************************************IMAGENES DESCARTE*************************************************** */

     //GUARDAR IMÁGENES
     public function ImgSave(Request $request, $id)
     {

         $procesos           = DagenProceso::find($id);

         foreach($request->destino as $key=>$destino){

             $gallery      = $request->destino[$key];
             $extension    = $request->destino[$key]->extension();
             $name         = Str::uuid().'.'.$extension;

             $ruta         = storage_path().'/app/public/Dagen/Procesos/Descarte-Img/'.$name;
             Image::make($request->destino[$key])->resize(640, 480)->save($ruta);



             $imagenes = new DagenProcesoDescarteImagen();

             $imagenes->imagenes                           = 'public/Dagen/Procesos/Descarte-Img/'.$name;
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

             DB::table('dagen_procesos_descarte_imagenes')->where('id', $request->imagen[$key])->update($update);

         }

         return back()
             ->with('Update-registro', 'ok');

     }












     //ELIMINAR IMAGENES
     public function ImgDelete(Request $request)
     {

         $deletes = $request->borrarRegistros;

         foreach ($deletes as $delete) {

            $imagenes = DagenProcesoDescarteImagen::where('id', $delete)->first();

             if(Storage::delete($imagenes->imagenes)){
                $imagenes->delete();

            }
         }

            return back()
                ->with('Delete-registro', 'ok');

     }







}
