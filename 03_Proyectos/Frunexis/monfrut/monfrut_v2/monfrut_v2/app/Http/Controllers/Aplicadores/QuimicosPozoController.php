<?php

namespace App\Http\Controllers\Aplicadores;

use App\Exports\Aplicadores\QuimicosPozos\ConsolidadoRegistrosQuimicosPozoExport;
use App\Exports\Aplicadores\QuimicosPozos\RegistrosQuimicosPozosExport;
use App\Http\Controllers\Controller;
use App\Models\Aplicadores\Pozos\Pozo;
use App\Models\Aplicadores\Productos\Producto;
use App\Models\Aplicadores\Productos\ProductoEspecie;
use App\Models\Aplicadores\QuimicosPozo\QuimicosPozo;
use App\Models\Aplicadores\QuimicosPozo\QuimicosPozoMuestras;
use App\Models\Data\Inspector;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Temporadas\UsoTemporada;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class QuimicosPozoController extends Controller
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

        if($request->start_date == ""){
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;
        } else {
            $fromDate           = $request->start_date;
            $toDate             = $request->end_date;
        }



        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $pozos               = Pozo::orderBy('nombre')->where('estado', 'Activo')->get();



        //Request
        $RequestPozos                  = $request->nombre_pozo;
        $RequestMaquinas               = $request->nombre_maquina;
        $RequestCodigo                 = $request->codigo;



        $quimicosPozos   = QuimicosPozo::whereBetween('fecha', [$fromDate, $toDate])
            ->Pozos($RequestPozos)
            ->Maquinas($RequestMaquinas)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);




        return view('Aplicadores.QuimicosPozos.Index')
          ->with('inspectores', $inspectores)
          ->with('pozos', $pozos)
          ->with('quimicosPozos', $quimicosPozos);



    }






    //GUARDAR
    public function Save(Request $request)
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;



        $fechaFormat        = Carbon::parse($request->fecha)->format('Y-m-d');

        $quimicosPozosExist = QuimicosPozo::where('fecha', $fechaFormat)
            ->where('nombre_maquina', $request->nombre_maquina)
            ->where('nombre_pozo', $request->nombre_pozo)
            ->where('turno', $request->turno)
            ->count();

        $pozoFind = Pozo::find($request->nombre_pozo);

        if($quimicosPozosExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $quimicosPozos = new QuimicosPozo();
            $quimicosPozos->temporada                   = $temporada->temporada;
            $quimicosPozos->fecha                       = $request->fecha;
            $quimicosPozos->cant_agua_pozo              = $request->cant_agua_pozo;
            $quimicosPozos->nombre_maquina              = $request->nombre_maquina;
            $quimicosPozos->nombre_pozo                 = $pozoFind->nombre;
            $quimicosPozos->pozo_id                     = $pozoFind->id;
            $quimicosPozos->capacidad_pozo              = $pozoFind->capacidad;
            $quimicosPozos->aplicador                   = $request->aplicador;
            $quimicosPozos->turno                       = $request->turno;
            $quimicosPozos->observaciones               = $request->observaciones;
            $quimicosPozos->estado                      = 'Activo';
            $quimicosPozos->save();


            $quimicosPozosFind    = QuimicosPozo::find($quimicosPozos->id);
            $quimicosPozosFind->codigo                    = Str::upper('QP-'.$quimicosPozosFind->id);
            $quimicosPozosFind->save();


            return redirect()->route('aplicadores.quimicosPozo.edit', $quimicosPozos->id)
                ->with('Guardar-registro', 'ok');

        }




    }







    //EDITAR
    public function Edit($id)
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $quimicosPozos      = QuimicosPozo::find($id);
        $hora               = now()->isoFormat('HH:mm');
        $muestras           = QuimicosPozoMuestras::orderBy('id', 'Desc')->where('registro_id', $quimicosPozos->id)->get();

        $exportadoras       =  Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies           =  Especie::orderBy('nombre')->where('estado', 'Activo')->get();

        return view('Aplicadores.QuimicosPozos.Editar')
            ->with('hora', $hora)
            ->with('quimicosPozos', $quimicosPozos)
            ->with('muestras', $muestras)
            ->with('exportadoras', $exportadoras)
            ->with('especies', $especies);

    }











    //INFORMACION
    public function Info($id)
    {

        $quimicosPozos       = QuimicosPozo::find($id);
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $pozos               = Pozo::orderBy('nombre')->where('estado', 'Activo')->get();



        return view('Aplicadores.QuimicosPozos.Informacion')
            ->with('quimicosPozos', $quimicosPozos)
            ->with('pozos', $pozos)
            ->with('inspectores', $inspectores);

    }







    //INFO UPDATE
    public function InfoUpdate(Request $request, $id)
    {

        $quimicosPozos       = QuimicosPozo::find($id);


        $fechaFormat        = Carbon::parse($request->fecha)->format('Y-m-d');

        $quimicosPozosExist = QuimicosPozo::where('fecha', $fechaFormat)
            ->where('nombre_maquina', $request->nombre_maquina)
            ->where('nombre_pozo', $request->nombre_pozo)
            ->where('turno', $request->turno)
            ->where('id', '!=', $quimicosPozos->id)
            ->count();

        $pozoFind = Pozo::find($request->nombre_pozo);

        if($quimicosPozosExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $quimicosPozos->fecha                       = $request->fecha;
            $quimicosPozos->cant_agua_pozo              = $request->cant_agua_pozo;
            $quimicosPozos->nombre_maquina              = $request->nombre_maquina;
            $quimicosPozos->nombre_pozo                 = $pozoFind->nombre;
            $quimicosPozos->pozo_id                     = $pozoFind->id;
            $quimicosPozos->capacidad_pozo              = $pozoFind->capacidad;
            $quimicosPozos->aplicador                   = $request->aplicador;
            $quimicosPozos->turno                       = $request->turno;
            $quimicosPozos->observaciones               = $request->observaciones;
            $quimicosPozos->estado                      = $request->estado;
            $quimicosPozos->save();


              //Muestra
              QuimicosPozoMuestras::where('registro_id', $quimicosPozos->id)
              ->update([
                "codigo"                        => $quimicosPozos->codigo,
                "temporada"                     => $quimicosPozos->temporada,
                "fecha"                         => $quimicosPozos->fecha,
                "cant_agua_pozo"                => $quimicosPozos->cant_agua_pozo,
                "nombre_maquina"                => $quimicosPozos->nombre_maquina,
                "nombre_pozo"                   => $quimicosPozos->nombre_pozo,
                "pozo_id"                       => $quimicosPozos->pozo_id,
                "capacidad_pozo"                => $quimicosPozos->capacidad_pozo,
                "aplicador"                     => $quimicosPozos->aplicador,
                "turno"                         => $quimicosPozos->turno,
              ]);


            return back()
                ->with('Guardar-registro', 'ok');

        }





    }








    //DELETE
    public function Delete($id)
    {

        $quimicosPozos       = QuimicosPozo::find($id);
        $quimicosPozos->delete();



        return back()
            ->with('Delete-registro', 'ok');

    }



















    //***************************************************MUESTRAS*********************************************************** */
    //SAVE
    public function MuestrasSave(Request $request, $id)
    {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


        $quimicosPozos      = QuimicosPozo::find($id);
        $exportadoras       = Exportadora::find($request->exportadora_id);
        $productores        = Productor::find($request->productor_id);
        $campos             = ProductorCampo::find($request->campo_id);
        $especies           = Especie::find($request->especie_id);
        $variedades         = Variedad::find($request->variedad_id);
        $productos          = ProductoEspecie::find($request->producto_id);



        $muestrasExist = QuimicosPozoMuestras::where('registro_id', $quimicosPozos->id)
            ->where('hora', $request->hora)
            ->where('exportadora_id', $exportadoras->id)
            ->where('productor_id', $productores->id)
            ->where('campo_id', $campos->id)
            ->where('especie_id', $especies->id)
            ->where('variedad_id', $variedades->id)
            ->where('producto_id', $productos->id)
            ->where('dosis_aplicada', $request->dosis_aplicada)
            ->where('calificacion', $request->calificacion)
            ->where('accion_correctiva', $request->accion_correctiva)
            ->count();




            if($muestrasExist > 0){

                return back()
                    ->with('ValidacionMuestra', 'ok');

            } else {

                $muestras = new QuimicosPozoMuestras();
                $muestras->codigo                        = $quimicosPozos->codigo;
                $muestras->temporada                     = $quimicosPozos->temporada;
                $muestras->fecha                         = $quimicosPozos->fecha;
                $muestras->cant_agua_pozo                = $quimicosPozos->cant_agua_pozo;
                $muestras->nombre_maquina                = $quimicosPozos->nombre_maquina;
                $muestras->nombre_pozo                   = $quimicosPozos->nombre_pozo;
                $muestras->pozo_id                       = $quimicosPozos->pozo_id;
                $muestras->capacidad_pozo                = $quimicosPozos->capacidad_pozo;
                $muestras->aplicador                     = $quimicosPozos->aplicador;
                $muestras->turno                         = $quimicosPozos->turno;

                //MUESTRA
                $muestras->fecha_muestra                = $request->fecha_muestra;
                $muestras->hora                         = $request->hora;
                $muestras->exportadora_id               = $exportadoras->id;
                $muestras->exportadora                  = $exportadoras->nombre;
                $muestras->productor_id                 = $productores->id;
                $muestras->productor                    = $productores->razon_social;
                $muestras->campo_id                     = $campos->id;
                $muestras->campo                        = $campos->nombre;
                $muestras->csg                          = $campos->csg;
                $muestras->especie_id                   = $especies->id;
                $muestras->especie                      = $especies->nombre;
                $muestras->variedad_id                  = $variedades->id;
                $muestras->variedad                     = $variedades->nombre;
                $muestras->producto                     = $productos->nombre;
                $muestras->producto_id                  = $productos->producto_id;
                $muestras->producto_especie_id          = $productos->id;
                $muestras->unidad_medida                = $productos->unidad_medida;
                $muestras->rango_min                    = $productos->rango_min;
                $muestras->rango_max                    = $productos->rango_max;
                $muestras->dosis_aplicada               = $request->dosis_aplicada;
                $muestras->calificacion                 = $request->calificacion;
                $muestras->accion_correctiva            = Str::upper($request->accion_correctiva);
                $muestras->registro_id                  = $quimicosPozos->id;
                $muestras->save();


                return back()
                    ->with('Guardar-registro', 'ok');



            }




    }





    //EDITAR
    public function MuestrasEdit($id)
    {

        $muestras           = QuimicosPozoMuestras::find($id);
        $quimicosPozos      = QuimicosPozo::find($muestras->registro_id);
        $exportadoras       =  Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies           =  Especie::orderBy('nombre')->where('estado', 'Activo')->get();


        return view('Aplicadores.QuimicosPozos.EditarMuestra')
            ->with('muestras', $muestras)
            ->with('quimicosPozos', $quimicosPozos)
            ->with('exportadoras', $exportadoras)
            ->with('especies', $especies);


    }








    //UPDATE
    public function MuestrasUpdate(Request $request, $id)
    {



        $muestras           = QuimicosPozoMuestras::find($id);
        $quimicosPozos      = QuimicosPozo::find($muestras->registro_id);



        $exportadoras       = Exportadora::find($request->exportadora_id);
        $productores        = Productor::find($request->productor_id);
        $campos             = ProductorCampo::find($request->campo_id);
        $especies           = Especie::find($request->especie_id);
        $variedades         = Variedad::find($request->variedad_id);
        $productos          = ProductoEspecie::find($request->producto_id);


        //MUESTRA
        $muestras->fecha_muestra                = $request->fecha_muestra;
        $muestras->hora                         = $request->hora;
        $muestras->exportadora_id               = $exportadoras->id;
        $muestras->exportadora                  = $exportadoras->nombre;
        $muestras->productor_id                 = $productores->id;
        $muestras->productor                    = $productores->razon_social;
        $muestras->campo_id                     = $campos->id;
        $muestras->campo                        = $campos->nombre;
        $muestras->csg                          = $campos->csg;
        $muestras->especie_id                   = $especies->id;
        $muestras->especie                      = $especies->nombre;
        $muestras->variedad_id                  = $variedades->id;
        $muestras->variedad                     = $variedades->nombre;
        $muestras->producto                     = $productos->nombre;
        $muestras->producto_id                  = $productos->producto_id;
        $muestras->producto_especie_id          = $productos->id;
        $muestras->unidad_medida                = $productos->unidad_medida;
        $muestras->rango_min                    = $productos->rango_min;
        $muestras->rango_max                    = $productos->rango_max;
        $muestras->dosis_aplicada               = $request->dosis_aplicada;
        $muestras->calificacion                 = $request->calificacion;
        $muestras->accion_correctiva            = Str::upper($request->accion_correctiva);
        $muestras->save();


        return redirect()->route('aplicadores.quimicosPozo.edit', $quimicosPozos->id)
                ->with('Update-registro', 'ok');








    }






    //DELETE
    public function MuestrasDelete($id)
    {

        $muestras           = QuimicosPozoMuestras::find($id);
        $muestras->delete();


        return back()
            ->with('Delete-registro', 'ok');

    }









    //DESCARGA EXCEL
    public function Excel(Request $request, $id)
    {

        $quimicosPozos      = QuimicosPozo::find($id);


        return Excel::download(new RegistrosQuimicosPozosExport($quimicosPozos), 'Registros de Químicos en Pozos - QC MANAGER.xlsx');

    }











    //DESCARGA PDF
    public function  PDF($id)
    {


        $quimicosPozos      = QuimicosPozo::find($id);

        //MUESTRAS
        $muestras           = QuimicosPozoMuestras::orderBy('id', 'asc')->where('registro_id', $quimicosPozos->id)->get();
        $muestrasCount      = QuimicosPozoMuestras::orderBy('id', 'asc')->where('registro_id', $quimicosPozos->id)->count();


        $pdf = PDF::loadView('Aplicadores.QuimicosPozos.PDF',
        compact(
        'quimicosPozos',
        'muestras',
        'muestrasCount',
        ));

        $pdf->set_option('isRemoteEnabled', true);
        $pdf->set_option('defaultFont', 'sans-serif');
        $pdf->setPaper('LETTER', 'landscape');


        return $pdf->stream('Informe Registros Químicos en Pozo.Pdf');


    }










    //CONSOLIDADO
    public function Consolidado(Request $request)
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);

        if($request->start_date == ""){
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;
        } else {
            $fromDate           = $request->start_date;
            $toDate             = $request->end_date;
        }



        $pozos               = Pozo::orderBy('nombre')->where('estado', 'Activo')->get();
        $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();
        $variedades          = Variedad::orderBy('nombre')->where('estado', 'Activo')->get();
        $productos           = Producto::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies            = Especie::orderBy('nombre')->where('estado', 'Activo')->get();


        //Request
        $RequestPozos                  = $request->pozo_id;
        $RequestMaquinas               = $request->nombre_maquina;
        $RequestCodigo                 = $request->codigo;
        $RequestExportadoras           = $request->exportadora_id;
        $RequestProductores            = $request->productor_id;
        $RequestCSG                    = $request->csg;
        $RequestEspecies               = $request->especie_id;
        $RequestVariedades             = $request->variedad_id;
        $RequestProducto               = $request->producto_id;



        $muestras   = QuimicosPozoMuestras::whereBetween('fecha', [$fromDate, $toDate])
            ->Pozos($RequestPozos)
            ->Maquinas($RequestMaquinas)
            ->Codigo($RequestCodigo)
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedades($RequestVariedades)
            ->Producto($RequestProducto)
            ->orderBy('id', 'asc')
            ->paginate(20);





            return view('Aplicadores.QuimicosPozos.Consolidado')
            ->with('muestras', $muestras)
            ->with('pozos', $pozos)
            ->with('exportadoras', $exportadoras)
            ->with('productores', $productores)
            ->with('especies', $especies)
            ->with('variedades', $variedades)
            ->with('productos', $productos)
            //REQUEST
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('RequestPozos', $RequestPozos)
            ->with('RequestMaquinas', $RequestMaquinas)
            ->with('RequestCodigo', $RequestCodigo)
            ->with('RequestExportadoras', $RequestExportadoras)
            ->with('RequestProductores', $RequestProductores)
            ->with('RequestCSG', $RequestCSG)
            ->with('RequestEspecies', $RequestEspecies)
            ->with('RequestVariedades', $RequestVariedades)
            ->with('RequestProducto', $RequestProducto);





    }








    //CONSOLIDADO DOWNLOAD EXCEL
    public function  ConsolidadoExportExcel(Request $request)
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        if($request->start_date == ""){
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;
        } else {
            $fromDate           = $request->start_date;
            $toDate             = $request->end_date;
        }


        //Request
        $RequestPozos                  = $request->pozo_id;
        $RequestMaquinas               = $request->nombre_maquina;
        $RequestCodigo                 = $request->codigo;
        $RequestExportadoras           = $request->exportadora_id;
        $RequestProductores            = $request->productor_id;
        $RequestCSG                    = $request->csg;
        $RequestEspecies               = $request->especie_id;
        $RequestVariedades             = $request->variedad_id;
        $RequestProducto               = $request->producto_id;


        $muestrasCount   = QuimicosPozoMuestras::whereBetween('fecha', [$fromDate, $toDate])
            ->Pozos($RequestPozos)
            ->Maquinas($RequestMaquinas)
            ->Codigo($RequestCodigo)
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedades($RequestVariedades)
            ->Producto($RequestProducto)
            ->orderBy('id', 'asc')
            ->count();



        if($muestrasCount > "7000"){

            $response = [
                'status' => 'error',
            ];

        } else {

            Excel::store(new ConsolidadoRegistrosQuimicosPozoExport($fromDate, $toDate, $RequestPozos, $RequestMaquinas, $RequestCodigo, $RequestExportadoras, $RequestProductores, $RequestCSG, $RequestVariedades, $RequestProducto), '/Descargas/Aplicadores/Consolidado Registros de Químicos en Pozo - QC MANAGER.xlsx');

            $response = [
                'status' => 'success',
                'url' => $request->url.'Consolidado Registros de Químicos en Pozo - QC MANAGER.xlsx',
            ];
        }

        return response()->json($response);



    }











    //INFORME DE CONSUMO
    public function InformeConsumo(Request $request)
    {


        //Temporada
        $temporada          = UsoTemporada::find(1);

        if($request->start_date == ""){
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;


            $fechaDesdeFormat   = $temporada->fecha_inicio->format('d-m-Y');
            $fechaHastaFormat   = $temporada->fecha_termino->format('d-m-Y');

        } else {
            $fromDate           = $request->start_date;
            $toDate             = $request->end_date;


            $fechaDesdeFormat   = Carbon::parse($request->start_date)->format('d-m-Y');
            $fechaHastaFormat   = Carbon::parse($request->end_date)->format('d-m-Y');
        }




        $pozos               = Pozo::orderBy('nombre')->where('estado', 'Activo')->get();
        $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();
        $variedades          = Variedad::orderBy('nombre')->where('estado', 'Activo')->get();
        $productos           = Producto::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies            = Especie::orderBy('nombre')->where('estado', 'Activo')->get();




          //Request
          $RequestPozos                  = $request->pozo_id;
          $RequestMaquinas               = $request->nombre_maquina;
          $RequestCodigo                 = $request->codigo;
          $RequestExportadoras           = $request->exportadora_id;
          $RequestProductores            = $request->productor_id;
          $RequestCSG                    = $request->csg;
          $RequestEspecies               = $request->especie_id;
          $RequestVariedades             = $request->variedad_id;
          $RequestProducto               = $request->producto_id;


        //BUSQUEDAS

        //POZO
        if($request->pozo_id != ""){
            $pozoFind    = Pozo::find($request->pozo_id);
            $pozoName    = $pozoFind->nombre;
        } else {
            $pozoName    = "";
        }

        $maquinaName   = $request->nombre_maquina;
        $codigoName    = $request->codigo;
        $csgName       = $request->csg;

        //EXPORTADORA
        if($request->exportadora_id != ""){
            $exportadoraFind    = Exportadora::find($request->exportadora_id);
            $exportadoraName    = $exportadoraFind->nombre;
        } else {
            $exportadoraName    = "";
        }

        //PRODUCTOR
        if($request->productor_id != ""){
            $productorFind    = Productor::find($request->productor_id);
            $productorName    = $productorFind->razon_social;
        } else {
            $productorName    = "";
        }


        //ESPECIE
        if($request->especie_id != ""){
            $especieFind    = Especie::find($request->especie_id);
            $especieName    = $especieFind->nombre;
        } else {
            $especieName    = "";
        }


        //VARIEDAD
        if($request->variedad_id != ""){
            $variedadFind    = Especie::find($request->variedad_id);
            $variedadName    = $variedadFind->nombre;
        } else {
            $variedadName    = "";
        }


         //PRODUCTO
         if($request->producto_id != ""){
            $productoFind    = Producto::find($request->producto_id);
            $productoName    = $productoFind->nombre;
        } else {
            $productoName    = "";
        }




        return view('Aplicadores.QuimicosPozos.InformeConsumo')
        ->with('pozos', $pozos)
        ->with('exportadoras', $exportadoras)
        ->with('productores', $productores)
        ->with('especies', $especies)
        ->with('variedades', $variedades)
        ->with('productos', $productos)
        //BUSQUEDAS
        ->with('fechaDesdeFormat', $fechaDesdeFormat)
        ->with('fechaHastaFormat', $fechaHastaFormat)
        ->with('pozoName', $pozoName)
        ->with('maquinaName', $maquinaName)
        ->with('exportadoraName', $exportadoraName)
        ->with('productorName', $productorName)
        ->with('csgName', $csgName)
        ->with('especieName', $especieName)
        ->with('variedadName', $variedadName)
        ->with('productoName', $productoName)
        //REQUEST
        ->with('fromDate', $fromDate)
        ->with('toDate', $toDate)
        ->with('RequestPozos', $RequestPozos)
        ->with('RequestMaquinas', $RequestMaquinas)
        ->with('RequestCodigo', $RequestCodigo)
        ->with('RequestExportadoras', $RequestExportadoras)
        ->with('RequestProductores', $RequestProductores)
        ->with('RequestCSG', $RequestCSG)
        ->with('RequestEspecies', $RequestEspecies)
        ->with('RequestVariedades', $RequestVariedades)
        ->with('RequestProducto', $RequestProducto);


    }









    //INFORME PDF DE CONSUMO
    public function InformeConsumoPDF(Request $request)
    {


          //Temporada
          $temporada          = UsoTemporada::find(1);

          if($request->start_date == ""){
              $fromDate           = $temporada->fecha_inicio;
              $toDate             = $temporada->fecha_termino;


              $fechaDesdeFormat   = $temporada->fecha_inicio->format('d-m-Y');
              $fechaHastaFormat   = $temporada->fecha_termino->format('d-m-Y');

          } else {
              $fromDate           = $request->start_date;
              $toDate             = $request->end_date;


              $fechaDesdeFormat   = Carbon::parse($request->start_date)->format('d-m-Y');
              $fechaHastaFormat   = Carbon::parse($request->end_date)->format('d-m-Y');
          }




             //Request
             $RequestPozos                  = $request->pozo_id;
             $RequestMaquinas               = $request->nombre_maquina;
             $RequestCodigo                 = $request->codigo;
             $RequestExportadoras           = $request->exportadora_id;
             $RequestProductores            = $request->productor_id;
             $RequestCSG                    = $request->csg;
             $RequestEspecies               = $request->especie_id;
             $RequestVariedades             = $request->variedad_id;
             $RequestProducto               = $request->producto_id;


           //BUSQUEDAS

           //POZO
           if($request->pozo_id != ""){
               $pozoFind    = Pozo::find($request->pozo_id);
               $pozoName    = $pozoFind->nombre;
           } else {
               $pozoName    = "";
           }

           $maquinaName   = $request->nombre_maquina;
           $codigoName    = $request->codigo;
           $csgName       = $request->csg;

           //EXPORTADORA
           if($request->exportadora_id != ""){
               $exportadoraFind    = Exportadora::find($request->exportadora_id);
               $exportadoraName    = $exportadoraFind->nombre;
           } else {
               $exportadoraName    = "";
           }

           //PRODUCTOR
           if($request->productor_id != ""){
               $productorFind    = Productor::find($request->productor_id);
               $productorName    = $productorFind->razon_social;
           } else {
               $productorName    = "";
           }


           //ESPECIE
           if($request->especie_id != ""){
               $especieFind    = Especie::find($request->especie_id);
               $especieName    = $especieFind->nombre;
           } else {
               $especieName    = "";
           }


           //VARIEDAD
           if($request->variedad_id != ""){
               $variedadFind    = Especie::find($request->variedad_id);
               $variedadName    = $variedadFind->nombre;
           } else {
               $variedadName    = "";
           }


            //PRODUCTO
            if($request->producto_id != ""){
               $productoFind    = Producto::find($request->producto_id);
               $productoName    = $productoFind->nombre;
           } else {
               $productoName    = "";
           }






            $muestras    = QuimicosPozoMuestras::groupBy('exportadora_id', 'exportadora', 'producto_id', 'producto', 'unidad_medida')
                ->whereBetween('fecha', [$fromDate, $toDate])
                ->select([
                    DB::raw("SUM(`dosis_aplicada`) AS `total_dosis_aplicada`"),
                    'exportadora_id', 'exportadora', 'producto_id', 'producto', 'unidad_medida'
                ])
                ->Pozos($RequestPozos)
                ->Maquinas($RequestMaquinas)
                ->Codigo($RequestCodigo)
                ->Exportadoras($RequestExportadoras)
                ->Productores($RequestProductores)
                ->CSG($RequestCSG)
                ->Variedades($RequestVariedades)
                ->Producto($RequestProducto)
                ->orderBy('exportadora_id', 'asc')
                ->get();





           $pdf = PDF::loadView('Aplicadores.QuimicosPozos.PDFInformeConsumo',
           compact(
            'muestras',
            //BUSQUEDAS
            'fechaDesdeFormat',
            'fechaHastaFormat',
            'pozoName',
            'maquinaName',
            'exportadoraName',
            'productorName',
            'csgName',
            'especieName',
            'variedadName',
            'productoName',
            //REQUEST
            'fromDate',
            'toDate',
            'RequestPozos',
            'RequestMaquinas',
            'RequestCodigo',
            'RequestExportadoras',
            'RequestProductores',
            'RequestCSG',
            'RequestEspecies',
            'RequestVariedades',
            'RequestProducto',
           ));

           $pdf->set_option('isRemoteEnabled', true);
           $pdf->set_option('defaultFont', 'sans-serif');
        //    $pdf->setPaper('LETTER', 'landscape');


           return $pdf->stream('Informe Consumo Químicos en Pozo.Pdf');







    }















}
