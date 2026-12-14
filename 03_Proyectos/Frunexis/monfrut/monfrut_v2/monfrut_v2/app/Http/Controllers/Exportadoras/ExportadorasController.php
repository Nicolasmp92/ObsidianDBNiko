<?php

namespace App\Http\Controllers\Exportadoras;

use App\Exports\ExportadorasExport;
use App\Http\Controllers\Controller;
use App\Models\Especies\Especie;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraContratista;
use App\Models\Exportadoras\ExportadoraEmail;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Maatwebsite\Excel\Facades\Excel;



class ExportadorasController extends Controller
{



    public function __construct()
    {

        $this->middleware('auth');

    }





    //INDEX EXPORTADORAS
    public function Index(Request $request)
    {

        $Requestexport    = $request->exportadora;

        $exportadorasList = Exportadora::orderBy('nombre')->get();
        $exportadoras     = Exportadora::orderBy('id', 'Desc')->Exportadora($Requestexport)->paginate(10);

        return view('Exportadoras.Index')
            ->with('exportadoras', $exportadoras)
            ->with('exportadorasList', $exportadorasList);

    }





    //GUARDAR
    public function Save(Request $request)
    {

        $exportadoraExist = Exportadora::where('nombre', $request->nombre)->count();

        if($exportadoraExist > 0){

            return back()

                ->with('Validacion', 'ok');

        } else{


            if($request->logo == ""){
                $rutaImg = "";
            } else{

                $extension    = $request['logo']->extension();
                $name         = Str::uuid().'.'.$extension;
                $ruta         = storage_path().'/app/public/Exportadoras/'.$name;
                Image::make($request['logo'])->resize(640, 480)->save($ruta);

                $rutaImg = 'public/Exportadoras/'.$name;

            }


            $exportadoras = new Exportadora();
            $exportadoras->nombre                  = Str::upper($request->nombre);
            $exportadoras->rut                     = $request->rut;
            $exportadoras->persona_contacto        = Str::upper($request->persona_contacto);
            $exportadoras->telefono_contacto       = $request->telefono_contacto;
            $exportadoras->email_contacto          = $request->email_contacto;
            $exportadoras->logo                    = $rutaImg;
            $exportadoras->estado                  = $request->estado;
            $exportadoras->save();

        }


        return redirect()->route('exportadoras.embalajesIndex', $exportadoras->id)
            ->with('Guardar-registro', 'ok');

    }







    //UPDATE
    public function Update(Request $request, $id)
    {

        $exportadoras = Exportadora::find($id);
        $exportadoras->nombre                  = Str::upper($request->nombre);
        $exportadoras->rut                     = $request->rut;
        $exportadoras->persona_contacto        = Str::upper($request->persona_contacto);
        $exportadoras->telefono_contacto       = $request->telefono_contacto;
        $exportadoras->email_contacto          = $request->email_contacto;
        $exportadoras->estado                  = $request->estado;


        if(request('logoNuevo')){

            Storage::delete($exportadoras->logo);

            $extension    = $request['logoNuevo']->extension();
            $name         = Str::uuid().'.'.$extension;
            $ruta         = storage_path().'/app/public/Exportadoras/'.$name;
            Image::make($request['logoNuevo'])->resize(640, 480)->save($ruta);

            $rutaImg = 'public/Exportadoras/'.$name;

            $exportadoras->logo                    = $rutaImg;
        }

        $exportadoras->save();


        return back()
            ->with('Update-registro', 'ok');

    }









    //DELETE
    public function Delete($id)
    {

        $exportadoras = Exportadora::find($id);

        if(Storage::delete($exportadoras->logo)){
            $exportadoras->delete();
        }

        $exportadoras->delete();

        return back()
            ->with('Delete-registro', 'ok');

    }






    //EXPORT EXCEL
    public function ExportExcel(Request $request)
    {

        return Excel::download(new ExportadorasExport, 'Exportadoras Registradas - QC MANAGER.xlsx');

    }























