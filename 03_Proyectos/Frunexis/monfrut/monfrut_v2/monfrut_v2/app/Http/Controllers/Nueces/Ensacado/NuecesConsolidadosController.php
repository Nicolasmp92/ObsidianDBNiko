<?php

namespace App\Http\Controllers\Nueces\Ensacado;

use App\Http\Controllers\Controller;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Nueces\Ensacado\NuecesEnsacadoDescarte;
use App\Models\Nueces\Ensacado\NuecesEnsacadoMuestra;
use App\Models\Productores\Productor;
use App\Models\Temporadas\RangosTemporada;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;

class NuecesConsolidadosController extends Controller
{





    public function Resumen(Request $request)
    {
        $exportadora = Exportadora::find($request->exportadora_id);
        $especie     = Especie::find($request->especie_id);


        $temporadasList  = RangosTemporada::orderBy('id', 'desc')->get();
        $exportadoras    = Exportadora::orderBy('nombre')->get();
        $productores     = Productor::orderBy('razon_social')->get();
        $variedades      = Variedad::orderBy('nombre')->where('especie_id', $especie->id)->where('familia', 'DAGEN')->where('estado', 'Activo')->get();



        if($request->temporada == ""){
            $temporada          = UsoTemporada::find(1);
            $temporadaName      = $temporada->temporada;
        } else{
            $temporada          = RangosTemporada::find($request->temporada);
            $temporadaName      = $temporada->temporada;
        }

        //Busqueda Fechas
        if($request->start_date == ""){
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;
          } else{
            $fromDate           = $request->start_date;
            $toDate             = $request->end_date;
          }



          //Request
          $RequestProductores         = $request->productor_id;
          $RequestCSG                 = $request->csg;
          $RequestVariedades          = $request->variedad_id;
          $RequestProcesos            = $request->proceso;



        //Procesos
        $procesosMuestras  = NuecesEnsacadoMuestra::whereBetween('fecha_proceso', [$fromDate, $toDate])->where('temporada', $temporadaName)
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Proceso($RequestProcesos)
            ->Variedad($RequestVariedades)
            ->orderBy('fecha_proceso', 'Desc')
            ->get();






        return view('Nueces.Ensacado.Consolidados.ResumenProceso')
          ->with('temporadasList', $temporadasList)
          ->with('exportadoras', $exportadoras)
          ->with('productores', $productores)
          ->with('variedades', $variedades)
          ->with('temporadaName', $temporadaName)
          ->with('procesosMuestras', $procesosMuestras)
          ->with('especie', $especie)
          ->with('exportadora', $exportadora);
    }




        //CONSOLIDADO DESCARTE
        public function Descartes(Request $request)
        {


            $exportadora = Exportadora::find($request->exportadora_id);
            $especie     = Especie::find($request->especie_id);


            $temporadasList  = RangosTemporada::orderBy('id', 'desc')->get();
            $exportadoras    = Exportadora::orderBy('nombre')->get();
            $productores     = Productor::orderBy('razon_social')->get();
            $variedades      = Variedad::orderBy('nombre')->where('especie_id', $especie->id)->where('familia', 'DAGEN')->where('estado', 'Activo')->get();



            if($request->temporada == ""){
                $temporada          = UsoTemporada::find(1);
                $temporadaName      = $temporada->temporada;
            } else{
                $temporada          = RangosTemporada::find($request->temporada);
                $temporadaName      = $temporada->temporada;
            }

            //Busqueda Fechas
            if($request->start_date == ""){
                $fromDate           = $temporada->fecha_inicio;
                $toDate             = $temporada->fecha_termino;
            } else{
                $fromDate           = $request->start_date;
                $toDate             = $request->end_date;
            }



            //Request
            $RequestProductores         = $request->productor_id;
            $RequestCSG                 = $request->csg;
            $RequestVariedades          = $request->variedad_id;
            $RequestProcesos            = $request->proceso;





            //Procesos
            $descarteMuestras  = NuecesEnsacadoDescarte::whereBetween('fecha_proceso', [$fromDate, $toDate])->where('temporada', $temporadaName)
                ->where('exportadora_id', $exportadora->id)
                ->where('especie_id', $especie->id)
                ->Productores($RequestProductores)
                ->CSG($RequestCSG)
                ->Proceso($RequestProcesos)
                ->Variedad($RequestVariedades)
                ->orderBy('fecha_proceso', 'Desc')
                ->get();



            return view('Nueces.Ensacado.Consolidados.DescarteProceso')
                ->with('temporadasList', $temporadasList)
                ->with('exportadora', $exportadora)
                ->with('productores', $productores)
                ->with('variedades', $variedades)
                ->with('especie', $especie)
                ->with('exportadoras', $exportadoras)
                ->with('temporadaName', $temporadaName)
                ->with('descarteMuestras', $descarteMuestras);


        }
}
