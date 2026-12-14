<?php

namespace App\Http\Controllers\Exportadoras;

use App\Http\Controllers\Controller;
use App\Models\Especies\Especie;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraEspecie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExportadorasEspeciesController extends Controller
{

    public function __construct()
    {

        $this->middleware('auth');

    }



    //********************************ESPECIES******************************************* */
    public function Index(Request $request, $id)
    {

        $RequestEspecies = $request->especie_id;

        $exportadoras      = Exportadora::find($id);

        $especiesExport    = ExportadoraEspecie::where('exportadora_id', $exportadoras->id)
            ->Especies($RequestEspecies)
            ->orderBy('especie_id', 'asc')
            ->paginate(12);

        $especies          = Especie::orderBy('nombre')->where('estado', 'Activo')->get();


        return view('Exportadoras.Especies-Calibres.IndexEspecie')
            ->with('exportadoras', $exportadoras)
            ->with('especiesExport', $especiesExport)
            ->with('especies', $especies);


    }





    //GUARDAR
    public function Save(Request $request, $id)
    {

        $exportadoras      = Exportadora::find($id);
        $especieFind       = Especie::find($request->especie_id);
        $especieExist      = ExportadoraEspecie::where('exportadora_id', $exportadoras->id)->where('especie_id', $especieFind->id)->count();


        if($especieExist > 0){

            return back()
                ->with('ValidacionEspecie', 'ok');

        } else {

            $especiesExport = new ExportadoraEspecie();
            $especiesExport->especie          = $especieFind->nombre;
            $especiesExport->especie_id       = $especieFind->id;
            $especiesExport->exportadora      = $exportadoras->nombre;
            $especiesExport->exportadora_id   = $exportadoras->id;
            $especiesExport->estado           = $request->estado;
            $especiesExport->save();

        }



        return back()
            ->with('Guardar-registro', 'ok');
    }





    //UPDATE ESTADO
    public function Update(Request $request, $id)
    {

        $especiesExport = ExportadoraEspecie::find($id);
        $especiesExport->estado       = $request->estado;
        $especiesExport->save();

        //Calibres
       ExportadoraCalibreEspecie::where('especie_id', $especiesExport->especie_id)
        ->where('exportadora_id', $especiesExport->exportadora_id)
        ->update([
            "estado"                     => $especiesExport->estado,
        ]);



        return back()
            ->with('Update-estado', 'ok');
    }




    //DELETE
    public function Delete($id)
    {

        $especiesExport = ExportadoraEspecie::find($id);

        $registrosCalibres = ExportadoraCalibreEspecie::where('especie_id', $especiesExport->especie_id)
            ->where('exportadora_id', $especiesExport->exportadora_id)
            ->get();

        foreach($registrosCalibres as $item){
            $findCalibre = ExportadoraCalibreEspecie::find($item->id);
            $findCalibre->delete();
        }




        $especiesExport->delete();

        return back()
            ->with('Delete-registro', 'ok');
    }








    //********************************CALIBRES POR ESPECIE******************************************* */
    public function CalibresIndex($id, $es)
    {

        $exportadoras      = Exportadora::find($id);
        $especiesExport    = ExportadoraEspecie::find($es);


        $calibres         = ExportadoraCalibreEspecie::where('exportadora_id', $exportadoras->id)->where('especie_id', $especiesExport->especie_id)->get();
        $precalibreFind   = ExportadoraCalibreEspecie::where('exportadora_id', $exportadoras->id)->where('especie_id', $especiesExport->especie_id)->where('precalibre', 1)->count();

        return view('Exportadoras.Especies-Calibres.IndexCalibres')
            ->with('exportadoras', $exportadoras)
            ->with('especiesExport', $especiesExport)
            ->with('calibres', $calibres)
            ->with('precalibreFind', $precalibreFind);

    }





    //GUARDAR
    public function CalibresSave(Request $request)
    {

        $exportadoras         = Exportadora::find($request->exportadora_id);
        $especiesExport       = ExportadoraEspecie::find($request->especie_id);

        $calibreExist = ExportadoraCalibreEspecie::where('especie_id', $especiesExport->especie_id)->where('exportadora_id', $exportadoras->id)->where('nombre', $request->nombre)->count();

        if($request->precalibre == ""){
            $precalibre = 0;
        } else {
            $precalibre = 1;
        }

        if($calibreExist > 0){

            return back()
                ->with('ValidacionUpdate', 'ok');

        }else {

            $calibres  = new ExportadoraCalibreEspecie();
            $calibres->nombre              = Str::upper($request->nombre);
            $calibres->serie               = Str::upper($request->serie);
            $calibres->color               = Str::upper($request->color);
            $calibres->numero_orden        = $request->numero_orden;
            $calibres->rango_min           = $request->rango_min;
            $calibres->rango_max           = $request->rango_max;
            $calibres->tipo_medicion       = $request->tipo_medicion;
            $calibres->especie_id          = $especiesExport->especie_id;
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

        $calibres        = ExportadoraCalibreEspecie::find($id);
        $calibreExist    = ExportadoraCalibreEspecie::where('especie_id', $calibres->especie_id)->where('exportadora_id', $calibres->exportadora_id)->where('id', '!=', $calibres->id)->where('nombre', $request->nombre)->count();

        if($request->precalibre == 0){
            $precalibre = 0;
        } else {
            $precalibre = 1;
        }

        $precalibreFind   = ExportadoraCalibreEspecie::where('exportadora_id', $calibres->exportadora_id)->where('especie_id', $calibres->especie_id)->where('precalibre', 1)->where('id', '!=', $calibres->id)->count();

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

        $calibres = ExportadoraEspecie::find($id);
        $calibres->delete();

        return back()
            ->with('Delete-registro', 'ok');

    }














}
