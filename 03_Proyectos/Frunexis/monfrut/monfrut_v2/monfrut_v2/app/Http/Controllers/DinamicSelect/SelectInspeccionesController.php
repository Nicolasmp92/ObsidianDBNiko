<?php

namespace App\Http\Controllers\DinamicSelect;

use App\Http\Controllers\Controller;
use App\Models\Aplicadores\Pozos\Pozo;
use App\Models\Aplicadores\Productos\ProductoEspecie;
use App\Models\Data\PuertoDestino;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Productores\ProductorEspecieVariedad;
use App\Models\Sadema\ControlPreFrio\PreFrio;
use App\Models\Sadema\ControlPreFrio\PreFrioMuestras;
use Illuminate\Http\Request;

class SelectInspeccionesController extends Controller
{



    public function __construct()
    {

        $this->middleware('auth');

    }




    //BUSCAR CAMPO, PRODUCTOR VARIEDADES POR CSG Y PRODUCTOR
    public function CSGData($id, $especie)
    {


        $csgId            = ProductorCampo::find($id);
        $Productor        = Productor::find($csgId->productor_id);
        $especies         = Especie::find($especie);
        $variedades       = ProductorEspecieVariedad::where('productor_id', $Productor->id)->where('especie_id',  $especies->id)->get();

        return response()->json([
            'csgId'        => $csgId,
            'Productor'    => $Productor,
            'variedades'   => $variedades,
        ]);


    }





    //EXPORTADORA - CSG
    public function ExportadoraCSG($id)
    {

        $exportadoras   = Exportadora::find($id);
        $csgId          = ProductorCampo::where('exportadora_id', $exportadoras->id)->where('estado', 'Activo')->get();


        return response()->json($csgId);

    }







    //************************FILTROS DE BUSQUEDA***************************** */
    //Productor Campo
     public function ProductorCampoFilter($id)
     {
         $productores     = Productor::find($id);
         $campos          = ProductorCampo::where('productor_id', $productores->id)->where('estado', 'Activo')->get();

         return response()->json($campos);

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

        $embalajeFind = ExportadoraEmbalaje::find($id);

        return response()->json([
            'embalajeFind'            => $embalajeFind,
        ]);

    }



    //PUERTOS DESTINOS
    public function PuertosDestinos($id)
    {
        $puertosDestinos = PuertoDestino::where('destino', $id)->where('estado', 'Activo')->get();

        return response()->json($puertosDestinos);
    }



    //PRE COSECHAS CALIBRE
    public function PreCosechasCalibre($esp, $vari, $exp, $peso)
    {

        //Calibres
        $CalibresVariedad       = ExportadoraCalibreVariedad::where('exportadora_id', $exp)->where('especie_id', $esp)->where('variedad_id', $vari)->where('estado', 'Activo')->count();

        if($CalibresVariedad > 0){
            $calibreFind        = ExportadoraCalibreVariedad::where('exportadora_id', $exp)->where('especie_id', $esp)->where('variedad_id', $vari)->where('estado', 'Activo')->where('rango_min', '<=', $peso)->where('rango_max', '>=', $peso)->first();
            $calibreName        = $calibreFind->nombre;
        } else {
            $calibreFind        = ExportadoraCalibreEspecie::where('exportadora_id', $exp)->where('especie_id', $esp)->where('estado', 'Activo')->where('rango_min', '<=', $peso)->where('rango_max', '>=', $peso)->first();
            $calibreName        = $calibreFind->nombre;
        }

        $calibres               = ExportadoraCalibreEspecie::where('exportadora_id', $exp)->where('especie_id', $esp)->where('estado', 'Activo')->get();


        return response()->json([
            'calibreFind'            => $calibreFind,
            'calibreName'            => $calibreName,
            'calibres'               => $calibres,
        ]);



    }










    //SADEMA MUESTRAS PRE FRIO
    public function OrientacionMuestrasPreFrio($id, $orie)
    {

        $preFrios          = PreFrio::find($id);

        if(PreFrioMuestras::where('registro_id', $preFrios->id)->where('orientacion', $orie)->where('tipo_transito', 1)->latest()->first()){
            $ultimaMuestra     = PreFrioMuestras::where('registro_id', $preFrios->id)->where('orientacion', $orie)->where('tipo_transito', 1)->latest()->first();
            $ultimaPosicion    = $ultimaMuestra->posicion;
            $nuevaPosicion     = $ultimaPosicion+1;

        } else {
            $nuevaPosicion     = 1;
        }


        return response()->json([
            'nuevaPosicion'            => $nuevaPosicion,
        ]);


    }









    //APLICADORES - BUESCAR POZO
    public function BuscarPozos($id)
    {

        $pozos          = Pozo::find($id);

        return response()->json([
            'pozos'            => $pozos,
        ]);


    }



    //APLICADORES - PRODUCTOS ESPECIES
    public function ProductosEspecies($esp)
    {

        $productos = ProductoEspecie::where('especie_id', $esp)->where('estado', 'Activo')->get();

        return response()->json($productos);

    }





    //APLICADORES PRODUCTO DATA
    public function ProductoData($id)
    {

        $productos = ProductoEspecie::find($id);


        return response()->json([
            'productos'            => $productos,
        ]);


    }












}
