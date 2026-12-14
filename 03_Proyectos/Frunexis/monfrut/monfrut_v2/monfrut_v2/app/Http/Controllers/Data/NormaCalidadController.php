<?php

namespace App\Http\Controllers\Data;


use App\Http\Controllers\Controller;
use App\Models\Data\NormaCalidad;
use App\Models\Especies\Especie;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class NormaCalidadController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }


    //INDEX NORMAS DE CALIDAD
    public function Index()
    {

        $normas         = NormaCalidad::orderBy('especie_id', 'asc')->get();
        $especies       = Especie::orderBy('nombre')->where('estado', 'Activo')->get();
        $exportadoras   = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();

        return view('Data.NormaCalidad.Index')
            ->with('normas', $normas)
            ->with('especies', $especies)
            ->with('exportadoras', $exportadoras);

    }


    //GUARDAR NORMA
    public function Save(Request $request)
    {

        // $request->validate([
        //     'documento'   =>"required|mimes:pdf"
        // ]);


        $especie            = Especie::find($request->especie_id);
        $exportadora        = Exportadora::find($request->exportadora_id);

        if(ExportadoraEmbalaje::find($request->embalaje_id)){
            $embalaje           = ExportadoraEmbalaje::find($request->embalaje_id);
            $embalajeName       = $embalaje->embalaje;
            $embalajeId         = $embalaje->id;
        } else {
            $embalajeName       = null;
            $embalajeId         = null;
        }



        $documentoExist = NormaCalidad::where('especie_id', $especie->id)->where('exportadora_id', $exportadora->id)->where('embalaje_id', $embalajeId)->where('nombre', $request->nombre)->count();

        $archivos  = $request->documento;
        $extension = $request->documento->extension();
        $files     = $archivos->storeAs('public/Normas-Calidad', Str::uuid().'-'.$request->nombre.'.'.$extension);

        if($documentoExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else{

            $normas = new NormaCalidad();
            $normas->nombre             = Str::upper($request->nombre);
            $normas->documento          = $files;
            $normas->embalaje           = $embalajeName;
            $normas->embalaje_id        = $embalajeId;
            $normas->especie            = $especie->nombre;
            $normas->especie_id         = $especie->id;
            $normas->exportadora        = $exportadora->nombre;
            $normas->exportadora_id     = $exportadora->id;
            $normas->save();

        }

        return back()
            ->with('Guardar-registro', 'ok');


    }


    //DESCARGAR NORMA
    public function Download(Request $request, $id)
    {

        $normas  = NormaCalidad::find($id);
        return Storage::download($normas->documento);

    }


    //ELIMINAR NORMA
    public function Delete($id)
    {

        $normas  = NormaCalidad::find($id);

        if(Storage::delete($normas->documento)){
            $normas->delete();
        }

        return back()
            ->with('Delete-registro', 'ok');
    }



}
