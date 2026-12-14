<?php

namespace App\Http\Controllers\SecadoNueces\Data;

use App\Http\Controllers\Controller;
use App\Models\SecadoNueces\Data\DataSecador;
use Illuminate\Http\Request;
use Illuminate\Support\Str;




class SecadoresController extends Controller
{



    public function __construct()
    {

        $this->middleware('auth');

    }



    //INDEX
    public function Index()
    {

        $muestras = DataSecador::orderBy('id', 'Desc')->get();


        return view('SecadoNueces.Secadores.Index')
            ->with('muestras', $muestras);

    }






    //GUARDAR
    public function Save(Request $request)
    {


        $validateSecador = DataSecador::where('tipo_secador', $request->tipo_secador)->where('nombre', $request->nombre)->count();


        if($validateSecador > 0){

            return back()
                ->with('Validate', 'ok');

        }  else {

            $muestras = new DataSecador();
            $muestras->tipo_secador         = $request->tipo_secador;
            $muestras->nombre               = Str::upper($request->nombre);
            $muestras->estado               = $request->estado;
            $muestras->save();


            return back()
                ->with('Guardar-registro', 'ok');

        }





    }




    //EDITAR
    public function Edit($id)
    {

        $muestras = DataSecador::find($id);


        return view('SecadoNueces.Secadores.Editar')
            ->with('muestras', $muestras);

    }




    //UPDATE
    public function Update(Request $request, $id)
    {

        $muestras = DataSecador::find($id);


        $validateSecador = DataSecador::where('tipo_secador', $request->tipo_secador)->where('nombre', $request->nombre)->where('id', '!=', $muestras->id)->count();



        if($validateSecador > 0){

            return back()
                ->with('Validate', 'ok');

        } else {

            $muestras->tipo_secador         = $request->tipo_secador;
            $muestras->nombre               = Str::upper($request->nombre);
            $muestras->estado               = $request->estado;
            $muestras->save();


            return redirect()->route('secadoNueces.data.secadores.index')
                ->with('Update-registro', 'ok');

        }



    }





    //DELETE
    public function Delete($id)
    {

        $muestras = DataSecador::find($id);
        $muestras->delete();


        return back()
            ->with('Delete-registro', 'ok');

    }





}
