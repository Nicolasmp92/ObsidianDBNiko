<?php

namespace App\Http\Controllers\Manzana\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Manzana\Procesos\ManzanaProceso;
use App\Models\Manzana\Procesos\ManzanaProcesoEmbalaje;
use App\Models\Manzana\Procesos\ManzanaProcesoImagen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;




class ManzanasImagenesController extends Controller
{



    public function __construct()
    {
        $this->middleware('auth');
    }





     //GUARDAR
     public function Save(Request $request, $id)
     {

         $procesos           = ManzanaProceso::find($id);
         $embalajeUso        = ManzanaProcesoEmbalaje::find($request->embalaje_id);

         foreach($request->destino as $key=>$destino){

             $gallery      = $request->destino[$key];
             $extension    = $request->destino[$key]->extension();
             $name         = Str::uuid().'.'.$extension;

             $ruta         = storage_path().'/app/public/Manzanas/Procesos/Img-Procesos/'.$name;
             Image::make($request->destino[$key])->resize(640, 480)->save($ruta);



             $imagenes = new ManzanaProcesoImagen();

             $imagenes->imagenes                           = 'public/Manzanas/Procesos/Img-Procesos/'.$name;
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

             DB::table('manzana_procesos_imagenes')->where('id', $request->imagen[$key])->update($update);

         }

         return back()
             ->with('Update-registro', 'ok');

     }












     //ELIMINAR
     public function Delete(Request $request)
     {

         $deletes = $request->borrarRegistros;

         foreach ($deletes as $delete) {

            $imagenes = ManzanaProcesoImagen::where('id', $delete)->first();

             if(Storage::delete($imagenes->imagenes)){
                $imagenes->delete();

            }
         }

            return back()
                ->with('Delete-registro', 'ok');

     }




}
