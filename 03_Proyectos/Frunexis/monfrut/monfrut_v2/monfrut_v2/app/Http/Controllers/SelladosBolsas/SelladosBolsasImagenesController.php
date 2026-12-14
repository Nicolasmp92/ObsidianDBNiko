<?php

namespace App\Http\Controllers\SelladosBolsas;

use App\Http\Controllers\Controller;
use App\Models\SelladosBolsas\SelladoBolsa;
use App\Models\SelladosBolsas\SelladoBolsaEmbalaje;
use App\Models\SelladosBolsas\SelladoBolsaImagen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;




class SelladosBolsasImagenesController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }





     //GUARDAR
     public function Save(Request $request, $id)
     {

         $sellados           = SelladoBolsa::find($id);
         $embalajeUso        = SelladoBolsaEmbalaje::find($request->embalaje_id);

         $imagenesCount            = SelladoBolsaImagen::where('sellado_id', $sellados->id)->where('embalaje_id', $embalajeUso->id)->count();
         $imagenesCountRequest     = count($request->destino);
         $TotalImgCount            = $imagenesCount+$imagenesCountRequest;

        if($imagenesCountRequest > 4){

            return back()
                ->with('ValidarImagenes', 'ok');

        } else {

            if($TotalImgCount >= 5){

                return back()
                    ->with('ValidarImagenes', 'ok');

             } else {

                foreach($request->destino as $key=>$destino){

                    $gallery      = $request->destino[$key];
                    $extension    = $request->destino[$key]->extension();
                    $name         = Str::uuid().'.'.$extension;

                    $ruta         = storage_path().'/app/public/SelladoBolsas/Img-Embalaje/'.$name;
                    Image::make($request->destino[$key])->resize(640, 480)->save($ruta);



                    $imagenes = new SelladoBolsaImagen();

                    $imagenes->imagenes                           = 'public/SelladoBolsas/Img-Embalaje/'.$name;
                    $imagenes->sellado_id                         = $sellados->id;
                    $imagenes->embalaje_id                        = $embalajeUso->id;
                    $imagenes->save();

                }



                return back()
                    ->with('Guardar-registro', 'ok');

             }

        }




     }






    //UPDATE DESCRIPCION IMAGENES
    public function Update(Request $request)
    {

        foreach($request->imagen as $key => $items){

            $update['id']                              = $request->imagen[$key];
            $update['descripcion']                     = $request->descripcion[$key];

            DB::table('sellados_bolsas_imagenes')->where('id', $request->imagen[$key])->update($update);

        }

        return back()
            ->with('Update-registro', 'ok');

    }












    //ELIMINAR
    public function Delete(Request $request)
    {

        $deletes = $request->borrarRegistros;

        foreach ($deletes as $delete) {

            $imagenes = SelladoBolsaImagen::where('id', $delete)->first();

            if(Storage::delete($imagenes->imagenes)){
                $imagenes->delete();

            }
        }

            return back()
                ->with('Delete-registro', 'ok');

    }













}
