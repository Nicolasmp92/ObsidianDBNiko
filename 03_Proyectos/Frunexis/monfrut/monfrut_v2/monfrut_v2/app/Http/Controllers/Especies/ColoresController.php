<?php



namespace App\Http\Controllers\Especies;


use App\Http\Controllers\Controller;
use App\Models\Especies\Color;
use App\Models\Especies\Especie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;




class ColoresController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }




    //INDEX COLORES
    public function Index($id)
    {

        $especies      = Especie::find($id);
        $colores       = Color::where('especie_id', $especies->id)->get();


        return view('Especies.Colores.Index')
            ->with('especies', $especies)
            ->with('colores', $colores);

    }







    //GUARDAR
    public function Save(Request $request, $id)
    {

        $especies         = Especie::find($id);
        $coloresExist     = Color::where('nombre', $request->nombre)->where('especie_id', $especies->id)->count();


        if($coloresExist > 0){

            return back()
            ->with('Validacion', 'ok');

        } else{


            $colores = new Color();
            $colores->nombre             = Str::upper($request->nombre);
            $colores->numero_color       = $request->numero_color;
            $colores->estado             = $request->estado;
            $colores->especie_id         = $especies->id;
            $colores->save();


        }


        return back()
            ->with('Guardar-registro', 'ok');

    }





    //EDITAR
    public function Edit($id)
    {
        $colores = Color::find($id);

        return view('Especies.Colores.Editar')
            ->with('colores', $colores);
    }










    //UPDATE

    public function Update(Request $request, $id)
    {

        $colores    = Color::find($id);
        $especies   = Especie::find($colores->especie_id);

        $coloresExist     = Color::where('nombre', $request->nombre)->where('especie_id', $especies->id)->where('id', '!=', $colores->id)->count();


        if($coloresExist > 0){

            return back()
            ->with('Validacion', 'ok');

        } else{


            $colores->nombre             = Str::upper($request->nombre);
            $colores->numero_color       = $request->numero_color;
            $colores->estado             = $request->estado;
            $colores->save();



            return redirect()->route('especies.colores', $colores->especie_id)
                ->with('Update-registro', 'ok');


        }



    }





    //ELIMINAR

    public function Delete($id)
    {

        $colores = Color::find($id);
        $colores->delete();

        return back()
            ->with('Delete-registro', 'ok');

    }







}

