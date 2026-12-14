<?php

namespace App\Http\Controllers\Data;

use App\Http\Controllers\Controller;
use App\Models\Data\Termografo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TermografosController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }





    //INDEX
    public function Index()
    {
        $termografos = Termografo::all()->sortByDesc('id');

        return view('Data.Termografos.Index')
            ->with('termografos', $termografos);
    }







    //GUARDAR
    public function Save(Request $request)
    {
        $termografosExist = Termografo::where('nombre', $request->nombre)->count();

        if($termografosExist > 0){
            return back()
            ->with('Validacion', 'ok');
        } else{

            $termografos = new Termografo();
            $termografos->nombre          = Str::upper($request->nombre);
            $termografos->estado          = $request->estado;
            $termografos->save();

        }

        return back()
            ->with('Guardar-registro', 'ok');
    }







    //EDITAR
    public function Edit($id)
    {
        $termografos = Termografo::find($id);

        return view('Data.Termografos.Editar')
            ->with('termografos', $termografos);
    }





    //UPDATE
    public function Update(Request $request, $id)
    {
        $termografos = Termografo::find($id);

        if($request->nombre != $termografos->nombre || $request->estado != $termografos->estado){

            $termografos->nombre       = Str::upper($request->nombre);
            $termografos->estado       = $request->estado;
            $termografos->save();

            return redirect()->route('data.termografos')
            ->with('Update-registro', 'ok');

        } else {
            return back()
            ->with('Validacion', 'ok');
        }

    }





    //ELIMINAR
    public function Delete($id)
    {
        $termografos = Termografo::find($id);
        $termografos->delete();

        return back()
            ->with('Delete-registro', 'ok');
    }





}
