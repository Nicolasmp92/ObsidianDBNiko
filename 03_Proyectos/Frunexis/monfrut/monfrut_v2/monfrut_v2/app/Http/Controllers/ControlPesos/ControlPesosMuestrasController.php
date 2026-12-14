<?php

namespace App\Http\Controllers\ControlPesos;

use App\Http\Controllers\Controller;
use App\Models\ControlPesos\ControlPeso;
use App\Models\ControlPesos\ControlPesoEmbalaje;
use App\Models\ControlPesos\ControlPesoMuestra;
use Illuminate\Http\Request;
use Illuminate\Support\Str;




class ControlPesosMuestrasController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }




    //GUARDAR
    public function Save(Request $request, $id)
    {

        $controlPesos           = ControlPeso::find($id);
        $embalajeSelect         = ControlPesoEmbalaje::find($request->embalaje_id);


        $pesoBrutoKilos   = $request->peso_bruto_gramos/1000;

        if($request->peso_neto_gramos > 0){
            $pesoNetoKilos    = $request->peso_neto_gramos/1000;
        } else {
            $pesoNetoKilos    = 0;
        }

        if($request->peso_neto_gramos >= $embalajeSelect->peso_std){
            $nota = 1;
        } else {
            $nota = 2;
        }



        $muestras = new ControlPesoMuestra();
        $muestras->fecha                     = $controlPesos->fecha;
        $muestras->turno                     = $controlPesos->turno;
        $muestras->especie                   = $controlPesos->especie;
        $muestras->especie_id                = $controlPesos->especie_id;
        $muestras->exportadora               = $controlPesos->exportadora;
        $muestras->exportadora_id            = $controlPesos->exportadora_id;
        $muestras->planta                    = $controlPesos->planta;

        $muestras->embalaje                  = $embalajeSelect->embalaje;
        $muestras->embalaje_id               = $embalajeSelect->id;
        $muestras->etiqueta                  = $embalajeSelect->etiqueta;
        $muestras->peso_std                  = $embalajeSelect->peso_std;
        $muestras->tara_gramos               = $embalajeSelect->tara_gramos;

        $muestras->hora                      = $request->hora;
        $muestras->peso_neto_gramos          = $request->peso_neto_gramos;
        $muestras->peso_bruto_gramos         = $request->peso_bruto_gramos;
        $muestras->peso_neto_kg              = $pesoNetoKilos;
        $muestras->peso_bruto_kg             = $pesoBrutoKilos;
        $muestras->proceso                   = $request->proceso;
        $muestras->calibre                   = $request->calibre;
        $muestras->numero                    = $embalajeSelect->numero;
        $muestras->nota                      = $nota;
        $muestras->control_peso_id           = $controlPesos->id;
        $muestras->save();

        return response()->json([
            'status'=>200,
        ]);


    }







    //SHOW MUESTRAS
    public function ShowMuestras($id, $num)
    {

        $controlPesos         = ControlPeso::find($id);
        $embalajeSelect       = ControlPesoEmbalaje::find($num);
        $muestrasList         = ControlPesoMuestra::orderBy('id', 'Desc')->where('control_peso_id', $controlPesos->id)->where('embalaje_id', $embalajeSelect->id)->get();

        $muestrasCount        = ControlPesoMuestra::where('control_peso_id', $controlPesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        $muestrasBajoPeso     = ControlPesoMuestra::where('control_peso_id', $controlPesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota', 2)->count();
        $muestrasSobrePeso    = ControlPesoMuestra::where('control_peso_id', $controlPesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota', 1)->count();


        if($muestrasCount > 0){
            $PorcentSobrePeso    = $muestrasSobrePeso*100/$muestrasCount;
            $PorcentBajoPeso     = $muestrasBajoPeso*100/$muestrasCount;
        } else {
            $PorcentSobrePeso    = 0;
            $PorcentBajoPeso     = 0;
        }


        return response()->json([
            'muestrasList'             => $muestrasList,
            'PorcentSobrePeso'         => $PorcentSobrePeso,
            'PorcentBajoPeso'          => $PorcentBajoPeso,
        ]);


    }







    //ELIMINAR
    public function DeleteMuestras($id)
    {

        $muestras               = ControlPesoMuestra::find($id);
        $controlPesos           = ControlPeso::find($muestras->control_peso_id);
        $embalajeSelect         = ControlPesoEmbalaje::where('control_peso_id', $controlPesos->id)->where('id', $muestras->embalaje_id)->first();

        $muestras->delete();


        return response()->json([
            'status'=>200,
        ]);


    }












}
