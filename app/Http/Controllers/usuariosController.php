<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;

class usuariosController extends Controller
{
    public function index(){
        if(!auth()->check() || auth()->user()->rol != 'admin'){
            return redirect('/hub');
        }
        return view('admin.index')->with([
            'usuarios' => User::all(),
        ]);
    }

    //vista y proceso de creacion de usuarios
    public function create(){
        return view('admin.create');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required|string|max:50',
            'surname' => 'required|string|max:50',
            'email' => 'required|string|email|max:50|unique:users',
            'password' => 'required|string|min:3|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'surname' => $request->surname,
            'email' => $request->email,
            'rol' => $request->rol,
            'password' => Hash::make($request['password']),
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado exitosamente.');
    }

    public function show($id){
        $usuario = User::find($id);
        return view('user.profile')->with([
            'user' => $usuario,
        ]);
    }
    public function editperfil(Request $request, $id){
        $usuario = User::find($id);
        if($usuario){
            return view('user.edit')->with([
                'user' => $usuario,
            ]);
        }
        return redirect()->back()->with('error', 'Usuario no encontrado.');
    }

    public function edit($id){
        $usuario = User::find($id);
        return view('admin.edit')->with([
            'usuario' => $usuario,
        ]);
    }
    public function update(Request $request, $id){
        $request->validate([
            'name' => 'required|string|max:50',
            'surname' => 'required|string|max:50',
            'email' => 'required|string|email|max:50|unique:users,email,'.$id,
            'password' => 'nullable|string|min:3|confirmed',
        ]);

        $usuario = User::find($id);
        if($usuario){
            $usuario->name = $request->name;
            $usuario->surname = $request->surname;
            $usuario->email = $request->email;
            if($request->password){
                $usuario->password = Hash::make($request['password']);
            }
            if ($request->rol){
                $usuario->rol = $request->rol;
            }
            $usuario->save();
            if(auth()->check()&& auth()->user()->rol== 'admin'){
                return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado exitosamente.');
            }
            return redirect()->route('perfil', auth()->user()->id)->with('success', 'Usuario actualizado exitosamente.');
        }
        return redirect()->route('usuarios.index')->with('error', 'Usuario no encontrado.');
    }

    
    public function destroy($id){
        $usuario = User::find($id);
        if($usuario){
            $usuario->delete();
            return redirect()->back()->with('success', 'Usuario eliminado exitosamente.');
        }
        return redirect()->back()->with('error', 'Usuario no encontrado.');
    }

}
