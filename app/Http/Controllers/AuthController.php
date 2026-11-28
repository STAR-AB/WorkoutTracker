<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function RegisterFrom()
    {
        return view('auth.register');
    }

    public function Register(Request $request)
    {
        $validate = $request->validate([
            'name'       => 'required|string|max:50',
            'email'      => 'required|email|unique:users',
            'password'   => 'required|min:8',
            'birth_date' => 'required|date',
        ]);

        // Le mot de passe est haché automatiquement grâce au cast 'hashed' dans User
        User::create($validate);

        return redirect()->route('login');
    }

    public function LoginFrom()
    {
        return view('auth.login');
    }

    public function Login(Request $request)
    {
        $validate = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($validate)) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function Logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
