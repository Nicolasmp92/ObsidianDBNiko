<?php

namespace App\Http\Controllers\ControlesPacking;

use App\Exports\ControlesPacking\ProductoTerminadoExport;
use App\Http\Controllers\Controller;
use App\Models\ControlesPacking\Temperaturas\TempProductoTerminado;
use App\Models\Data\Planta;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;




class TemperaturasProductoTerminado extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }




    //INDEX
    public function Index(Request $request)
    {


        //Temporada
        $temporada          = UsoTemporada::find(1);

        //Busqueda Fechas
        if($request->start_date == ""){
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;
        } else{
        $fromDate           = $request->start_date;
        $toDate             = $request->end_date;
        }



        //Request
        $RequestEspecies          = $request->especie_id;
        $RequestVariedades        = $request->variedad_id;
        $RequestExportadoras      = $request->exportadora_id;
        $RequestProductores       = $request->productor_id;
        $RequestCSG               = $request->csg;


        $controles      = TempProductoTerminado::whereBetween('fecha', [$fromDate, $toDate])
            ->Especies($RequestEspecies)
            ->Variedades($RequestVariedades)
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->orderBy('id', 'Desc')
            ->paginate(10);




        $especies          = Especie::orderBy('id', 'asc')->get();
        $exportadoras      = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores       = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();
        $plantas           = Planta::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantasCount      = Planta::count();
        $hora              = now()->isoFormat('HH:mm');




        return view('ControlesPacking.ProductoTerminado.Index')
            ->with('controles', $controles)
            ->with('especies', $especies)
            ->with('exportadoras', $exportadoras)
            ->with('productores', $productores)
            ->with('plantas', $plantas)
            ->with('plantasCount', $plantasCount)
            ->with('hora', $hora)
            //Request
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('RequestEspecies', $RequestEspecies)
            ->with('RequestVariedades', $RequestVariedades)
            ->with('RequestExportadoras', $RequestExportadoras)
            ->with('RequestProductores', $RequestProductores)
            ->with('RequestCSG', $RequestCSG);


    }





    //GUARDAR
    public function Save(Request $request)
    {

        $especie       = Especie::find($request->especie_id);
        $variedad      = Variedad::find($request->variedad_id);
        $exportadora   = Exportadora::find($request->exportadora_id);
        $productor     = Productor::find($request->productor_id);
        $campo         = ProductorCampo::find($request->campo_id);
        $embalaje      = ExportadoraEmbalaje::find($request->embalaje);


        $controles = new TempProductoTerminado();
        $controles->fecha                     = $request->fecha;
        $controles->fecha_embalaje            = $request->fecha_embalaje;
        $controles->especie_id                = $especie->id;
        $controles->especie                   = $especie->nombre;
        $controles->variedad_id               = $variedad->id;
        $controles->variedad                  = $variedad->nombre;
        $controles->exportadora_id            = $exportadora->id;
        $controles->exportadora               = $exportadora->nombre;
        $controles->csg                       = $campo->csg;
        $controles->campo                     = $campo->nombre;
        $controles->campo_id                  = $campo->id;
        $controles->productor_id              = $productor->id;
        $controles->productor                 = $productor->razon_social;
        $controles->hora                      = $request->hora;

        $controles->embalaje_id               = $embalaje->id;
        $controles->embalaje                  = Str::upper($embalaje->embalaje);
        $controles->etiqueta                  = Str::upper($request->etiqueta);
        $controles->numero_camara             = Str::upper($request->numero_camara);
        $controles->temperatura_ambiente      = $request->temperatura_ambiente;
        $controles->numero_pallet             = Str::upper($request->numero_pallet);
        $controles->temperatura_pulpa         = $request->temperatura_pulpa;
        $controles->humedad_relativa          = $request->humedad_relativa;

        $controles->observaciones             = Str::upper($request->observaciones);
        $controles->planta                    = $request->planta;
        $controles->save();


        return back()
            ->with('Guardar-registro', 'ok');
    }







    //EDITAR
    public function Edit($id)
    {

        $controles          = TempProductoTerminado::find($id);

        $especiesCount      = Especie::count();
        $especies           = Especie::orderBy('id', 'asc')->get();
        $exportadoras       = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores        = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();
        $plantas            = Planta::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantasCount       = Planta::count();




        return view('ControlesPacking.ProductoTerminado.Editar')
            ->with('controles', $controles)
            ->with('especies', $especies)
            ->with('especiesCount', $especiesCount)
            ->with('productores', $productores)
            ->with('exportadoras', $exportadoras)
            ->with('plantas', $plantas);


    }





    //UPDATE
    public function Update(Request $request, $id)
    {

        $controles     = TempProductoTerminado::find($id);
        $especie       = Especie::find($request->especie_id);
        $variedad      = Variedad::find($request->variedad_id);
        $exportadora   = Exportadora::find($request->exportadora_id);
        $productor     = Productor::find($request->productor_id);
        $campo         = ProductorCampo::find($request->campo_id);
        $embalaje      = ExportadoraEmbalaje::find($request->embalaje);


        $controles->fecha                     = $request->fecha;
        $controles->fecha_embalaje            = $request->fecha_embalaje;
        $controles->especie_id                = $especie->id;
        $controles->especie                   = $especie->nombre;
        $controles->variedad_id               = $variedad->id;
        $controles->variedad                  = $variedad->nombre;
        $controles->exportadora_id            = $exportadora->id;
        $controles->exportadora               = $exportadora->nombre;
        $controles->csg                       = $campo->csg;
        $controles->campo                     = $campo->nombre;
        $controles->campo_id                  = $campo->id;
        $controles->productor_id              = $productor->id;
        $controles->productor                 = $productor->razon_social;
        $controles->hora                      = $request->hora;

        $controles->embalaje_id               = $embalaje->id;
        $controles->embalaje                  = Str::upper($embalaje->embalaje);
        $controles->etiqueta                  = Str::upper($request->etiqueta);
        $controles->numero_camara             = Str::upper($request->numero_camara);
        $controles->temperatura_ambiente      = $request->temperatura_ambiente;
        $controles->numero_pallet             = Str::upper($request->numero_pallet);
        $controles->temperatura_pulpa         = $request->temperatura_pulpa;
        $controles->humedad_relativa          = $request->humedad_relativa;

        $controles->observaciones             = Str::upper($request->observaciones);
        $controles->planta                    = $request->planta;
        $controles->save();



        return redirect()->route('temperaturasProductoTerminado.index')
            ->with('Update-registro', 'ok');
    }









    //DELETE
    public function Delete($id)
    {

        $controles = TempProductoTerminado::find($id);
        $controles->delete();


        return back()
            ->with('Delete-registro', 'ok');
    }









     //EXPORTAR EXCEL CONSOLIDADO
     public function ExportExcel(Request $request)
     {


          //Temporada
          $temporada          = UsoTemporada::find(1);

          //Busqueda Fechas
          if($request->start_date == ""){
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;
          } else{
          $fromDate           = $request->start_date;
          $toDate             = $request->end_date;
          }



          //Request
          $RequestEspecies          = $request->especie_id;
          $RequestVariedades        = $request->variedad_id;
          $RequestExportadoras      = $request->exportadora_id;
          $RequestProductores       = $request->productor_id;
          $RequestCSG               = $request->csg;





          $controlesCount      = TempProductoTerminado::whereBetween('fecha', [$fromDate, $toDate])
              ->Especies($RequestEspecies)
              ->Variedades($RequestVariedades)
              ->Exportadoras($RequestExportadoras)
              ->Productores($RequestProductores)
              ->CSG($RequestCSG)
              ->count();


         if($controlesCount > "3000"){

             $response = [
                 'status' => 'error',
             ];



         } else {

             Excel::store(new ProductoTerminadoExport($fromDate, $toDate, $RequestEspecies, $RequestVariedades, $RequestExportadoras, $RequestProductores, $RequestCSG), '/Descargas/ControlesPacking/Temperaturas Producto Terminado - QC MANAGER.xlsx');

             $response = [
                 'status' => 'success',
                 'url'    => $request->url.'Temperaturas Producto Terminado - QC MANAGER.xlsx',
             ];
         }


         return response()->json($response);




     }



}
