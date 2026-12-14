<?php

namespace App\Http\Controllers\Nueces\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Data\Inspector;
use App\Models\Data\Planta;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Nueces\Recepciones\NuecesRecepcion;
use App\Models\Nueces\Recepciones\NuecesRecepcionImagen;
use App\Models\Nueces\Recepciones\NuecesRecepcionMuestra;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\SecadoNueces\Data\DataSecador;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;





class NuecesRecepcionController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }





    //INDEX RECEPCIONES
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
        $especies            = Especie::find(12);
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $csgList             = ProductorCampo::orderBy('nombre')->where('exportadora_id', $exportadoras->id)->where('estado', 'Activo')->get();
        $plantas             = Planta::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantasCount        = Planta::count();
        $secadores           = DataSecador::orderBy('id', 'asc')->where('estado', 'Activo')->get();


        //Request
        $RequestProductores            = $request->productor_id;
        $RequestCampos                 = $request->campo_id;
        $RequestVariedades             = $request->variedad_id;
        $RequestExportadoras           = $request->exportadora_id;
        $RequestLoteSeco               = $request->lote_seco;
        $RequestNSecador               = $request->numero_secador;


        $recepciones   = NuecesRecepcion::whereBetween('fecha_inspeccion', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadoras->id)
            ->Productores($RequestProductores)
            ->Campos($RequestCampos)
            ->Variedad($RequestVariedades)
            ->LoteSeco($RequestLoteSeco)
            ->NumeroSecador($RequestNSecador)
            ->orderBy('id', 'Desc')
            ->paginate(10);






        return view('Nueces.Recepciones.Monfrut')
            ->with('exportadoras', $exportadoras)
            ->with('productores', $productores)
            ->with('especies', $especies)
            ->with('variedades', $variedades)
            ->with('recepciones', $recepciones)
            ->with('inspectores', $inspectores)
            ->with('csgList', $csgList)
            ->with('plantas', $plantas)
            ->with('plantasCount', $plantasCount)
            ->with('secadores', $secadores);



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


            $exportadoras        =  Exportadora::where('id', '!=', 1)->where('estado', 'Activo')->get();
            $productores         = Productor::where('exportadora_id', '!=', 1)->where('estado', 'Activo')->get();
            $especies            = Especie::find(12);
            $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
            $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
            $csgList             = ProductorCampo::orderBy('nombre')->where('exportadora_id', '!=', 1)->where('estado', 'Activo')->get();
            $plantas             = Planta::orderBy('nombre')->where('estado', 'Activo')->get();
            $plantasCount        = Planta::count();
            $secadores           = DataSecador::orderBy('id', 'asc')->where('estado', 'Activo')->get();


            //Request
            $RequestProductores            = $request->productor_id;
            $RequestCampos                 = $request->campo_id;
            $RequestVariedades             = $request->variedad_id;
            $RequestExportadoras           = $request->exportadora_id;
            $RequestLoteSeco               = $request->lote_seco;
            $RequestNSecador               = $request->numero_secador;


            $recepciones   = NuecesRecepcion::whereBetween('fecha_inspeccion', [$fromDate, $toDate])
                ->where('exportadora_id', '!=', 1)
                ->Productores($RequestProductores)
                ->Campos($RequestCampos)
                ->Variedad($RequestVariedades)
                ->LoteSeco($RequestLoteSeco)
                ->NumeroSecador($RequestNSecador)
                ->orderBy('id', 'Desc')
                ->paginate(10);



        return view('Nueces.Recepciones.Clientes')
            ->with('exportadoras', $exportadoras)
            ->with('especies', $especies)
            ->with('variedades', $variedades)
            ->with('productores', $productores)
            ->with('csgList', $csgList)
            ->with('recepciones', $recepciones)
            ->with('inspectores', $inspectores)
            ->with('plantas', $plantas)
            ->with('plantasCount', $plantasCount)
            ->with('secadores', $secadores);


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
            $recepcionExist       = NuecesRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->where('lote_seco', $request->lote_seco)->count();
        } else {
            $recepcionExist       = 0;
        }




        if($recepcionExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {


            $recepciones = new NuecesRecepcion();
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
            $recepciones->fecha_inicio_secador       = $request->fecha_inicio_secador;
            $recepciones->fecha_termino_secador      = $request->fecha_termino_secador;
            $recepciones->fecha_inspeccion           = $request->fecha_inspeccion;
            $recepciones->lote_seco                  = $request->lote_seco;
            $recepciones->numero_secador             = Str::upper($request->numero_secador);
            $recepciones->planta                     = $request->planta;
            $recepciones->estado_email               = '';
            $recepciones->estado                     = 'Activo';
            $recepciones->inspector                  = $request->inspector;
            $recepciones->save();


            $recepcionFind = NuecesRecepcion::find($recepciones->id);
            $recepcionFind->codigo                     = Str::upper($CodEspecie.$CodVariedad.'R-'.$recepcionFind->id);
            $recepcionFind->url                        = Str::uuid().'-'.$recepcionFind->id;
            $recepcionFind->save();






            //Guardar Muestra
            $LastNum      = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->latest()->first();

            if($LastNum == ""){
                $Numero    = 0+1;
                $tipo      = 'MUESTRA';

            }

            else{
                $Numero    = $LastNum->numero+1;
                $tipo      = 'CONTRAMUESTRA';

            }



            $muestras = new NuecesRecepcionMuestra();
            $muestras->temporada                 = $recepciones->temporada;
            $muestras->codigo                    = $recepcionFind->codigo;
            $muestras->exportadora_id            = $recepciones->exportadora_id;
            $muestras->exportadora               = $recepciones->exportadora;
            $muestras->productor_id              = $recepciones->productor_id;
            $muestras->productor                 = $recepciones->productor;
            $muestras->campo_id                  = $recepciones->campo_id;
            $muestras->campo                     = $recepciones->campo;
            $muestras->csg                       = $recepciones->csg;
            $muestras->especie_id                = $recepciones->especie_id;
            $muestras->especie                   = $recepciones->especie;
            $muestras->variedad_id               = $recepciones->variedad_id;
            $muestras->variedad                  = $recepciones->variedad;
            $muestras->fecha_inspeccion          = $recepciones->fecha_inspeccion;

            $muestras->numero                    = $Numero;
            $muestras->tipo                      = $tipo;
            $muestras->frutos_muestras           = '100';
            $muestras->recepcion_id              = $recepciones->id;
            $muestras->save();

            return redirect(url('Nueces/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $Numero ]))
                    ->with('Guardar-registro', 'ok');


        }



    }





    //ELIMINAR RECEPCION
    public function Delete($id)
    {

        $imagenes =  NuecesRecepcionImagen::where('recepcion_id', $id)->get();

        foreach ($imagenes as $delete) {

            $imagenesDelete = NuecesRecepcionImagen::where('id', $delete->id)->first();
             if(Storage::delete($imagenesDelete->imagen)){
                $imagenesDelete->delete();
            }

         }

         $recepciones  = NuecesRecepcion::find($id);
         $recepciones->delete();


        return back()
            ->with('Delete-registro', 'ok');
    }







    //****************************************INFORMACIÓN GENERAL************************************************ */
     //INFORMACION INFORME
     public function Info($id)
     {

        $recepciones         = NuecesRecepcion::find($id);
        $muestras            = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();

        $exportadoras        = Exportadora::where('id', '!=', 1)->where('estado', 'Activo')->get();
        $productores         = Productor::where('exportadora_id', $recepciones->exportadora_id)->where('estado', 'Activo')->get();
        $especies            = Especie::find(12);
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
        $csgList             = ProductorCampo::orderBy('nombre')->where('exportadora_id', $recepciones->exportadora_id)->where('estado', 'Activo')->get();
        $secadores           = DataSecador::orderBy('id', 'asc')->where('estado', 'Activo')->get();




         return view('Nueces.Recepciones.Informacion')
             ->with('recepciones', $recepciones)
             ->with('muestras', $muestras)
             ->with('exportadoras', $exportadoras)
             ->with('csgList', $csgList)
             ->with('especies', $especies)
             ->with('variedades', $variedades)
             ->with('inspectores', $inspectores)
             ->with('productores', $productores)
             ->with('secadores', $secadores);

     }






    //UPDATE INFO
    public function InfoUpdate(Request $request, $id)
    {


        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        //Find
        $recepciones        = NuecesRecepcion::find($id);
        $exportadoras       = Exportadora::find($request->exportadora_id);
        $productores        = Productor::find($request->productor_id);
        $campos             = ProductorCampo::find($request->campo_id);
        $especies           = Especie::find($request->especie_id);
        $variedades         = Variedad::find($request->variedad_id);



        //Códigos
        $CodEspecie           = Str::of($especies->nombre)->substr(0, 1);
        $CodVariedad          = Str::of($variedades->nombre)->substr(0, 1);


        if($request->lote != ""){
            $recepcionExist       = NuecesRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->where('lote_seco', $request->lote_seco)->where('id', '!=', $recepciones->id)->count();
        } else {
            $recepcionExist       = 0;
        }




        if($recepcionExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {


            $recepciones->temporada                  = $recepciones->temporada;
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
            $recepciones->fecha_inicio_secador       = $request->fecha_inicio_secador;
            $recepciones->fecha_termino_secador      = $request->fecha_termino_secador;
            $recepciones->fecha_inspeccion           = $request->fecha_inspeccion;
            $recepciones->lote_seco                  = $request->lote_seco;
            $recepciones->numero_secador             = Str::upper($request->numero_secador);
            $recepciones->planta                     = $request->planta;
            $recepciones->estado                     = $request->estado;
            $recepciones->inspector                  = $request->inspector;
            $recepciones->save();


            $recepcionFind = NuecesRecepcion::find($recepciones->id);
            $recepcionFind->codigo                     = Str::upper($CodEspecie.$CodVariedad.'R-'.$recepcionFind->id);
            $recepcionFind->save();



            //Muestra
            NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)
            ->update([
                "codigo"                    => $recepcionFind->codigo,
                "exportadora_id"            => $recepciones->exportadora_id,
                "exportadora"               => $recepciones->exportadora,
                "productor_id"              => $recepciones->productor_id,
                "productor"                 => $recepciones->productor,
                "campo_id"                  => $recepciones->campo_id,
                "campo"                     => $recepciones->campo,
                "csg"                       => $recepciones->csg,
                "especie_id"                => $recepciones->especie_id,
                "especie"                   => $recepciones->especie,
                "variedad_id"               => $recepciones->variedad_id,
                "variedad"                  => $recepciones->variedad,
                "fecha_inspeccion"           => $recepciones->fecha_inspeccion,
            ]);


            return back()
                ->with('Update-registro', 'ok');


        }


    }








    //****************************************MUESTRAS************************************************ */
    //MUESTRA
    public function Samples($id, $muestra)
    {


        $recepciones     = NuecesRecepcion::find($id);
        $muestraFisrt    = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestras        = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
        $imagenes        = NuecesRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $imagenCount     = NuecesRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();


        $sumaCalibres    = $muestraFisrt->cal_menor_26_porcent+$muestraFisrt->cal_26_28_porcent+$muestraFisrt->cal_28_30_porcent+$muestraFisrt->cal_30_32_porcent+
        $muestraFisrt->cal_32_34_porcent+$muestraFisrt->cal_34_36_porcent+$muestraFisrt->cal_mayor_36_porcent;

        $sumaColores     = $muestraFisrt->extra_light_porcent+$muestraFisrt->light_porcent+$muestraFisrt->light_ambar_porcent+$muestraFisrt->ambar_porcent+
        $muestraFisrt->amarillas_porcent;








        return view('Nueces.Recepciones.Muestra')
            ->with('recepciones', $recepciones)
            ->with('muestraFisrt', $muestraFisrt)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenCount', $imagenCount)
            //Calibres/Colores
            ->with('sumaCalibres', $sumaCalibres)
            ->with('sumaColores', $sumaColores);


    }











        //UPDATE MUESTRAS
        public function SamplesUpdate(Request $request, $id)
        {

            $recepciones          = NuecesRecepcion::find($id);
            $muestras             = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero_muestra)->first();



            $muestras->frutos_muestras                          = $request->frutos_muestras;
            $muestras->peso_muestra                             = $request->peso_muestra;
            $muestras->peso_muestra_calibres                    = $request->peso_muestra_calibres;
            $muestras->peso_semillas                            = $request->peso_semillas;
            $muestras->humedad_1                                = $request->humedad_1;
            $muestras->humedad_2                                = $request->humedad_2;


            //EXTERNOS
            $muestras->casco_abierto_externo                      = $request->casco_abierto_externo;
            $muestras->casco_abierto_externo_porcent              = $request->casco_abierto_externo_porcent;
            $muestras->nuez_quebrada_externo                      = $request->nuez_quebrada_externo;
            $muestras->nuez_quebrada_externo_porcent              = $request->nuez_quebrada_externo_porcent;
            $muestras->nuez_trizada_externo                       = $request->nuez_trizada_externo;
            $muestras->nuez_trizada_externo_porcent               = $request->nuez_trizada_externo_porcent;
            $muestras->nuez_partida_externo                       = $request->nuez_partida_externo;
            $muestras->nuez_partida_externo_porcent               = $request->nuez_partida_externo_porcent;
            $muestras->pelon_adherido_externo                     = $request->pelon_adherido_externo;
            $muestras->pelon_adherido_externo_porcent             = $request->pelon_adherido_externo_porcent;
            $muestras->machas_leves_externo                       = $request->machas_leves_externo;
            $muestras->machas_leves_externo_porcent               = $request->machas_leves_externo_porcent;
            $muestras->manchas_graves_externo                     = $request->manchas_graves_externo;
            $muestras->manchas_graves_externo_porcent             = $request->manchas_graves_externo_porcent;
            $muestras->cascara_imperfecta_externo                 = $request->cascara_imperfecta_externo;
            $muestras->cascara_imperfecta_externo_porcent         = $request->cascara_imperfecta_externo_porcent;
            $muestras->mancha_dorada_leve_externo                 = $request->mancha_dorada_leve_externo;
            $muestras->mancha_dorada_leve_externo_porcent         = $request->mancha_dorada_leve_externo_porcent;
            $muestras->mancha_dorada_severo_externo               = $request->mancha_dorada_severo_externo;
            $muestras->mancha_dorada_severo_externo_porcent       = $request->mancha_dorada_severo_externo_porcent;
            $muestras->otros_externo                              = $request->otros_externo;
            $muestras->otros_externo_porcent                      = $request->otros_externo_porcent;
            $muestras->cascara_sana_externo                       = $request->cascara_sana_externo;
            $muestras->cascara_sana_externo_porcent               = $request->cascara_sana_externo_porcent;
            $muestras->unidades_ncc_kg                            = $request->unidades_ncc_kg;
            $muestras->total_extrenos                             = $request->total_extrenos;
            $muestras->total_extrenos_porcent                     = $request->total_extrenos_porcent;

            //INTERNOS
            $muestras->dano_insectos_interno                      = $request->dano_insectos_interno;
            $muestras->dano_insectos_interno_porcent              = $request->dano_insectos_interno_porcent;
            $muestras->hongo_activo_interno                       = $request->hongo_activo_interno;
            $muestras->hongo_activo_interno_porcent               = $request->hongo_activo_interno_porcent;
            $muestras->hongo_inactivo_interno                     = $request->hongo_inactivo_interno;
            $muestras->hongo_inactivo_interno_porcent             = $request->hongo_inactivo_interno_porcent;
            $muestras->resecas_leves_interno                      = $request->resecas_leves_interno;
            $muestras->resecas_leves_interno_porcent              = $request->resecas_leves_interno_porcent;
            $muestras->resecas_graves_interno                     = $request->resecas_graves_interno;
            $muestras->resecas_graves_interno_porcent             = $request->resecas_graves_interno_porcent;
            $muestras->manchas_leves_interno                      = $request->manchas_leves_interno;
            $muestras->manchas_leves_interno_porcent              = $request->manchas_leves_interno_porcent;
            $muestras->manchas_graves_interno                     = $request->manchas_graves_interno;
            $muestras->manchas_graves_interno_porcent             = $request->manchas_graves_interno_porcent;
            $muestras->vanas_interno                              = $request->vanas_interno;
            $muestras->vanas_interno_porcent                      = $request->vanas_interno_porcent;
            $muestras->mancha_naranja_interno                     = $request->mancha_naranja_interno;
            $muestras->mancha_naranja_interno_porcent             = $request->mancha_naranja_interno_porcent;
            $muestras->rancidez_interno                           = $request->rancidez_interno;
            $muestras->rancidez_interno_porcent                   = $request->rancidez_interno_porcent;
            $muestras->membrana_adherida_interno                  = $request->membrana_adherida_interno;
            $muestras->membrana_adherida_interno_porcent          = $request->membrana_adherida_interno_porcent;
            $muestras->otros_interno                              = $request->otros_interno;
            $muestras->otros_interno_porcent                      = $request->otros_interno_porcent;
            $muestras->semilla_sana_interno                       = $request->semilla_sana_interno;
            $muestras->semilla_sana_interno_porcent               = $request->semilla_sana_interno_porcent;
            $muestras->total_internos                             = $request->total_internos;
            $muestras->total_internos_porcent                     = $request->total_internos_porcent;

           //OTROS
           $muestras->observaciones                             = $request->observaciones;
           $muestras->recepcion_id                              = $recepciones->id;
           $muestras->save();


           //SUMA PRECALIBRE
           $precalibreSumPorcent = $muestras->cal_menor_26_porcent+$muestras->cal_26_28_porcent+$muestras->cal_28_30_porcent;


           //SEGREGACION CASCARA
           $quebradasPartidas = $muestras->nuez_quebrada_externo_porcent+$muestras->nuez_partida_externo_porcent;

           //NOTA A
           if($quebradasPartidas >= 0 && $quebradasPartidas <= 10.0){
                $notaExternos  = 'A';
                $causaExternos = '';
           } else if($muestras->mancha_dorada_severo_externo_porcent >= 0 && $muestras->mancha_dorada_severo_externo_porcent <= 10.0){
                $notaExternos  = 'A';
                $causaExternos = '';

           } else if($precalibreSumPorcent >= 0 && $precalibreSumPorcent <= 10.0){
                $notaExternos  = 'A';
                $causaExternos = '';
            }


           //NOTA B
           if($quebradasPartidas >= 10.0001 && $quebradasPartidas <= 30.0){
                $notaExternos = 'B';
                $causaExternos = 'QUEBRADAS - PARTIDAS';
            } else if($muestras->mancha_dorada_severo_externo_porcent >= 10.0001 && $muestras->mancha_dorada_severo_externo_porcent <= 30.0){
                $notaExternos  = 'B';
                $causaExternos = 'MANCHA DORADA SEVERA';
            }  else if($precalibreSumPorcent >= 10.0001 && $precalibreSumPorcent <= 30.0){
                $notaExternos  = 'B';
                $causaExternos = 'PRECALIBRE';
            }

            //NOTA C
           if($quebradasPartidas >= 30.0001){
                $notaExternos  = 'C';
                $causaExternos = 'QUEBRADAS - PARTIDAS';
            } else if($muestras->mancha_dorada_severo_externo_porcent >= 30.0001){
                $notaExternos  = 'C';
                $causaExternos = 'MANCHA DORADA SEVERA';
            } else if($muestras->precalibreSumPorcent >= 30.0001){
                $notaExternos  = 'C';
                $causaExternos = 'PRECALIBRE';
            }




             //SEGREGACION SEMILLA
             //NOTA 1
            if($muestras->semilla_sana_interno_porcent >= 85.0){
                $notaInternos  = '1';
                $causaInternos = '';
            } else if($muestras->amarillas_porcent >= 0 && $muestras->amarillas_porcent <= 4.0){
                $notaInternos  = '1';
                $causaInternos = '';
            }

            //NOTA 2
            if($muestras->semilla_sana_interno_porcent >= 70.0 && $muestras->semilla_sana_interno_porcent <= 84.999){
                $notaInternos  = '2';
                $causaInternos = '% SEMILLA SANA';
            } else if($muestras->amarillas_porcent >= 4.0001 && $muestras->amarillas_porcent <= 10.0){
                $notaInternos  = '2';
                $causaInternos = 'AMARILLAS';
            }

            //NOTA 3
            if($muestras->semilla_sana_interno_porcent > 0 && $muestras->semilla_sana_interno_porcent <= 69.999){
                $notaInternos  = '3';
                $causaInternos = '% SEMILLA SANA';
            } else if($muestras->amarillas_porcent >= 10.0001){
                $notaInternos  = '3';
                $causaInternos = 'AMARILLAS';
            }


            //RENDIMIENTO
            if($muestras->peso_muestra > 0){
                $rendimientoPorcent = $muestras->peso_semillas*100/$muestras->peso_muestra;
            } else {
                $rendimientoPorcent = 0;
            }


            //SEMILLA SANA
            $totalSemillaSanaFrutos    = $muestras->frutos_muestras-$muestras->total_internos-$muestras->light_ambar-$muestras->ambar-$muestras->amarillas;
            $totalSemillaSanaPorcent   = 100-$muestras->total_internos_porcent-$muestras->light_ambar_porcent-$muestras->ambar_porcent-$muestras->amarillas_porcent;

           $muestras->semilla_sana_interno                = $totalSemillaSanaFrutos;
           $muestras->semilla_sana_interno_porcent        = number_format($totalSemillaSanaPorcent, 2);
           $muestras->nota_externos                       = $notaExternos;
           $muestras->causa_externos                      = $causaExternos;
           $muestras->nota_internos                       = $notaInternos;
           $muestras->causa_internos                      = $causaInternos;
           $muestras->rendimiento_porcent                 = number_format($rendimientoPorcent, 2);
           $muestras->save();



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



             $recepciones         = NuecesRecepcion::find($id);


              //Guardar Muestra
             $LastNum      = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->latest()->first();
             if($LastNum == ""){
                $Numero    = 0+1;
                $tipo      = 'MUESTRA';
              }
              else{
                $Numero    = $LastNum->numero+1;
                $tipo      = 'CONTRAMUESTRA';
              }


             $muestras = new NuecesRecepcionMuestra();
             $muestras->temporada                 = $recepciones->temporada;
             $muestras->codigo                    = $recepciones->codigo;
             $muestras->exportadora_id            = $recepciones->exportadora_id;
             $muestras->exportadora               = $recepciones->exportadora;
             $muestras->productor_id              = $recepciones->productor_id;
             $muestras->productor                 = $recepciones->productor;
             $muestras->campo_id                  = $recepciones->campo_id;
             $muestras->campo                     = $recepciones->campo;
             $muestras->csg                       = $recepciones->csg;
             $muestras->especie_id                = $recepciones->especie_id;
             $muestras->especie                   = $recepciones->especie;
             $muestras->variedad_id               = $recepciones->variedad_id;
             $muestras->variedad                  = $recepciones->variedad;
             $muestras->fecha_inspeccion          = $recepciones->fecha_inspeccion;

             $muestras->numero                    = $Numero;
             $muestras->tipo                      = $tipo;
             $muestras->frutos_muestras           = '100';
             $muestras->recepcion_id              = $recepciones->id;
             $muestras->save();


             return redirect(url('Nueces/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $Numero ]))
                 ->with('New-muestra', 'ok');

         }





          //ELIMINAR MUESTRA INFORME
         public function SamplesDelete($id)
         {

             $muestras         =  NuecesRecepcionMuestra::find($id);
             $imagenes         =  NuecesRecepcionImagen::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();


             foreach ($imagenes as $delete) {
                 $imagenesDelete = NuecesRecepcionImagen::where('id', $delete->id)->where('numero', $muestras->numero)->first();
                 if(Storage::delete($imagenesDelete->imagen)){
                     $imagenesDelete->delete();
                 }
             }


             $muestras->delete();

             return back()
                 ->with('Delete-registro', 'ok');


         }


































}