    //*********************************************EMAILS****************************************************** */
    //EDIT
    public function EmailsIndex($id)
    {

        $exportadoras = Exportadora::find($id);
        $emailExport  = ExportadoraEmail::orderBy('id', 'Desc')->where('exportadora_id', $exportadoras->id)->get();

        return view('Exportadoras.Emails.Index')
            ->with('exportadoras', $exportadoras)
            ->with('emailExport', $emailExport);

    }




    public function EmailSave(Request $request, $id)
    {

        $exportadoras = Exportadora::find($id);

        $emailExist   = ExportadoraEmail::where('email', $request->email)->count();
        $emailCount   = ExportadoraEmail::where('exportadora_id', $exportadoras->id)->count();


        if($emailCount == 10){

            return back()
                    ->with('ValidacionEmailCount', 'ok');

        } else {

            if($emailExist > 0){
                return back()
                    ->with('Validacion', 'ok');

            } else {

                $emailExport = new ExportadoraEmail();
                $emailExport->destinatario           = Str::upper($request->destinatario);
                $emailExport->email                  = $request->email;
                $emailExport->estado                 = $request->estado;
                $emailExport->exportadora_id         = $exportadoras->id;
                $emailExport->save();

            }


        }


        return back()
            ->with('Guardar-registro', 'ok');

    }









    //EDIT EMAIL
    public function EmailEdit($id)
    {

        $emailExport    = ExportadoraEmail::find($id);
        $exportadoras   = Exportadora::find($emailExport->exportadora_id);


        return view('Exportadoras.Emails.EditarEmail')
            ->with('emailExport', $emailExport)
            ->with('exportadoras', $exportadoras);

    }






    //UPDATE EMAIL
    public function EmailUpdate(Request $request, $id)
    {


        $emailExport    = ExportadoraEmail::find($id);
        $emailExport->destinatario           = Str::upper($request->destinatario);
        $emailExport->email                  = $request->email;
        $emailExport->estado                 = $request->estado;
        $emailExport->save();


        return redirect()->route('exportadoras.emailsIndex', $emailExport->exportadora_id)
            ->with('Update-registro', 'ok');

    }








    //DELETE EMAIL
    public function EmailDelete($id)
    {

        $emailExport    = ExportadoraEmail::find($id);
        $emailExport->delete();

        return back()
            ->with('Delete-registro', 'ok');

    }









     //*********************************************EMBALAJES****************************************************** */
     public function EmbalajesIndex($id)
     {

         $exportadoras   = Exportadora::find($id);
         $embalajes      = ExportadoraEmbalaje::where('exportadora_id', $exportadoras->id)->orderBy('id', 'Desc')->get();
         $especies       = Especie::orderBy('nombre')->where('estado', 'Activo')->get();


         return view('Exportadoras.Embalajes.Index')
             ->with('exportadoras', $exportadoras)
             ->with('embalajes', $embalajes)
             ->with('especies', $especies);

     }





     public function EmbalajesSave(Request $request, $id)
     {

         $exportadoras     = Exportadora::find($id);
         $especie          = Especie::find($request->especie_id);
         $embalajeExist    = ExportadoraEmbalaje::where('embalaje', $request->embalaje)->where('envase', $request->etiqueta)->where('peso_std', $request->peso_std)->where('exportadora_id', $exportadoras->id)->count();




         if($embalajeExist > 0){

             return back()
                 ->with('Validacion', 'ok');

         } else {

             $embalajes = new ExportadoraEmbalaje();
             $embalajes->embalaje                  = Str::upper($request->embalaje);
             $embalajes->envase                    = Str::upper($request->envase);
             $embalajes->etiqueta                  = Str::upper($request->etiqueta);
             $embalajes->tipo                      = $request->tipo;
             $embalajes->categoria                 = $request->categoria;
             $embalajes->peso_std                  = $request->peso_std;
             $embalajes->estado                    = $request->estado;
             $embalajes->especie_id                = $especie->id;
             $embalajes->especie                   = $especie->nombre;
             $embalajes->exportadora_id            = $exportadoras->id;
             $embalajes->exportadora               = $exportadoras->nombre;
             $embalajes->save();

         }



         return back()
             ->with('Guardar-registro', 'ok');
     }







