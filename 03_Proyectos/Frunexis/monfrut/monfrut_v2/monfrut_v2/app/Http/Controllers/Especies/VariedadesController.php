<?php



namespace App\Http\Controllers\Especies;


use App\Http\Controllers\Controller;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Productores\ProductorEspecieVariedad;
use Illuminate\Http\Request;
use Illuminate\Support\Str;





class VariedadesController extends Controller
{

    public function __construct()
    {

        $this->middleware('auth');

    }





    //INDEX VARIEDADES
    public function Index($id)
    {

        $especies      = Especie::find($id);
        $variedades    = Variedad::where('especie_id', $especies->id)->get();


        return view('Especies.Variedades.Index')
            ->with('especies', $especies)
            ->with('variedades', $variedades);

    }






    //GUARDAR VARIEDADES
    public function Save(Request $request, $id)
    {

        $especies      = Especie::find($id);
        $variedadExist = Variedad::where('nombre', $request->nombre)->where('especie_id', $especies->id)->count();

        if($variedadExist > 0){
            return back()
            ->with('Validacion', 'ok');

        } else{

            $variedades = new Variedad();
            $variedades->familia         = $especies->familia;
            $variedades->nombre          = Str::upper($request->nombre);
            $variedades->estado          = $request->estado;
            $variedades->especie_id      = $especies->id;
            $variedades->save();

        }



        return back()
            ->with('Guardar-registro', 'ok');

    }






    //EDITAR VARIEDADES
    public function Edit($id)
    {

        $variedades = Variedad::find($id);

        return view('Especies.Variedades.Editar')
            ->with('variedades', $variedades);

    }






    //UPDATE VARIEDADES
    public function Update(Request $request, $id)
    {

        $variedades = Variedad::find($id);
        $especies   = Especie::find($variedades->especie_id);


        if($request->nombre != $variedades->nombre || $request->estado != $variedades->estado){


            $variedades->nombre       = Str::upper($request->nombre);
            $variedades->estado       = $request->estado;
            $variedades->save();


            return redirect()->route('especies.variedades', $variedades->especie_id)
                ->with('Update-registro', 'ok');



        } else {
            return back()
            ->with('Validacion', 'ok');

        }



    }











    //ELIMINAR VARIEDADES
    public function Delete($id)
    {

        $variedades = Variedad::find($id);
        $variedades->delete();


        return back()
            ->with('Delete-registro', 'ok');

    }





}

