<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Tampilkan form login
    public function login(){
        return view('auth.login');
    }

    // Tampilkan form register
    public function register(){
        return view('auth.register');
    }

    // Proses register
    public function registerproses(Request $request){

        // Validasi input
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6'
        ]);

        // Simpan user
        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password) // HARUS hash!
        ]);

        return redirect('/login')->with('success','Register berhasil, silakan login');
    }

    // Proses login
    public function loginproses(Request $request){

        // Validasi input
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        $credentials = $request->only('email','password');

        if(Auth::attempt($credentials)){
            $request->session()->regenerate(); // amankan session
            return redirect()->intended('/dashboard'); // redirect ke dashboard
        }

        return back()->with('error','Email atau password salah');
    }

    // Dashboard (hanya bisa diakses jika login)
    public function dashboard(){
        if(Auth::check()){
            return view('dashboard',['user'=>Auth::user()]);
        }
        return redirect('/login')->with('error','Kamu harus login dulu');
    }

    // Logout
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}