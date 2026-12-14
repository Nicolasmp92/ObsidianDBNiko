<?php

namespace App\Http\Controllers;

use App\Models\Especies\Especie;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use App\Models\Exportadoras\ExportadoraEspecie;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {

        $this->middleware('auth');
        $this->middleware('sadema');
        $this->middleware('operarios');
        $this->middleware('hidrocooler');
        $this->middleware('aplicadores');
        $this->middleware('asesores');

    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

        // $embalajes = ExportadoraEmbalaje::all();

        // foreach($embalajes as $item){
        //     $find = ExportadoraEmbalaje::find($item->id);
        //     $especie = Especie::find($item->especie_id);
        //     $exportadora = Exportadora::find($item->exportadora_id);

        //     $find->especie     = $especie->nombre;
        //     $find->exportadora = $exportadora->nombre;
        //     $find->save();
        // }

        //ACTUALIZAR MODULO ESPECIES/CALIBRES POR EXPORTADORA
        // $especiesExportadora    = ExportadoraCalibreEspecie::groupBy('especie_id', 'exportadora_id')
        //     ->select([
        //         'especie_id', 'exportadora_id'
        //     ])
        //     ->orderBy('exportadora_id', 'asc')
        //     ->get();


        // foreach($especiesExportadora as $item){

        //     $especieFind         = Especie::find($item->especie_id);
        //     $exportadoraFind     = Exportadora::find($item->exportadora_id);

        //     $registros = new ExportadoraEspecie();
        //     $registros->especie         = $especieFind->nombre;
        //     $registros->especie_id      = $especieFind->id;
        //     $registros->exportadora     = $exportadoraFind->nombre;
        //     $registros->exportadora_id  = $exportadoraFind->id;
        //     $registros->estado          = 'Activo';
        //     $registros->save();

        // }


        return view('home');

    }



}
