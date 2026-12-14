<?php



namespace App\Http\Controllers\Data;


use App\Http\Controllers\Controller;
use App\Models\Data\MisEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;




class MisEmailsController extends Controller
{



    public function __construct()
    {

        $this->middleware('auth');

    }




    //INDEX MIS EMAILS
    public function Index()
    {

        $misEmails = MisEmail::all()->sortByDesc('id');


        return view('Data.MisEmails.Index')
            ->with('misEmails', $misEmails);
    }





    //GUARDAR MIS EMAILS
    public function Save(Request $request)
    {
        $misEmailsExist             = MisEmail::where('email', $request->email)->count();
        $misEmailsCount             = MisEmail::count();

        if($misEmailsCount > 15){

            return back()
                ->with('LimiteEmails', 'ok');

        } else {


            if($misEmailsExist > 0){

                return back()
                ->with('Validacion', 'ok');

            } else{

                $misEmails = new MisEmail();
                $misEmails->nombre          = Str::upper($request->nombre);
                $misEmails->email           = $request->email;
                $misEmails->estado          = $request->estado;
                $misEmails->save();
            }


            return back()
                ->with('Guardar-registro', 'ok');


        }



    }















    //EDITAR MIS EMAILS

    public function Edit($id)

    {

        $misEmails = MisEmail::find($id);



        return view('Data.MisEmails.Editar')

            ->with('misEmails', $misEmails);

    }











    //UPDATE MIS EMAILS

    public function Update(Request $request, $id)

    {

        $misEmails              = MisEmail::find($id);



        if($request->nombre != $misEmails->nombre || $request->email != $misEmails->email || $request->estado != $misEmails->estado){



            $misEmails->nombre          = Str::upper($request->nombre);

            $misEmails->email           = $request->email;

            $misEmails->estado          = $request->estado;

            $misEmails->save();



            return redirect()->route('data.MisEmails')

            ->with('Update-registro', 'ok');



        } else {

            return back()

            ->with('Validacion', 'ok');

        }









    }









    //ELIMINAR INSPECTORES

    public function Delete($id)

    {

        $misEmails = MisEmail::find($id);

        $misEmails->delete();



        return back()

            ->with('Delete-registro', 'ok');

    }











}

