<?php

namespace App\Http\Controllers\Extras;

use App\Http\Controllers\Controller;
use App\Mail\Email\Usuarios;
use App\Mail\Usuarios\Registro;
use App\Models\Data\Productor;
use App\Models\Data\RolUser;
use App\ProductoresUser;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;




class UsuariosController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }






    //INDEX USUARIOS
    public function Index(Request $request)
    {

        $roles                = RolUser::orderBy('id', 'asc')->where('estado', 'Activo')->get();
        $usuariosList         = User::orderBy('name')->get();


         //QUERY SCOPE
         $usuario_id        = $request->usuario_id;



         $usuarios = User::orderBy('id', 'Desc')
             ->usuario_id($usuario_id)
             ->paginate(10);



        return view('Usuarios.Index')
            ->with('usuarios', $usuarios)
            ->with('roles', $roles)
            ->with('usuariosList', $usuariosList);
    }








     //GUARDAR USUARIO
     public function GuardarUsuarios(Request $request)
     {

        $emailRegistrado = User::where('email', $request->email)->count();
        $userCount       = User::count();

        if($userCount == 20){

            return back()
            ->with('ValidacionUserCount', 'ok');

        } else {

            if($emailRegistrado > 0){

                return back()
                ->with('Validacion', 'ok');

            } else {

                $usuario = new User();
                $usuario->name                     = $request->name;
                $usuario->email                    = $request->email;
                $usuario->password                 = Hash::make($request->password);
                $usuario->rol                      = $request->rol;
                $usuario->save();


                //Envío de notificación Email
                if($request->notificar == 'Si'){
                    Mail::to($usuario)
                    ->send(new Registro(
                        $request->name,
                        $request->email,
                        $request->password,
                        $request->rol,
                    ));
                }

                return back()
                    ->with('Guardar-registro', 'ok');

            }

        }





     }








       //EDITAR USUARIOS
       public function EditarUsuarios($id)
       {
            $usuarios             = User::find($id);
            $roles                = rolUser::orderBy('id', 'asc')->where('estado', 'Activo')->get();


           return view('Usuarios.Editar')
            ->with('usuarios', $usuarios)
            ->with('roles', $roles);
       }










       //UPDATE USUARIOS
       public function UpdateUsuarios(Request $request, $id)
       {

        $usuarios = User::find($id);

            $usuarios->name        = $request->name;
            $usuarios->email       = $request->email;
            $usuarios->password    = Hash::make($request->password);
            $usuarios->rol         = $request->rol;
            $usuarios->save();



            if($request->notificar == 'Si'){

                Mail::to($usuarios)
                ->send(new Registro(
                    $request->name,
                    $request->email,
                    $request->password,
                    $request->rol,
                ));

            }else{

            }

        return back()
            ->with('Update-registro', 'ok');
       }










       //ELIMINAR USUARIOS
       public function DeleteUsuarios($id)
       {
           $usuarios = User::find($id);
           $usuarios->delete();


        return back()
            ->with('Delete-registro', 'ok');
       }










       //EDITAR MI PERFIL
       public function MiPerfil($id)
       {
            $usuarios             = User::find($id);

        return view('Usuarios.Perfil')
            ->with('usuarios', $usuarios);
       }







       //UPDATE MI PERFIL
       public function MiPerfilUpdate(Request $request, $id)
       {

        $usuarios = User::find($id);
        $usuarios->name        = $request->name;
        $usuarios->email       = $request->email;
        $usuarios->password    = Hash::make($request->password);
        $usuarios->rol         = $request->rol;
        $usuarios->save();



        if($request->notificar == 'Si'){

            Mail::to($usuarios)
            ->send(new Registro(
                $request->name,
                $request->email,
                $request->password,
                $request->rol,
            ));

        }else{

        }

        return back()
           ->with('Update-registro', 'ok');
       }










}
