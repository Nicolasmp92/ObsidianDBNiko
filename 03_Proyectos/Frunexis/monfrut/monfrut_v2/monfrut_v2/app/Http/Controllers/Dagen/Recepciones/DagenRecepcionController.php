<?php

namespace App\Http\Controllers\Dagen\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Dagen\Recepciones\DagenRecepcion;
use App\Models\Dagen\Recepciones\DagenRecepcionCalibre;
use App\Models\Dagen\Recepciones\DagenRecepcionFirmeza;
use App\Models\Dagen\Recepciones\DagenRecepcionImagen;
use App\Models\Dagen\Recepciones\DagenRecepcionMuestra;
use App\Models\Dagen\Recepciones\DagenRecepcionTemperatura;
use App\Models\Data\Inspector;
use App\Models\Data\Planta;
use App\Models\Especies\Calibre;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;



class DagenRecepcionController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }





    //INDEX RECEPCIONES MONFRUT
    public function IndexMonfrut(Request $request)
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


        $exportadoras        = Exportadora::find(1);
        $productores         = Productor::where('exportadora_id', $exportadoras->id)->where('estado', 'Activo')->get();
        $especies            = Especie::find(5);
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $csgList             = ProductorCampo::orderBy('nombre')->where('exportadora_id', $exportadoras->id)->where('estado', 'Activo')->get();
        $plantas             = Planta::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantasCount        = Planta::count();



         //Request
         $RequestProductores            = $request->productor_id;
         $RequestCSG                    = $request->csg;
         $RequestVariedades             = $request->variedad_id;
         $RequestExportadoras           = $request->exportadora_id;
         $RequestLotes                  = $request->lote;
         $RequestGuias                  = $request->guia;


        $recepciones   = DagenRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadoras->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Lotes($RequestLotes)
            ->Guias($RequestGuias)
            ->orderBy('id', 'Desc')
            ->paginate(10);








       return view('Dagen.Recepciones.IndexMonfrut')
            ->with('exportadoras', $exportadoras)
            ->with('productores', $productores)
            ->with('especies', $especies)
            ->with('variedades', $variedades)
            ->with('recepciones', $recepciones)
            ->with('inspectores', $inspectores)
            ->with('csgList', $csgList)
            ->with('plantas', $plantas)
            ->with('plantasCount', $plantasCount);


    }




    //INDEX RECEPCIONES CLIENTES
    public function IndexClientes(Request $request)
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


        $exportadoras        = Exportadora::where('id', '!=', 1)->where('estado', 'Activo')->get();
        $productores         = Productor::where('exportadora_id', '!=', 1)->where('estado', 'Activo')->get();
        $especies            = Especie::find(5);
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $csgList             = ProductorCampo::orderBy('nombre')->where('exportadora_id', '!=', 1)->where('estado', 'Activo')->get();
        $plantas             = Planta::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantasCount        = Planta::count();



         //Request
         $RequestProductores            = $request->productor_id;
         $RequestCSG                    = $request->csg;
         $RequestVariedades             = $request->variedad_id;
         $RequestExportadoras           = $request->exportadora_id;
         $RequestLotes                  = $request->lote;
         $RequestGuias                  = $request->guia;


        $recepciones   = DagenRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', '!=', 1)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Lotes($RequestLotes)
            ->Guias($RequestGuias)
            ->orderBy('id', 'Desc')
            ->paginate(10);





       return view('Dagen.Recepciones.IndexClientes')
            ->with('exportadoras', $exportadoras)
            ->with('especies', $especies)
            ->with('variedades', $variedades)
            ->with('productores', $productores)
            ->with('csgList', $csgList)
            ->with('recepciones', $recepciones)
            ->with('inspectores', $inspectores)
            ->with('plantas', $plantas)
            ->with('plantasCount', $plantasCount);


    }








    //SAVE
    public function Save(Request $request)
    {


         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         //Find
         $exportadoras       = Exportadora::find($request->exportadora_id);
         $productores        = Productor::find($request->productor_id);
         $campos             = ProductorCampo::find($request->campo_id);
         $especies           = Especie::find($request->especie_id);
         $variedades         = Variedad::find($request->variedad_id);


        //Códigos
        $CodEspecie           = Str::of($especies->nombre)->substr(0, 1);
        $CodVariedad          = Str::of($variedades->nombre)->substr(0, 1);


        if($request->lote != ""){
            $recepcionExist       = DagenRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->where('lote', $request->lote)->count();
        } else {
            $recepcionExist       = 0;
        }




        if($recepcionExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $recepciones = new DagenRecepcion();

            $recepciones->temporada                  = $temporada->temporada;
            $recepciones->exportadora_id             = $exportadoras->id;
            $recepciones->exportadora                = $exportadoras->nombre;
            $recepciones->productor_id               = $productores->id;
            $recepciones->productor                  = $productores->razon_social;
            $recepciones->campo_id                   = $campos->id;
            $recepciones->campo                      = $campos->nombre;
            $recepciones->csg                        = $campos->csg;
            $recepciones->especie_id                 = $especies->id;
            $recepciones->especie                    = $especies->nombre;
            $recepciones->variedad_id                = $variedades->id;
            $recepciones->variedad                   = $variedades->nombre;
            $recepciones->fecha_cosecha              = $request->fecha_cosecha;
            $recepciones->fecha_recepcion            = $request->fecha_recepcion;
            $recepciones->fecha_inspeccion           = $request->fecha_inspeccion;
            $recepciones->lote                       = $request->lote;
            $recepciones->guia                       = $request->guia;
            $recepciones->bins                       = $request->bins;
            $recepciones->sdp                        = $request->sdp;
            $recepciones->planta                     = $request->planta;
            $recepciones->cuartel                    = $request->cuartel;
            $recepciones->hidrocooler                = $request->hidrocooler;
            $recepciones->prefrio                    = $request->prefrio;
            $recepciones->inspector                  = $request->inspector;
            $recepciones->estado_email               = '';
            $recepciones->estado                     = 'Activo';
            $recepciones->save();


            $recepcionFind = DagenRecepcion::find($recepciones->id);
            $recepcionFind->codigo                     = Str::upper($CodEspecie.$CodVariedad.'R-'.$recepcionFind->id);
            $recepcionFind->save();



            //Guardar Muestra
            $LastNum      = DagenRecepcionMuestra::where('temporada', $temporada->temporada)->where('recepcion_id', $recepciones->id)->latest()->first();

            if($LastNum == ""){
                $Numero    = 0+1;
                $tipo      = 'MUESTRA';

            }

            else{
                $Numero    = $LastNum->numero+1;
                $tipo      = 'CONTRAMUESTRA';

            }



            $muestras = new DagenRecepcionMuestra();
            $muestras->temporada                  = $temporada->temporada;
            $muestras->codigo                     = $recepcionFind->codigo;
            $muestras->exportadora_id             = $recepciones->exportadora_id;
            $muestras->exportadora                = $recepciones->exportadora;
            $muestras->productor_id               = $recepciones->productor_id;
            $muestras->productor                  = $recepciones->productor;
            $muestras->campo_id                   = $recepciones->campo_id;
            $muestras->campo                      = $recepciones->campo;
            $muestras->csg                        = $recepciones->csg;
            $muestras->especie_id                 = $recepciones->especie_id;
            $muestras->especie                    = $recepciones->especie;
            $muestras->variedad_id                = $recepciones->variedad_id;
            $muestras->variedad                   = $recepciones->variedad;
            $muestras->fecha_cosecha              = $recepciones->fecha_cosecha;
            $muestras->fecha_recepcion            = $recepciones->fecha_recepcion;
            $muestras->fecha_inspeccion           = $recepciones->fecha_inspeccion;
            $muestras->lote                       = $recepciones->lote;
            $muestras->guia                       = $recepciones->guia;
            $muestras->bins                       = $recepciones->bins;
            $muestras->sdp                        = $recepciones->sdp;
            $muestras->planta                     = $recepciones->planta;
            $muestras->numero                     = $Numero;
            $muestras->tipo                       = $tipo;
            $muestras->recepcion_id               = $recepciones->id;
            $muestras->save();



            return redirect(url('Dagen/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $Numero ]))
                 ->with('Guardar-registro', 'ok');


        }







    }







    //ELIMINAR RECEPCION
    public function Delete($id)
    {

        $imagenes =  DagenRecepcionImagen::where('recepcion_id', $id)->get();

        foreach ($imagenes as $delete) {

            $imagenesDelete = DagenRecepcionImagen::where('id', $delete->id)->first();
             if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }

         }

         $recepciones  = DagenRecepcion::find($id);
         $recepciones->delete();


        return back()
            ->with('Delete-registro', 'ok');
    }








     //****************************************INFORMACIÓN GENERAL************************************************ */
     //INFORMACION INFORME
     public function Info($id)
     {

         $recepciones     = DagenRecepcion::find($id);
         $muestras        = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
         $especies        = Especie::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();
         $variedades      = Variedad::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();




        $productores      = Productor::where('exportadora_id', $recepciones->exportadora_id)->where('estado', 'Activo')->get();
        $csgList          = ProductorCampo::orderBy('nombre')->where('exportadora_id', $recepciones->exportadora_id)->where('estado', 'Activo')->get();
        $exportadoras     = Exportadora::where('id', '!=', 1)->where('estado', 'Activo')->get();

        $inspectores      = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();




         return view('Dagen.Recepciones.Informacion')
             ->with('recepciones', $recepciones)
             ->with('muestras', $muestras)
             ->with('especies', $especies)
             ->with('variedades', $variedades)
             ->with('inspectores', $inspectores)
             ->with('productores', $productores)
             ->with('csgList', $csgList)
             ->with('exportadoras', $exportadoras);


     }







     //UPDATE INFO
     public function InfoUpdate(Request $request, $id)
     {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;

        //Find
        $recepciones        = DagenRecepcion::find($id);
        $exportadoras       = Exportadora::find($request->exportadora_id);
        $productores        = Productor::find($request->productor_id);
        $campos             = ProductorCampo::find($request->campo_id);
        $especies           = Especie::find($request->especie_id);
        $variedades         = Variedad::find($request->variedad_id);


        //Códigos
        $CodEspecie           = Str::of($especies->nombre)->substr(0, 1);
        $CodVariedad          = Str::of($variedades->nombre)->substr(0, 1);


        if($request->lote != ""){
            $recepcionExist       = DagenRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->where('lote', $request->lote)->where('id', '!=', $recepciones->id)->count();
        } else {
            $recepcionExist       = 0;
        }



        if($recepcionExist > 0){

            return back()
                ->with('Validacion', 'ok');


        } else {

            $recepciones->exportadora_id             = $exportadoras->id;
            $recepciones->exportadora                = $exportadoras->nombre;
            $recepciones->productor_id               = $productores->id;
            $recepciones->productor                  = $productores->razon_social;
            $recepciones->campo_id                   = $campos->id;
            $recepciones->campo                      = $campos->nombre;
            $recepciones->csg                        = $campos->csg;
            $recepciones->especie_id                 = $especies->id;
            $recepciones->especie                    = $especies->nombre;
            $recepciones->variedad_id                = $variedades->id;
            $recepciones->variedad                   = $variedades->nombre;
            $recepciones->fecha_cosecha              = $request->fecha_cosecha;
            $recepciones->fecha_recepcion            = $request->fecha_recepcion;
            $recepciones->fecha_inspeccion           = $request->fecha_inspeccion;
            $recepciones->lote                       = $request->lote;
            $recepciones->guia                       = $request->guia;
            $recepciones->bins                       = $request->bins;
            $recepciones->sdp                        = $request->sdp;
            $recepciones->planta                     = $request->planta;
            $recepciones->cuartel                    = $request->cuartel;
            $recepciones->hidrocooler                = $request->hidrocooler;
            $recepciones->prefrio                    = $request->prefrio;
            $recepciones->inspector                  = $request->inspector;
            $recepciones->estado                     = $request->estado;
            $recepciones->save();


            $recepcionFind = DagenRecepcion::find($recepciones->id);
            $recepcionFind->codigo                     = Str::upper($CodEspecie.$CodVariedad.'R-'.$recepcionFind->id);
            $recepcionFind->save();



            //Muestra
            DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)
            ->update([
                "temporada"                    => $recepciones->temporada,
                "codigo"                       => $recepcionFind->codigo,
                "exportadora_id"               => $recepciones->exportadora_id,
                "exportadora"                  => $recepciones->exportadora,
                "productor_id"                 => $recepciones->productor_id,
                "productor"                    => $recepciones->productor,
                "campo_id"                     => $recepciones->campo_id,
                "campo"                        => $recepciones->campo,
                "csg"                          => $recepciones->csg,
                "especie_id"                   => $recepciones->especie_id,
                "especie"                      => $recepciones->especie,
                "variedad_id"                  => $recepciones->variedad_id,
                "variedad"                     => $recepciones->variedad,
                "fecha_cosecha"                => $recepciones->fecha_cosecha,
                "fecha_recepcion"              => $recepciones->fecha_recepcion,
                "fecha_inspeccion"             => $recepciones->fecha_inspeccion,
                "lote"                         => $recepciones->lote,
                "guia"                         => $recepciones->guia,
                "bins"                         => $recepciones->bins,
                "sdp"                          => $recepciones->sdp,
                "planta"                       => $recepciones->planta,
            ]);


        //Calibre
        DagenRecepcionCalibre::where('recepcion_id', $recepciones->id)
        ->update([

               "temporada"                    => $recepciones->temporada,
                "codigo"                       => $recepcionFind->codigo,
                "exportadora_id"               => $recepciones->exportadora_id,
                "exportadora"                  => $recepciones->exportadora,
                "productor_id"                 => $recepciones->productor_id,
                "productor"                    => $recepciones->productor,
                "campo_id"                     => $recepciones->campo_id,
                "campo"                        => $recepciones->campo,
                "csg"                          => $recepciones->csg,
                "especie_id"                   => $recepciones->especie_id,
                "especie"                      => $recepciones->especie,
                "variedad_id"                  => $recepciones->variedad_id,
                "variedad"                     => $recepciones->variedad,
                "fecha_cosecha"                => $recepciones->fecha_cosecha,
                "fecha_recepcion"              => $recepciones->fecha_recepcion,
                "fecha_inspeccion"             => $recepciones->fecha_inspeccion,
                "lote"                         => $recepciones->lote,
                "guia"                         => $recepciones->guia,
                "bins"                         => $recepciones->bins,
                "sdp"                          => $recepciones->sdp,
                "planta"                       => $recepciones->planta,

        ]);


        //Temperaturas
        DagenRecepcionTemperatura::where('recepcion_id', $recepciones->id)
        ->update([

            "temporada"                    => $recepciones->temporada,
            "codigo"                       => $recepcionFind->codigo,
            "exportadora_id"               => $recepciones->exportadora_id,
            "exportadora"                  => $recepciones->exportadora,
            "productor_id"                 => $recepciones->productor_id,
            "productor"                    => $recepciones->productor,
            "campo_id"                     => $recepciones->campo_id,
            "campo"                        => $recepciones->campo,
            "csg"                          => $recepciones->csg,
            "especie_id"                   => $recepciones->especie_id,
            "especie"                      => $recepciones->especie,
            "variedad_id"                  => $recepciones->variedad_id,
            "variedad"                     => $recepciones->variedad,
            "fecha_cosecha"                => $recepciones->fecha_cosecha,
            "fecha_recepcion"              => $recepciones->fecha_recepcion,
            "fecha_inspeccion"             => $recepciones->fecha_inspeccion,
            "lote"                         => $recepciones->lote,
            "guia"                         => $recepciones->guia,
            "bins"                         => $recepciones->bins,
            "sdp"                          => $recepciones->sdp,
            "planta"                       => $recepciones->planta,

        ]);



        //Firmeza
        DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)
        ->update([

            "temporada"                    => $recepciones->temporada,
            "codigo"                       => $recepcionFind->codigo,
            "exportadora_id"               => $recepciones->exportadora_id,
            "exportadora"                  => $recepciones->exportadora,
            "productor_id"                 => $recepciones->productor_id,
            "productor"                    => $recepciones->productor,
            "campo_id"                     => $recepciones->campo_id,
            "campo"                        => $recepciones->campo,
            "csg"                          => $recepciones->csg,
            "especie_id"                   => $recepciones->especie_id,
            "especie"                      => $recepciones->especie,
            "variedad_id"                  => $recepciones->variedad_id,
            "variedad"                     => $recepciones->variedad,
            "fecha_cosecha"                => $recepciones->fecha_cosecha,
            "fecha_recepcion"              => $recepciones->fecha_recepcion,
            "fecha_inspeccion"             => $recepciones->fecha_inspeccion,
            "lote"                         => $recepciones->lote,
            "guia"                         => $recepciones->guia,
            "bins"                         => $recepciones->bins,
            "sdp"                          => $recepciones->sdp,
            "planta"                       => $recepciones->planta,

        ]);




            return back()
                ->with('Update-registro', 'ok');


        }




     }







    //****************************************MUESTRAS************************************************ */
    public function Samples($id, $muestra)
    {

        $recepciones     = DagenRecepcion::find($id);
        $muestraFisrt    = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestras        = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
        $imagenes        = DagenRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $imagenCount     = DagenRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();


        //Calibres
        $calibres                 = Calibre::where('especie_id', $recepciones->especie_id)->orderBy('numero_orden')->get();
        $calibresSamplesCount     = DagenRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $calibresSample           = DagenRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->orderBy('numero_orden')->get();




        //FIRMEZAS
        $firmezasCount         = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->count();
        $colorCubrimiento      = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('color_cubrimiento');
        $PSI_Mejilla           = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('psi_mejilla');
        $BrixAvg               = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('brix');



        $firmezasSinDatos      = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)
            ->where('color_cubrimiento', NULL)
            ->orWhere('psi_mejilla', NULL)
            ->orWhere('brix', NULL)
            ->count();



        //Temperaturas
        //Muestras Firmezas
        $TemperaturasSampleCount     = DagenRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $TemperaturasIncompletos     = DagenRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('temperatura', NULL)->count();
        $muestrasTemperaturas        = DagenRecepcionTemperatura::groupBy('recepcion_id')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestraFisrt->numero)
            ->select([
                DB::raw("AVG(`temperatura`) AS `avg_temperatura`"),
                DB::raw("MIN(`temperatura`) AS `min_temperatura`"),
                DB::raw("MAX(`temperatura`) AS `max_temperatura`"),
                'recepcion_id'
            ])
            ->get();






        return view('Dagen.Recepciones.Muestra')
            ->with('recepciones', $recepciones)
            ->with('muestraFisrt', $muestraFisrt)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenCount', $imagenCount)
            ->with('calibres', $calibres)
            ->with('calibresSamplesCount', $calibresSamplesCount)
            ->with('calibresSample', $calibresSample)
            //TEMPERATURAS
            ->with('TemperaturasSampleCount', $TemperaturasSampleCount)
            ->with('muestrasTemperaturas', $muestrasTemperaturas)
            ->with('TemperaturasIncompletos', $TemperaturasIncompletos)
            //Firmezas
            ->with('colorCubrimiento', $colorCubrimiento)
            ->with('PSI_Mejilla', $PSI_Mejilla)
            ->with('BrixAvg', $BrixAvg)
            ->with('firmezasCount', $firmezasCount)
            ->with('firmezasSinDatos', $firmezasSinDatos);


    }








     //UPDATE MUESTRAS
     public function SamplesUpdate(Request $request, $id)
     {



         $recepciones          = DagenRecepcion::find($id);
         $muestraFisrt         = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero_muestra)->first();
         $muestra              = $muestraFisrt->numero;

         $muestraFisrt->peso_muestra                                 = $request->peso_muestra;


         //CALIDAD
         $muestraFisrt->fondo_verde                                      = $request->fondo_verde;
         $muestraFisrt->fondo_verde_porcent                              = $request->fondo_verde_porcent;
         $muestraFisrt->cuerudo_severo                                   = $request->cuerudo_severo;
         $muestraFisrt->cuerudo_severo_porcent                           = $request->cuerudo_severo_porcent;
         $muestraFisrt->falta_cubrimiento                                = $request->falta_cubrimiento;
         $muestraFisrt->falta_cubrimiento_porcent                        = $request->falta_cubrimiento_porcent;
         $muestraFisrt->deformes                                         = $request->deformes;
         $muestraFisrt->deformes_porcent                                 = $request->deformes_porcent;
         $muestraFisrt->dobles                                           = $request->dobles;
         $muestraFisrt->dobles_porcent                                   = $request->dobles_porcent;
         $muestraFisrt->manchas                                          = $request->manchas;
         $muestraFisrt->manchas_porcent                                  = $request->manchas_porcent;
         $muestraFisrt->roce                                             = $request->roce;
         $muestraFisrt->roce_porcent                                     = $request->roce_porcent;
         $muestraFisrt->golpe_sol                                        = $request->golpe_sol;
         $muestraFisrt->golpe_sol_porcent                                = $request->golpe_sol_porcent;
         $muestraFisrt->russet                                           = $request->russet;
         $muestraFisrt->russet_porcent                                   = $request->russet_porcent;
         $muestraFisrt->pre_calibre                                      = $request->pre_calibre;
         $muestraFisrt->pre_calibre_porcent                              = $request->pre_calibre_porcent;
         $muestraFisrt->goma_externa                                     = $request->goma_externa;
         $muestraFisrt->goma_externa_porcent                             = $request->goma_externa_porcent;
         $muestraFisrt->otros_calidad                                    = $request->otros_calidad;
         $muestraFisrt->otros_calidad_porcent                            = $request->otros_calidad_porcent;
         $muestraFisrt->sum_calidad                                      = $request->sum_calidad;
         $muestraFisrt->sum_calidad_porcent                              = $request->sum_calidad_porcent;



         //CONDICION
         $muestraFisrt->ausencia_pedunculo                               = $request->ausencia_pedunculo;
         $muestraFisrt->ausencia_pedunculo_porcent                       = $request->ausencia_pedunculo_porcent;
         $muestraFisrt->chanchito_blanco                                 = $request->chanchito_blanco;
         $muestraFisrt->chanchito_blanco_porcent                         = $request->chanchito_blanco_porcent;
         $muestraFisrt->dano_polilla                                     = $request->dano_polilla;
         $muestraFisrt->dano_polilla_porcent                             = $request->dano_polilla_porcent;
         $muestraFisrt->deshidratacion                                   = $request->deshidratacion;
         $muestraFisrt->deshidratacion_porcent                           = $request->deshidratacion_porcent;
         $muestraFisrt->desgarro_peduncular                              = $request->desgarro_peduncular;
         $muestraFisrt->desgarro_peduncular_porcent                      = $request->desgarro_peduncular_porcent;
         $muestraFisrt->escama_san_jose                                  = $request->escama_san_jose;
         $muestraFisrt->escama_san_jose_porcent                          = $request->escama_san_jose_porcent;
         $muestraFisrt->sobremadurez                                     = $request->sobremadurez;
         $muestraFisrt->sobremadurez_porcent                             = $request->sobremadurez_porcent;
         $muestraFisrt->fruta_blanda                                     = $request->fruta_blanda;
         $muestraFisrt->fruta_blanda_porcent                             = $request->fruta_blanda_porcent;
         $muestraFisrt->partidura                                        = $request->partidura;
         $muestraFisrt->partidura_porcent                                = $request->partidura_porcent;
         $muestraFisrt->sutura_abierta                                   = $request->sutura_abierta;
         $muestraFisrt->sutura_abierta_porcent                           = $request->sutura_abierta_porcent;
         $muestraFisrt->herida_abierta                                   = $request->herida_abierta;
         $muestraFisrt->herida_abierta_porcent                           = $request->herida_abierta_porcent;
         $muestraFisrt->herida_cicatrizada                               = $request->herida_cicatrizada;
         $muestraFisrt->herida_cicatrizada_porcent                       = $request->herida_cicatrizada_porcent;
         $muestraFisrt->machucon                                         = $request->machucon;
         $muestraFisrt->machucon_porcent                                 = $request->machucon_porcent;
         $muestraFisrt->pudricion                                        = $request->pudricion;
         $muestraFisrt->pudricion_porcent                                = $request->pudricion_porcent;
         $muestraFisrt->residuo                                          = $request->residuo;
         $muestraFisrt->residuo_porcent                                  = $request->residuo_porcent;
         $muestraFisrt->hombros_blandos                                  = $request->hombros_blandos;
         $muestraFisrt->hombros_blandos_porcent                          = $request->hombros_blandos_porcent;
         $muestraFisrt->quemado_sol                                      = $request->quemado_sol;
         $muestraFisrt->quemado_sol_porcent                              = $request->quemado_sol_porcent;
         $muestraFisrt->otros_condicion                                  = $request->otros_condicion;
         $muestraFisrt->otros_condicion_porcent                          = $request->otros_condicion_porcent;
         $muestraFisrt->descuento_extra                                  = $request->descuento_extra;
         $muestraFisrt->descuento_extra_porcent                          = $request->descuento_extra_porcent;
         $muestraFisrt->descuento_extra_nombre                           = $request->descuento_extra_nombre;
         $muestraFisrt->sum_condicion                                    = $request->sum_condicion;
         $muestraFisrt->sum_condicion_porcent                            = $request->sum_condicion_porcent;

         $muestraFisrt->observaciones                                    = $request->observaciones;
         $muestraFisrt->exportable                                       = $request->exportable;
         $muestraFisrt->exportable_porcent                               = $request->exportable_porcent;
         $muestraFisrt->comercial                                        = $request->comercial;
         $muestraFisrt->comercial_porcent                                = $request->comercial_porcent;
         $muestraFisrt->recepcion_id                                     = $recepciones->id;
         $muestraFisrt->save();




          //NOTA REPORTE
        //NOTA A
        if($muestraFisrt->fondo_verde_porcent >= 0 && $muestraFisrt->fondo_verde_porcent  <= 15.0){
            $notaCalidad = 'A';

        } else if($muestraFisrt->cuerudo_severo_porcent >= 0 && $muestraFisrt->cuerudo_severo_porcent  <= 10.0){
            $notaCalidad = 'A';

        } else if($muestraFisrt->falta_cubrimiento_porcent >= 0 && $muestraFisrt->falta_cubrimiento_porcent  <= 20.0){
            $notaCalidad = 'A';

        } else if($muestraFisrt->deformes_porcent >= 0 && $muestraFisrt->deformes_porcent  <= 20.0){
            $notaCalidad = 'A';

        } else if($muestraFisrt->dobles_porcent >= 0 && $muestraFisrt->dobles_porcent  <= 15.0){
            $notaCalidad = 'A';

        } else if($muestraFisrt->manchas_porcent >= 0 && $muestraFisrt->manchas_porcent  <= 15.0){
            $notaCalidad = 'A';

        } else if($muestraFisrt->roce_porcent >= 0 && $muestraFisrt->roce_porcent  <= 15.0){
            $notaCalidad = 'A';

        } else if($muestraFisrt->golpe_sol_porcent >= 0 && $muestraFisrt->golpe_sol_porcent  <= 15.0){
            $notaCalidad = 'A';

        } else if($muestraFisrt->russet_porcent >= 0 && $muestraFisrt->russet_porcent  <= 20.0){
            $notaCalidad = 'A';

        } else if($muestraFisrt->pre_calibre_porcent >= 0 && $muestraFisrt->pre_calibre_porcent  <= 10.0){
            $notaCalidad = 'A';

        } else if($muestraFisrt->goma_externa_porcent >= 0 && $muestraFisrt->goma_externa_porcent  <= 1.0){
            $notaCalidad = 'A';

        }



        //NOTA 2
        if($muestraFisrt->fondo_verde_porcent >= 15.0001 && $muestraFisrt->fondo_verde_porcent  <= 20.0){
            $notaCalidad = 'B';

        } else if($muestraFisrt->cuerudo_severo_porcent >= 10.0001 && $muestraFisrt->cuerudo_severo_porcent  <= 15.0){
            $notaCalidad = 'B';

        } else if($muestraFisrt->falta_cubrimiento_porcent >= 20.0001 && $muestraFisrt->falta_cubrimiento_porcent  <= 25.0){
            $notaCalidad = 'B';

        } else if($muestraFisrt->deformes_porcent >= 20.0001 && $muestraFisrt->deformes_porcent  <= 25.0){
            $notaCalidad = 'B';

        } else if($muestraFisrt->dobles_porcent >= 15.0001 && $muestraFisrt->dobles_porcent  <= 20.0){
            $notaCalidad = 'B';

        } else if($muestraFisrt->manchas_porcent >= 15.0001 && $muestraFisrt->manchas_porcent  <= 20.0){
            $notaCalidad = 'B';

        } else if($muestraFisrt->roce_porcent >= 15.0001 && $muestraFisrt->roce_porcent  <= 20.0){
            $notaCalidad = 'B';

        } else if($muestraFisrt->golpe_sol_porcent >= 15.0001 && $muestraFisrt->golpe_sol_porcent  <= 20.0){
            $notaCalidad = 'B';

        } else if($muestraFisrt->russet_porcent >= 20.0001 && $muestraFisrt->russet_porcent  <= 25.0){
            $notaCalidad = 'B';

        } else if($muestraFisrt->pre_calibre_porcent >= 10.0001 && $muestraFisrt->pre_calibre_porcent  <= 15.0){
            $notaCalidad = 'B';

        } else if($muestraFisrt->goma_externa_porcent >= 1.0001 && $muestraFisrt->goma_externa_porcent  <= 3.0){
            $notaCalidad = 'B';

        }





        //NOTA C
        if($muestraFisrt->fondo_verde_porcent >= 20.0001){
            $notaCalidad = 'C';

        } else if($muestraFisrt->cuerudo_severo_porcent >= 15.0001){
            $notaCalidad = 'C';

        } else if($muestraFisrt->falta_cubrimiento_porcent >= 25.0001){
            $notaCalidad = 'C';

        } else if($muestraFisrt->deformes_porcent >= 25.0001){
            $notaCalidad = 'C';

        } else if($muestraFisrt->dobles_porcent >= 20.0001){
            $notaCalidad = 'C';

        } else if($muestraFisrt->manchas_porcent >= 20.0001){
            $notaCalidad = 'C';

        } else if($muestraFisrt->roce_porcent >= 20.0001){
            $notaCalidad = 'C';

        } else if($muestraFisrt->golpe_sol_porcent >= 20.0001){
            $notaCalidad = 'C';

        } else if($muestraFisrt->russet_porcent >= 25.0001){
            $notaCalidad = 'C';

        } else if($muestraFisrt->pre_calibre_porcent >= 15.0001){
            $notaCalidad = 'C';

        } else if($muestraFisrt->goma_externa_porcent >= 3.0001){
            $notaCalidad = 'C';

        }




       //NOTAS CONDICION
        //NOTA 1
        if($muestraFisrt->ausencia_pedunculo_porcent >= 0 && $muestraFisrt->ausencia_pedunculo_porcent  <= 15.0){
            $notaCondicion = '1';

        } else if($muestraFisrt->chanchito_blanco_porcent >= 0 && $muestraFisrt->chanchito_blanco_porcent  <= 5.0  ){
            $notaCondicion = '1';

        } else if($muestraFisrt->deshidratacion_porcent >= 0 && $muestraFisrt->deshidratacion_porcent  <= 5.0  ){
            $notaCondicion = '1';

        } else if($muestraFisrt->desgarro_peduncular_porcent >= 0 && $muestraFisrt->desgarro_peduncular_porcent  <= 10.0  ){
            $notaCondicion = '1';

        } else if($muestraFisrt->escama_san_jose_porcent >= 0 && $muestraFisrt->escama_san_jose_porcent  <= 1.0  ){
            $notaCondicion = '1';

        } else if($muestraFisrt->sobremadurez_porcent >= 0 && $muestraFisrt->sobremadurez_porcent  <= 10.0  ){
            $notaCondicion = '1';

        } else if($muestraFisrt->fruta_blanda_porcent >= 0 && $muestraFisrt->fruta_blanda_porcent  <= 10.0  ){
            $notaCondicion = '1';

        } else if($muestraFisrt->partidura_porcent >= 0 && $muestraFisrt->partidura_porcent  <= 10.0  ){
            $notaCondicion = '1';

        } else if($muestraFisrt->sutura_abierta_porcent >= 0 && $muestraFisrt->sutura_abierta_porcent  <= 10.0  ){
            $notaCondicion = '1';

        } else if($muestraFisrt->herida_abierta_porcent >= 0 && $muestraFisrt->herida_abierta_porcent  <= 5.0  ){
            $notaCondicion = '1';

        } else if($muestraFisrt->herida_cicatrizada_porcent >= 0 && $muestraFisrt->herida_cicatrizada_porcent  <= 10.0  ){
            $notaCondicion = '1';

        } else if($muestraFisrt->machucon_porcent >= 0 && $muestraFisrt->machucon_porcent  <= 10.0  ){
            $notaCondicion = '1';

        } else if($muestraFisrt->hombros_blandos_porcent >= 0 && $muestraFisrt->hombros_blandos_porcent  <= 13.0  ){
            $notaCondicion = '1';

        }




        //NOTA 2
        if($muestraFisrt->ausencia_pedunculo_porcent >= 15.0001 && $muestraFisrt->ausencia_pedunculo_porcent  <= 20.0){
            $notaCondicion = '2';

        } else if($muestraFisrt->chanchito_blanco_porcent >= 5.0001 && $muestraFisrt->chanchito_blanco_porcent  <= 10.0  ){
            $notaCondicion = '2';

        } else if($muestraFisrt->deshidratacion_porcent >= 5.0001 && $muestraFisrt->deshidratacion_porcent  <= 10.0  ){
            $notaCondicion = '2';

        } else if($muestraFisrt->desgarro_peduncular_porcent >= 10.0001 && $muestraFisrt->desgarro_peduncular_porcent  <= 20.0  ){
            $notaCondicion = '2';

        } else if($muestraFisrt->escama_san_jose_porcent >= 1.0001 && $muestraFisrt->escama_san_jose_porcent  <= 3.0  ){
            $notaCondicion = '2';

        } else if($muestraFisrt->sobremadurez_porcent >= 10.0001 && $muestraFisrt->sobremadurez_porcent  <= 20.0  ){
            $notaCondicion = '2';

        } else if($muestraFisrt->fruta_blanda_porcent >= 10.0001 && $muestraFisrt->fruta_blanda_porcent  <= 20.0  ){
            $notaCondicion = '2';

        } else if($muestraFisrt->partidura_porcent >= 10.0001 && $muestraFisrt->partidura_porcent  <= 15.0  ){
            $notaCondicion = '2';

        } else if($muestraFisrt->sutura_abierta_porcent >= 10.0001 && $muestraFisrt->sutura_abierta_porcent  <= 15.0  ){
            $notaCondicion = '2';

        } else if($muestraFisrt->herida_abierta_porcent >= 5.0001 && $muestraFisrt->herida_abierta_porcent  <= 10.0  ){
            $notaCondicion = '2';

        } else if($muestraFisrt->herida_cicatrizada_porcent >= 10.0001 && $muestraFisrt->herida_cicatrizada_porcent  <= 15.0  ){
            $notaCondicion = '2';

        } else if($muestraFisrt->machucon_porcent >= 10.0001 && $muestraFisrt->machucon_porcent  <= 15.0  ){
            $notaCondicion = '2';

        } else if($muestraFisrt->pudricion_porcent > 0 && $muestraFisrt->pudricion_porcent  <= 2.0  ){
            $notaCondicion = '2';

        } else if($muestraFisrt->hombros_blandos_porcent >= 13.0001 && $muestraFisrt->hombros_blandos_porcent  <= 23.0  ){
            $notaCondicion = '2';

        }




         //NOTA 3
         if($muestraFisrt->ausencia_pedunculo_porcent >= 20.0001){
            $notaCondicion = '3';

        } else if($muestraFisrt->chanchito_blanco_porcent >= 10.0001){
            $notaCondicion = '3';

        } else if($muestraFisrt->dano_polilla_porcent > 0){
            $notaCondicion = '3';

        } else if($muestraFisrt->deshidratacion_porcent >= 10.0001){
            $notaCondicion = '3';

        } else if($muestraFisrt->desgarro_peduncular_porcent >= 20.0001){
            $notaCondicion = '3';

        } else if($muestraFisrt->escama_san_jose_porcent >= 3.0001){
            $notaCondicion = '3';

        } else if($muestraFisrt->sobremadurez_porcent >= 20.0001){
            $notaCondicion = '3';

        } else if($muestraFisrt->fruta_blanda_porcent >= 20.0001){
            $notaCondicion = '3';

        } else if($muestraFisrt->partidura_porcent >= 15.0001){
            $notaCondicion = '3';

        } else if($muestraFisrt->sutura_abierta_porcent >= 15.0001){
            $notaCondicion = '3';

        } else if($muestraFisrt->herida_abierta_porcent >= 10.0001){
            $notaCondicion = '3';

        } else if($muestraFisrt->herida_cicatrizada_porcent >= 15.0001){
            $notaCondicion = '3';

        } else if($muestraFisrt->machucon_porcent >= 15.0001){
            $notaCondicion = '3';

        } else if($muestraFisrt->pudricion_porcent >= 2.0001){
            $notaCondicion = '3';

        } else if($muestraFisrt->residuo_porcent > 0){
            $notaCondicion = '3';

        } else if($muestraFisrt->hombros_blandos_porcent >= 23.0001){
            $notaCondicion = '3';

        }

        $muestraFisrt->nota_calidad                                   = $notaCalidad;
        $muestraFisrt->nota_condicion                                 = $notaCondicion;
        $muestraFisrt->save();








         return back()
             ->with('Guardar-registro', 'ok');

     }







     //AGREGAR NUEVA MUESTRA INSPECCION
     public function SamplesNew($id)
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;



         $recepciones         = DagenRecepcion::find($id);

          //Guardar Muestra
          $LastNum      = DagenRecepcionMuestra::where('temporada', $temporada->temporada)->where('recepcion_id', $recepciones->id)->latest()->first();
         if($LastNum == ""){
           $Numero    = 0+1;
           $tipo      = 'MUESTRA';
         }
         else{
           $Numero    = $LastNum->numero+1;
           $tipo      = 'CONTRAMUESTRA';
         }


        $muestras = new DagenRecepcionMuestra();
        $muestras->temporada                  = $recepciones->temporada;
        $muestras->codigo                     = $recepciones->codigo;
        $muestras->exportadora_id             = $recepciones->exportadora_id;
        $muestras->exportadora                = $recepciones->exportadora;
        $muestras->productor_id               = $recepciones->productor_id;
        $muestras->productor                  = $recepciones->productor;
        $muestras->campo_id                   = $recepciones->campo_id;
        $muestras->campo                      = $recepciones->campo;
        $muestras->csg                        = $recepciones->csg;
        $muestras->especie_id                 = $recepciones->especie_id;
        $muestras->especie                    = $recepciones->especie;
        $muestras->variedad_id                = $recepciones->variedad_id;
        $muestras->variedad                   = $recepciones->variedad;
        $muestras->fecha_cosecha              = $recepciones->fecha_cosecha;
        $muestras->fecha_recepcion            = $recepciones->fecha_recepcion;
        $muestras->fecha_inspeccion           = $recepciones->fecha_inspeccion;
        $muestras->lote                       = $recepciones->lote;
        $muestras->guia                       = $recepciones->guia;
        $muestras->bins                       = $recepciones->bins;
        $muestras->sdp                        = $recepciones->sdp;
        $muestras->planta                     = $recepciones->planta;
        $muestras->numero                     = $Numero;
        $muestras->tipo                       = $tipo;
        $muestras->recepcion_id               = $recepciones->id;
        $muestras->save();


         return redirect(url('Dagen/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $Numero ]))
             ->with('New-muestra', 'ok');

     }







     //ELIMINAR MUESTRA INFORME
     public function SamplesDelete($id)
     {


         $muestras         =  DagenRecepcionMuestra::find($id);
         $imagenes         =  DagenRecepcionImagen::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();
         $calibres         =  DagenRecepcionCalibre::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();
         $temperaturas     =  DagenRecepcionTemperatura::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();
         $firmezas         =  DagenRecepcionFirmeza::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();


         foreach ($calibres as $cal) {

             $calibresDelete = DagenRecepcionCalibre::where('id', $cal->id)->where('numero', $muestras->numero)->first();
             $calibresDelete->delete();

         }

         foreach ($temperaturas as $temp) {

             $temperaturasDelete = DagenRecepcionTemperatura::where('id', $temp->id)->where('numero', $muestras->numero)->first();
             $temperaturasDelete->delete();

         }

         foreach ($firmezas as $firm) {

             $firmezasDelete = DagenRecepcionFirmeza::where('id', $firm->id)->where('numero', $muestras->numero)->first();
             $firmezasDelete->delete();

         }




         foreach ($imagenes as $delete) {

             $imagenesDelete = DagenRecepcionImagen::where('id', $delete->id)->where('numero', $muestras->numero)->first();

             if(Storage::delete($imagenesDelete->imagen)){
                 $imagenesDelete->delete();
             }

         }


         $muestras->delete();


         return back()
             ->with('Delete-registro', 'ok');



     }









}
