<?php

namespace App\Http\Controllers\Nueces\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Nueces\Recepciones\NuecesRecepcion;
use App\Models\Nueces\Recepciones\NuecesRecepcionImagen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;






class NuecesImagenesController extends Controller
{



    public function __construct()
    {

        $this->middleware('auth');

    }









    //GUARDAR IMÁGENES
    public function Save(Request $request, $id)
    {

        $recepciones     = NuecesRecepcion::find($id);



        foreach($request->destino as $key=>$destino){


            $gallery      = $request->destino[$key];
            $extension    = $request->destino[$key]->extension();


            $name         = Str::uuid().'.'.$extension;


            $ruta         = storage_path().'/app/public/Nueces/Img-Recepcion/'.$name;
            Image::make($request->destino[$key])->resize(640, 480)->save($ruta);



            $imagenes = new NuecesRecepcionImagen();
            $imagenes->numero                    = $request->numero_muestra;

            $imagenes->imagenes                  = 'public/Nueces/Img-Recepcion/'.$name;
            $imagenes->recepcion_id              = $recepciones->id;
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


            DB::table('nueces_recepciones_imagenes')->where('id', $request->imagen[$key])->update($update);
        }


        return back()
            ->with('Update-registro', 'ok');

    }

















    //ELIMINAR IMAGENES
    public function Delete(Request $request)
    {

        $deletes = $request->borrarRegistros;


        foreach ($deletes as $delete) {


           $imagenes = NuecesRecepcionImagen::where('id', $delete)->first();


            if(Storage::delete($imagenes->imagenes)){
               $imagenes->delete();
           }
        }


           return back()
               ->with('Delete-registro', 'ok');

    }





}
