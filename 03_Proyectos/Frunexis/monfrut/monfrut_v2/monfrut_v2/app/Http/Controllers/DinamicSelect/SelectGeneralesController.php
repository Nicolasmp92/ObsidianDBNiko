<?php

namespace App\Http\Controllers\DinamicSelect;

use App\Http\Controllers\Controller;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Exportadoras\ExportadoraEmail;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use App\Models\Exportadoras\ExportadoraVariedad;
use Illuminate\Http\Request;

class SelectGeneralesController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }



    //VARIEDADES
    public function Variedades($id)
    {

        $especie      = Especie::find($id);
        $variedades   = Variedad::where('especie_id', $especie->id)->get();

        return response()->json($variedades);

    }




    //ESPECIES EXPORTADORAS
    public function EspeciesExportadoraConsolidados($id)
    {

        $especie        = Especie::find($id);

        $exportadoras   = ExportadoraEmbalaje::groupBy('exportadora_id', 'exportadora')->where('especie_id', $especie->id)->select(['exportadora_id', 'exportadora'])->get();


        return response()->json($exportadoras);


    }




    //VARIEDADES EXPORTADORAS CONSOLIDADOS
    public function VariedadExportadoraConsolidados($Exp, $id)
    {

        $exportadora   = Exportadora::find($Exp);
        $especie       = Especie::find($id);


        $variedadExportadora      = ExportadoraVariedad::where('especie_id', $especie->id)->where('exportadora_id', $exportadora->id)->get();
        $variedadExportadoraCount = ExportadoraVariedad::where('especie_id', $especie->id)->where('exportadora_id', $exportadora->id)->count();


        return response()->json([
            'variedadExportadora'       => $variedadExportadora,
            'variedadExportadoraCount'  => $variedadExportadoraCount,
        ]);

    }






}
