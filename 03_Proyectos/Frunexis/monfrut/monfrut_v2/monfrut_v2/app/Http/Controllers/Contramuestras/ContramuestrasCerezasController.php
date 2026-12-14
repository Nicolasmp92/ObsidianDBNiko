<?php



namespace App\Http\Controllers\Contramuestras;



use App\Exports\Contramuestras\CerezasContramuestrasExport;

use App\Http\Controllers\Controller;

use App\Models\Contramuestras\Cerezas\CerezasContramuestra;

use App\Models\Contramuestras\Cerezas\CerezasContramuestraImagen;

use App\Models\Data\Inspector;

use App\Models\Especies\Calibre;

use App\Models\Especies\Especie;

use App\Models\Especies\Variedad;

use App\Models\Exportadoras\Exportadora;

use App\Models\Exportadoras\ExportadoraEmbalaje;

use App\Models\Productores\Productor;

use App\Models\Productores\ProductorCampo;

use App\Models\Temporadas\UsoTemporada;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Str;

use Intervention\Image\Facades\Image;

use Maatwebsite\Excel\Facades\Excel;

use Carbon\Carbon;

use Barryvdh\DomPDF\Facade\Pdf;













class ContramuestrasCerezasController extends Controller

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







        $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();

        $especies            = Especie::find(1);

        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();

        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();

        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();











        //Request

        $RequestExportadoras           = $request->exportadora_id;

        $RequestProductores            = $request->productor_id;

        $RequestCampos                 = $request->campo_id;

        $RequestVariedades             = $request->variedad_id;











        $contramuestras   = CerezasContramuestra::whereBetween('fecha_inspeccion', [$fromDate, $toDate])

            ->where('especie_id', $especies->id)

            ->Exportadoras($RequestExportadoras)

            ->Productores($RequestProductores)

            ->Campos($RequestCampos)

            ->Variedad($RequestVariedades)

            ->orderBy('id', 'Desc')

            ->paginate(10);













        return view('Contramuestras.Cerezas.Index')

            ->with('exportadoras', $exportadoras)

            ->with('especies', $especies)

            ->with('inspectores', $inspectores)

            ->with('productores', $productores)

            ->with('contramuestras', $contramuestras)

            ->with('variedades', $variedades);





    }















    //GUARDAR

    public function Save(Request $request)

    {



        //Temporada

        $temporada          = UsoTemporada::find(1);



        //Find

        $exportadora        = Exportadora::find($request->exportadora_id);

        $productor          = Productor::find($request->productor_id);

        $campo              = ProductorCampo::find($request->campo_id);

        $variedad           = Variedad::find($request->variedad_id);





        $contramuestras = new CerezasContramuestra();

        $contramuestras->exportadora_id         = $exportadora->id;

        $contramuestras->productor_id           = $productor->id;

        $contramuestras->csg                    = $campo->csg;

        $contramuestras->campo_id               = $campo->id;

        $contramuestras->especie_id             = $request->especie_id;

        $contramuestras->variedad_id            = $variedad->id;

        $contramuestras->inspector              = $request->inspector;

        $contramuestras->fecha_proceso          = $request->fecha_proceso;

        $contramuestras->fecha_inspeccion       = $request->fecha_inspeccion;

        $contramuestras->lote                   = $request->lote;

        $contramuestras->planta                 = $request->planta;

        $contramuestras->temporada              = $temporada->temporada;

        $contramuestras->estado                 = 'Activo';

        $contramuestras->save();









        return redirect()->route('contramuestras.cerezas.edit', $contramuestras->id);

    }

















    //EDIT

    public function Edit($id)

    {



        $contramuestras = CerezasContramuestra::find($id);

        $embalajes      = ExportadoraEmbalaje::where('exportadora_id', $contramuestras->exportadora_id)->where('especie_id', $contramuestras->especie_id)->where('estado', 'Activo')->get();

        $calibres       = Calibre::where('especie_id', $contramuestras->especie_id)->where('estado', 'Activo')->where('nombre', '!=', 'PRECALIBRE')->orderBy('numero_orden')->get();

        $imagenes       = CerezasContramuestraImagen::where('contramuestra_id', $contramuestras->id)->get();

        $imagenCount    = CerezasContramuestraImagen::where('contramuestra_id', $contramuestras->id)->count();









        return view('Contramuestras.Cerezas.Editar')

            ->with('contramuestras', $contramuestras)

            ->with('embalajes', $embalajes)

            ->with('calibres', $calibres)

            ->with('imagenes', $imagenes)

            ->with('imagenCount', $imagenCount);



    }















    //UPDATE

    public function Update(Request $request, $id)

    {





        $contramuestras = CerezasContramuestra::find($id);



        $embalajeFind   = ExportadoraEmbalaje::where('exportadora_id', $contramuestras->exportadora_id)->where('especie_id', $contramuestras->especie_id)->where('estado', 'Activo')->where('embalaje', $request->embalaje)->first();





        $contramuestras->embalaje                        = $embalajeFind->embalaje;

        $contramuestras->etiqueta                        = $embalajeFind->etiqueta;

        $contramuestras->peso_std                        = $embalajeFind->peso_std;

        $contramuestras->temperatura                     = $request->temperatura;

        $contramuestras->brix                            = $request->brix;

        $contramuestras->frutos_muestra                  = $request->frutos_muestra;

        $contramuestras->peso_proceso                    = $request->peso_proceso;

        $contramuestras->peso_inspeccion                 = $request->peso_inspeccion;

        $contramuestras->apariencia_apertura             = $request->apariencia_apertura;

        $contramuestras->condicion_pedicelar             = $request->condicion_pedicelar;

        $contramuestras->calibre                         = $request->calibre;



        //Calidad

        $contramuestras->sobre_calibre                   = $request->sobre_calibre;

        $contramuestras->sobre_calibre_porcent           = $request->sobre_calibre_porcent;

        $contramuestras->bajo_calibre                    = $request->bajo_calibre;

        $contramuestras->bajo_calibre_porcent            = $request->bajo_calibre_porcent;

        $contramuestras->calibre_ok                      = $request->calibre_ok;

        $contramuestras->calibre_ok_porcent              = $request->calibre_ok_porcent;

        $contramuestras->falta_color                     = $request->falta_color;

        $contramuestras->falta_color_porcent             = $request->falta_color_porcent;

        $contramuestras->deformes                        = $request->deformes;

        $contramuestras->deformes_porcent                = $request->deformes_porcent;

        $contramuestras->dobles                          = $request->dobles;

        $contramuestras->dobles_porcent                  = $request->dobles_porcent;

        $contramuestras->manchas                         = $request->manchas;

        $contramuestras->manchas_porcent                 = $request->manchas_porcent;

        $contramuestras->golpe_sol                       = $request->golpe_sol;

        $contramuestras->golpe_sol_porcent               = $request->golpe_sol_porcent;

        $contramuestras->russet                          = $request->russet;

        $contramuestras->russet_porcent                  = $request->russet_porcent;

        $contramuestras->sutura_completa                 = $request->sutura_completa;

        $contramuestras->sutura_completa_porcent         = $request->sutura_completa_porcent;

        $contramuestras->virosis                         = $request->virosis;

        $contramuestras->virosis_porcent                 = $request->virosis_porcent;

        $contramuestras->otros_calidad                   = $request->otros_calidad;

        $contramuestras->otros_calidad_porcent           = $request->otros_calidad_porcent;

        $contramuestras->sum_calidad                     = $request->sum_calidad;



        //Condición

        $contramuestras->ausencia_pedicelo                             = $request->ausencia_pedicelo;

        $contramuestras->ausencia_pedicelo_porcent                     = $request->ausencia_pedicelo_porcent;

        $contramuestras->deshidratacion                                = $request->deshidratacion;

        $contramuestras->deshidratacion_porcent                        = $request->deshidratacion_porcent;

        $contramuestras->deshidratacion_pedicelo_leve                  = $request->deshidratacion_pedicelo_leve;

        $contramuestras->deshidratacion_pedicelo_leve_porcent          = $request->deshidratacion_pedicelo_leve_porcent;

        $contramuestras->deshidratacion_pedicelo_severo                = $request->deshidratacion_pedicelo_severo;

        $contramuestras->deshidratacion_pedicelo_severo_porcent        = $request->deshidratacion_pedicelo_severo_porcent;

        $contramuestras->blandos                                       = $request->blandos;

        $contramuestras->blandos_porcent                               = $request->blandos_porcent;

        $contramuestras->heridas                                       = $request->heridas;

        $contramuestras->heridas_porcent                               = $request->heridas_porcent;

        $contramuestras->cicatrizadas                                  = $request->cicatrizadas;

        $contramuestras->cicatrizadas_porcent                          = $request->cicatrizadas_porcent;

        $contramuestras->machucones                                    = $request->machucones;

        $contramuestras->machucones_porcent                            = $request->machucones_porcent;

        $contramuestras->partiduras                                    = $request->partiduras;

        $contramuestras->partiduras_porcent                            = $request->partiduras_porcent;

        $contramuestras->partidura_apical                              = $request->partidura_apical;

        $contramuestras->partidura_apical_porcent                      = $request->partidura_apical_porcent;

        $contramuestras->partidura_estrella                            = $request->partidura_estrella;

        $contramuestras->partidura_estrella_porcent                    = $request->partidura_estrella_porcent;

        $contramuestras->pitting_leve                                  = $request->pitting_leve;

        $contramuestras->pitting_leve_porcent                          = $request->pitting_leve_porcent;

        $contramuestras->pitting_severo                                = $request->pitting_severo;

        $contramuestras->pitting_severo_porcent                        = $request->pitting_severo_porcent;

        $contramuestras->piel_lagarto                                  = $request->piel_lagarto;

        $contramuestras->piel_lagarto_porcent                          = $request->piel_lagarto_porcent;

        $contramuestras->dano_insecto                                  = $request->dano_insecto;

        $contramuestras->dano_insecto_porcent                          = $request->dano_insecto_porcent;

        $contramuestras->pudricion                                     = $request->pudricion;

        $contramuestras->pudricion_porcent                             = $request->pudricion_porcent;

        $contramuestras->dano_pajaros                                  = $request->dano_pajaros;

        $contramuestras->dano_pajaros_porcent                          = $request->dano_pajaros_porcent;

        $contramuestras->residuos                                      = $request->residuos;

        $contramuestras->residuos_porcent                              = $request->residuos_porcent;

        $contramuestras->sobremadurez                                  = $request->sobremadurez;

        $contramuestras->sobremadurez_porcent                          = $request->sobremadurez_porcent;

        $contramuestras->sutura_abierta                                = $request->sutura_abierta;

        $contramuestras->sutura_abierta_porcent                        = $request->sutura_abierta_porcent;

        $contramuestras->dano_quimico                                  = $request->dano_quimico;

        $contramuestras->dano_quimico_porcent                          = $request->dano_quimico_porcent;

        $contramuestras->otros_condicion                               = $request->otros_condicion;

        $contramuestras->otros_condicion_porcent                       = $request->otros_condicion_porcent;

        $contramuestras->sum_condicion                                 = $request->sum_condicion;

        $contramuestras->frutos_sanos_porcent                          = $request->frutos_sanos_porcent;

        $contramuestras->total_defectos                                = $request->total_defectos;

        $contramuestras->observaciones                                 = $request->observaciones;

        $contramuestras->save();







        return back()

            ->with('Update-registro', 'ok');

    }













    //DELETE

    public function Delete($id)

    {





        $imagenes        =  CerezasContramuestraImagen::where('contramuestra_id', $id)->get();



        foreach ($imagenes as $delete) {

            $imagenesDelete = CerezasContramuestraImagen::where('id', $delete->id)->first();



             if(Storage::delete($imagenesDelete->imagenes)){

                $imagenesDelete->delete();

            }

         }





         $contramuestras  = CerezasContramuestra::find($id);

         $contramuestras->delete();







        return back()

            ->with('Delete-registro', 'ok');

    }



























     //*******************INFO************************ */

     public function Info($id)

     {



        $contramuestras      = CerezasContramuestra::find($id);

        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();

        $productores         = Productor::orderBy('razon_social')->where('exportadora_id', $contramuestras->exportadora->id)->where('estado', 'Activo')->get();
        $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();








        return view('Contramuestras.Cerezas.Informacion')

            ->with('contramuestras', $contramuestras)

            ->with('inspectores', $inspectores)

            ->with('productores', $productores)
            ->with('exportadoras', $exportadoras);



     }













     //INFO UPDATE

     public function InfoUpdate(Request $request, $id)

     {



         $contramuestras      = CerezasContramuestra::find($id);



         //Find

         $exportadora        = Exportadora::find($request->exportadora_id);

         $productor          = Productor::find($request->productor_id);

         $campo              = ProductorCampo::find($request->campo_id);

         $variedad           = Variedad::find($request->variedad_id);



         $contramuestras->exportadora_id         = $exportadora->id;

         $contramuestras->productor_id           = $productor->id;

         $contramuestras->csg                    = $campo->csg;

         $contramuestras->campo_id               = $campo->id;

         $contramuestras->especie_id             = $request->especie_id;

         $contramuestras->variedad_id            = $variedad->id;

         $contramuestras->inspector              = $request->inspector;

         $contramuestras->fecha_proceso          = $request->fecha_proceso;

         $contramuestras->fecha_inspeccion       = $request->fecha_inspeccion;

         $contramuestras->lote                   = $request->lote;

         $contramuestras->planta                 = $request->planta;

         $contramuestras->estado                 = $request->estado;

         $contramuestras->save();









        return back()

            ->with('Update-registro', 'ok');



     }







































































    //*******************IMAGENES************************ */

    public function ImgSave(Request $request, $id)

    {



        $contramuestras = CerezasContramuestra::find($id);





        foreach($request->destino as $key=>$destino){



            $gallery      = $request->destino[$key];

            $extension    = $request->destino[$key]->extension();

            $name         = Str::uuid().'.'.$extension;



            $ruta         = storage_path().'/app/public/Contramuestras/Cerezas/'.$name;

            Image::make($request->destino[$key])->resize(640, 480)->save($ruta);







            $imagenes = new CerezasContramuestraImagen();



            $imagenes->imagenes                           = 'public/Contramuestras/Cerezas/'.$name;

            $imagenes->contramuestra_id                   = $contramuestras->id;

            $imagenes->save();



        }







        return back()

            ->with('Guardar-registro', 'ok');

    }













    //UPDATE DESCRIPCION IMAGENES

    public function ImgUpdate(Request $request)

    {



        foreach($request->imagen as $key => $items){



            $update['id']                              = $request->imagen[$key];

            $update['descripcion']                     = $request->descripcion[$key];



            DB::table('contramuestras_cerezas_imagenes')->where('id', $request->imagen[$key])->update($update);



        }



        return back()

            ->with('Update-registro', 'ok');



    }

























    //ELIMINAR IMAGENES

    public function ImgDelete(Request $request)

    {



        $deletes = $request->borrarRegistros;



        foreach ($deletes as $delete) {



        $imagenes = CerezasContramuestraImagen::where('id', $delete)->first();



            if(Storage::delete($imagenes->imagenes)){

            $imagenes->delete();



        }

        }



        return back()

            ->with('Delete-registro', 'ok');



    }







































    //*******************CONSOLIDADO************************ */

    public function Consolidado(Request $request)

    {





        $exportadora = Exportadora::find($request->exportadora_id);





        //Temporada

        $temporada          = UsoTemporada::find(1);



        if($request->start_date == ""){

           $fromDate           = $temporada->fecha_inicio;

           $toDate             = $temporada->fecha_termino;

        } else {

           $fromDate           = $request->start_date;

           $toDate             = $request->end_date;

        }







        $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();

        $especies            = Especie::find(1);

        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();

        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();





         //Request

         $RequestProductores            = $request->productor_id;

         $RequestCSG                    = $request->csg;

         $RequestVariedades             = $request->variedad_id;











         $contramuestras   = CerezasContramuestra::whereBetween('fecha_inspeccion', [$fromDate, $toDate])

             ->where('exportadora_id', $exportadora->id)

             ->where('especie_id', $especies->id)

             ->Productores($RequestProductores)

             ->CSG($RequestCSG)

             ->Variedad($RequestVariedades)

             ->orderBy('id', 'Desc')

             ->paginate(20);









        return view('Contramuestras.Cerezas.Consolidado')

            ->with('exportadora', $exportadora)

            ->with('exportadoras', $exportadoras)

            ->with('productores', $productores)

            ->with('contramuestras', $contramuestras)

            ->with('variedades', $variedades)

            //Request

            ->with('RequestProductores', $RequestProductores)

            ->with('RequestCSG', $RequestCSG)

            ->with('RequestVariedades', $RequestVariedades);





    }



















    //EXCEL EXPORT

    public function ExportExcel(Request $request)

    {



        $temporada          = UsoTemporada::find(1);

        $fromDate           = $temporada->fecha_inicio;

        $toDate             = $temporada->fecha_termino;



         //Request

         $RequestProductores            = $request->productor_id;

         $RequestCSG                    = $request->csg;

         $RequestVariedades             = $request->variedad_id;

         $Exportadora                   = $request->exportadora_id;





        return Excel::download(new CerezasContramuestrasExport($fromDate, $toDate, $RequestProductores, $RequestCSG, $RequestVariedades, $Exportadora), 'Consolidado Contramuestras Cerezas - Monfrut.xlsx');



    }

















    //INFORME PDF

    public function PDF($id)

    {



        $fecha     = Carbon::now();



        $contramuestras        = CerezasContramuestra::find($id);

        $imagenes              = CerezasContramuestraImagen::where('contramuestra_id', $contramuestras->id)->get();





        $pdf = PDF::loadView('Contramuestras.Cerezas.PDF',

             compact(

                 'fecha',

                 'contramuestras',

                 'imagenes',



             ));



             $pdf->set_option('isRemoteEnabled', true);

             $pdf->set_option('defaultFont', 'sans-serif');

            //  $pdf->setPaper('LETTER', 'landscape');





             return $pdf->stream('Informe de Contramuestra.Pdf');





    }































}

