<?php

namespace App\Http\Controllers\Extras;

use App\Http\Controllers\Controller;
use App\Models\Especies\Especie;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use App\Models\Productores\ProductorCampo;
use Illuminate\Http\Request;

class SelectInspeccionesController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }



    //EMBALAJES EXPORTADORA ESPECIE
    public function Embalajes($exp, $esp)
    {

        $exportadora      = Exportadora::find($exp);
        $especie          = Especie::find($esp);

        $embalajes       = ExportadoraEmbalaje::where('exportadora_id', $exportadora->id)->where('especie_id', $especie->id)->where('estado', 'Activo')->get();



        return response()->json($embalajes);

    }













}
