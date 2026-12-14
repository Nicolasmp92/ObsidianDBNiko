<?php

namespace App\Http\Controllers\Data;

use App\Http\Controllers\Controller;
use App\Models\Data\Inspector;
use Illuminate\Http\Request;
use Illuminate\Support\Str;




class InspectoresController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }


    //INDEX INSPECTORES
    public function Index()
    {
        $inspectores = Inspector::all()->sortByDesc('id');

        return view('Data.Inspectores.Index')
            ->with('inspectores', $inspectores);
    }





    //GUARDAR INSPECTORES
    public function Save(Request $request)
    {
        $inspectorExist = Inspector::where('nombre', $request->nombre)->count();

        if($inspectorExist > 0){
            return back()
            ->with('Validacion', 'ok');
        } else{

            $inspectores = new Inspector();
            $inspectores->nombre          = Str::upper($request->nombre);
            $inspectores->estado          = $request->estado;
            $inspectores->save();

        }

        return back()
            ->with('Guardar-registro', 'ok');
    }







    //EDITAR INSPECTORES
    public function Edit($id)
    {
        $inspectores = Inspector::find($id);

        return view('Data.Inspectores.Editar')
            ->with('inspectores', $inspectores);
    }





    //UPDATE INSPECTORES
    public function Update(Request $request, $id)
    {
        $inspectores = Inspector::find($id);

        if($request->nombre != $inspectores->nombre || $request->estado != $inspectores->estado){

            $inspectores->nombre       = Str::upper($request->nombre);
            $inspectores->estado       = $request->estado;
            $inspectores->save();

            return redirect()->route('data.inspectores')
            ->with('Update-registro', 'ok');

        } else {
            return back()
            ->with('Validacion', 'ok');
        }

    }





    //ELIMINAR INSPECTORES
    public function Delete($id)
    {
        $inspectores = Inspector::find($id);
        $inspectores->delete();

        return back()
            ->with('Delete-registro', 'ok');
    }




}
