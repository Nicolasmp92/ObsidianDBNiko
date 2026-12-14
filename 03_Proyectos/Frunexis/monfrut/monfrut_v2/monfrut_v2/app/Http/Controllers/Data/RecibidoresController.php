<?php

namespace App\Http\Controllers\Data;

use App\Http\Controllers\Controller;
use App\Models\Data\Recibidor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;



class RecibidoresController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }


    //INDEX
    public function Index()
    {

        $recibidores = Recibidor::all()->sortByDesc('id');


        return view('Data.Recibidores.Index')
            ->with('recibidores', $recibidores);

    }



    //GUARDAR
    public function Save(Request $request)
    {

        $recibidorExist = Recibidor::where('nombre', $request->nombre)->count();


        if($recibidorExist > 0){

            return back()
            ->with('Validacion', 'ok');

        } else{

            $recibidores = new Recibidor();
            $recibidores->nombre          = Str::upper($request->nombre);
            $recibidores->estado          = $request->estado;
            $recibidores->save();

        }


        return back()
            ->with('Guardar-registro', 'ok');


    }



    //EDITAR
    public function Edit($id)
    {

        $recibidores = Recibidor::find($id);


        return view('Data.Recibidores.Editar')
            ->with('recibidores', $recibidores);

    }



    //UPDATE
    public function Update(Request $request, $id)
    {

        $recibidores = Recibidor::find($id);

        if($request->nombre != $recibidores->nombre || $request->estado != $recibidores->estado){

            $recibidores->nombre       = Str::upper($request->nombre);
            $recibidores->estado       = $request->estado;
            $recibidores->save();

            return redirect()->route('data.recibidores')
            ->with('Update-registro', 'ok');

        } else {

            return back()
            ->with('Validacion', 'ok');

        }

    }



    //ELIMINAR
    public function Delete($id)
    {

        $recibidores = Recibidor::find($id);
        $recibidores->delete();


        return back()
            ->with('Delete-registro', 'ok');

    }




}
