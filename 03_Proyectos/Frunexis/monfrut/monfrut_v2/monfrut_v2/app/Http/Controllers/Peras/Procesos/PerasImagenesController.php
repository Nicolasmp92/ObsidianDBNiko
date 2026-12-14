<?php

namespace App\Http\Controllers\Peras\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Peras\Procesos\PerasProceso;
use App\Models\Peras\Procesos\PerasProcesoEmbalaje;
use App\Models\Peras\Procesos\PerasProcesoImagen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;



class PerasImagenesController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }





     //GUARDAR
     public function Save(Request $request, $id)
     {

         $procesos           = PerasProceso::find($id);
         $embalajeUso        = PerasProcesoEmbalaje::find($request->embalaje_id);

         foreach($request->destino as $key=>$destino){

             $gallery      = $request->destino[$key];
             $extension    = $request->destino[$key]->extension();
             $name         = Str::uuid().'.'.$extension;

             $ruta         = storage_path().'/app/public/Peras/Procesos/Img-Procesos/'.$name;
             Image::make($request->destino[$key])->resize(640, 480)->save($ruta);



             $imagenes = new PerasProcesoImagen();

             $imagenes->imagenes                           = 'public/Peras/Procesos/Img-Procesos/'.$name;
             $imagenes->proceso_id                         = $procesos->id;
             $imagenes->embalaje_id                        = $embalajeUso->id;
             $imagenes->save();

         }



         return back()
             ->with('Guardar-registro', 'ok');



     }













     //UPDATE DESCRIPCION IMAGENES
     public function Update(Request $request)
     {

         foreach($request->imagen as $key => $items){

             $update['id']                              = $request->imagen[$key];
             $update['descripcion']                     = $request->descripcion[$key];

             DB::table('peras_procesos_imagenes')->where('id', $request->imagen[$key])->update($update);

         }

         return back()
             ->with('Update-registro', 'ok');

     }












     //ELIMINAR
     public function Delete(Request $request)
     {

         $deletes = $request->borrarRegistros;

         foreach ($deletes as $delete) {

            $imagenes = PerasProcesoImagen::where('id', $delete)->first();

             if(Storage::delete($imagenes->imagenes)){
                $imagenes->delete();

            }
         }

            return back()
                ->with('Delete-registro', 'ok');

     }



}
