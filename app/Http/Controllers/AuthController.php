<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credenciales=$request->only('email', 'password');

        if(Auth::attempt($credenciales)){
           $user=Auth::user();

           if($user->activo){
                return redirect()->intended();
           }else{
                Auth::logout();
                return back()->with('error', 'Su cuenta se encuentra Inactiva. Contacte con el administrador');
           }
        }
        //En caso que la cuenta no exista
        return back()->with('error', 'La cuenta no existe')->withInput();
    }
}