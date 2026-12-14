<?php

namespace App\Http\Controllers\Contramuestras;

use App\Http\Controllers\Controller;
use App\Models\Contramuestras\Peras\PerasContramuestra;
use App\Models\Contramuestras\Peras\PerasContramuestraImagen;
use App\Models\Data\Inspector;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraCalibre;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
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




class ContramuestrasPerasController extends Controller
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
        $especies            = Especie::find(7);
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();





        //Request
        $RequestExportadoras           = $request->exportadora_id;
        $RequestProductores            = $request->productor_id;
        $RequestCampos                 = $request->campo_id;
        $RequestVariedades             = $request->variedad_id;





        $contramuestras   = PerasContramuestra::whereBetween('fecha_inspeccion', [$fromDate, $toDate])
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->Campos($RequestCampos)
            ->Variedad($RequestVariedades)
            ->orderBy('id', 'Desc')
            ->paginate(10);






        return view('Contramuestras.Peras.Index')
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


        $contramuestras = new PerasContramuestra();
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




        return redirect()->route('contramuestras.peras.edit', $contramuestras->id);
    }








    //EDIT
    public function Edit($id)
    {

        $contramuestras = PerasContramuestra::find($id);
        $embalajes      = ExportadoraEmbalaje::where('exportadora_id', $contramuestras->exportadora_id)->where('especie_id', $contramuestras->especie_id)->where('estado', 'Activo')->get();

        //Calibres
        $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $contramuestras->exportadora_id)->where('especie_id', $contramuestras->especie_id)->where('variedad_id', $contramuestras->variedad_id)->where('estado', 'Activo')->count();
        if($CalibresVariedad > 0){
            $calibres           = ExportadoraCalibreVariedad::where('exportadora_id', $contramuestras->exportadora_id)->where('especie_id', $contramuestras->especie_id)->where('variedad_id', $contramuestras->variedad_id)->where('estado', 'Activo')->get();
        } else {
            $calibres           = ExportadoraCalibreEspecie::where('exportadora_id', $contramuestras->exportadora_id)->where('especie_id', $contramuestras->especie_id)->where('estado', 'Activo')->get();
        }

        $imagenes       = PerasContramuestraImagen::where('contramuestra_id', $contramuestras->id)->get();
        $imagenCount    = PerasContramuestraImagen::where('contramuestra_id', $contramuestras->id)->count();




        return view('Contramuestras.Peras.Editar')
            ->with('contramuestras', $contramuestras)
            ->with('embalajes', $embalajes)
            ->with('calibres', $calibres)
            ->with('imagenes', $imagenes)
            ->with('imagenCount', $imagenCount);

    }







    //UPDATE
    public function Update(Request $request, $id)
    {


        $contramuestras = PerasContramuestra::find($id);

        $embalajeFind   = ExportadoraEmbalaje::where('exportadora_id', $contramuestras->exportadora_id)->where('especie_id', $contramuestras->especie_id)->where('estado', 'Activo')->where('embalaje', $request->embalaje)->first();


        $contramuestras->embalaje                        = $embalajeFind->embalaje;
        $contramuestras->etiqueta                        = $embalajeFind->etiqueta;
        $contramuestras->peso_std                        = $embalajeFind->peso_std;
        $contramuestras->temperatura                     = $request->temperatura;
        $contramuestras->frutos_muestra                  = $request->frutos_muestra;
        $contramuestras->peso_proceso                    = $request->peso_proceso;
        $contramuestras->peso_inspeccion                 = $request->peso_inspeccion;
        $contramuestras->apariencia_apertura             = $request->apariencia_apertura;
        $contramuestras->plu_numero                      = $request->plu_numero;
        $contramuestras->calibre                         = $request->calibre;
        $contramuestras->categoria                       = $request->categoria;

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

        $contramuestras->fondo_amarillo                     = $request->fondo_amarillo;
        $contramuestras->fondo_amarillo_porcent             = $request->fondo_amarillo_porcent;
        $contramuestras->dano_granizo                       = $request->dano_granizo;
        $contramuestras->dano_granizo_porcent               = $request->dano_granizo_porcent;
        $contramuestras->dano_helada                        = $request->dano_helada;
        $contramuestras->dano_helada_porcent                = $request->dano_helada_porcent;
        $contramuestras->falta_cubrimiento                  = $request->falta_cubrimiento;
        $contramuestras->falta_cubrimiento_porcent          = $request->falta_cubrimiento_porcent;
        $contramuestras->deformes                           = $request->deformes;
        $contramuestras->deformes_porcent                   = $request->deformes_porcent;
        $contramuestras->golpe_sol                          = $request->golpe_sol;
        $contramuestras->golpe_sol_porcent                  = $request->golpe_sol_porcent;
        $contramuestras->litiasis                           = $request->litiasis;
        $contramuestras->litiasis_porcent                   = $request->litiasis_porcent;
        $contramuestras->manchas                            = $request->manchas;
        $contramuestras->manchas_porcent                    = $request->manchas_porcent;
        $contramuestras->ramaleo                            = $request->ramaleo;
        $contramuestras->ramaleo_porcent                    = $request->ramaleo_porcent;
        $contramuestras->roce                               = $request->roce;
        $contramuestras->roce_porcent                       = $request->roce_porcent;
        $contramuestras->russet                             = $request->russet;
        $contramuestras->otros_calidad                   = $request->otros_calidad;
        $contramuestras->otros_calidad_porcent           = $request->otros_calidad_porcent;
        $contramuestras->sum_calidad                     = $request->sum_calidad;

        //Condición
        $contramuestras->chanchito_blanco                   = $request->chanchito_blanco;
        $contramuestras->chanchito_blanco_porcent           = $request->chanchito_blanco_porcent;
        $contramuestras->dano_polilla                       = $request->dano_polilla;
        $contramuestras->dano_polilla_porcent               = $request->dano_polilla_porcent;
        $contramuestras->desgarro_peduncular                = $request->desgarro_peduncular;
        $contramuestras->desgarro_peduncular_porcent        = $request->desgarro_peduncular_porcent;
        $contramuestras->deshidratacion                     = $request->deshidratacion;
        $contramuestras->deshidratacion_porcent             = $request->deshidratacion_porcent;
        $contramuestras->escamas                            = $request->escamas;
        $contramuestras->escamas_porcent                    = $request->escamas_porcent;
        $contramuestras->grieta_crecimiento                 = $request->grieta_crecimiento;
        $contramuestras->grieta_crecimiento_porcent         = $request->grieta_crecimiento_porcent;
        $contramuestras->herida_peduncular                  = $request->herida_peduncular;
        $contramuestras->herida_peduncular_porcent          = $request->herida_peduncular_porcent;
        $contramuestras->heridas                            = $request->heridas;
        $contramuestras->heridas_porcent                    = $request->heridas_porcent;
        $contramuestras->herida_cicatrizada                 = $request->herida_cicatrizada;
        $contramuestras->herida_cicatrizada_porcent         = $request->herida_cicatrizada_porcent;
        $contramuestras->machucones                         = $request->machucones;
        $contramuestras->machucones_porcent                 = $request->machucones_porcent;
        $contramuestras->partiduras                         = $request->partiduras;
        $contramuestras->partiduras_porcent                 = $request->partiduras_porcent;
        $contramuestras->pudriciones                        = $request->pudriciones;
        $contramuestras->pudriciones_porcent                = $request->pudriciones_porcent;
        $contramuestras->quemado_sol                        = $request->quemado_sol;
        $contramuestras->quemado_sol_porcent                = $request->quemado_sol_porcent;
        $contramuestras->residuos_quimicos                  = $request->residuos_quimicos;
        $contramuestras->residuos_quimicos_porcent          = $request->residuos_quimicos_porcent;
        $contramuestras->sobremadurez                       = $request->sobremadurez;
        $contramuestras->sobremadurez_porcent               = $request->sobremadurez_porcent;
        $contramuestras->otros_condicion                    = $request->otros_condicion;
        $contramuestras->otros_condicion_porcent            = $request->otros_condicion_porcent;

        $contramuestras->sum_condicion                  = $request->sum_condicion;
        $contramuestras->frutos_sanos_porcent           = $request->frutos_sanos_porcent;
        $contramuestras->total_defectos                 = $request->total_defectos;
        $contramuestras->observaciones                  = $request->observaciones;
        $contramuestras->save();



        return back()
            ->with('Update-registro', 'ok');
    }






    //DELETE
    public function Delete($id)
    {


        $imagenes        =  PerasContramuestraImagen::where('contramuestra_id', $id)->get();

        foreach ($imagenes as $delete) {
            $imagenesDelete = PerasContramuestraImagen::where('id', $delete->id)->first();

             if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }
         }


         $contramuestras  = PerasContramuestra::find($id);
         $contramuestras->delete();



        return back()
            ->with('Delete-registro', 'ok');
    }













     //*******************INFO************************ */
     public function Info($id)
     {

        $contramuestras      = PerasContramuestra::find($id);
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores         = Productor::orderBy('razon_social')->where('exportadora_id', $contramuestras->exportadora->id)->where('estado', 'Activo')->get();
        $especies            = Especie::orderBy('nombre')->where('familia', 'MANZANAS')->where('estado', 'Activo')->get();



        return view('Contramuestras.Peras.Informacion')
            ->with('contramuestras', $contramuestras)
            ->with('inspectores', $inspectores)
            ->with('productores', $productores)
            ->with('especies', $especies);

     }






     //INFO UPDATE
     public function InfoUpdate(Request $request, $id)
     {

         $contramuestras      = PerasContramuestra::find($id);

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

        $contramuestras = PerasContramuestra::find($id);


        foreach($request->destino as $key=>$destino){

            $gallery      = $request->destino[$key];
            $extension    = $request->destino[$key]->extension();
            $name         = Str::uuid().'.'.$extension;

            $ruta         = storage_path().'/app/public/Contramuestras/Peras/'.$name;
            Image::make($request->destino[$key])->resize(640, 480)->save($ruta);



            $imagenes = new PerasContramuestraImagen();

            $imagenes->imagenes                           = 'public/Contramuestras/Peras/'.$name;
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

            DB::table('contramuestras_peras_imagenes')->where('id', $request->imagen[$key])->update($update);

        }

        return back()
            ->with('Update-registro', 'ok');

    }












    //ELIMINAR IMAGENES
    public function ImgDelete(Request $request)
    {

        $deletes = $request->borrarRegistros;

        foreach ($deletes as $delete) {

        $imagenes = PerasContramuestraImagen::where('id', $delete)->first();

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





         $contramuestras   = PerasContramuestra::whereBetween('fecha_inspeccion', [$fromDate, $toDate])
             ->where('exportadora_id', $exportadora->id)
             ->Productores($RequestProductores)
             ->CSG($RequestCSG)
             ->Variedad($RequestVariedades)
             ->orderBy('id', 'Desc')
             ->get();




        return view('Contramuestras.Peras.Consolidado')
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

        $contramuestras        = PerasContramuestra::find($id);
        $imagenes              = PerasContramuestraImagen::where('contramuestra_id', $contramuestras->id)->get();
        $imagenesCount         = PerasContramuestraImagen::where('contramuestra_id', $contramuestras->id)->count();


        $pdf = PDF::loadView('Contramuestras.Peras.PDF',
             compact(
                 'fecha',
                 'contramuestras',
                 'imagenes',
                 'imagenesCount',

             ));

             $pdf->set_option('isRemoteEnabled', true);
             $pdf->set_option('defaultFont', 'sans-serif');
            //  $pdf->setPaper('LETTER', 'landscape');


             return $pdf->stream('Informe de Contramuestra.Pdf');


    }


}
