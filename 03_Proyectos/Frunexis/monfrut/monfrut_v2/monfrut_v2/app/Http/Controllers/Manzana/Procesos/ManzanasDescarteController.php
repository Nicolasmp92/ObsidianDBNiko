<?php

namespace App\Http\Controllers\Manzana\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Data\NormaCalidad;
use App\Models\Manzana\Procesos\ManzanaProceso;
use App\Models\Manzana\Procesos\ManzanaProcesoDescarte;
use App\Models\Manzana\Procesos\ManzanaProcesoDescarteImagen;
use App\Models\Manzana\Procesos\ManzanaProcesoEmbalaje;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;



class ManzanasDescarteController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }



    //INDEX
    public function Index($id)
    {

        $procesos           = ManzanaProceso::find($id);
        $hora               = now()->isoFormat('HH:mm');
        $muestras           = ManzanaProcesoDescarte::where('proceso_id', $procesos->id)->get();
        $imagenes           = ManzanaProcesoDescarteImagen::where('proceso_id', $procesos->id)->get();
        $imagenCount        = ManzanaProcesoDescarteImagen::where('proceso_id', $procesos->id)->count();
        $normasCalidad      = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();

        $promExport         = ManzanaProcesoDescarte::groupBy('tipo_descarte', 'proceso_id')
            ->where('proceso_id', $procesos->id)
            ->select([
                DB::raw("AVG(`exportable_porcent`) AS `total_exportable_porcent`"),
                'tipo_descarte', 'proceso_id'
            ])
            ->orderBy('tipo_descarte')
            ->get();


        $embalajes          = ManzanaProcesoEmbalaje::where('proceso_id', $procesos->id)->get();



        return view('Manzana.Procesos.Descarte')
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

        $procesos = ManzanaProceso::find($id);

        $muestras = new ManzanaProcesoDescarte();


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
        $muestras->planta                    = $procesos->planta;

        //Muestra
        $muestras->numero_frutos                      = $request->numero_frutos;
        $muestras->lote                               = $request->lote;
        $muestras->hora                               = $request->hora;
        $muestras->tipo_descarte                      = $request->tipo_descarte;


        //Calidad
        $muestras->coloracion_blanca                  = $request->coloracion_blanca;
        $muestras->coloracion_blanca_porcent          = $request->coloracion_blanca_porcent;
        $muestras->coloracion_rojiza                  = $request->coloracion_rojiza;
        $muestras->coloracion_rojiza_porcent          = $request->coloracion_rojiza_porcent;
        $muestras->corcho                             = $request->corcho;
        $muestras->corcho_porcent                     = $request->corcho_porcent;
        $muestras->dano_granizo                       = $request->dano_granizo;
        $muestras->dano_granizo_porcent               = $request->dano_granizo_porcent;
        $muestras->dano_helada                        = $request->dano_helada;
        $muestras->dano_helada_porcent                = $request->dano_helada_porcent;
        $muestras->falta_color                        = $request->falta_color;
        $muestras->falta_color_porcent                = $request->falta_color_porcent;
        $muestras->deformes                           = $request->deformes;
        $muestras->deformes_porcent                   = $request->deformes_porcent;
        $muestras->golpe_sol                          = $request->golpe_sol;
        $muestras->golpe_sol_porcent                  = $request->golpe_sol_porcent;
        $muestras->infiltracion                       = $request->infiltracion;
        $muestras->infiltracion_porcent               = $request->infiltracion_porcent;
        $muestras->manchas                            = $request->manchas;
        $muestras->manchas_porcent                    = $request->manchas_porcent;
        $muestras->bajo_calibre                       = $request->bajo_calibre;
        $muestras->bajo_calibre_porcent               = $request->bajo_calibre_porcent;
        $muestras->sobre_calibre                      = $request->sobre_calibre;
        $muestras->sobre_calibre_porcent              = $request->sobre_calibre_porcent;
        $muestras->ramaleo                            = $request->ramaleo;
        $muestras->ramaleo_porcent                    = $request->ramaleo_porcent;
        $muestras->roce                               = $request->roce;
        $muestras->roce_porcent                       = $request->roce_porcent;
        $muestras->russet_peduncular                  = $request->russet_peduncular;
        $muestras->russet_peduncular_porcent          = $request->russet_peduncular_porcent;
        $muestras->russet_superficial                 = $request->russet_superficial;
        $muestras->russet_superficial_porcent         = $request->russet_superficial_porcent;
        $muestras->venturia                           = $request->venturia;
        $muestras->venturia_porcent                   = $request->venturia_porcent;
        $muestras->otros_calidad                      = $request->otros_calidad;
        $muestras->otros_calidad_porcent              = $request->otros_calidad_porcent;
        $muestras->sum_calidad                        = $request->sum_calidad;
        $muestras->sum_calidad_porcent                = $request->sum_calidad_porcent;


        //Condición
        $muestras->bitter_pit                                   = $request->bitter_pit;
        $muestras->bitter_pit_porcent                           = $request->bitter_pit_porcent;
        $muestras->chanchito_blanco                             = $request->chanchito_blanco;
        $muestras->chanchito_blanco_porcent                     = $request->chanchito_blanco_porcent;
        $muestras->corazon_acuoso                               = $request->corazon_acuoso;
        $muestras->corazon_acuoso_porcent                       = $request->corazon_acuoso_porcent;
        $muestras->corazon_mohoso                               = $request->corazon_mohoso;
        $muestras->corazon_mohoso_porcent                       = $request->corazon_mohoso_porcent;
        $muestras->dano_polilla                                 = $request->dano_polilla;
        $muestras->dano_polilla_porcent                         = $request->dano_polilla_porcent;
        $muestras->desgarro_peduncular                          = $request->desgarro_peduncular;
        $muestras->desgarro_peduncular_porcent                  = $request->desgarro_peduncular_porcent;
        $muestras->deshidratacion_fruto                         = $request->deshidratacion_fruto;
        $muestras->deshidratacion_fruto_porcent                 = $request->deshidratacion_fruto_porcent;
        $muestras->escaldado_superficial                        = $request->escaldado_superficial;
        $muestras->escaldado_superficial_porcent                = $request->escaldado_superficial_porcent;
        $muestras->escama_san_jose                              = $request->escama_san_jose;
        $muestras->escama_san_jose_porcent                      = $request->escama_san_jose_porcent;
        $muestras->grietas_checking                             = $request->grietas_checking;
        $muestras->grietas_checking_porcent                     = $request->grietas_checking_porcent;
        $muestras->grietas_cracking                             = $request->grietas_cracking;
        $muestras->grietas_cracking_porcent                     = $request->grietas_cracking_porcent;
        $muestras->grietas_flecking                             = $request->grietas_flecking;
        $muestras->grietas_flecking_porcent                     = $request->grietas_flecking_porcent;
        $muestras->herida_peduncular                            = $request->herida_peduncular;
        $muestras->herida_peduncular_porcent                    = $request->herida_peduncular_porcent;
        $muestras->herida_abierta                               = $request->herida_abierta;
        $muestras->herida_abierta_porcent                       = $request->herida_abierta_porcent;
        $muestras->herida_cicatrizada                           = $request->herida_cicatrizada;
        $muestras->herida_cicatrizada_porcent                   = $request->herida_cicatrizada_porcent;
        $muestras->machucon                                     = $request->machucon;
        $muestras->machucon_porcent                             = $request->machucon_porcent;
        $muestras->lenticelosis                                 = $request->lenticelosis;
        $muestras->lenticelosis_porcent                         = $request->lenticelosis_porcent;
        $muestras->pardeamiento_interno                         = $request->pardeamiento_interno;
        $muestras->pardeamiento_interno_porcent                 = $request->pardeamiento_interno_porcent;
        $muestras->partidura_peduncular                         = $request->partidura_peduncular;
        $muestras->partidura_peduncular_porcent                 = $request->partidura_peduncular_porcent;
        $muestras->pudriciones                                  = $request->pudriciones;
        $muestras->pudriciones_porcent                          = $request->pudriciones_porcent;
        $muestras->pulgon_lanigero                              = $request->pulgon_lanigero;
        $muestras->pulgon_lanigero_porcent                      = $request->pulgon_lanigero_porcent;
        $muestras->quemadura_sol                                = $request->quemadura_sol;
        $muestras->quemadura_sol_porcent                        = $request->quemadura_sol_porcent;
        $muestras->residuos_quimicos                            = $request->residuos_quimicos;
        $muestras->residuos_quimicos_porcent                    = $request->residuos_quimicos_porcent;
        $muestras->sobremadurez                                 = $request->sobremadurez;
        $muestras->sobremadurez_porcent                         = $request->sobremadurez_porcent;
        $muestras->dano_tijera                                  = $request->dano_tijera;
        $muestras->dano_tijera_porcent                          = $request->dano_tijera_porcent;
        $muestras->partidura_calicinal                          = $request->partidura_calicinal;
        $muestras->partidura_calicinal_porcent                  = $request->partidura_calicinal_porcent;
        $muestras->otros_condicion                              = $request->otros_condicion;
        $muestras->otros_condicion_porcent                      = $request->otros_condicion_porcent;
        $muestras->sum_condicion                                = $request->sum_condicion;
        $muestras->sum_condicion_porcent                        = $request->sum_condicion_porcent;

        $muestras->exportable                                   = $request->exportable;
        $muestras->exportable_porcent                           = $request->exportable_porcent;
        $muestras->total_muestra                                = $request->total_muestra;
        $muestras->observaciones                                = Str::upper($request->observaciones);
        $muestras->proceso_id                                   = $procesos->id;
        $muestras->save();


        return back()
            ->with('Guardar-registro', 'ok');

    }








    //EDITAR
    public function Edit($id)
    {

        $muestras    = ManzanaProcesoDescarte::find($id);
        $procesos    = ManzanaProceso::find($muestras->proceso_id);


        return view('Manzana.Procesos.EditarDescarte')
            ->with('muestras', $muestras)
            ->with('procesos', $procesos);
    }








    //UPDATE
    public function Update(Request $request, $id)
    {
        $muestras    = ManzanaProcesoDescarte::find($id);
        $procesos    = ManzanaProceso::find($muestras->proceso_id);

        //Muestra
        $muestras->numero_frutos                      = $request->numero_frutos;
        $muestras->lote                               = $request->lote;
        $muestras->hora                               = $request->hora;
        $muestras->tipo_descarte                      = $request->tipo_descarte;


          //Calidad
          $muestras->coloracion_blanca                  = $request->coloracion_blanca;
          $muestras->coloracion_blanca_porcent          = $request->coloracion_blanca_porcent;
          $muestras->coloracion_rojiza                  = $request->coloracion_rojiza;
          $muestras->coloracion_rojiza_porcent          = $request->coloracion_rojiza_porcent;
          $muestras->corcho                             = $request->corcho;
          $muestras->corcho_porcent                     = $request->corcho_porcent;
          $muestras->dano_granizo                       = $request->dano_granizo;
          $muestras->dano_granizo_porcent               = $request->dano_granizo_porcent;
          $muestras->dano_helada                        = $request->dano_helada;
          $muestras->dano_helada_porcent                = $request->dano_helada_porcent;
          $muestras->falta_color                        = $request->falta_color;
          $muestras->falta_color_porcent                = $request->falta_color_porcent;
          $muestras->deformes                           = $request->deformes;
          $muestras->deformes_porcent                   = $request->deformes_porcent;
          $muestras->golpe_sol                          = $request->golpe_sol;
          $muestras->golpe_sol_porcent                  = $request->golpe_sol_porcent;
          $muestras->infiltracion                       = $request->infiltracion;
          $muestras->infiltracion_porcent               = $request->infiltracion_porcent;
          $muestras->manchas                            = $request->manchas;
          $muestras->manchas_porcent                    = $request->manchas_porcent;
          $muestras->bajo_calibre                       = $request->bajo_calibre;
          $muestras->bajo_calibre_porcent               = $request->bajo_calibre_porcent;
          $muestras->sobre_calibre                      = $request->sobre_calibre;
          $muestras->sobre_calibre_porcent              = $request->sobre_calibre_porcent;
          $muestras->ramaleo                            = $request->ramaleo;
          $muestras->ramaleo_porcent                    = $request->ramaleo_porcent;
          $muestras->roce                               = $request->roce;
          $muestras->roce_porcent                       = $request->roce_porcent;
          $muestras->russet_peduncular                  = $request->russet_peduncular;
          $muestras->russet_peduncular_porcent          = $request->russet_peduncular_porcent;
          $muestras->russet_superficial                 = $request->russet_superficial;
          $muestras->russet_superficial_porcent         = $request->russet_superficial_porcent;
          $muestras->venturia                           = $request->venturia;
          $muestras->venturia_porcent                   = $request->venturia_porcent;
          $muestras->otros_calidad                      = $request->otros_calidad;
          $muestras->otros_calidad_porcent              = $request->otros_calidad_porcent;
          $muestras->sum_calidad                        = $request->sum_calidad;
          $muestras->sum_calidad_porcent                = $request->sum_calidad_porcent;


          //Condición
          $muestras->bitter_pit                                   = $request->bitter_pit;
          $muestras->bitter_pit_porcent                           = $request->bitter_pit_porcent;
          $muestras->chanchito_blanco                             = $request->chanchito_blanco;
          $muestras->chanchito_blanco_porcent                     = $request->chanchito_blanco_porcent;
          $muestras->corazon_acuoso                               = $request->corazon_acuoso;
          $muestras->corazon_acuoso_porcent                       = $request->corazon_acuoso_porcent;
          $muestras->corazon_mohoso                               = $request->corazon_mohoso;
          $muestras->corazon_mohoso_porcent                       = $request->corazon_mohoso_porcent;
          $muestras->dano_polilla                                 = $request->dano_polilla;
          $muestras->dano_polilla_porcent                         = $request->dano_polilla_porcent;
          $muestras->desgarro_peduncular                          = $request->desgarro_peduncular;
          $muestras->desgarro_peduncular_porcent                  = $request->desgarro_peduncular_porcent;
          $muestras->deshidratacion_fruto                         = $request->deshidratacion_fruto;
          $muestras->deshidratacion_fruto_porcent                 = $request->deshidratacion_fruto_porcent;
          $muestras->escaldado_superficial                        = $request->escaldado_superficial;
          $muestras->escaldado_superficial_porcent                = $request->escaldado_superficial_porcent;
          $muestras->escama_san_jose                              = $request->escama_san_jose;
          $muestras->escama_san_jose_porcent                      = $request->escama_san_jose_porcent;
          $muestras->grietas_checking                             = $request->grietas_checking;
          $muestras->grietas_checking_porcent                     = $request->grietas_checking_porcent;
          $muestras->grietas_cracking                             = $request->grietas_cracking;
          $muestras->grietas_cracking_porcent                     = $request->grietas_cracking_porcent;
          $muestras->grietas_flecking                             = $request->grietas_flecking;
          $muestras->grietas_flecking_porcent                     = $request->grietas_flecking_porcent;
          $muestras->herida_peduncular                            = $request->herida_peduncular;
          $muestras->herida_peduncular_porcent                    = $request->herida_peduncular_porcent;
          $muestras->herida_abierta                               = $request->herida_abierta;
          $muestras->herida_abierta_porcent                       = $request->herida_abierta_porcent;
          $muestras->herida_cicatrizada                           = $request->herida_cicatrizada;
          $muestras->herida_cicatrizada_porcent                   = $request->herida_cicatrizada_porcent;
          $muestras->machucon                                     = $request->machucon;
          $muestras->machucon_porcent                             = $request->machucon_porcent;
          $muestras->lenticelosis                                 = $request->lenticelosis;
          $muestras->lenticelosis_porcent                         = $request->lenticelosis_porcent;
          $muestras->pardeamiento_interno                         = $request->pardeamiento_interno;
          $muestras->pardeamiento_interno_porcent                 = $request->pardeamiento_interno_porcent;
          $muestras->partidura_peduncular                         = $request->partidura_peduncular;
          $muestras->partidura_peduncular_porcent                 = $request->partidura_peduncular_porcent;
          $muestras->pudriciones                                  = $request->pudriciones;
          $muestras->pudriciones_porcent                          = $request->pudriciones_porcent;
          $muestras->pulgon_lanigero                              = $request->pulgon_lanigero;
          $muestras->pulgon_lanigero_porcent                      = $request->pulgon_lanigero_porcent;
          $muestras->quemadura_sol                                = $request->quemadura_sol;
          $muestras->quemadura_sol_porcent                        = $request->quemadura_sol_porcent;
          $muestras->residuos_quimicos                            = $request->residuos_quimicos;
          $muestras->residuos_quimicos_porcent                    = $request->residuos_quimicos_porcent;
          $muestras->sobremadurez                                 = $request->sobremadurez;
          $muestras->sobremadurez_porcent                         = $request->sobremadurez_porcent;
          $muestras->dano_tijera                                  = $request->dano_tijera;
          $muestras->dano_tijera_porcent                          = $request->dano_tijera_porcent;
          $muestras->partidura_calicinal                          = $request->partidura_calicinal;
          $muestras->partidura_calicinal_porcent                  = $request->partidura_calicinal_porcent;
          $muestras->otros_condicion                              = $request->otros_condicion;
          $muestras->otros_condicion_porcent                      = $request->otros_condicion_porcent;
          $muestras->sum_condicion                                = $request->sum_condicion;
          $muestras->sum_condicion_porcent                        = $request->sum_condicion_porcent;

         $muestras->exportable                        = $request->exportable;
         $muestras->exportable_porcent                = $request->exportable_porcent;
         $muestras->total_muestra                     = $request->total_muestra;
         $muestras->observaciones                     = Str::upper($request->observaciones);
         $muestras->proceso_id                        = $procesos->id;
         $muestras->save();


        return redirect()->route('manzanas.procesos.descarte', $procesos->id);

    }






    //DELETE
    public function Delete($id)
    {
        $muestras = ManzanaProcesoDescarte::find($id);
        $muestras->delete();

        return back()
            ->with('Delete-registro', 'ok');
    }







    //*********************************************IMAGENES DESCARTE*************************************************** */

     //GUARDAR IMÁGENES
     public function ImgSave(Request $request, $id)
     {

         $procesos           = ManzanaProceso::find($id);

         foreach($request->destino as $key=>$destino){

             $gallery      = $request->destino[$key];
             $extension    = $request->destino[$key]->extension();
             $name         = Str::uuid().'.'.$extension;

             $ruta         = storage_path().'/app/public/Manzanas/Procesos/Descarte-Img/'.$name;
             Image::make($request->destino[$key])->resize(640, 480)->save($ruta);



             $imagenes = new ManzanaProcesoDescarteImagen();

             $imagenes->imagenes                           = 'public/Manzanas/Procesos/Descarte-Img/'.$name;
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

             DB::table('manzana_procesos_descarte_imagenes')->where('id', $request->imagen[$key])->update($update);

         }

         return back()
             ->with('Update-registro', 'ok');

     }












     //ELIMINAR IMAGENES
     public function ImgDelete(Request $request)
     {

         $deletes = $request->borrarRegistros;

         foreach ($deletes as $delete) {

            $imagenes = ManzanaProcesoDescarteImagen::where('id', $delete)->first();

             if(Storage::delete($imagenes->imagenes)){
                $imagenes->delete();

            }
         }

            return back()
                ->with('Delete-registro', 'ok');

     }







}
