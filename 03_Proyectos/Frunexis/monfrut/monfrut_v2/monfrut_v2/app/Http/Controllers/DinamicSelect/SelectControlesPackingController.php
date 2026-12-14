<?php

namespace App\Http\Controllers\DinamicSelect;

use App\Http\Controllers\Controller;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraEmail;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Http\Request;

class SelectControlesPackingController extends Controller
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




       //EXPORTADORA CSG
       public function ExportadoraCSG($exp)
       {

           $exportadora      = Exportadora::find($exp);
           $csgData          = ProductorCampo::where('exportadora_id', $exportadora->id)->where('estado', 'Activo')->get();

           return response()->json([
               'csgData'        => $csgData,
           ]);


       }



       //DATOS POR CSG
       public function CSGData($csg)
       {

            $csgFind            = ProductorCampo::find($csg);
            $productorFind      = Productor::find($csgFind->productor_id);


            return response()->json([
                'csgFind'            => $csgFind,
                'productorFind'      => $productorFind,
            ]);


       }



       //Exportadora Embalaje
       public function ExportadoraEmbalaje($exp, $esp)
       {

            $exportadora = Exportadora::find($exp);
            $especie     = Especie::find($esp);

            $embalajes   = ExportadoraEmbalaje::where('exportadora_id', $exportadora->id)->where('especie_id', $especie->id)->get();

            return response()->json([
                'embalajes'            => $embalajes,
            ]);


       }




       //Embalaje Etiqueta
       public function EmbalajeEtiqueta($id)
       {

            $etiqueta = ExportadoraEmbalaje::find($id);

            return response()->json([
                'etiqueta'            => $etiqueta,
            ]);

       }










}
