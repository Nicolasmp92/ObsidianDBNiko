<?php

namespace App\Http\Controllers\PreCosechas\Manzanas;

use App\Exports\PreCosechas\ConsolidadoPreCosechaManzanasExport;
use App\Http\Controllers\Controller;
use App\Models\Data\Inspector;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\PreCosechas\Manzanas\PreCosechasManzana;
use App\Models\PreCosechas\Manzanas\PreCosechasManzanaImagen;
use App\Models\PreCosechas\Manzanas\PreCosechasManzanaMedicion;
use App\Models\PreCosechas\Manzanas\PreCosechasManzanaMuestra;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Temporadas\UsoTemporada;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;






class ManzanasPreCosechaController extends Controller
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

         $fechaActual = Carbon::now();



         $exportadoras        = Exportadora::find(1);
         $productores         = Productor::where('exportadora_id', $exportadoras->id)->where('estado', 'Activo')->get();
         $especies            = Especie::find(6);
         $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
         $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
         $csgList             = ProductorCampo::orderBy('nombre')->where('exportadora_id', $exportadoras->id)->where('estado', 'Activo')->get();

        //Request
        $RequestProductores            = $request->productor_id;
        $RequestCSG                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestExportadoras           = $request->exportadora_id;
        $RequestCodigo                 = $request->codigo;


        $precosechas   = PreCosechasManzana::whereBetween('fecha', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadoras->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->orderBy('id', 'Desc')
            ->paginate(10);




        return view('PreCosechas.Manzanas.Index')
            ->with('precosechas', $precosechas)
            ->with('exportadoras', $exportadoras)
            ->with('especies', $especies)
            ->with('inspectores', $inspectores)
            ->with('productores', $productores)
            ->with('variedades', $variedades)
            ->with('fechaActual', $fechaActual)
            ->with('csgList', $csgList);


    }










    //GUARDAR
    public function Save(Request $request)
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);


        //Find
        $exportadoras       = Exportadora::find($request->exportadora_id);
        $productores        = Productor::find($request->productor_id);
        $campos             = ProductorCampo::find($request->campo_id);
        $especies           = Especie::find($request->especie_id);
        $variedades         = Variedad::find($request->variedad_id);



        //Códigos
        $CodEspecie          = Str::of($especies->nombre)->substr(0, 1);
        $CodVariedad         = Str::of($variedades->nombre)->substr(0, 1);


        $preCosechaExist     = PreCosechasManzana::where('fecha', $request->fecha)->where('especie_id', $especies->id)->where('csg', $campos->csg)->where('variedad_id', $variedades->id)->count();

        if($preCosechaExist > 0){
            return back()
                ->with('ValidacionPreC', 'ok');

        } else {


            $precosechas = new PreCosechasManzana();
            $precosechas->temporada                  = $temporada->temporada;
            $precosechas->exportadora_id             = $exportadoras->id;
            $precosechas->exportadora                = $exportadoras->nombre;
            $precosechas->productor_id               = $productores->id;
            $precosechas->productor                  = $productores->razon_social;
            $precosechas->campo_id                   = $campos->id;
            $precosechas->campo                      = $campos->nombre;
            $precosechas->csg                        = $campos->csg;
            $precosechas->especie_id                 = $especies->id;
            $precosechas->especie                    = $especies->nombre;
            $precosechas->variedad_id                = $variedades->id;
            $precosechas->variedad                   = $variedades->nombre;
            $precosechas->fecha                      = $request->fecha;
            $precosechas->save();


            $precosechasFind    = PreCosechasManzana::find($precosechas->id);
            $precosechasFind->codigo                    = Str::upper($CodEspecie.$CodVariedad.'PR-'.$precosechas->id);
            $precosechasFind->save();


            //Guardar Muestra
            $LastNum      = PreCosechasManzanaMuestra::where('temporada', $temporada->temporada)->where('precosecha_id', $precosechasFind->id)->latest()->first();

            if($LastNum == ""){
                $Numero    = 0+1;

            }

            else{
                $Numero    = $LastNum->numero+1;

            }




            $muestra = new PreCosechasManzanaMuestra();
            //INFO
            $muestra->temporada                  = $precosechasFind->temporada;
            $muestra->codigo                     = $precosechasFind->codigo;
            $muestra->exportadora_id             = $precosechasFind->exportadora_id;
            $muestra->exportadora                = $precosechasFind->exportadora;
            $muestra->productor_id               = $precosechasFind->productor_id;
            $muestra->productor                  = $precosechasFind->productor;
            $muestra->campo_id                   = $precosechasFind->campo_id;
            $muestra->campo                      = $precosechasFind->campo;
            $muestra->csg                        = $precosechasFind->csg;
            $muestra->especie_id                 = $precosechasFind->especie_id;
            $muestra->especie                    = $precosechasFind->especie;
            $muestra->variedad_id                = $precosechasFind->variedad_id;
            $muestra->variedad                   = $precosechasFind->variedad;
            $muestra->fecha                      = $precosechasFind->fecha;

            //MUESTRA
            $muestra->numero                   = $Numero;
            $muestra->precosecha_id            = $precosechasFind->id;
            $muestra->save();





            return redirect(url('PreCosechas/Manzanas/Muestra', ['id' => $precosechasFind->id, 'muestra' => $Numero ]))
                ->with('Guardar-registro', 'ok');



        }



    }








    //ELIMINAR PRECOSECHA
    public function Delete($id)
    {

        $imagenes =  PreCosechasManzanaImagen::where('precosecha_id', $id)->get();

        foreach ($imagenes as $delete) {

            $imagenesDelete = PreCosechasManzanaImagen::where('id', $delete->id)->first();
                if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }

            }

            $recepciones  = PreCosechasManzana::find($id);
            $recepciones->delete();


        return back()
            ->with('Delete-registro', 'ok');
    }












     //****************************************INFORMACIÓN GENERAL************************************************ */
     //INFORMACION INFORME
     public function Info($id)
     {


        $precosechas        = PreCosechasManzana::find($id);
        $muestras           = PreCosechasManzanaMuestra::where('precosecha_id', $precosechas->id)->get();

        $especies         = Especie::find(6);
        $variedades       = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
        $productores      = Productor::where('exportadora_id', $precosechas->exportadora_id)->where('estado', 'Activo')->get();
        $csgList          = ProductorCampo::orderBy('nombre')->where('exportadora_id', $precosechas->exportadora_id)->where('estado', 'Activo')->get();
        $exportadoras     = Exportadora::where('id', '!=', 1)->get();
        $inspectores      = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();




         return view('PreCosechas.Manzanas.Informacion')
             ->with('precosechas', $precosechas)
             ->with('muestras', $muestras)
             ->with('exportadoras', $exportadoras)
             ->with('especies', $especies)
             ->with('variedades', $variedades)
             ->with('productores', $productores)
             ->with('inspectores', $inspectores)
             ->with('csgList', $csgList);

     }












     //UPDATE INFO
     public function InfoUpdate(Request $request, $id)
     {


        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


         //Find
         $precosechas        = PreCosechasManzana::find($id);

         $exportadoras       = Exportadora::find($request->exportadora_id);
         $productores        = Productor::find($request->productor_id);
         $campos             = ProductorCampo::find($request->campo_id);
         $especies           = Especie::find($request->especie_id);
         $variedades         = Variedad::find($request->variedad_id);



         //Códigos
         $CodEspecie          = Str::of($especies->nombre)->substr(0, 1);
         $CodVariedad         = Str::of($variedades->nombre)->substr(0, 1);


         $preCosechaExist     = PreCosechasManzana::where('fecha', $request->fecha)->where('especie_id', $especies->id)->where('csg', $campos->csg)->where('variedad_id', $variedades->id)->where('id', '!=', $precosechas->id)->count();



         if($preCosechaExist > 0){
            return back()
                ->with('ValidacionPreC', 'ok');

        } else {


            $precosechas->temporada                  = $temporada->temporada;
            $precosechas->exportadora_id             = $exportadoras->id;
            $precosechas->exportadora                = $exportadoras->nombre;
            $precosechas->productor_id               = $productores->id;
            $precosechas->productor                  = $productores->razon_social;
            $precosechas->campo_id                   = $campos->id;
            $precosechas->campo                      = $campos->nombre;
            $precosechas->csg                        = $campos->csg;
            $precosechas->especie_id                 = $especies->id;
            $precosechas->especie                    = $especies->nombre;
            $precosechas->variedad_id                = $variedades->id;
            $precosechas->variedad                   = $variedades->nombre;
            $precosechas->fecha                      = $request->fecha;
            $precosechas->save();


            $precosechasFind    = PreCosechasManzana::find($precosechas->id);
            $precosechasFind->codigo                    = Str::upper($CodEspecie.$CodVariedad.'PR-'.$precosechas->id);
            $precosechasFind->save();


            //Muestra
            PreCosechasManzanaMuestra::where('precosecha_id', $precosechas->id)
            ->update([

                "temporada"                  => $precosechasFind->temporada,
                "codigo"                     => $precosechasFind->codigo,
                "exportadora_id"             => $precosechasFind->exportadora_id,
                "exportadora"                => $precosechasFind->exportadora,
                "productor_id"               => $precosechasFind->productor_id,
                "productor"                  => $precosechasFind->productor,
                "campo_id"                   => $precosechasFind->campo_id,
                "campo"                      => $precosechasFind->campo,
                "csg"                        => $precosechasFind->csg,
                "especie_id"                 => $precosechasFind->especie_id,
                "especie"                    => $precosechasFind->especie,
                "variedad_id"                => $precosechasFind->variedad_id,
                "variedad"                   => $precosechasFind->variedad,
                "fecha"                      => $precosechasFind->fecha,

            ]);



            //Mediciones
            PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)
            ->update([

                "temporada"                  => $precosechasFind->temporada,
                "codigo"                     => $precosechasFind->codigo,
                "exportadora_id"             => $precosechasFind->exportadora_id,
                "exportadora"                => $precosechasFind->exportadora,
                "productor_id"               => $precosechasFind->productor_id,
                "productor"                  => $precosechasFind->productor,
                "campo_id"                   => $precosechasFind->campo_id,
                "campo"                      => $precosechasFind->campo,
                "csg"                        => $precosechasFind->csg,
                "especie_id"                 => $precosechasFind->especie_id,
                "especie"                    => $precosechasFind->especie,
                "variedad_id"                => $precosechasFind->variedad_id,
                "variedad"                   => $precosechasFind->variedad,
                "fecha"                      => $precosechasFind->fecha,
            ]);




           return back()
               ->with('Guardar-registro', 'ok');


        }





     }
















    //****************************************MUESTRAS************************************************ */
    public function Samples($id, $muestra)
    {

        $precosechas        = PreCosechasManzana::find($id);
        $muestraFisrt       = PreCosechasManzanaMuestra::where('precosecha_id', $precosechas->id)->where('numero', $muestra)->first();
        $muestras           = PreCosechasManzanaMuestra::where('precosecha_id', $precosechas->id)->get();
        $imagenes           = PreCosechasManzanaImagen::orderBy('id', 'asc')->where('precosecha_id', $precosechas->id)->where('numero', $muestra)->get();
        $imagenCount        = PreCosechasManzanaImagen::orderBy('id', 'asc')->where('precosecha_id', $precosechas->id)->where('numero', $muestra)->count();
        $mediciones         = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestra)->get();

        $inspectores        = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();

        //Calibres
        $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $precosechas->exportadora_id)->where('especie_id', $precosechas->especie_id)->where('variedad_id', $precosechas->variedad_id)->where('estado', 'Activo')->count();
        if($CalibresVariedad > 0){
            $calibres           = ExportadoraCalibreVariedad::where('exportadora_id', $precosechas->exportadora_id)->where('especie_id', $precosechas->especie_id)->where('variedad_id', $precosechas->variedad_id)->where('estado', 'Activo')->get();
        } else {
            $calibres           = ExportadoraCalibreEspecie::where('exportadora_id', $precosechas->exportadora_id)->where('especie_id', $precosechas->especie_id)->where('estado', 'Activo')->get();
        }




        //PROMEDIOS
        $M_1_AVG                = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestra)->where('m_1', '>', 0)->avg('m_1');
        $M_2_AVG                = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestra)->where('m_2', '>', 0)->avg('m_2');
        $BrixAVG                = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestra)->where('brix', '>', 0)->avg('brix');
        $AlmidonAVG             = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestra)->where('almidon', '>', 0)->avg('almidon');
        $ColorFondoAVG          = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestra)->where('color_fondo', '>', 0)->avg('color_fondo');
        $CubrimientoAVG         = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestra)->where('cubrimiento', '>', 0)->avg('cubrimiento');



        return view('PreCosechas.Manzanas.Muestra')
            ->with('precosechas', $precosechas)
            ->with('muestraFisrt', $muestraFisrt)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenCount', $imagenCount)
            ->with('inspectores', $inspectores)
            ->with('calibres', $calibres)
            ->with('mediciones', $mediciones)
            //PROMEDIOS
            ->with('M_1_AVG', $M_1_AVG)
            ->with('M_2_AVG', $M_2_AVG)
            ->with('BrixAVG', $BrixAVG)
            ->with('AlmidonAVG', $AlmidonAVG)
            ->with('ColorFondoAVG', $ColorFondoAVG)
            ->with('CubrimientoAVG', $CubrimientoAVG);


    }








    //UPDATE
    public function SamplesUpdate(Request $request, $id)
    {

        $precosechas          = PreCosechasManzana::find($id);
        $muestraFisrt         = PreCosechasManzanaMuestra::where('precosecha_id', $precosechas->id)->where('numero', $request->numero_muestra)->first();
        $muestra              = $muestraFisrt->numero;



        $muestraFisrt->fecha_precosecha      = $request->fecha_precosecha;
        $muestraFisrt->nombre_muestra        = Str::upper($request->nombre_muestra);
        $muestraFisrt->save();


        return back()
            ->with('Update-registro', 'ok');


    }






    //AGREGAR NUEVA MUESTRA INSPECCION
    public function SamplesNew($id)
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;



        $precosechas         = PreCosechasManzana::find($id);


        //Guardar Muestra
        $LastNum      = PreCosechasManzanaMuestra::whereBetween('fecha', [$fromDate, $toDate])->where('precosecha_id', $precosechas->id)->latest()->first();
        if($LastNum == ""){
        $Numero    = 0+1;
        }
        else{
        $Numero    = $LastNum->numero+1;
        }


        $muestra = new PreCosechasManzanaMuestra();
        $muestra->temporada                  = $precosechas->temporada;
        $muestra->codigo                     = $precosechas->codigo;
        $muestra->exportadora_id             = $precosechas->exportadora_id;
        $muestra->exportadora                = $precosechas->exportadora;
        $muestra->productor_id               = $precosechas->productor_id;
        $muestra->productor                  = $precosechas->productor;
        $muestra->campo_id                   = $precosechas->campo_id;
        $muestra->campo                      = $precosechas->campo;
        $muestra->csg                        = $precosechas->csg;
        $muestra->especie_id                 = $precosechas->especie_id;
        $muestra->especie                    = $precosechas->especie;
        $muestra->variedad_id                = $precosechas->variedad_id;
        $muestra->variedad                   = $precosechas->variedad;
        $muestra->fecha                      = $precosechas->fecha;
        $muestra->numero                     = $Numero;
        $muestra->precosecha_id              = $precosechas->id;
        $muestra->save();


        return redirect(url('PreCosechas/Manzanas/Muestra', ['id' => $precosechas->id, 'muestra' => $Numero ]))
            ->with('New-muestra', 'ok');

    }









    //ELIMINAR MUESTRA INFORME
    public function SamplesDelete($id)
    {


        $muestras         =  PreCosechasManzanaMuestra::find($id);
        $imagenes         =  PreCosechasManzanaImagen::where('precosecha_id', $muestras->precosecha_id)->where('numero', $muestras->numero)->get();
        $mediciones       =  PreCosechasManzanaMedicion::where('precosecha_id', $muestras->precosecha_id)->where('numero', $muestras->numero)->get();



        foreach ($imagenes as $delete) {

            $imagenesDelete = PreCosechasManzanaImagen::where('id', $delete->id)->where('numero', $muestras->numero)->first();

            if(Storage::delete($imagenesDelete->imagen)){
                $imagenesDelete->delete();
            }

        }


        foreach ($mediciones as $delete) {

            $medicionesDelete = PreCosechasManzanaMedicion::where('id', $delete->id)->where('numero', $muestras->numero)->first();
            $medicionesDelete->delete();

        }



        $muestras->delete();


        return back()
            ->with('Delete-registro', 'ok');



    }









    //****************************************MEDICIONES************************************************ */
    public function SaveMediciones(Request $request, $id)
    {

        $muestra           = PreCosechasManzanaMuestra::find($id);
        $numeroMuestras    = $request->numero_muestras;

        //Guardar Muestras
        $contador   = 1;
        $limite     = $numeroMuestras;

        $array_int = [];

        while ($contador < $limite+1) {
            $array_int[] = $contador++;
        }


        //Guardar Muestra
        // $LastNum      = PreCosechasCarozoMedicion::where('precosecha_id', $muestra->precosecha_id)->where('numero', $muestra->numero)->latest()->first();

        // if($LastNum == ""){
        // $Numero    = 0+1;
        // }
        // else{
        // $Numero    = $LastNum->numero_muestra+1;
        // }


        foreach($array_int as $key){


            $mediciones = new PreCosechasManzanaMedicion();
            $mediciones->temporada                 = $muestra->temporada;
            $mediciones->codigo                    = $muestra->codigo;
            $mediciones->exportadora_id            = $muestra->exportadora_id;
            $mediciones->exportadora               = $muestra->exportadora;
            $mediciones->productor_id              = $muestra->productor_id;
            $mediciones->productor                 = $muestra->productor;
            $mediciones->campo_id                  = $muestra->campo_id;
            $mediciones->campo                     = $muestra->campo;
            $mediciones->csg                       = $muestra->csg;
            $mediciones->especie_id                = $muestra->especie_id;
            $mediciones->especie                   = $muestra->especie;
            $mediciones->variedad_id               = $muestra->variedad_id;
            $mediciones->variedad                  = $muestra->variedad;
            $mediciones->fecha                     = $muestra->fecha;
            $mediciones->numero                    = $muestra->numero;
            $mediciones->fecha_precosecha          = $muestra->fecha_precosecha;
            $mediciones->nombre_muestra            = $muestra->nombre_muestra;

            //MEDICION
            $mediciones->peso                      = $request->peso;
            $mediciones->calibre                   = $request->calibre;
            $mediciones->diametro                  = $request->diametro;
            $mediciones->m_1                       = $request->m_1;
            $mediciones->m_2                       = $request->m_2;
            $mediciones->brix                      = $request->brix;
            $mediciones->almidon                   = $request->almidon;
            $mediciones->color_fondo               = Str::upper($request->color_fondo);
            $mediciones->cubrimiento               = Str::upper($request->cubrimiento);
            $mediciones->categoria                 = Str::upper($request->categoria);
            $mediciones->observaciones             = Str::upper($request->observaciones);
            $mediciones->precosecha_id             = $muestra->precosecha_id;
            $mediciones->save();


        }


        return back()
            ->with('Guardar-registro', 'ok');


    }




    //UPADTE
    public function UpdateMediciones(Request $request)
    {

        $preCosechas = PreCosechasManzana::find($request->precosecha_id);


        foreach($request->muestra as $key => $items){

             //Calibres
            $CalibresVariedad       = ExportadoraCalibreVariedad::where('exportadora_id', $preCosechas->exportadora_id)->where('especie_id', $preCosechas->especie_id)->where('variedad_id', $preCosechas->variedad_id)->where('estado', 'Activo')->count();

            if($request->peso[$key] > 0){

                if($CalibresVariedad > 0){

                    if(ExportadoraCalibreVariedad::where('exportadora_id', $preCosechas->exportadora_id)->where('especie_id', $preCosechas->especie_id)->where('variedad_id', $preCosechas->variedad_id)->where('estado', 'Activo')->where('rango_min', '<=', $request->peso[$key])->where('rango_max', '>=', $request->peso[$key])->first()){

                        $calibreFind        = ExportadoraCalibreVariedad::where('exportadora_id', $preCosechas->exportadora_id)->where('especie_id', $preCosechas->especie_id)->where('variedad_id', $preCosechas->variedad_id)->where('estado', 'Activo')->where('rango_min', '<=', $request->peso[$key])->where('rango_max', '>=', $request->peso[$key])->first();
                        $calibreName        = $calibreFind->nombre;

                    } else {
                        $calibreName        = NULL;
                    }


                } else {

                    if(ExportadoraCalibreEspecie::where('exportadora_id', $preCosechas->exportadora_id)->where('especie_id', $preCosechas->especie_id)->where('estado', 'Activo')->where('rango_min', '<=', $request->peso[$key])->where('rango_max', '>=', $request->peso[$key])->first()){

                        $calibreFind        = ExportadoraCalibreEspecie::where('exportadora_id', $preCosechas->exportadora_id)->where('especie_id', $preCosechas->especie_id)->where('estado', 'Activo')->where('rango_min', '<=', $request->peso[$key])->where('rango_max', '>=', $request->peso[$key])->first();
                        $calibreName        = $calibreFind->nombre;

                    } else {
                        $calibreName        = NULL;
                    }

                }

            } else {
                $calibreName        = NULL;
            }




            $update['id']                              = $request->muestra[$key];
            $update['peso']                            = $request->peso[$key];
            $update['calibre']                         = $calibreName;
            $update['diametro']                        = $request->diametro[$key];
            $update['m_1']                             = $request->m_1[$key];
            $update['m_2']                             = $request->m_2[$key];
            $update['brix']                            = $request->brix[$key];
            $update['almidon']                         = $request->almidon[$key];
            $update['color_fondo']                     = Str::upper($request->color_fondo[$key]);
            $update['cubrimiento']                     = Str::upper($request->cubrimiento[$key]);
            $update['categoria']                       = Str::upper($request->categoria[$key]);
            $update['observaciones']                   = Str::upper($request->observaciones[$key]);

            DB::table('precosechas_manzanas_mediciones')->where('id', $request->muestra[$key])->update($update);

        }


        return back()
            ->with('Update-registro', 'ok');


    }





    //DELETE
    public function DeleteMediciones($id)
    {

        $mediciones = PreCosechasManzanaMedicion::find($id);
        $mediciones->delete();

        return back()
            ->with('Delete-Toast', 'ok');

    }



















    //*****************************************IMAGENES************************************************** */
    //GUARDAR IMÁGENES
    public function SaveImagen(Request $request, $id)
    {

        $precosechas     = PreCosechasManzana::find($id);



        foreach($request->destino as $key=>$destino){


            $gallery      = $request->destino[$key];
            $extension    = $request->destino[$key]->extension();


            $name         = Str::uuid().'.'.$extension;


            $ruta         = storage_path().'/app/public/PreCosechas/Manzanas/'.$name;
            Image::make($request->destino[$key])->resize(640, 480)->save($ruta);

            $imagenes = new PreCosechasManzanaImagen();
            $imagenes->numero                    = $request->numero_muestra;
            $imagenes->imagenes                  = 'public/PreCosechas/Manzanas/'.$name;
            $imagenes->precosecha_id             = $precosechas->id;
            $imagenes->save();


        }


        return back()
            ->with('Guardar-registro', 'ok');

    }







    //UPDATE DESCRIPCION IMAGENES
    public function UpdateImagen(Request $request)
    {

        foreach($request->imagen as $key => $items){
            $update['id']                              = $request->imagen[$key];
            $update['descripcion']                     = Str::upper($request->descripcion[$key]);


            DB::table('precosechas_manzanas_imagenes')->where('id', $request->imagen[$key])->update($update);
        }


        return back()
            ->with('Update-registro', 'ok');

    }







    //ELIMINAR IMAGENES
    public function DeleteImagen(Request $request)
    {

        $deletes = $request->borrarRegistros;


        foreach ($deletes as $delete) {


            $imagenes = PreCosechasManzanaImagen::where('id', $delete)->first();


            if(Storage::delete($imagenes->imagenes)){
                $imagenes->delete();
            }
        }


            return back()
                ->with('Delete-registro', 'ok');

    }










    //************************************************INFORMES****************************************************** */
    public function InformePDF($id)
    {


        $fecha     = Carbon::now();

        $muestraFisrt       = PreCosechasManzanaMuestra::find($id);
        $precosechas        = PreCosechasManzana::find($muestraFisrt->precosecha_id);

        $muestras           = PreCosechasManzanaMuestra::where('precosecha_id', $precosechas->id)->get();
        $imagenes           = PreCosechasManzanaImagen::orderBy('id', 'asc')->where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->get();
        $imagenCount        = PreCosechasManzanaImagen::orderBy('id', 'asc')->where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->count();
        $mediciones         = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->get();
        $medicionesCount    = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->count();

        //PROMEDIOS
        $DiametroAVG            = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->where('diametro', '>', 0)->avg('diametro');
        $M_1_AVG                = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->where('m_1', '>', 0)->avg('m_1');
        $M_2_AVG                = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->where('m_2', '>', 0)->avg('m_2');
        $BrixAVG                = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->where('brix', '>', 0)->avg('brix');
        $AlmidonAVG             = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->where('almidon', '>', 0)->avg('almidon');
        // $ColorFondoAVG          = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->where('color_fondo', '>', 0)->avg('color_fondo');
        // $CubrimientoAVG         = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->where('cubrimiento', '>', 0)->avg('cubrimiento');







        $resultadosCalibre    = PreCosechasManzanaMedicion::groupBy('calibre', 'numero')
            ->where('precosecha_id', $precosechas->id)
            ->where('numero', $muestraFisrt->numero)
            ->select([
                DB::raw("COUNT(`id`) AS `sum_id`"),
                DB::raw("AVG(`peso`) AS `avg_peso`"),
                DB::raw("AVG(`diametro`) AS `avg_diametro`"),
                DB::raw("AVG(`m_1`) AS `avg_m_1`"),
                DB::raw("AVG(`m_2`) AS `avg_m_2`"),
                DB::raw("AVG(`brix`) AS `avg_brix`"),
                DB::raw("AVG(`almidon`) AS `avg_almidon`"),
                'calibre', 'numero'
            ])
            ->orderBy('sum_id', 'Desc')
            ->get();


        $colorFondoCount    = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->where('color_fondo', '!=', null)->count();
        $resumenColorFondo  = PreCosechasManzanaMedicion::groupBy('color_fondo')
            ->where('precosecha_id', $precosechas->id)
            ->where('numero', $muestraFisrt->numero)
            ->select([
                DB::raw("COUNT(`id`) AS `sum_id`"),
                'color_fondo',
            ])
            ->orderBy('sum_id', 'Desc')
            ->get();



        $CubrimientoCount    = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->where('cubrimiento', '!=', null)->count();
        $resumenCubrimiento  = PreCosechasManzanaMedicion::groupBy('cubrimiento')
                ->where('precosecha_id', $precosechas->id)
                ->where('numero', $muestraFisrt->numero)
                ->select([
                    DB::raw("COUNT(`id`) AS `sum_id`"),
                    'cubrimiento',
                ])
                ->orderBy('sum_id', 'Desc')
                ->get();



        $CategoriasCount    = PreCosechasManzanaMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->where('categoria', '!=', null)->count();
        $resumenCategorias  = PreCosechasManzanaMedicion::groupBy('categoria')
                ->where('precosecha_id', $precosechas->id)
                ->where('numero', $muestraFisrt->numero)
                ->select([
                    DB::raw("COUNT(`id`) AS `sum_id`"),
                    'categoria',
                ])
                ->orderBy('sum_id', 'Desc')
                ->get();




        $pdf = PDF::loadView('PreCosechas.Manzanas.PDF',
             compact(
                 'fecha',
                 'muestraFisrt',
                 'precosechas',
                 'muestras',
                 'imagenes',
                 'imagenCount',
                 'mediciones',
                  //PROMEDIOS
                  'DiametroAVG',
                  'M_1_AVG',
                  'M_2_AVG',
                  'BrixAVG',
                  'AlmidonAVG',
                  'resultadosCalibre',
                  'medicionesCount',
                  //RESUMEN
                  'colorFondoCount',
                  'resumenColorFondo',
                  'CubrimientoCount',
                  'resumenCubrimiento',
                  'CategoriasCount',
                  'resumenCategorias',

             ));

             $pdf->set_option('isRemoteEnabled', true);
             $pdf->set_option('defaultFont', 'sans-serif');
            //  $pdf->setPaper('LETTER', 'landscape');


             return $pdf->stream('Informe de Pre Cosecha -'.$precosechas->especie.'.Pdf');

    }


















    //************************************************CONSOLIDADO****************************************************** */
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


         $especie       = Especie::find($request->especie_id);
         $exportadora   = Exportadora::find($request->exportadora_id);

        //  dd($exportadora);

         $productores         = Productor::where('exportadora_id', $exportadora->id)->where('estado', 'Activo')->get();
         $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especie->id)->where('estado', 'Activo')->get();
         $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
         $csgList             = ProductorCampo::orderBy('nombre')->where('exportadora_id', $exportadora->id)->where('estado', 'Activo')->get();

        //Request
        $RequestProductores            = $request->productor_id;
        $RequestCSG                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestExportadoras           = $exportadora->id;
        $RequestEspecie                = $especie->id;
        $RequestCodigo                 = $request->codigo;


        $precosechas   = PreCosechasManzanaMedicion::whereBetween('fecha', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);




        return view('PreCosechas.Manzanas.Consolidado')
            ->with('exportadora', $exportadora)
            ->with('especie', $especie)
            ->with('inspectores', $inspectores)
            ->with('productores', $productores)
            ->with('precosechas', $precosechas)
            ->with('variedades', $variedades)
            //REQUEST
            ->with('RequestProductores', $RequestProductores)
            ->with('RequestCSG', $RequestCSG)
            ->with('RequestVariedades', $RequestVariedades)
            ->with('RequestCodigo', $RequestCodigo)
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate);






    }








    //EXPORT EXCEL CONSOLIDADO
    public function ExportExcel(Request $request)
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


         $exportadora    = Exportadora::find($request->exportadora_id);
         $especie        = Especie::find($request->especie_id);




        //Request
        $RequestProductores            = $request->productor_id;
        $RequestCsg                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestExportadoras           = $exportadora->id;
        $RequestEspecies               = $especie->id;
        $RequestCodigo                 = $request->codigo;






        $precosechasCount   = PreCosechasManzanaMedicion::whereBetween('fecha', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadora->id)
            ->where('especie_id', $especie->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCsg)
            ->Variedad($RequestVariedades)
            ->Codigo($RequestCodigo)
            ->count();





             if($precosechasCount > "6000"){

                $response = [
                    'status' => 'error',
                ];

            } else {

                Excel::store(new ConsolidadoPreCosechaManzanasExport($fromDate, $toDate, $RequestEspecies, $RequestExportadoras, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestCodigo), '/Descargas/PreCosechas/Consolidado Pre Cosechas Manzanas - QC MANAGER.xlsx');

                $response = [
                    'status' => 'success',
                    'url' => $request->url.'Consolidado Pre Cosechas Manzanas - QC MANAGER.xlsx',
                ];

            }

            return response()->json($response);





    }





}
