<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function ShowLoginForm()
    {

        return view('auth.login');
    }

    public function ShowRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|max:100',
            'password' => 'required|string|min:8|confirmed'
        ]);

        User::create([
            'name' => $validate['name'],
            'email' => $validate['email'],
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('login')->with('success', 'Account berhasil kakaaa');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate
        ([
            'email' => 'required|email',
            'password' => 'required|string|min:8'
        ]);
        if (Auth::attempt ($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('welcome')->with('success', 'login berhasil :D');
        }
    }
}   
