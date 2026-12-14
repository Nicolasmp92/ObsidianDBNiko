<?php

namespace App\Http\Controllers\Productores;


use App\Exports\ProductoresExport;
use App\Http\Controllers\Controller;
use App\Models\Cerezas\Recepciones\CerezasRecepcion;
use App\Models\Cerezas\Recepciones\CerezasRecepcionBrix;
use App\Models\Cerezas\Recepciones\CerezasRecepcionCalibre;
use App\Models\Cerezas\Recepciones\CerezasRecepcionColor;
use App\Models\Cerezas\Recepciones\CerezasRecepcionFirmeza;
use App\Models\Cerezas\Recepciones\CerezasRecepcionImagen;
use App\Models\Cerezas\Recepciones\CerezasRecepcionMuestra;
use App\Models\Data\Region;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Productores\ProductorEmail;
use App\Models\Productores\ProductorEspecieVariedad;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;



class ProductoresController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }




    //INDEX PRODUCTORES
    public function Index(Request $request)
    {


        $Requestexport    = $request->exportadora;
        $Requestproductor = $request->razon_social;
        $regiones          = Region::orderBy('id', 'asc')->get();
        $exportadoras      = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $productoresList   = Productor::orderBy('razon_social')->get();
        $exportadorasList  = Exportadora::orderBy('nombre')->get();
        $productores       = Productor::orderBy('id', 'Desc')->Exportadora($Requestexport)->Productor($Requestproductor)->paginate(10);



        $camposCount       = ProductorCampo::count();



        return view('Productores.Index')
            ->with('regiones', $regiones)
            ->with('exportadoras', $exportadoras)
            ->with('productores', $productores)
            ->with('productoresList', $productoresList)
            ->with('exportadorasList', $exportadorasList)
            ->with('camposCount', $camposCount);
    }




    //GUARDAR PRODUCTOR
    public function Save(Request $request)
    {

        $exportadoras       = Exportadora::find($request->exportadora_id);
        $productorExist     = Productor::where('exportadora_id', $exportadoras->id)->where('razon_social', $request->razon_social)->count();




        if($productorExist > 0){
            return back()
                ->with('ValidacionProductor', 'ok');
        }  else {


            $productores = new Productor();
            $productores->razon_social             = Str::upper($request->razon_social);
            $productores->rut                      = $request->rut;
            $productores->direccion                = Str::upper($request->direccion);
            $productores->comuna                   = Str::upper($request->comuna);
            $productores->provincia                = Str::upper($request->provincia);
            $productores->region                   = Str::upper($request->region);
            $productores->persona_contacto         = Str::upper($request->persona_contacto);
            $productores->email_contacto           = $request->email_contacto;
            $productores->telefono_contacto        = $request->telefono_contacto;
            $productores->nota_segregacion         = $request->nota_segregacion;
            $productores->estado                   = $request->estado;
            $productores->exportadora_id           = $exportadoras->id;
            $productores->save();
        }



        return redirect()->route('productores.campos.index', $productores->id)
            ->with('Guardar-registro', 'ok');


    }




    //UPDATE
    public function Update(Request $request, $id)
    {


        $exportadoras      = Exportadora::find($request->exportadora_id);
        $productores       = Productor::find($id);

        $productorExist     = Productor::where('exportadora_id', $exportadoras->id)->where('razon_social', $request->razon_social)->where('id', '!=', $productores->id)->count();

        if($productorExist > 0){
            return back()
                ->with('ValidacionProductor', 'ok');
        } else {

            $productores->razon_social             = Str::upper($request->razon_social);
            $productores->rut                      = $request->rut;
            $productores->direccion                = Str::upper($request->direccion);
            $productores->comuna                   = Str::upper($request->comuna);
            $productores->provincia                = Str::upper($request->provincia);
            $productores->region                   = Str::upper($request->region);
            $productores->persona_contacto         = Str::upper($request->persona_contacto);
            $productores->email_contacto           = $request->email_contacto;
            $productores->telefono_contacto        = $request->telefono_contacto;
            $productores->nota_segregacion         = $request->nota_segregacion;
            $productores->estado                   = $request->estado;
            $productores->exportadora_id           = $exportadoras->id;
            $productores->save();



            //Campos
           ProductorCampo::where('productor_id', $productores->id)
           ->update([
               "exportadora"               => $exportadoras->nombre,
               "exportadora_id"            => $exportadoras->id,
               "productor"                 => $productores->razon_social,
               "productor_id"              => $productores->id,
           ]);



            return back()
                ->with('Update-registro', 'ok');


        }




    }



    //DELETE
    public function Delete($id)
    {
        $productores = Productor::find($id);
        $productores->delete();
        return back()
            ->with('Delete-registro', 'ok');
    }


    //EXPORT EXCEL
    public function ExportExcel(Request $request)
    {

        return Excel::download(new ProductoresExport, 'Productores Registrados - QC MANAGER.xlsx');

    }



    //*********************************************CAMPOS/PREDIOS********************************************************* */
    //INDEX
    public function CampoIndex($id)
    {


        $productores       = Productor::find($id);
        $exportadoras      = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $regiones          = Region::orderBy('id', 'asc')->get();
        $campos            = ProductorCampo::orderBy('id', 'Desc')->where('productor_id', $productores->id)->paginate(5);



        return view('Productores.Campos.Index')
            ->with('productores', $productores)
            ->with('exportadoras', $exportadoras)
            ->with('regiones', $regiones)
            ->with('campos', $campos);



    }


    public function CampoSave(Request $request, $id)
    {


        $productores     = Productor::find($id);
        $exportadora     = Exportadora::find($productores->exportadora_id);
        $campoExist      = ProductorCampo::where('productor_id', $productores->id)->where('exportadora_id', $exportadora->id)->where('csg', $request->csg)->count();



        if($campoExist > 0){

            return back()
                ->with('ValidacionCampo', 'ok');

        } else {

            $campos = new ProductorCampo();
            $campos->nombre             = Str::upper($request->nombre);
            $campos->csg                = $request->csg;
            $campos->ggn                = $request->ggn;
            $campos->estado             = $request->estado;
            $campos->exportadora        = $exportadora->nombre;
            $campos->exportadora_id     = $exportadora->id;
            $campos->productor          = $productores->razon_social;
            $campos->productor_id       = $productores->id;
            $campos->save();


        }

        return back()
            ->with('Guardar-registro', 'ok');

    }





    //EDIT
    public function CampoEdit($id)
    {

        $campos = ProductorCampo::find($id);


        return view('Productores.Campos.Editar')
            ->with('campos', $campos);

    }



    //UPDATE
    public function CampoUpdate(Request $request, $id)
    {


        $campos   = ProductorCampo::find($id);
        $campos->nombre             = Str::upper($request->nombre);
        $campos->csg                = $request->csg;
        $campos->ggn                = $request->ggn;
        $campos->estado             = $request->estado;
        $campos->save();


        return redirect()->route('productores.campos.index', $campos->productor_id)
            ->with('Update-registro', 'ok');



    }



    //DELETE
    public function CampoDelete($id)
    {

        $campos   = ProductorCampo::find($id);
        $campos->delete();


        return back()
            ->with('Delete-registro', 'ok');

    }








        //*******************************************ESPECIES VARIEDADES************************************************ */
        public function EspecieVariedadIndex($id)
        {

            $productores            = Productor::find($id);
            $regiones               = Region::orderBy('id', 'asc')->get();
            $exportadoras           = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
            $especies               = Especie::orderBy('nombre')->get();
            $especiesVariedades     = ProductorEspecieVariedad::orderBy('especie_id', 'Desc')->where('productor_id', $productores->id)->get();


            return view('Productores.Especies-Variedades.Index')
                ->with('productores', $productores)
                ->with('regiones', $regiones)
                ->with('exportadoras', $exportadoras)
                ->with('especies', $especies)
                ->with('especiesVariedades', $especiesVariedades);


        }



        //GUARDAR
        public function EspecieVariedadSave(Request $request, $id)
        {


            $productores       = Productor::find($id);
            $variedades        = Variedad::find($request->variedad_id);
            $especieExist      = ProductorEspecieVariedad::where('especie_id', $request->especie_id)->where('variedad_id', $request->variedad_id)->where('productor_id', $productores->id)->count();


            if($especieExist > 0){

                return back()
                    ->with('ValidacionEspecie', 'ok');

            } else {

                $especiesVariedades = new ProductorEspecieVariedad();
                $especiesVariedades->especie_id                 = $request->especie_id;
                $especiesVariedades->variedad_id                = $request->variedad_id;
                $especiesVariedades->variedad                   = $variedades->nombre;
                $especiesVariedades->productor_id               = $productores->id;
                $especiesVariedades->save();

            }


            return back()
                ->with('Guardar-registro', 'ok');

        }



        //ELIMINAR
        public function EspecieVariedadDelete($id)
        {


            $especiesVariedades = ProductorEspecieVariedad::find($id);
            $especiesVariedades->delete();


            return back()
                ->with('Delete-registro', 'ok');

        }

















        //*******************************************EMAILS********************************************* */
        public function EmailsIndex($id)
        {


            $productores            = Productor::find($id);
            $regiones               = Region::orderBy('id', 'asc')->get();
            $exportadoras           = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
            $emails                 = ProductorEmail::orderBy('id', 'Desc')->where('productor_id', $productores->id)->paginate(5);




            return view('Productores.Emails.Index')
                ->with('productores', $productores)
                ->with('regiones', $regiones)
                ->with('exportadoras', $exportadoras)
                ->with('emails', $emails);

        }







        //GUARDAR
        public function EmailsSave(Request $request, $id)
        {

            $productores     = Productor::find($id);
            $exportadora     = Exportadora::find($productores->exportadora_id);
            $emailExist      = ProductorEmail::where('productor_id', $productores->id)->where('exportadora_id', $exportadora->id)->where('email', $request->email)->count();
            $emailCount      = ProductorEmail::where('productor_id', $productores->id)->where('exportadora_id', $exportadora->id)->count();





            if($emailCount == 5){


                return back()
                        ->with('ValidacionEmailCount', 'ok');


            } else {


                if($emailExist > 0){


                    return back()
                        ->with('Validacion', 'ok');


                } else {



                    $emailProductor = new ProductorEmail();
                    $emailProductor->destinatario           = Str::upper($request->destinatario);
                    $emailProductor->email                  = $request->email;
                    $emailProductor->estado                 = $request->estado;
                    $emailProductor->exportadora            = $exportadora->nombre;
                    $emailProductor->exportadora_id         = $exportadora->id;
                    $emailProductor->productor              = $productores->razon_social;
                    $emailProductor->productor_id           = $productores->id;
                    $emailProductor->save();


                }


            }



            return back()
                ->with('Guardar-registro', 'ok');

        }













        //EDITAR
        public function EmailsEdit($id)
        {

            $emailProductor = ProductorEmail::find($id);


            return view('Productores.Emails.Editar')
                ->with('emailProductor', $emailProductor);

        }











        //UPDATE
        public function EmailsUpdate(Request $request, $id)
        {


            $emailProductor = ProductorEmail::find($id);
            $emailProductor->destinatario           = Str::upper($request->destinatario);
            $emailProductor->email                  = $request->email;
            $emailProductor->estado                 = $request->estado;
            $emailProductor->save();


            return redirect()->route('productores.emails', $emailProductor->productor_id)
                ->with('Update-registro', 'ok');

        }






        //DELETE
        public function EmailsDelete($id)
        {
            $emailProductor = ProductorEmail::find($id);
            $emailProductor->delete();


            return back()
                ->with('Delete-registro', 'ok');
        }














}
