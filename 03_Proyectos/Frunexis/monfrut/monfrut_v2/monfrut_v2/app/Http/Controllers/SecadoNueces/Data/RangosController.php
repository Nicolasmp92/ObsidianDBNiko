<?php

namespace App\Http\Controllers\SecadoNueces\Data;

use App\Http\Controllers\Controller;
use App\Models\SecadoNueces\Data\DataRango;
use Illuminate\Http\Request;

class RangosController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }



    //INDEX
    public function Index()
    {

        $muestras = DataRango::orderBy('tipo_medicion')->get();


        return view('SecadoNueces.Rangos.Index')
            ->with('muestras', $muestras);

    }






    //GUARDAR
    public function Save(Request $request)
    {

        $validateCalificacion = DataRango::where('tipo_secador', $request->tipo_secador)->where('tipo_medicion', $request->tipo_medicion)->where('calificacion', $request->calificacion)->count();

        //Rangos
        $rangoMinData   = DataRango::where('tipo_secador', $request->tipo_secador)->where('tipo_medicion', $request->tipo_medicion)->min('rango_min');
        $rangoMaxData   = DataRango::where('tipo_secador', $request->tipo_secador)->where('tipo_medicion', $request->tipo_medicion)->max('rango_max');



        if($validateCalificacion > 0){

            return back()
                ->with('validateCalificacion', 'ok');

        } else if($request->rango_min >= $rangoMinData && $request->rango_min <= $rangoMaxData){
            return back()
                ->with('sumaValidateRangos', 'ok');

        } else if($request->rango_max >= $rangoMinData && $request->rango_max <= $rangoMaxData){

            return back()
                ->with('sumaValidateRangos', 'ok');

        } else {

            $muestras = new DataRango();
            $muestras->tipo_secador         = $request->tipo_secador;
            $muestras->tipo_medicion        = $request->tipo_medicion;
            $muestras->rango_min            = $request->rango_min;
            $muestras->rango_max            = $request->rango_max;
            $muestras->calificacion         = $request->calificacion;
            $muestras->color                = $request->color;
            $muestras->estado               = $request->estado;
            $muestras->save();


            return back()
                ->with('Guardar-registro', 'ok');

        }





    }




    //EDITAR
    public function Edit($id)
    {

        $muestras = DataRango::find($id);


        return view('SecadoNueces.Rangos.Editar')
            ->with('muestras', $muestras);

    }




    //UPDATE
    public function Update(Request $request, $id)
    {

        $muestras = DataRango::find($id);


        $validateCalificacion = DataRango::where('tipo_secador', $request->tipo_secador)->where('tipo_medicion', $request->tipo_medicion)->where('calificacion', $request->calificacion)->where('id', '!=', $muestras->id)->count();

        //Rangos
        $rangoMinData   = DataRango::where('tipo_secador', $request->tipo_secador)->where('tipo_medicion', $request->tipo_medicion)->where('calificacion', $request->calificacion)->where('id', '!=', $muestras->id)->min('rango_min');
        $rangoMaxData   = DataRango::where('tipo_secador', $request->tipo_secador)->where('tipo_medicion', $request->tipo_medicion)->where('calificacion', $request->calificacion)->where('id', '!=', $muestras->id)->max('rango_max');




        if($validateCalificacion > 0){

            return back()
                ->with('validateCalificacion', 'ok');

        } else if($request->rango_min >= $rangoMinData && $request->rango_min <= $rangoMaxData){
            return back()
                ->with('sumaValidateRangos', 'ok');

        } else if($request->rango_max >= $rangoMinData && $request->rango_max <= $rangoMaxData){

            return back()
                ->with('sumaValidateRangos', 'ok');

        } else {

            $muestras->tipo_secador         = $request->tipo_secador;
            $muestras->tipo_medicion        = $request->tipo_medicion;
            $muestras->rango_min            = $request->rango_min;
            $muestras->rango_max            = $request->rango_max;
            $muestras->calificacion         = $request->calificacion;
            $muestras->color                = $request->color;
            $muestras->estado               = $request->estado;
            $muestras->save();


            return redirect()->route('secadoNueces.data.rangos.index')
                ->with('Update-registro', 'ok');

        }



    }





    //DELETE
    public function Delete($id)
    {

        $muestras = DataRango::find($id);
        $muestras->delete();


        return back()
            ->with('Delete-registro', 'ok');

    }








}
