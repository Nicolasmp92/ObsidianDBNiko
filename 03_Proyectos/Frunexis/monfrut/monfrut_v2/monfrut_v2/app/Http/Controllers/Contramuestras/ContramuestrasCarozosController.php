<?php



namespace App\Http\Controllers\Contramuestras;



use App\Http\Controllers\Carozos\CarozosController;

use App\Http\Controllers\Controller;

use App\Models\Contramuestras\Carozos\CarozosContramuestra;

use App\Models\Contramuestras\Carozos\CarozosContramuestraImagen;

use App\Models\Data\Inspector;

use App\Models\Especies\Calibre;

use App\Models\Especies\Especie;

use App\Models\Especies\Variedad;

use App\Models\Exportadoras\Exportadora;

use App\Models\Exportadoras\ExportadoraCalibre;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Exportadoras\ExportadoraEmail;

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











class ContramuestrasCarozosController extends Controller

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

        $especies            = Especie::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();

        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();

        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();

        $variedades          = Variedad::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();











        //Request

        $RequestExportadoras           = $request->exportadora_id;

        $RequestProductores            = $request->productor_id;

        $RequestCampos                 = $request->campo_id;

        $RequestVariedades             = $request->variedad_id;











        $contramuestras   = CarozosContramuestra::whereBetween('fecha_inspeccion', [$fromDate, $toDate])

            ->Exportadoras($RequestExportadoras)

            ->Productores($RequestProductores)

            ->Campos($RequestCampos)

            ->Variedad($RequestVariedades)

            ->orderBy('id', 'Desc')

            ->paginate(10);













        return view('Contramuestras.Carozos.Index')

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

        $especie            = Especie::find($request->especie_id);





        $contramuestras = new CarozosContramuestra();

        $contramuestras->exportadora_id         = $exportadora->id;

        $contramuestras->exportadora_nombre     = $exportadora->nombre;

        $contramuestras->productor_id           = $productor->id;

        $contramuestras->productor_nombre       = $productor->razon_social;

        $contramuestras->csg                    = $request->csg;

        $contramuestras->campo_id               = $campo->id;

        $contramuestras->especie_id             = $especie->id;

        $contramuestras->especie_nombre         = $especie->nombre;

        $contramuestras->variedad_id            = $variedad->id;

        $contramuestras->variedad_nombre        = $variedad->nombre;

        $contramuestras->inspector              = $request->inspector;

        $contramuestras->fecha_proceso          = $request->fecha_proceso;

        $contramuestras->fecha_inspeccion       = $request->fecha_inspeccion;

        $contramuestras->lote                   = $request->lote;

        $contramuestras->planta                 = $request->planta;

        $contramuestras->temporada              = $temporada->temporada;

        $contramuestras->estado                 = 'Activo';

        $contramuestras->save();









        return redirect()->route('contramuestras.carozos.edit', $contramuestras->id);

    }

















    //EDIT

    public function Edit($id)

    {



        $contramuestras = CarozosContramuestra::find($id);

        $embalajes      = ExportadoraEmbalaje::where('exportadora_id', $contramuestras->exportadora_id)->where('especie_id', $contramuestras->especie_id)->where('estado', 'Activo')->get();

         //Calibres
         $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $contramuestras->exportadora_id)->where('especie_id', $contramuestras->especie_id)->where('variedad_id', $contramuestras->variedad_id)->where('estado', 'Activo')->count();
         if($CalibresVariedad > 0){
             $calibres           = ExportadoraCalibreVariedad::where('exportadora_id', $contramuestras->exportadora_id)->where('especie_id', $contramuestras->especie_id)->where('variedad_id', $contramuestras->variedad_id)->where('estado', 'Activo')->get();
         } else {
             $calibres           = ExportadoraCalibreEspecie::where('exportadora_id', $contramuestras->exportadora_id)->where('especie_id', $contramuestras->especie_id)->where('estado', 'Activo')->get();
         }






        $imagenes       = CarozosContramuestraImagen::where('contramuestra_id', $contramuestras->id)->get();

        $imagenCount    = CarozosContramuestraImagen::where('contramuestra_id', $contramuestras->id)->count();









        return view('Contramuestras.Carozos.Editar')

            ->with('contramuestras', $contramuestras)

            ->with('embalajes', $embalajes)

            ->with('calibres', $calibres)

            ->with('imagenes', $imagenes)

            ->with('imagenCount', $imagenCount);



    }















    //UPDATE

    public function Update(Request $request, $id)

    {





        $contramuestras = CarozosContramuestra::find($id);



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

        $contramuestras->plu_numero                      = $request->plu_numero;

        $contramuestras->calibre                         = $request->calibre;



        //PSI

        $contramuestras->psi_1                         = $request->psi_1;

        $contramuestras->psi_2                         = $request->psi_2;

        $contramuestras->psi_3                         = $request->psi_3;

        $contramuestras->psi_4                         = $request->psi_4;

        $contramuestras->psi_5                         = $request->psi_5;

        $contramuestras->psi_6                         = $request->psi_6;

        $contramuestras->psi_7                         = $request->psi_7;

        $contramuestras->psi_8                         = $request->psi_8;

        $contramuestras->psi_9                         = $request->psi_9;

        $contramuestras->psi_10                        = $request->psi_10;

        $contramuestras->psi_11                        = $request->psi_11;

        $contramuestras->psi_12                        = $request->psi_12;

        $contramuestras->brix_1                        = $request->brix_1;

        $contramuestras->brix_2                        = $request->brix_2;

        $contramuestras->brix_3                        = $request->brix_3;

        $contramuestras->brix_4                        = $request->brix_4;

        $contramuestras->brix_5                        = $request->brix_5;

        $contramuestras->brix_6                        = $request->brix_6;



        //Calidad

        $contramuestras->sin_plu                         = $request->sin_plu;

        $contramuestras->sin_plu_porcent                 = $request->sin_plu_porcent;

        $contramuestras->con_plu                         = $request->con_plu;

        $contramuestras->con_plu_porcent                 = $request->con_plu_porcent;

        $contramuestras->sobre_calibre                   = $request->sobre_calibre;

        $contramuestras->sobre_calibre_porcent           = $request->sobre_calibre_porcent;

        $contramuestras->bajo_calibre                    = $request->bajo_calibre;

        $contramuestras->bajo_calibre_porcent            = $request->bajo_calibre_porcent;

        $contramuestras->calibre_ok                      = $request->calibre_ok;

        $contramuestras->calibre_ok_porcent              = $request->calibre_ok_porcent;



        $contramuestras->fondo_verde                     = $request->fondo_verde;

        $contramuestras->fondo_verde_porcent             = $request->fondo_verde_porcent;

        $contramuestras->falta_cubrimiento               = $request->falta_cubrimiento;

        $contramuestras->falta_cubrimiento_porcent       = $request->falta_cubrimiento_porcent;

        $contramuestras->heridas_cicatrizadas            = $request->heridas_cicatrizadas;

        $contramuestras->heridas_cicatrizadas_porcent    = $request->heridas_cicatrizadas_porcent;

        $contramuestras->russet                          = $request->russet;

        $contramuestras->russet_porcent                  = $request->russet_porcent;

        $contramuestras->manchas_roce                    = $request->manchas_roce;

        $contramuestras->manchas_roce_porcent            = $request->manchas_roce_porcent;

        $contramuestras->golpe_sol                       = $request->golpe_sol;

        $contramuestras->golpe_sol_porcent               = $request->golpe_sol_porcent;

        $contramuestras->deformes                        = $request->deformes;

        $contramuestras->deformes_porcent                = $request->deformes_porcent;

        $contramuestras->inking                          = $request->inking;

        $contramuestras->inking_porcent                  = $request->inking_porcent;

        $contramuestras->virosis                         = $request->virosis;

        $contramuestras->virosis_porcent                 = $request->virosis_porcent;

        $contramuestras->otros_calidad                   = $request->otros_calidad;

        $contramuestras->otros_calidad_porcent           = $request->otros_calidad_porcent;

        $contramuestras->sum_calidad                     = $request->sum_calidad;



        //Condición

        $contramuestras->carozo_partido                  = $request->carozo_partido;

        $contramuestras->carozo_partido_porcent          = $request->carozo_partido_porcent;

        $contramuestras->deshidratacion                  = $request->deshidratacion;

        $contramuestras->deshidratacion_porcent          = $request->deshidratacion_porcent;

        $contramuestras->desgarro_peduncular             = $request->desgarro_peduncular;

        $contramuestras->desgarro_peduncular_porcent     = $request->desgarro_peduncular_porcent;

        $contramuestras->fruta_elastica                  = $request->fruta_elastica;

        $contramuestras->fruta_elastica_porcent          = $request->fruta_elastica_porcent;

        $contramuestras->grieta_crecimiento              = $request->grieta_crecimiento;

        $contramuestras->grieta_crecimiento_porcent      = $request->grieta_crecimiento_porcent;

        $contramuestras->sutura_abierta                  = $request->sutura_abierta;

        $contramuestras->sutura_abierta_porcent          = $request->sutura_abierta_porcent;

        $contramuestras->fruta_blanda                    = $request->fruta_blanda;

        $contramuestras->fruta_blanda_porcent            = $request->fruta_blanda_porcent;

        $contramuestras->machucones                      = $request->machucones;

        $contramuestras->machucones_porcent              = $request->machucones_porcent;

        $contramuestras->punta_blanda                    = $request->punta_blanda;

        $contramuestras->punta_blanda_porcent            = $request->punta_blanda_porcent;

        $contramuestras->heridas                         = $request->heridas;

        $contramuestras->heridas_porcent                 = $request->heridas_porcent;

        $contramuestras->dano_insectos                   = $request->dano_insectos;

        $contramuestras->dano_insectos_porcent           = $request->dano_insectos_porcent;

        $contramuestras->pudricion                       = $request->pudricion;

        $contramuestras->pudricion_porcent               = $request->pudricion_porcent;

        $contramuestras->residuos_quimicos               = $request->residuos_quimicos;

        $contramuestras->residuos_quimicos_porcent       = $request->residuos_quimicos_porcent;

        $contramuestras->presencia_insectos              = $request->presencia_insectos;

        $contramuestras->presencia_insectos_porcent      = $request->presencia_insectos_porcent;

        $contramuestras->otros_condicion                 = $request->otros_condicion;

        $contramuestras->otros_condicion_porcent         = $request->otros_condicion_porcent;



        $contramuestras->sum_condicion                   = $request->sum_condicion;

        $contramuestras->frutos_sanos_porcent            = $request->frutos_sanos_porcent;

        $contramuestras->total_defectos                  = $request->total_defectos;

        $contramuestras->observaciones                   = $request->observaciones;

        $contramuestras->save();







        return back()

            ->with('Update-registro', 'ok');

    }













    //DELETE

    public function Delete($id)

    {





        $imagenes        =  CarozosContramuestraImagen::where('contramuestra_id', $id)->get();



        foreach ($imagenes as $delete) {

            $imagenesDelete = CarozosContramuestraImagen::where('id', $delete->id)->first();



             if(Storage::delete($imagenesDelete->imagenes)){

                $imagenesDelete->delete();

            }

         }





         $contramuestras  = CarozosContramuestra::find($id);

         $contramuestras->delete();







        return back()

            ->with('Delete-registro', 'ok');

    }



























     //*******************INFO************************ */

     public function Info($id)

     {



        $contramuestras      = CarozosContramuestra::find($id);

        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();

        $productores         = Productor::orderBy('razon_social')->where('exportadora_id', $contramuestras->exportadora->id)->where('estado', 'Activo')->get();

        $especies            = Especie::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();
        $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();






        return view('Contramuestras.Carozos.Informacion')

            ->with('contramuestras', $contramuestras)

            ->with('inspectores', $inspectores)

            ->with('productores', $productores)

            ->with('especies', $especies)
            ->with('exportadoras', $exportadoras);



     }













     //INFO UPDATE

     public function InfoUpdate(Request $request, $id)

     {



         $contramuestras      = CarozosContramuestra::find($id);



         //Find

         $exportadora        = Exportadora::find($request->exportadora_id);

         $productor          = Productor::find($request->productor_id);

         $campo              = ProductorCampo::find($request->campo_id);

         $variedad           = Variedad::find($request->variedad_id);

         $especie            = Especie::find($request->especie_id);





         $contramuestras->exportadora_id         = $exportadora->id;

         $contramuestras->exportadora_nombre     = $exportadora->nombre;

         $contramuestras->productor_id           = $productor->id;

         $contramuestras->productor_nombre       = $productor->razon_social;

         $contramuestras->csg                    = $request->csg;

         $contramuestras->campo_id               = $campo->id;

         $contramuestras->especie_id             = $especie->id;

         $contramuestras->especie_nombre         = $especie->nombre;

         $contramuestras->variedad_id            = $variedad->id;

         $contramuestras->variedad_nombre        = $variedad->nombre;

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



        $contramuestras = CarozosContramuestra::find($id);





        foreach($request->destino as $key=>$destino){



            $gallery      = $request->destino[$key];

            $extension    = $request->destino[$key]->extension();

            $name         = Str::uuid().'.'.$extension;



            $ruta         = storage_path().'/app/public/Contramuestras/Carozos/'.$name;

            Image::make($request->destino[$key])->resize(640, 480)->save($ruta);







            $imagenes = new CarozosContramuestraImagen();



            $imagenes->imagenes                           = 'public/Contramuestras/Carozos/'.$name;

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



            DB::table('contramuestras_carozos_imagenes')->where('id', $request->imagen[$key])->update($update);



        }



        return back()

            ->with('Update-registro', 'ok');



    }

























    //ELIMINAR IMAGENES

    public function ImgDelete(Request $request)

    {



        $deletes = $request->borrarRegistros;



        foreach ($deletes as $delete) {



        $imagenes = CarozosContramuestraImagen::where('id', $delete)->first();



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

        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();

        $especies            = Especie::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();

        $variedades          = Variedad::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();





         //Request

         $RequestProductores            = $request->productor_id;

         $RequestCSG                    = $request->csg;

         $RequestVariedades             = $request->variedad_id;











         $contramuestras   = CarozosContramuestra::whereBetween('fecha_inspeccion', [$fromDate, $toDate])

             ->where('exportadora_id', $exportadora->id)

             ->Productores($RequestProductores)

             ->CSG($RequestCSG)

             ->Variedad($RequestVariedades)

             ->orderBy('id', 'Desc')

             ->get();









        return view('Contramuestras.Carozos.Consolidado')

            ->with('exportadora', $exportadora)

            ->with('exportadoras', $exportadoras)

            ->with('productores', $productores)

            ->with('contramuestras', $contramuestras)

            ->with('especies', $especies)

            ->with('variedades', $variedades)

            //Request

            ->with('RequestProductores', $RequestProductores)

            ->with('RequestCSG', $RequestCSG)

            ->with('RequestVariedades', $RequestVariedades);





    }



















    //EXCEL EXPORT

    // public function ExportExcel(Request $request)

    // {



    //     $temporada          = UsoTemporada::find(1);

    //     $fromDate           = $temporada->fecha_inicio;

    //     $toDate             = $temporada->fecha_termino;



    //      //Request

    //      $RequestProductores            = $request->productor_id;

    //      $RequestCSG                    = $request->csg;

    //      $RequestVariedades             = $request->variedad_id;

    //      $Exportadora                   = $request->exportadora_id;





    //     return Excel::download(new CerezasContramuestrasExport($fromDate, $toDate, $RequestProductores, $RequestCSG, $RequestVariedades, $Exportadora), 'Consolidado Contramuestras Cerezas - Monfrut.xlsx');



    // }

















    //INFORME PDF

    public function PDF($id)

    {



        $fecha     = Carbon::now();



        $contramuestras        = CarozosContramuestra::find($id);

        $imagenes              = CarozosContramuestraImagen::where('contramuestra_id', $contramuestras->id)->get();





        $pdf = PDF::loadView('Contramuestras.Carozos.PDF',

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

