<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
Use App\Models\User;
use App\Http\Requests\UserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class PerfilController extends Controller
{
    public function edit(){
        $registro=Auth::user();
        return view('autenticacion.perfil', compact('registro'));
    }

    public function update(UserRequest $request){
        $registro=Auth::user();
        $registro->name = $request->name;
        $registro->email = $request->email;
        if ($request->filled('password')){
            $registro->password = Hash::make($request->password);
        }
        $registro->save();
        return redirect()->route('perfil.edit')->with('mensaje', 'Perfil actualizado con exito');
    }
}
