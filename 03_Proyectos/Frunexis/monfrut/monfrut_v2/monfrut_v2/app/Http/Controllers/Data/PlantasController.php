<?php

namespace App\Http\Controllers\Data;

use App\Http\Controllers\Controller;
use App\Models\Data\Planta;
use Illuminate\Http\Request;
use Illuminate\Support\Str;



class PlantasController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }


    //INDEX PLANTAS
    public function Plantas()
    {
        $plantas = Planta::all()->sortByDesc('id');

        return view('Data.Plantas.Index')
            ->with('plantas', $plantas);
    }





    //GUARDAR PLANTAS
    public function PlantasGuardar(Request $request)
    {
        $plantaExist    = Planta::where('nombre', $request->nombre)->count();

        if($plantaExist > 0){
            return back()
            ->with('Validacion', 'ok');
        } else{

            $plantas = new Planta();
            $plantas->nombre          = Str::upper($request->nombre);
            $plantas->estado          = $request->estado;
            $plantas->save();

        }

        return back()
            ->with('Guardar-registro', 'ok');


    }







    //EDITAR PLANTAS
    public function PlantasEditar($id)
    {
        $plantas = Planta::find($id);

        return view('Data.Plantas.Editar')
            ->with('plantas', $plantas);
    }





    //UPDATE PLANTAS
    public function PlantasUpdate(Request $request, $id)
    {
        $plantas = Planta::find($id);

        if($request->nombre != $plantas->nombre || $request->estado != $plantas->estado){

            $plantas->nombre       = Str::upper($request->nombre);
            $plantas->estado       = $request->estado;
            $plantas->save();

            return redirect()->route('data.plantas')
            ->with('Update-registro', 'ok');

        } else {
            return back()
            ->with('Validacion', 'ok');
        }

    }





    //ELIMINAR PLANTAS
    public function PlantasDelete($id)
    {
        $plantas = Planta::find($id);
        $plantas->delete();

        return back()
            ->with('Delete-registro', 'ok');
    }



}
