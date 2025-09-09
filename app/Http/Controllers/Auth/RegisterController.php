<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\UserRequest;

class RegisterController extends Controller
{
    public function showRegistroForm(){
        return view('autenticacion.registro');
    } 

    public function registrar(UserRequest $request){
        $usuario = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'activo' => 1,
        ]);

        $clienteRol = Role::where('name', 'cliente')->first();
        if($clienteRol){
            $usuario->assignRole('cliente');
        }

        Auth::login($usuario);
        return redirect()->route('dashboard')->with('mensaje', 'Registro exitoso - !Bienvenido!');
    }
}
