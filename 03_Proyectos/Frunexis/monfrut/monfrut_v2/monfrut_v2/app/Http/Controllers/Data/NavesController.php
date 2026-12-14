<?php

namespace App\Http\Controllers\Data;

use App\Http\Controllers\Controller;
use App\Models\Data\Nave;
use Illuminate\Http\Request;
use Illuminate\Support\Str;




class NavesController extends Controller
{



    public function __construct()
    {
        $this->middleware('auth');
    }





    //INDEX
    public function Index()
    {
        $naves = Nave::all()->sortByDesc('id');

        return view('Data.Naves.Index')
            ->with('naves', $naves);
    }







    //GUARDAR
    public function Save(Request $request)
    {
        $navesExist = Nave::where('nombre', $request->nombre)->count();

        if($navesExist > 0){
            return back()
            ->with('Validacion', 'ok');
        } else{

            $naves = new Nave();
            $naves->nombre          = Str::upper($request->nombre);
            $naves->estado          = $request->estado;
            $naves->save();

        }

        return back()
            ->with('Guardar-registro', 'ok');
    }







    //EDITAR
    public function Edit($id)
    {
        $naves = Nave::find($id);

        return view('Data.Naves.Editar')
            ->with('naves', $naves);

    }





    //UPDATE
    public function Update(Request $request, $id)
    {
        $naves = Nave::find($id);

        if($request->nombre != $naves->nombre || $request->estado != $naves->estado){

            $naves->nombre       = Str::upper($request->nombre);
            $naves->estado       = $request->estado;
            $naves->save();

            return redirect()->route('data.naves')
            ->with('Update-registro', 'ok');

        } else {
            return back()
            ->with('Validacion', 'ok');
        }

    }





    //ELIMINAR
    public function Delete($id)
    {
        $naves = Nave::find($id);
        $naves->delete();

        return back()
            ->with('Delete-registro', 'ok');
    }




}
