<?php

namespace App\Http\Controllers\DinamicSelect;

use App\Http\Controllers\Controller;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use Illuminate\Http\Request;

class SelectCalibresRedondasController extends Controller
{



    public function FrutasRedondas($exp, $esp, $vari, $cal)
    {

        $exportadora     = Exportadora::find($exp);
        $especie         = Especie::find($esp);
        $variedad        = Variedad::find($vari);


        //Calibres
        $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $exportadora)->where('especie_id', $especie)->where('variedad_id', $variedad)->where('estado', 'Activo')->count();
        if($CalibresVariedad > 0){
            $calibreFind           = ExportadoraCalibreVariedad::find($cal);
        } else {
            $calibreFind           = ExportadoraCalibreEspecie::find($cal);
        }


        return response()->json([
            'calibreFind'        => $calibreFind,
        ]);




    }


}
