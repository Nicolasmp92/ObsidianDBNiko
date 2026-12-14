<?php

namespace App\Http\Controllers\Peras\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Peras\Recepciones\PerasRecepcion;
use App\Models\Peras\Recepciones\PerasRecepcionFirmeza;
use App\Models\Peras\Recepciones\PerasRecepcionMuestra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;




class PerasFirmezasController extends Controller
{




    public function __construct()
    {

        $this->middleware('auth');

    }




    //INDEX
    public function Index($id, $muestra)
    {


        $recepciones     = PerasRecepcion::find($id);
        $muestraFisrt    = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $firmezas        = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();



        //Firmezas
        $colorCubrimiento      = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('color_cubrimiento', '>', 0)->avg('color_cubrimiento');
        $colorFondo            = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('color_fondo', '>', 0)->avg('color_fondo');
        $PsiMinAvg             = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('firmeza_min', '>', 0)->avg('firmeza_min');
        $PsiMaxAvg             = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('firmeza_max', '>', 0)->avg('firmeza_max');
        $BrixAvg               = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('brix', '>', 0)->avg('brix');


        return view('Peras.Recepciones.FirmezasMuestras')
            ->with('recepciones', $recepciones)
            ->with('muestraFisrt', $muestraFisrt)
            ->with('firmezas', $firmezas)
            //Resultados
            ->with('colorCubrimiento', $colorCubrimiento)
            ->with('PsiMinAvg', $PsiMinAvg)
            ->with('PsiMaxAvg', $PsiMaxAvg)
            ->with('BrixAvg', $BrixAvg);
    }






    //GUARDAR
    public function Save(Request $request, $id)
    {

        $recepciones     = PerasRecepcion::find($id);
        $muestraFisrt    = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->muestra_numero)->first();
        $Numero          = $request->muestra_numero;


        $numeroMuestraLast    = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $request->muestra_numero)->latest()->first();
        $muestrasCount        = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $request->muestra_numero)->count();



        //PSI
        $valorPSI_1      = $request->psi_1;
        $valorPSI_2      = $request->psi_2;
        $valoresPSI      = [$valorPSI_1, $valorPSI_2];

        $maxPSIValor    = collect($valoresPSI)->max();
        $minPSIValor    = collect($valoresPSI)->min();



       if($muestrasCount > 0){

            if($numeroMuestraLast == ""){
                $incrementador = 0+1;
            }
            else{
                $incrementador = $numeroMuestraLast->numero_muestra+1;
            }

       } else {

            $incrementador = 0+1;
       }


        $muestras       = new PerasRecepcionFirmeza();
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
        $muestras->hora                       = $recepciones->hora;
        $muestras->sdp                        = $recepciones->sdp;
        $muestras->planta                     = $recepciones->planta;
        $muestras->numero                     = $Numero;

        //Request
        $muestras->muestra                   = $incrementador;
        $muestras->color_cubrimiento         = $request->color_cubrimiento;
        // $muestras->color_fondo               = $request->color_fondo;
        $muestras->firmeza_min               = $minPSIValor;
        $muestras->firmeza_max               = $maxPSIValor;
        $muestras->brix                      = $request->brix;
        $muestras->recepcion_id              = $recepciones->id;
        $muestras->save();



        return back()
            ->with('Guardar-registro', 'ok');



    }




    public function Update(Request $request)
    {


        //UPDATE
        foreach($request->info as $key => $items){

             //PSI
            if($request->psi_1[$key] != ""){
                $valorPSI_1      = $request->psi_1[$key];
            } else {
                $valorPSI_1      = 0;
            }

            if($request->psi_2[$key] != ""){
                $valorPSI_2      = $request->psi_2[$key];
            } else {
                $valorPSI_2      = 0;
            }

            $valoresPSI      = [$valorPSI_1, $valorPSI_2];

            $maxPSIValor    = collect($valoresPSI)->max();
            $minPSIValor    = collect($valoresPSI)->min();




            $update['id']                              = $request->info[$key];

            $update['color_cubrimiento']               = $request->color_cubrimiento[$key];
            $update['firmeza_min']                     = $minPSIValor;
            $update['firmeza_max']                     = $maxPSIValor;
            $update['brix']                            = $request->brix[$key];


            DB::table('peras_recepciones_firmezas')->where('id', $request->info[$key])->update($update);

        }

        return back()
            ->with('Guardar-registro', 'ok');


    }










    // //UPDATE
    // public function Update(Request $request, $id)
    // {

    //     $muestras       = ManzanaRecepcionFirmeza::find($id);

    //      //PSI
    //      $valorPSI_1      = $request->psi_1;
    //      $valorPSI_2      = $request->psi_2;
    //      $valoresPSI      = [$valorPSI_1, $valorPSI_2];

    //      $maxPSIValor    = collect($valoresPSI)->max();
    //      $minPSIValor    = collect($valoresPSI)->min();

    //     //Request
    //     $muestras->almidon                   = $request->almidon;
    //     $muestras->firmeza_min               = $minPSIValor;
    //     $muestras->firmeza_max               = $maxPSIValor;
    //     $muestras->brix                      = $request->brix;
    //     $muestras->save();


    //     return back()
    //         ->with('Update-registro', 'ok');

    // }









    //DELETE
    public function Delete($id)
    {

        $firmezas = PerasRecepcionFirmeza::find($id);
        $firmezas->delete();

        return back()
            ->with('Delete-toats', 'ok');
    }





}
