<?php

namespace App\Http\Controllers\Nueces\Ensacado;

use App\Http\Controllers\Controller;
use App\Models\Data\NormaCalidad;
use App\Models\Nueces\Ensacado\NuecesEnsacado;
use App\Models\Nueces\Ensacado\NuecesEnsacadoDescarte;
use App\Models\Nueces\Ensacado\NuecesEnsacadoDescarteImagen;
use App\Models\Nueces\Ensacado\NuecesEnsacadoEmbalaje;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;




class NuecesDescarteController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }



    //INDEX
    public function Index($id)
    {

        $procesos           = NuecesEnsacado::find($id);
        $hora               = now()->isoFormat('HH:mm');
        $muestras           = NuecesEnsacadoDescarte::where('proceso_id', $procesos->id)->get();
        $imagenes           = NuecesEnsacadoDescarteImagen::where('proceso_id', $procesos->id)->get();
        $imagenCount        = NuecesEnsacadoDescarteImagen::where('proceso_id', $procesos->id)->count();
        $normasCalidad      = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();

        $promExport         = NuecesEnsacadoDescarte::groupBy('tipo_descarte', 'proceso_id')
            ->where('proceso_id', $procesos->id)
            ->select([
                DB::raw("AVG(`exportable_porcent`) AS `total_exportable_porcent`"),
                'tipo_descarte', 'proceso_id'
            ])
            ->orderBy('tipo_descarte')
            ->get();


        $embalajes          = NuecesEnsacadoEmbalaje::where('proceso_id', $procesos->id)->get();



        return view('Nueces.Ensacado.Descarte')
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

        $procesos = NuecesEnsacado::find($id);

        $muestras = new NuecesEnsacadoDescarte();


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
        $muestras->numero_frutos                      = $request->numero_frutos;
        $muestras->lote                               = $request->lote;
        $muestras->hora                               = $request->hora;
        $muestras->tipo_descarte                      = $request->tipo_descarte;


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

        $muestras    = NuecesEnsacadoDescarte::find($id);
        $procesos    = NuecesEnsacado::find($muestras->proceso_id);


        return view('Nueces.Ensacado.EditarDescarte')
            ->with('muestras', $muestras)
            ->with('procesos', $procesos);
    }





    //UPDATE
    public function Update(Request $request, $id)
    {
        $muestras    = NuecesEnsacadoDescarte::find($id);
        $procesos    = NuecesEnsacado::find($muestras->proceso_id);

         //Muestra
         $muestras->numero_frutos                      = $request->numero_frutos;
         $muestras->lote                               = $request->lote;
         $muestras->hora                               = $request->hora;
         $muestras->tipo_descarte                      = $request->tipo_descarte;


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

        $muestras->exportable                                  = $request->exportable;
        $muestras->exportable_porcent                          = $request->exportable_porcent;
        $muestras->total_muestra                               = $request->total_muestra;
        $muestras->observaciones                               = Str::upper($request->observaciones);
        $muestras->proceso_id                                  = $procesos->id;
        $muestras->save();


        return redirect()->route('nueces.ensacado.descarte', $procesos->id);

    }






    //DELETE
    public function Delete($id)
    {
        $muestras = NuecesEnsacadoDescarte::find($id);
        $muestras->delete();

        return back()
            ->with('Delete-registro', 'ok');
    }







    //*********************************************IMAGENES DESCARTE*************************************************** */

    //GUARDAR IMÁGENES
    public function ImgSave(Request $request, $id)
    {

        $procesos           = NuecesEnsacado::find($id);

        foreach($request->destino as $key=>$destino){

            $gallery      = $request->destino[$key];
            $extension    = $request->destino[$key]->extension();
            $name         = Str::uuid().'.'.$extension;

            $ruta         = storage_path().'/app/public/Nueces/Img-Descarte/'.$name;
            Image::make($request->destino[$key])->resize(640, 480)->save($ruta);



            $imagenes = new NuecesEnsacadoDescarteImagen();

            $imagenes->imagenes                           = 'public/Nueces/Img-Descarte/'.$name;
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

            DB::table('nueces_ensacados_descartes_imagenes')->where('id', $request->imagen[$key])->update($update);

        }

        return back()
            ->with('Update-registro', 'ok');

     }












     //ELIMINAR IMAGENES
     public function ImgDelete(Request $request)
     {

         $deletes = $request->borrarRegistros;

         foreach ($deletes as $delete) {

            $imagenes = NuecesEnsacadoDescarteImagen::where('id', $delete)->first();

             if(Storage::delete($imagenes->imagenes)){
                $imagenes->delete();

            }
         }

            return back()
                ->with('Delete-registro', 'ok');

     }



}
