<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function RegisterFrom(){
        return view('auth.register');
    }
    public function Register(Request $request){
        $validate  = $request->validate([
            "name" => 'required|string|max:50',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'birth_date' => 'required|date'
        ]);
         User::create($validate);
         return redirect('/login');
    }


    public function LoginFrom(){
        return view('auth.login');
    }

    public function Login(Request $request){
        $validate  = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);
        if(Auth::attempt($validate)){
            session()->regenerate();
            return redirect('dashboard');
        }
        else{
            return back()->withErrors([
            'email' => 'the provided credentials do not match our email'
        ])->onlyInput('email');
        }
    }
}



