<?php

namespace App\Http\Controllers\Manzana\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Manzana\Recepciones\ManzanaRecepcion;
use App\Models\Manzana\Recepciones\ManzanaRecepcionFirmeza;
use App\Models\Manzana\Recepciones\ManzanaRecepcionMuestra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ManzanaFirmezasController extends Controller
{





    public function __construct()
    {

        $this->middleware('auth');

    }




    //INDEX
    public function Index($id, $muestra)
    {


        $recepciones     = ManzanaRecepcion::find($id);
        $muestraFisrt    = ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $firmezas        = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();



        //Firmezas
        $Almidon               = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('almidon');
        $PsiMinAvg             = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('firmeza_min');
        $PsiMaxAvg             = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('firmeza_max');
        $BrixAvg               = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('brix');


        return view('Manzana.Recepciones.Firmezas')
            ->with('recepciones', $recepciones)
            ->with('muestraFisrt', $muestraFisrt)
            ->with('firmezas', $firmezas)
            //Resultados
            ->with('Almidon', $Almidon)
            ->with('PsiMinAvg', $PsiMinAvg)
            ->with('PsiMaxAvg', $PsiMaxAvg)
            ->with('BrixAvg', $BrixAvg);
    }






    //GUARDAR
    public function Save(Request $request, $id)
    {
        $recepciones     = ManzanaRecepcion::find($id);
        $muestraFisrt    = ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->muestra_numero)->first();


        $numeroMuestraLast    = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $request->muestra_numero)->latest()->first();
        $muestrasCount        = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $request->muestra_numero)->count();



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


        $muestras       = new ManzanaRecepcionFirmeza();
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
        $muestras->fecha_recepcion           = $recepciones->fecha_recepcion;
        $muestras->planta                    = $recepciones->planta;
        $muestras->lote                      = $recepciones->lote;
        $muestras->guia                      = $recepciones->guia;
        $muestras->segregacion               = $recepciones->segregacion;
        $muestras->numero                    = $request->muestra_numero;

        //Request
        $muestras->numero_muestra            = $incrementador;
        $muestras->almidon                   = $request->almidon;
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

            $update['almidon']                         = $request->almidon[$key];
            $update['firmeza_min']                     = $minPSIValor;
            $update['firmeza_max']                     = $maxPSIValor;
            $update['brix']                            = $request->brix[$key];


            DB::table('manzana_recepciones_firmezas')->where('id', $request->info[$key])->update($update);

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

        $firmezas = ManzanaRecepcionFirmeza::find($id);
        $firmezas->delete();

        return back()
            ->with('Delete-toats', 'ok');
    }





}
