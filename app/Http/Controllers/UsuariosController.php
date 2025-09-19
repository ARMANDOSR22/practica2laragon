<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class UsuariosController extends Controller
{
    public function mostrarRegistro(){
        return view('registro');
    }
    public function hacerRegistro(Request $request){
       // dd($request);
        $request -> validate([
            'name'=> 'required|max:50',
            'email' => 'required|unique:users|min:5',
            'password'=> 'required|confirmed|min:3'
        ]);
        $rol='Usuario';
        User::create([
        'name'=> $request->name,
        'rol'=>$rol,
        'email' => $request->email,
        'password'=> $request->password,
        ]);
        return back();

    }
}

