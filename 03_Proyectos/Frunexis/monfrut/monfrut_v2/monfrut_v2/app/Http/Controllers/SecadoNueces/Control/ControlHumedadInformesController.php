<?php

namespace App\Http\Controllers\SecadoNueces\Control;

use App\Http\Controllers\Controller;
use App\Models\SecadoNueces\Control\ControlHumedad;
use App\Models\SecadoNueces\Control\ControlHumedadMuestra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ControlHumedadInformesController extends Controller
{





    //INFORME WEB
    public function InformeWeb($id)
    {

        $controles       = ControlHumedad::where('url', $id)->first();
        $muestrasCount   = ControlHumedadMuestra::where('control_id', $controles->id)->count();
        $muestras        = ControlHumedadMuestra::orderBy('id', 'Desc')->where('control_id', $controles->id)->get();

        if(ControlHumedadMuestra::where('control_id', $controles->id)->where('tipo_muestra', 'CASCARA-SEMILLA')->latest()->first()){
            $LastMuestraCS        = ControlHumedadMuestra::where('control_id', $controles->id)->where('tipo_muestra', 'CASCARA-SEMILLA')->latest()->first();
            $HumedadArriba        = $LastMuestraCS->humedad_arriba_cs;
            $HumedadAbajo         = $LastMuestraCS->humedad_abajo_cs;
            $humedadPromedio      = $LastMuestraCS->humedad_promedio_cs;
        } else {
            $HumedadArriba        = NULL;
            $HumedadAbajo         = NULL;
            $humedadPromedio      = NULL;
        }


        if(ControlHumedadMuestra::where('control_id', $controles->id)->where('tipo_muestra', 'SEMILLA')->latest()->first()){
            $LastMuestraSemilla   = ControlHumedadMuestra::where('control_id', $controles->id)->where('tipo_muestra', 'SEMILLA')->latest()->first();
            $HumedadSemilla       = $LastMuestraSemilla->humedad_semilla;
        } else {
            $HumedadSemilla       = NULL;
        }









        return view('SecadoNueces.ControlHumedad.Informes.InformeWeb')
            ->with('controles', $controles)
            ->with('muestras', $muestras)
            ->with('muestrasCount', $muestrasCount)
            //MUESTRAS RESULTADOS
            ->with('HumedadArriba', $HumedadArriba)
            ->with('HumedadAbajo', $HumedadAbajo)
            ->with('humedadPromedio', $humedadPromedio)
            ->with('HumedadSemilla', $HumedadSemilla);

    }

















}
