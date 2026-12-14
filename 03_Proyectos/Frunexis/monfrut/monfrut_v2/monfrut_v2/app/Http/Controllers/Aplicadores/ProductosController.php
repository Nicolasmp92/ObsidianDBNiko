<?php

namespace App\Http\Controllers\Aplicadores;

use App\Http\Controllers\Controller;
use App\Models\Aplicadores\Productos\Producto;
use App\Models\Aplicadores\Productos\ProductoEspecie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;




class ProductosController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }




    //INDEX
    public function Index()
    {

        $productos = Producto::orderBy('id', 'Desc')->get();


        return view('Aplicadores.Productos.Index')
            ->with('productos', $productos);

    }







    //SAVE
    public function Save(Request $request)
    {

        $productoExist = Producto::where('nombre', $request->nombre)->count();

        if($productoExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $productos = new Producto();
            $productos->nombre               = Str::upper($request->nombre);
            $productos->unidad_medida        = $request->unidad_medida;
            $productos->estado               = $request->estado;
            $productos->save();

            return back()
                ->with('Guardar-registro', 'ok');

        }



    }







    //EDITAR
    public  function Edit($id)
    {

        $productos = Producto::find($id);


        return view('Aplicadores.Productos.Editar')
            ->with('productos', $productos);

    }








    //UPDATE
    public function Update(Request $request, $id)
    {

        $productos = Producto::find($id);


        $productoExist = Producto::where('nombre', $request->nombre)->where('id', '!=', $productos->id)->count();

        if($productoExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $productos->nombre               = Str::upper($request->nombre);
            $productos->unidad_medida        = $request->unidad_medida;
            $productos->estado               = $request->estado;
            $productos->save();



            //Muestra
            ProductoEspecie::where('producto_id', $productos->id)
            ->update([
                "nombre"                 => $productos->nombre,
                "unidad_medida"          => $productos->unidad_medida,
            ]);




            return redirect()->route('aplicadores.productos.index')
                ->with('Update-registro', 'ok');



        }



    }





    //ELIMINAR
    public function Delete($id)
    {

        $productos = Producto::find($id);
        $productos->delete();

        return back()
            ->with('Delete-registro', 'ok');

    }










}
