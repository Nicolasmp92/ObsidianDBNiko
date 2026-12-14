<?php

namespace App\Http\Controllers\PreCosechas\Dagen;

use App\Exports\PreCosechas\ConsolidadoPreCosechaDagenCalibreColorExport;
use App\Exports\PreCosechas\ConsolidadoPreCosechaDagenMedicionesExport;
use App\Http\Controllers\Controller;
use App\Models\Data\Inspector;
use App\Models\Especies\Calibre;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\PreCosechas\Dagen\PreCosechasDagen;
use App\Models\PreCosechas\Dagen\PreCosechasDagenImagen;
use App\Models\PreCosechas\Dagen\PreCosechasDagenMedicion;
use App\Models\PreCosechas\Dagen\PreCosechasDagenMuestra;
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



class DagenPreCosechaController extends Controller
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
         $especies            = Especie::find(5);
         $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
         $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
         $csgList             = ProductorCampo::orderBy('nombre')->where('exportadora_id', $exportadoras->id)->where('estado', 'Activo')->get();

        //Request
        $RequestProductores            = $request->productor_id;
        $RequestCSG                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestExportadoras           = $request->exportadora_id;
        $RequestCodigo                 = $request->codigo;


        $precosechas   = PreCosechasDagen::whereBetween('fecha', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadoras->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->orderBy('id', 'Desc')
            ->paginate(10);




        return view('PreCosechas.Dagen.Index')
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


        $preCosechaExist     = PreCosechasDagen::where('fecha', $request->fecha)->where('especie_id', $especies->id)->where('csg', $campos->csg)->where('variedad_id', $variedades->id)->count();


        if($preCosechaExist > 0){
            return back()
                ->with('ValidacionPreC', 'ok');

        } else {


            $precosechas = new PreCosechasDagen();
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


            $precosechasFind    = PreCosechasDagen::find($precosechas->id);
            $precosechasFind->codigo                    = Str::upper($CodEspecie.$CodVariedad.'PR-'.$precosechas->id);
            $precosechasFind->save();


            //Guardar Muestra
            $LastNum      = PreCosechasDagenMuestra::where('temporada', $temporada->temporada)->where('precosecha_id', $precosechasFind->id)->latest()->first();

            if($LastNum == ""){
                $Numero    = 0+1;

            }

            else{
                $Numero    = $LastNum->numero+1;

            }




            $muestra = new PreCosechasDagenMuestra();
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





            return redirect(url('PreCosechas/Dagen/Muestra', ['id' => $precosechasFind->id, 'muestra' => $Numero ]))
                ->with('Guardar-registro', 'ok');



        }



    }








    //ELIMINAR PRECOSECHA
    public function Delete($id)
    {

        $imagenes =  PreCosechasDagenImagen::where('precosecha_id', $id)->get();

        foreach ($imagenes as $delete) {

            $imagenesDelete = PreCosechasDagenImagen::where('id', $delete->id)->first();
                if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }

            }

            $recepciones  = PreCosechasDagen::find($id);
            $recepciones->delete();


        return back()
            ->with('Delete-registro', 'ok');
    }












     //****************************************INFORMACIÓN GENERAL************************************************ */
     //INFORMACION INFORME
     public function Info($id)
     {


        $precosechas        = PreCosechasDagen::find($id);
        $muestras           = PreCosechasDagenMuestra::where('precosecha_id', $precosechas->id)->get();

        $especies           = Especie::find(5);
        $variedades         = Variedad::orderBy('nombre')->where('especie_id', $especies)->where('estado', 'Activo')->get();
        $productores        = Productor::where('exportadora_id', $precosechas->exportadora_id)->where('estado', 'Activo')->get();
        $csgList            = ProductorCampo::orderBy('nombre')->where('exportadora_id', $precosechas->exportadora_id)->where('estado', 'Activo')->get();
        $exportadoras       = Exportadora::where('id', '!=', 1)->get();
        $inspectores        = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();




         return view('PreCosechas.Dagen.Informacion')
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
         $precosechas        = PreCosechasDagen::find($id);

         $exportadoras       = Exportadora::find($request->exportadora_id);
         $productores        = Productor::find($request->productor_id);
         $campos             = ProductorCampo::find($request->campo_id);
         $especies           = Especie::find($request->especie_id);
         $variedades         = Variedad::find($request->variedad_id);



         //Códigos
         $CodEspecie          = Str::of($especies->nombre)->substr(0, 1);
         $CodVariedad         = Str::of($variedades->nombre)->substr(0, 1);


         $preCosechaExist     = PreCosechasDagen::where('fecha', $request->fecha)->where('especie_id', $especies->id)->where('csg', $campos->csg)->where('variedad_id', $variedades->id)->where('id', '!=', $precosechas->id)->count();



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


            $precosechasFind    = PreCosechasDagen::find($precosechas->id);
            $precosechasFind->codigo                    = Str::upper($CodEspecie.$CodVariedad.'PR-'.$precosechas->id);
            $precosechasFind->save();


            //Muestra
            PreCosechasDagenMuestra::where('precosecha_id', $precosechas->id)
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
            PreCosechasDagenMedicion::where('precosecha_id', $precosechas->id)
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

        $precosechas        = PreCosechasDagen::find($id);
        $muestraFisrt       = PreCosechasDagenMuestra::where('precosecha_id', $precosechas->id)->where('numero', $muestra)->first();
        $muestras           = PreCosechasDagenMuestra::where('precosecha_id', $precosechas->id)->get();
        $imagenes           = PreCosechasDagenImagen::orderBy('id', 'asc')->where('precosecha_id', $precosechas->id)->where('numero', $muestra)->get();
        $imagenCount        = PreCosechasDagenImagen::orderBy('id', 'asc')->where('precosecha_id', $precosechas->id)->where('numero', $muestra)->count();


        $medicionesMenos30  = PreCosechasDagenMedicion::orderBy('tipo')->where('tipo', '< 30%')->where('precosecha_id', $precosechas->id)->where('numero', $muestra)->get();
        $mediciones30_50    = PreCosechasDagenMedicion::orderBy('tipo')->where('tipo', '30% - 50%')->where('precosecha_id', $precosechas->id)->where('numero', $muestra)->get();
        $mediciones70_50    = PreCosechasDagenMedicion::orderBy('tipo')->where('tipo', '50% - 70%')->where('precosecha_id', $precosechas->id)->where('numero', $muestra)->get();
        $medicionesMas70    = PreCosechasDagenMedicion::orderBy('tipo')->where('tipo', '> 70%')->where('precosecha_id', $precosechas->id)->where('numero', $muestra)->get();


        $medicionesResultados    = PreCosechasDagenMedicion::groupBy('tipo')
            ->where('precosecha_id', $precosechas->id)
            ->where('numero', $muestraFisrt->numero)
            ->where('muestra_id', $muestraFisrt->id)
            ->select([
                DB::raw("COUNT(`id`) AS `sum_id`"),
                DB::raw("AVG(`mejilla_1`) AS `avg_mejilla_1`"),
                DB::raw("AVG(`mejilla_2`) AS `avg_mejilla_2`"),
                DB::raw("AVG(`brix`) AS `avg_brix`"),
                'tipo',
            ])
            ->orderBy('sum_id', 'Desc')
            ->get();






        $inspectores        = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();

        //Calibres
        $calibres           = Calibre::orderBy('numero_order')->where('especie_id', $precosechas->especie_id)->where('estado', 'Activo')->count();




        return view('PreCosechas.Dagen.Muestra')
            ->with('precosechas', $precosechas)
            ->with('muestraFisrt', $muestraFisrt)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenCount', $imagenCount)
            ->with('inspectores', $inspectores)
            ->with('calibres', $calibres)
            ->with('medicionesMenos30', $medicionesMenos30)
            ->with('mediciones30_50', $mediciones30_50)
            ->with('mediciones70_50', $mediciones70_50)
            ->with('medicionesMas70', $medicionesMas70)
            ->with('medicionesResultados', $medicionesResultados);


    }








    //UPDATE
    public function SamplesUpdate(Request $request, $id)
    {

        $precosechas          = PreCosechasDagen::find($id);
        $muestraFisrt         = PreCosechasDagenMuestra::where('precosecha_id', $precosechas->id)->where('numero', $request->numero_muestra)->first();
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



        $precosechas         = PreCosechasDagen::find($id);


        //Guardar Muestra
        $LastNum      = PreCosechasDagenMuestra::whereBetween('fecha', [$fromDate, $toDate])->where('precosecha_id', $precosechas->id)->latest()->first();
        if($LastNum == ""){
        $Numero    = 0+1;
        }
        else{
        $Numero    = $LastNum->numero+1;
        }


        $muestra = new PreCosechasDagenMuestra();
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


        return redirect(url('PreCosechas/Dagen/Muestra', ['id' => $precosechas->id, 'muestra' => $Numero ]))
            ->with('New-muestra', 'ok');

    }









    //ELIMINAR MUESTRA INFORME
    public function SamplesDelete($id)
    {


        $muestras         =  PreCosechasDagenMuestra::find($id);
        $imagenes         =  PreCosechasDagenImagen::where('precosecha_id', $muestras->precosecha_id)->where('numero', $muestras->numero)->get();
        $mediciones       =  PreCosechasDagenMedicion::where('precosecha_id', $muestras->precosecha_id)->where('numero', $muestras->numero)->get();



        foreach ($imagenes as $delete) {

            $imagenesDelete = PreCosechasDagenImagen::where('id', $delete->id)->where('numero', $muestras->numero)->first();

            if(Storage::delete($imagenesDelete->imagen)){
                $imagenesDelete->delete();
            }

        }


        foreach ($mediciones as $delete) {

            $medicionesDelete = PreCosechasDagenMedicion::where('id', $delete->id)->where('numero', $muestras->numero)->first();
            $medicionesDelete->delete();

        }



        $muestras->delete();


        return back()
            ->with('Delete-registro', 'ok');



    }









    //****************************************MEDICIONES************************************************ */
    public function SaveMediciones(Request $request, $id)
    {

        $muestra           = PreCosechasDagenMuestra::find($id);
        $numeroMuestras    = $request->numero_muestras;
        $tipoMedicion      = $request->tipo;

        //Guardar Muestras
        $contador   = 1;
        $limite     = $numeroMuestras;

        $array_int = [];

        while ($contador < $limite+1) {
            $array_int[] = $contador++;
        }


        foreach($array_int as $key){


            $mediciones = new PreCosechasDagenMedicion();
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
            $mediciones->tipo                      = $tipoMedicion;
            $mediciones->mejilla_1                 = $request->mejilla_1;
            $mediciones->brix                      = $request->brix;
            $mediciones->observaciones             = Str::upper($request->observaciones);
            $mediciones->muestra_id                = $muestra->id;
            $mediciones->precosecha_id             = $muestra->precosecha_id;
            $mediciones->save();



        }


        return back()
            ->with('Guardar-registro', 'ok');


    }




    //UPADTE
    public function UpdateMediciones(Request $request)
    {

        $preCosechas = PreCosechasDagen::find($request->precosecha_id);


        foreach($request->muestra as $key => $items){

            $update['id']                              = $request->muestra[$key];
            $update['tipo']                            = $request->tipo[$key];
            $update['mejilla_1']                       = $request->mejilla_1[$key];
            $update['brix']                            = $request->brix[$key];
            $update['observaciones']                   = Str::upper($request->observaciones[$key]);

            DB::table('precosechas_dagen_mediciones')->where('id', $request->muestra[$key])->update($update);

        }


        return back()
            ->with('Update-registro', 'ok');


    }





    //DELETE
    public function DeleteMediciones($id)
    {

        $mediciones = PreCosechasDagenMedicion::find($id);
        $mediciones->delete();

        return back()
            ->with('Delete-Toast', 'ok');

    }



















    //*****************************************IMAGENES************************************************** */
    //GUARDAR IMÁGENES
    public function SaveImagen(Request $request, $id)
    {

        $precosechas     = PreCosechasDagen::find($id);



        foreach($request->destino as $key=>$destino){


            $gallery      = $request->destino[$key];
            $extension    = $request->destino[$key]->extension();


            $name         = Str::uuid().'.'.$extension;


            $ruta         = storage_path().'/app/public/PreCosechas/Dagen/'.$name;
            Image::make($request->destino[$key])->resize(640, 480)->save($ruta);

            $imagenes = new PreCosechasDagenImagen();
            $imagenes->numero                    = $request->numero_muestra;
            $imagenes->imagenes                  = 'public/PreCosechas/Dagen/'.$name;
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


            DB::table('precosechas_dagen_imagenes')->where('id', $request->imagen[$key])->update($update);
        }


        return back()
            ->with('Update-registro', 'ok');

    }







    //ELIMINAR IMAGENES
    public function DeleteImagen(Request $request)
    {

        $deletes = $request->borrarRegistros;


        foreach ($deletes as $delete) {


            $imagenes = PreCosechasDagenImagen::where('id', $delete)->first();


            if(Storage::delete($imagenes->imagenes)){
                $imagenes->delete();
            }
        }


            return back()
                ->with('Delete-registro', 'ok');

    }










    //*****************************************CALIBRES************************************************** */
    public function UpdateCalibres(Request $request, $id)
    {

        $muestra        = PreCosechasDagenMuestra::find($id);
        $preCosechas    = PreCosechasDagen::find($muestra->precosecha_id);




        $muestra->muestra_calibres               = $request->muestra_calibres;
        $muestra->cal_precalibre                 = $request->cal_precalibre;
        $muestra->cal_precalibre_porcent         = $request->cal_precalibre_porcent;
        $muestra->cal_xl                         = $request->cal_xl;
        $muestra->cal_xl_porcent                 = $request->cal_xl_porcent;
        $muestra->cal_j                          = $request->cal_j;
        $muestra->cal_j_porcent                  = $request->cal_j_porcent;
        $muestra->cal_2j                         = $request->cal_2j;
        $muestra->cal_2j_porcent                 = $request->cal_2j_porcent;
        $muestra->cal_3j                         = $request->cal_3j;
        $muestra->cal_3j_porcent                 = $request->cal_3j_porcent;
        $muestra->cal_4j                         = $request->cal_4j;
        $muestra->cal_4j_porcent                 = $request->cal_4j_porcent;
        $muestra->save();


        return back()
            ->with('Guardar-registro', 'ok');

    }








    //*****************************************COLORES************************************************** */
    public function UpdateColores(Request $request, $id)
    {

        $muestra        = PreCosechasDagenMuestra::find($id);
        $preCosechas    = PreCosechasDagen::find($muestra->precosecha_id);


        $muestra->muestra_colores                = $request->muestra_colores;
        $muestra->color_menos_30                 = $request->color_menos_30;
        $muestra->color_menos_30_porcent         = $request->color_menos_30_porcent;
        $muestra->color_30_50                    = $request->color_30_50;
        $muestra->color_30_50_porcent            = $request->color_30_50_porcent;
        $muestra->color_50_70                    = $request->color_50_70;
        $muestra->color_50_70_porcent            = $request->color_50_70_porcent;
        $muestra->color_mayor_70                 = $request->color_mayor_70;
        $muestra->color_mayor_70_porcent         = $request->color_mayor_70_porcent;
        $muestra->save();


        return back()
            ->with('Guardar-registro', 'ok');

    }










    //************************************************INFORMES****************************************************** */
    public function InformePDF($id)
    {

        $fecha     = Carbon::now();

        $muestraFisrt       = PreCosechasDagenMuestra::find($id);
        $precosechas        = PreCosechasDagen::find($muestraFisrt->precosecha_id);

        $muestras           = PreCosechasDagenMuestra::where('precosecha_id', $precosechas->id)->get();
        $imagenes           = PreCosechasDagenImagen::orderBy('id', 'asc')->where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->get();
        $imagenCount        = PreCosechasDagenImagen::orderBy('id', 'asc')->where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->count();
        $mediciones         = PreCosechasDagenMedicion::orderBy('tipo')->where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->get();
        $medicionesCount    = PreCosechasDagenMedicion::where('precosecha_id', $precosechas->id)->where('numero', $muestraFisrt->numero)->count();


        $medicionesResultados    = PreCosechasDagenMedicion::groupBy('tipo')
            ->where('precosecha_id', $precosechas->id)
            ->where('numero', $muestraFisrt->numero)
            ->where('muestra_id', $muestraFisrt->id)
            ->select([
                DB::raw("COUNT(`id`) AS `sum_id`"),
                DB::raw("AVG(`mejilla_1`) AS `avg_mejilla_1`"),
                DB::raw("AVG(`mejilla_2`) AS `avg_mejilla_2`"),
                DB::raw("AVG(`brix`) AS `avg_brix`"),
                'tipo',
            ])
            ->orderBy('sum_id', 'Desc')
            ->get();





            $chartDataCalibres = json_encode([
                'type' => 'bar',
                'data' => [
                    'labels' => ['PRECAL', 'XL', 'J', '2J', '3J', '4J'],
                    'datasets' => [
                        [
                            'label' => 'Calibres',
                            'data' => [$muestraFisrt->cal_precalibre_porcent,$muestraFisrt->cal_xl_porcent,$muestraFisrt->cal_j_porcent,$muestraFisrt->cal_2j_porcent,$muestraFisrt->cal_3j_porcent,$muestraFisrt->cal_4j_porcent],
                            'backgroundColor' => 'rgba(97, 165, 9)',
                            'borderWidth' => 1,
                        ]
                    ],
                ],
            ]);

            // URL de QuickChart para generar el gráfico
            $graficaCalibres = 'https://quickchart.io/chart?c='.urlencode($chartDataCalibres);





            $chartDataColores = json_encode([
                'type' => 'bar',
                'data' => [
                    'labels' => ['< 30%', '30% - 50%', '50% - 70%', '> 70%'],
                    'datasets' => [
                        [
                            'label' => 'Colores',
                            'data' => [$muestraFisrt->color_menos_30_porcent,$muestraFisrt->color_30_50_porcent,$muestraFisrt->color_50_70_porcent,$muestraFisrt->color_mayor_70_porcent],
                            'backgroundColor' => 'rgba(146, 43, 55)',
                            'borderWidth' => 1,
                        ]
                    ],
                ],
            ]);

            // URL de QuickChart para generar el gráfico
            $graficaColores = 'https://quickchart.io/chart?c='.urlencode($chartDataColores);




        $pdf = PDF::loadView('PreCosechas.Dagen.PDF',
             compact(
                 'fecha',
                 'muestraFisrt',
                 'precosechas',
                 'muestras',
                 'imagenes',
                 'imagenCount',
                 'mediciones',
                 'medicionesCount',
                 'graficaCalibres',
                 'graficaColores',
                 'medicionesResultados',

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

         $tipoConsolidado = $request->tipo_consolidado;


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




        if($tipoConsolidado == 'MEDICIONES'){

            $precosechas   = PreCosechasDagenMedicion::whereBetween('fecha', [$fromDate, $toDate])
                ->where('exportadora_id', $exportadora->id)
                ->where('especie_id', $especie->id)
                ->Productores($RequestProductores)
                ->CSG($RequestCSG)
                ->Variedad($RequestVariedades)
                ->Codigo($RequestCodigo)
                ->orderBy('id', 'Desc')
                ->paginate(20);

        } else {

            $precosechas   = PreCosechasDagenMuestra::whereBetween('fecha', [$fromDate, $toDate])
                ->where('exportadora_id', $exportadora->id)
                ->where('especie_id', $especie->id)
                ->Productores($RequestProductores)
                ->CSG($RequestCSG)
                ->Variedad($RequestVariedades)
                ->Codigo($RequestCodigo)
                ->orderBy('id', 'Desc')
                ->paginate(20);


        }





        return view('PreCosechas.Dagen.Consolidado')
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
            ->with('toDate', $toDate)
            ->with('tipoConsolidado', $tipoConsolidado);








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

         $tipoConsolidado = $request->tipo_consolidado;




        //Request
        $RequestProductores            = $request->productor_id;
        $RequestCSG                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestExportadoras           = $exportadora->id;
        $RequestEspecie                = $especie->id;
        $RequestCodigo                 = $request->codigo;






            if($tipoConsolidado == 'MEDICIONES'){

                $precosechasCount   = PreCosechasDagenMedicion::whereBetween('fecha', [$fromDate, $toDate])
                    ->where('exportadora_id', $exportadora->id)
                    ->where('especie_id', $especie->id)
                    ->Productores($RequestProductores)
                    ->CSG($RequestCSG)
                    ->Variedad($RequestVariedades)
                    ->Codigo($RequestCodigo)
                    ->count();

            } else {

                $precosechasCount   = PreCosechasDagenMuestra::whereBetween('fecha', [$fromDate, $toDate])
                    ->where('exportadora_id', $exportadora->id)
                    ->where('especie_id', $especie->id)
                    ->Productores($RequestProductores)
                    ->CSG($RequestCSG)
                    ->Variedad($RequestVariedades)
                    ->Codigo($RequestCodigo)
                    ->count();


            }





             if($precosechasCount > "6000"){

                $response = [
                    'status' => 'error',
                ];

            } else {
                if($tipoConsolidado == 'MEDICIONES'){

                    Excel::store(new ConsolidadoPreCosechaDagenMedicionesExport($fromDate, $toDate, $RequestEspecie, $RequestExportadoras, $RequestProductores, $RequestCSG, $RequestVariedades, $RequestCodigo), '/Descargas/PreCosechas/Consolidado Pre Cosechas Ciruela Dagen - QC MANAGER.xlsx');
                } else {

                    Excel::store(new ConsolidadoPreCosechaDagenCalibreColorExport($fromDate, $toDate, $RequestEspecie, $RequestExportadoras, $RequestProductores, $RequestCSG, $RequestVariedades, $RequestCodigo), '/Descargas/PreCosechas/Consolidado Pre Cosechas Ciruela Dagen - QC MANAGER.xlsx');
                }


                $response = [
                    'status' => 'success',
                    'url' => $request->url.'Consolidado Pre Cosechas Ciruela Dagen - QC MANAGER.xlsx',
                ];

            }

            return response()->json($response);





    }






}
