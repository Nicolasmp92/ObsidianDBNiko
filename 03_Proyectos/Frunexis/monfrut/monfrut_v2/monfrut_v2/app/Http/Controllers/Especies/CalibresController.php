<?php



namespace App\Http\Controllers\Especies;



use App\Http\Controllers\Controller;
use App\Models\Especies\Calibre;
use App\Models\Especies\Especie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;







class CalibresController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }





    //INDEX CALIBRES
    public function Index($id)
    {

        $especies      = Especie::find($id);
        $calibres      = Calibre::where('especie_id', $especies->id)->get();


        return view('Especies.Calibres.Index')
            ->with('especies', $especies)
            ->with('calibres', $calibres);

    }







    //GUARDAR CALIBRES
    public function Save(Request $request, $id)
    {

        $especies         = Especie::find($id);
        $calibresExist    = Calibre::where('nombre', $request->nombre)->where('especie_id', $especies->id)->count();


        if($calibresExist > 0){
            return back()
            ->with('Validacion', 'ok');

        } else{



            $calibres = new Calibre();
            $calibres->nombre             = Str::upper($request->nombre);
            $calibres->serie              = Str::upper($request->serie);
            $calibres->color              = $request->color;
            $calibres->rango_min          = $request->rango_min;
            $calibres->rango_max          = $request->rango_max;
            $calibres->numero_orden       = $request->numero_orden;
            $calibres->tipo_medicion      = $request->tipo_medicion;
            $calibres->estado             = $request->estado;
            $calibres->especie_id         = $especies->id;
            $calibres->save();


        }



        return back()
            ->with('Guardar-registro', 'ok');

    }




    // //EDITAR CALIBRES
    public function Edit($id)
    {

        $calibres = Calibre::find($id);


        return view('Especies.Calibres.Editar')
            ->with('calibres', $calibres);

    }







    // //UPDATE CALIBRES
    public function Update(Request $request, $id)
    {

        $calibres    = Calibre::find($id);
        $especies    = Especie::find($calibres->especie_id);


        $calibresExist    = Calibre::where('nombre', $request->nombre)->where('especie_id', $especies->id)->where('id', '!=', $calibres->id)->count();


        if($calibresExist > 0){
            return back()
            ->with('Validacion', 'ok');

        } else{



            $calibres->nombre             = Str::upper($request->nombre);
            $calibres->serie              = $request->serie;
            $calibres->color              = $request->color;
            $calibres->rango_min          = $request->rango_min;
            $calibres->rango_max          = $request->rango_max;
            $calibres->numero_orden       = $request->numero_orden;
            $calibres->tipo_medicion      = $request->tipo_medicion;
            $calibres->estado             = $request->estado;
            $calibres->save();


            return redirect()->route('especies.calibres', $calibres->especie_id)
               ->with('Update-registro', 'ok');


        }



    }





    // //ELIMINAR CALIBRES
    public function Delete($id)
    {

        $calibres = Calibre::find($id);
        $calibres->delete();


        return back()
            ->with('Delete-registro', 'ok');

    }





}

