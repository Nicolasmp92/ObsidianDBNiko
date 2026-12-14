<?php

namespace App\Http\Controllers\Aplicadores;

use App\Http\Controllers\Controller;
use App\Models\Aplicadores\Pozos\Pozo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;



class PozosController extends Controller
{



    public function __construct()
    {
        $this->middleware('auth');
    }




    //INDEX
    public function Index()
    {

        $pozos = Pozo::orderBy('id', 'Desc')->get();


        return view('Aplicadores.Pozos.Index')
            ->with('pozos', $pozos);

    }







    //SAVE
    public function Save(Request $request)
    {

        $pozosExist = Pozo::where('nombre', $request->nombre)->count();

        if($pozosExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $pozos = new Pozo();
            $pozos->nombre               = Str::upper($request->nombre);
            $pozos->capacidad            = $request->capacidad;
            $pozos->estado               = $request->estado;
            $pozos->save();

            return back()
                ->with('Guardar-registro', 'ok');

        }



    }







    //EDITAR
    public  function Edit($id)
    {

        $pozos = Pozo::find($id);


        return view('Aplicadores.Pozos.Editar')
            ->with('pozos', $pozos);

    }








    //UPDATE
    public function Update(Request $request, $id)
    {

        $pozos = Pozo::find($id);


        $pozosExist = Pozo::where('nombre', $request->nombre)->where('id', '!=', $pozos->id)->count();

        if($pozosExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $pozos->nombre               = Str::upper($request->nombre);
            $pozos->capacidad            = $request->capacidad;
            $pozos->estado               = $request->estado;
            $pozos->save();



            return redirect()->route('aplicadores.pozos.index')
                ->with('Update-registro', 'ok');



        }



    }





    //ELIMINAR
    public function Delete($id)
    {

        $pozos = Pozo::find($id);
        $pozos->delete();

        return back()
            ->with('Delete-registro', 'ok');

    }











}
