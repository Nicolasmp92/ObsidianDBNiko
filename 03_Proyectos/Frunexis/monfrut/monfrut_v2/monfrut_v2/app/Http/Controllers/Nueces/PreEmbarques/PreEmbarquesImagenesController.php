<?php

namespace App\Http\Controllers\Nueces\PreEmbarques;

use App\Http\Controllers\Controller;
use App\Models\Nueces\PreEmbarque\NuecesPreEmbarque;
use App\Models\Nueces\PreEmbarque\NuecesPreEmbarqueImagen;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class PreEmbarquesImagenesController extends Controller
{




     public function __construct()
    {

        $this->middleware('auth');

    }









    //GUARDAR IMÁGENES
    public function Save(Request $request, $id)
    {

        $preEmbarques     = NuecesPreEmbarque::find($id);



        foreach($request->destino as $key=>$destino){


            $gallery      = $request->destino[$key];
            $extension    = $request->destino[$key]->extension();


            $name         = Str::uuid().'.'.$extension;


            $ruta         = storage_path().'/app/public/Nueces/Img-PreEmbarques/'.$name;
            Image::make($request->destino[$key])->resize(640, 480)->save($ruta);



            $imagenes = new NuecesPreEmbarqueImagen();

            $imagenes->imagenes                  = 'public/Nueces/Img-PreEmbarques/'.$name;
            $imagenes->muestra_id                 = $request->muestra_id;
            $imagenes->pre_embarque_id            = $preEmbarques->id;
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
            $update['descripcion']                     = Str::upper($request->descripcion[$key]);


            DB::table('nueces_pre_embarques_imagenes')->where('id', $request->imagen[$key])->update($update);
        }


        return back()
            ->with('Update-registro', 'ok');

    }

















    //ELIMINAR IMAGENES
    public function Delete(Request $request)
    {

        $deletes = $request->borrarRegistros;


        foreach ($deletes as $delete) {


           $imagenes = NuecesPreEmbarqueImagen::where('id', $delete)->first();


            if(Storage::delete($imagenes->imagenes)){
               $imagenes->delete();
           }
        }


           return back()
               ->with('Delete-registro', 'ok');

    }





}
