<?php

namespace App\Http\Controllers\Exportadoras;

use App\Http\Controllers\Controller;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Exportadoras\ExportadoraEspecie;
use App\Models\Exportadoras\ExportadoraVariedad;
use Illuminate\Http\Request;
use Illuminate\Support\Str;




class ExportadorasVariedadesController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }



    //********************************VARIEDADES******************************************* */
    public function Index(Request $request, $id)
    {

        $RequestEspecies      = $request->especie_id;
        $RequestVariedades    = $request->variedad_id;

        $exportadoras        = Exportadora::find($id);
        $variedadesExport    = ExportadoraVariedad::where('exportadora_id', $exportadoras->id)
            ->orderBy('especie_id', 'asc')
            ->Especies($RequestEspecies)
            ->Variedades($RequestVariedades)
            ->paginate(12);

        $especies            = ExportadoraEspecie::where('exportadora_id', $exportadoras->id)->get();


        return view('Exportadoras.Variedades-Calibres.IndexVariedades')
            ->with('exportadoras', $exportadoras)
            ->with('variedadesExport', $variedadesExport)
            ->with('especies', $especies);


    }







    //GUARDAR
    public function Save(Request $request, $id)
    {

        $exportadoras      = Exportadora::find($id);
        $especieFind       = Especie::find($request->especie_id);
        $variedadFind      = Variedad::find($request->variedad_id);

        $variedadExist      = ExportadoraVariedad::where('exportadora_id', $exportadoras->id)->where('especie_id', $especieFind->id)->where('variedad_id', $variedadFind->id)->count();


        if($variedadExist > 0){

            return back()
                ->with('ValidacionVariedad', 'ok');

        } else {

            $variedadesExport = new ExportadoraVariedad();
            $variedadesExport->especie          = $especieFind->nombre;
            $variedadesExport->especie_id       = $especieFind->id;
            $variedadesExport->variedad         = $variedadFind->nombre;
            $variedadesExport->variedad_id      = $variedadFind->id;
            $variedadesExport->exportadora      = $exportadoras->nombre;
            $variedadesExport->exportadora_id   = $exportadoras->id;
            $variedadesExport->estado           = $request->estado;
            $variedadesExport->save();

        }



        return back()
            ->with('Guardar-registro', 'ok');
    }






    //UPDATE ESTADO
    public function Update(Request $request, $id)
    {

        $variedadesExport = ExportadoraVariedad::find($id);
        $variedadesExport->estado       = $request->estado;
        $variedadesExport->save();

        //Calibres
       ExportadoraCalibreVariedad::where('especie_id', $variedadesExport->especie_id)
        ->where('variedad_id', $variedadesExport->variedad_id)
        ->where('exportadora_id', $variedadesExport->exportadora_id)
        ->update([
            "estado"                     => $variedadesExport->estado,
        ]);


        return back()
            ->with('Update-estado', 'ok');
    }




    //DELETE
    public function Delete($id)
    {

        $variedadesExport = ExportadoraVariedad::find($id);

        $registrosCalibres = ExportadoraCalibreVariedad::where('especie_id', $variedadesExport->especie_id)
            ->where('variedad_id', $variedadesExport->variedad_id)
            ->where('exportadora_id', $variedadesExport->exportadora_id)
            ->get();

        foreach($registrosCalibres as $item){
            $findCalibre = ExportadoraCalibreVariedad::find($item->id);
            $findCalibre->delete();
        }


        $variedadesExport->delete();

        return back()
            ->with('Delete-registro', 'ok');
    }








    //********************************CALIBRES POR ESPECIE******************************************* */
    public function CalibresIndex($id, $es, $var)
    {

        $exportadoras        = Exportadora::find($id);
        $especie             = Especie::find($es);
        $variedad            = Variedad::find($var);


        $calibres         = ExportadoraCalibreVariedad::where('exportadora_id', $exportadoras->id)->where('especie_id', $especie->id)->where('variedad_id', $variedad->id)->get();
        $precalibreFind   = ExportadoraCalibreVariedad::where('exportadora_id', $exportadoras->id)->where('especie_id', $especie->id)->where('variedad_id', $variedad->id)->where('precalibre', 1)->count();

        return view('Exportadoras.Variedades-Calibres.IndexCalibres')
            ->with('exportadoras', $exportadoras)
            ->with('especie', $especie)
            ->with('variedad', $variedad)
            ->with('calibres', $calibres)
            ->with('precalibreFind', $precalibreFind);


    }





    //GUARDAR
    public function CalibresSave(Request $request)
    {

        $exportadoras         = Exportadora::find($request->exportadora_id);
        $especie              = Especie::find($request->especie_id);
        $variedad             = Variedad::find($request->variedad_id);

        $calibreExist = ExportadoraCalibreVariedad::where('especie_id', $especie->id)->where('exportadora_id', $exportadoras->id)->where('variedad_id', $variedad->id)->where('nombre', $request->nombre)->count();

        if($request->precalibre == ""){
            $precalibre = 0;
        } else {
            $precalibre = 1;
        }

        if($calibreExist > 0){

            return back()
                ->with('ValidacionUpdate', 'ok');

        }else {

            $calibres  = new ExportadoraCalibreVariedad();
            $calibres->nombre              = Str::upper($request->nombre);
            $calibres->serie               = Str::upper($request->serie);
            $calibres->color               = Str::upper($request->color);
            $calibres->numero_orden        = $request->numero_orden;
            $calibres->rango_min           = $request->rango_min;
            $calibres->rango_max           = $request->rango_max;
            $calibres->tipo_medicion       = $request->tipo_medicion;
            $calibres->especie_id          = $especie->id;
            $calibres->variedad_id         = $variedad->id;
            $calibres->estado              = $request->estado;
            $calibres->exportadora_id      = $exportadoras->id;
            $calibres->precalibre          = $precalibre;
            $calibres->save();



            return back()
                ->with('Guardar-registro', 'ok');

        }


    }






    //UPDATE
    public function CalibresUpdate(Request $request, $id)
    {

        $calibres        = ExportadoraCalibreVariedad::find($id);
        $calibreExist    = ExportadoraCalibreVariedad::where('especie_id', $calibres->especie_id)->where('exportadora_id', $calibres->exportadora_id)->where('variedad_id', $calibres->variedad_id)->where('id', '!=', $calibres->id)->where('nombre', $request->nombre)->count();

        if($request->precalibre == 0){
            $precalibre = 0;
        } else {
            $precalibre = 1;
        }

        $precalibreFind   = ExportadoraCalibreVariedad::where('especie_id', $calibres->especie_id)->where('exportadora_id', $calibres->exportadora_id)->where('variedad_id', $calibres->variedad_id)->where('precalibre', 1)->where('id', '!=', $calibres->id)->count();


        if($calibreExist > 0){

            return back()
                ->with('ValidacionUpdate', 'ok');

        } else {

            if($precalibre == 1 && $precalibreFind > 0){
                return back()
                    ->with('ValidacionUpdate', 'ok');
            } else {

                $calibres->nombre                = Str::upper($request->nombre);
                $calibres->serie                 = Str::upper($request->serie);
                $calibres->color                 = Str::upper($request->color);
                $calibres->numero_orden          = $request->numero_orden;
                $calibres->rango_min             = $request->rango_min;
                $calibres->rango_max             = $request->rango_max;
                $calibres->tipo_medicion         = $request->tipo_medicion;
                $calibres->estado                = $request->estado;
                $calibres->precalibre            = $precalibre;
                $calibres->save();

                return back()
                    ->with('Update-registro', 'ok');

            }



        }







    }









    //DELETE
    public function CalibresDelete($id)
    {
        $calibres = ExportadoraCalibreVariedad::find($id);
        $calibres->delete();

        return back()
            ->with('Delete-registro', 'ok');

    }


}