     //EDIT EMAIL
     public function EmbalajesEdit($id)
     {
         $embalajes      = ExportadoraEmbalaje::find($id);
         $exportadoras   = Exportadora::find($embalajes->exportadora_id);
         $especies       = Especie::orderBy('nombre')->where('estado', 'Activo')->get();


         return view('Exportadoras.Embalajes.Editar')
             ->with('embalajes', $embalajes)
             ->with('exportadoras', $exportadoras)
             ->with('especies', $especies);
     }






     //UPDATE EMAIL
     public function EmbalajesUpdate(Request $request, $id)
     {

        $especie          = Especie::find($request->especie_id);

         $embalajes    = ExportadoraEmbalaje::find($id);
         $embalajes->embalaje                  = Str::upper($request->embalaje);
         $embalajes->envase                    = Str::upper($request->envase);
         $embalajes->etiqueta                  = Str::upper($request->etiqueta);
         $embalajes->tipo                      = $request->tipo;
         $embalajes->categoria                 = $request->categoria;
         $embalajes->peso_std                  = $request->peso_std;
         $embalajes->estado                    = $request->estado;
         $embalajes->especie_id                = $especie->id;
         $embalajes->especie                   = $especie->nombre;
         $embalajes->save();


         return redirect()->route('exportadoras.embalajesIndex', $embalajes->exportadora_id)
             ->with('Update-registro', 'ok');
     }





     //DELETE EMAIL
     public function EmbalajesDelete($id)
     {
         $embalajes    = ExportadoraEmbalaje::find($id);
         $embalajes->delete();

         return back()
             ->with('Delete-registro', 'ok');
     }












    //*********************************************CONTRATISTAS****************************************************** */
    public function ContratistasIndex($id)
    {

        $exportadoras      = Exportadora::find($id);
        $contratistas      = ExportadoraContratista::where('exportadora_id', $exportadoras->id)->orderBy('id', 'Desc')->paginate(10);


        return view('Exportadoras.Contratistas.Index')
            ->with('exportadoras', $exportadoras)
            ->with('contratistas', $contratistas);

    }





    public function ContratistasSave(Request $request, $id)
    {

        $exportadoras        = Exportadora::find($id);
        $contratistaExist    = ExportadoraContratista::where('nombre', $request->nombre)->where('exportadora_id', $exportadoras->id)->count();



        if($contratistaExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $contratistas = new ExportadoraContratista();
            $contratistas->nombre                    = Str::upper($request->nombre);
            $contratistas->estado                    = $request->estado;
            $contratistas->exportadora_id            = $exportadoras->id;
            $contratistas->save();

        }



        return back()
            ->with('Guardar-registro', 'ok');
    }







    //EDIT
    public function ContratistasEdit($id)
    {
        $contratistas   = ExportadoraContratista::find($id);
        $exportadoras   = Exportadora::find($contratistas->exportadora_id);


        return view('Exportadoras.Contratistas.Editar')
            ->with('contratistas', $contratistas)
            ->with('exportadoras', $exportadoras);

    }






    //UPDATE
    public function ContratistasUpdate(Request $request, $id)
    {

        $contratistas    = ExportadoraContratista::find($id);
        $contratistas->nombre                    = Str::upper($request->nombre);
        $contratistas->estado                    = $request->estado;
        $contratistas->save();


        return redirect()->route('exportadoras.contratistasIndex', $contratistas->exportadora_id)
            ->with('Update-registro', 'ok');
    }





    //DELETE
    public function ContratistasDelete($id)
    {
        $contratistas    = ExportadoraContratista::find($id);
        $contratistas->delete();

        return back()
            ->with('Delete-registro', 'ok');
    }













}

