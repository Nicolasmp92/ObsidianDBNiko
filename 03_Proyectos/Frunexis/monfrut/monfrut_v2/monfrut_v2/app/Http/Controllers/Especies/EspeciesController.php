<?php

namespace App\Http\Controllers\Especies;


use App\Http\Controllers\Controller;
use App\Models\Especies\Especie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;






class EspeciesController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');
    }




    //INDEX ESPECIES
    public function Index(Request $request)
    {


        $RequestEspecies = $request->especie_id;

        $especies      = Especie::orderBy('id', 'asc')
            ->Especies($RequestEspecies)
            ->paginate(8);

        $especiesList          = Especie::orderBy('nombre')->get();

        return view('Especies.Index')
            ->with('especies', $especies)
            ->with('especiesList', $especiesList);

    }











    //GUARDAR ESPECIES
    public function Save(Request $request)
    {

        $especieExist    = Especie::where('nombre', $request->nombre)->count();
        $countEspecies   = Especie::count();

        $ultimoNum    = Especie::latest()->first();



        if($especieExist > 0){

            return back()
                ->with('Validacion', 'ok');


        } else{

            if($countEspecies >= 30){

            return back()
                ->with('ValidacionEspecies', 'ok');

            } else{

                $especies = new Especie();
                $especies->familia        = Str::upper($request->familia);
                $especies->nombre         = Str::upper($request->nombre);
                $especies->estado         = $request->estado;
                $especies->save();

            }

        }


        return back()
            ->with('Guardar-registro', 'ok');

    }













    //UPDATE ESPECIES
    public function Update(Request $request, $id)
    {

        $especieExist   = Especie::where('nombre', $request->nombre)->count();
        $especies       = Especie::find($id);


        $especies->nombre         =  Str::upper($request->nombre);
        $especies->familia        = Str::upper($request->familia);
        $especies->estado         = $request->estado;
        $especies->save();


        return back()
        ->with('Guardar-registro', 'ok');



    }











    //ELIMINAR ESPECIE
    public function Delete($id)
    {

        $especies = Especie::find($id);
        $especies->delete();


        return back()
            ->with('Delete-registro', 'ok');

    }





}

