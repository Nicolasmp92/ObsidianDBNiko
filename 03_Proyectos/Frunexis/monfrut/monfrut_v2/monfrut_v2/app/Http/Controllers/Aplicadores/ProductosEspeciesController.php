<?php

namespace App\Http\Controllers\Aplicadores;

use App\Http\Controllers\Controller;
use App\Models\Aplicadores\Productos\Producto;
use App\Models\Aplicadores\Productos\ProductoEspecie;
use App\Models\Especies\Especie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;




class ProductosEspeciesController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }




    //INDEX
    public function Index()
    {

        $especies = Especie::orderBy('id', 'Desc')->where('estado', 'Activo')->get();


        return view('Aplicadores.ProductosEspecies.Index')
            ->with('especies', $especies);

    }






    //DATOS INDEX
    public function Datos($id)
    {

        $especies             = Especie::find($id);
        $productos            = Producto::orderBy('nombre')->where('estado', 'Activo')->get();
        $productosEspecies    = ProductoEspecie::where('especie_id', $especies->id)->get();

        return view('Aplicadores.ProductosEspecies.Datos')
            ->with('especies', $especies)
            ->with('productos', $productos)
            ->with('productosEspecies', $productosEspecies);

    }







     //GUARDAR
     public function Save(Request $request, $id)
     {

         $especies      = Especie::find($id);


         foreach($request->destino as $key=>$destino){

             $productoFind        = Producto::find($request->destino[$key]);

             $productoExist       = ProductoEspecie::where('producto_id', $productoFind->id)->where('especie_id', $especies->id)->count();


             if($productoExist == 0){

                 $productosEspecies = new ProductoEspecie();

                 $productosEspecies->nombre               = $productoFind->nombre;
                 $productosEspecies->unidad_medida        = $productoFind->unidad_medida;
                //  $productosEspecies->rango_min            = $request->rango_min[$key];
                //  $productosEspecies->rango_max            = $request->rango_max[$key];
                 $productosEspecies->especie              = $especies->nombre;
                 $productosEspecies->especie_id           = $especies->id;
                 $productosEspecies->estado               = 'Activo';
                 $productosEspecies->producto_id          = $productoFind->id;
                 $productosEspecies->save();



             } else {

                 return back()
                     ->with('Validacion', 'ok');

             }


         }


         return back()
                 ->with('Guardar-registro', 'ok');



     }









    //UPDATE
    public function Update(Request $request)
    {


        foreach($request->destino as $key=>$destino){

            $productoFind        = ProductoEspecie::find($request->destino[$key]);

            $productoFind->rango_min     = $request->rango_min[$key];
            $productoFind->rango_max     = $request->rango_max[$key];
            $productoFind->estado        = $request->estado[$key];
            $productoFind->save();

        }


        return back()
            ->with('Update-registro', 'ok');

    }







    //DELETE
    public function Delete($id)
    {

        $productosEspecies = ProductoEspecie::find($id);
        $productosEspecies->delete();


        return back()
            ->with('Delete-Toast', 'ok');

    }

















}
